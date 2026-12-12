@props([
'page' => null,
])

@php
$embedUrl = route('feedback.embed', array_filter(['pageId' => $page]));
$hrOrigin = rtrim(config('services.hr_app_url'), '/');
@endphp

<div
    x-data="{
        open: false,
        loading: false,
        error: '',
        src: '',
        sidebar: null,

        async show() {
            const s = window.Alpine?.store('sidebar');
            this.sidebar = s ? { isOpen: s.isOpen, isOpenDesktop: s.isOpenDesktop } : null;

            this.open = true;
            this.loading = true;
            this.error = '';
            this.src = '';

            try {
                // Contacts ka route: server se HR API call karke signed iframe URL laata hai
                const res = await fetch({{ \Illuminate\Support\Js::from($embedUrl) }}, {
                    headers: { 'Accept': 'application/json' },
                    credentials: 'same-origin',
                });
                console.log('res', res)
                if (!res.ok) throw new Error('Could not load feedback form (' + res + ')');

                const { url } = await res.json();
                if (!url) throw new Error('No embed URL returned');

                this.src = url;   // iframe load hone par loading band hoga
            } catch (e) {
                this.error = e.message || 'Something went wrong';
                this.loading = false;
            }
        },

        hide() {
            this.open = false;
            this.src = '';
            this.error = '';
            this.loading = false;

            // Put the dashboard sidebar back exactly as it was before the modal opened
            const saved = this.sidebar;
            setTimeout(() => {
                const s = window.Alpine?.store('sidebar');
                if (s && saved) {
                    s.isOpen = saved.isOpen;
                    s.isOpenDesktop = saved.isOpenDesktop;
                }
            }, 100);
        }
    }"
    x-on:message.window="if ($event.origin === {{ \Illuminate\Support\Js::from($hrOrigin) }} && $event.data?.type === 'feedback-close') hide()"
    x-on:keydown.escape.window="open && hide()">

    <button
        type="button"
        @click.stop="show()"
        title="Give feedback on this page" aria-label="Give feedback on this page"
        class="inline-flex h-11 items-center justify-center gap-2 rounded border border-white/10 bg-[#334155] px-4 text-sm font-semibold text-white shadow-sm transition hover:bg-slate-700/80 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500/60">
        <i class="bi bi-chat-left-dots text-base"></i>
        <span>Feedback</span>
    </button>

    <template x-teleport="body">
        <div
            x-show="open"
            x-cloak
            class="fixed inset-0 z-[100] flex items-center justify-center bg-black/60 p-4"
            @click.self.stop="hide()"
            @click.stop>

            <div class="relative h-full w-full max-w-7xl overflow-hidden rounded-xl border border-white/10 bg-card shadow-xl">
                <button
                    type="button"
                    @click.stop="hide()"
                    aria-label="Close"
                    class="absolute right-3 top-3 z-20 flex h-8 w-8 items-center justify-center rounded-full hover:bg-white/10">
                    <i class="bi bi-x-lg"></i>
                </button>

                <div x-show="loading"
                    class="absolute inset-0 z-10 flex items-center justify-center bg-card text-sm text-muted-foreground">
                    Loading…
                </div>

                <div x-show="error"
                    class="absolute inset-0 z-10 flex flex-col items-center justify-center gap-3 bg-card p-6 text-sm">
                    <p x-text="error" class="text-red-400"></p>
                    <button type="button" @click.stop="show()"
                        class="rounded border border-white/10 px-3 py-1.5 hover:bg-white/5">Retry</button>
                </div>

                <iframe
                    x-show="src"
                    :src="src || 'about:blank'"
                    @load="if (src) loading = false"
                    title="Feedback"
                    class="h-full w-full border-0"></iframe>
            </div>
        </div>
    </template>
</div>