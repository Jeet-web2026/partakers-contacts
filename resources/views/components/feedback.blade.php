<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Page Experience Review</title>

    <style>
        *, *::before, *::after { box-sizing: border-box; }

        :root {
            --bg: #0b1220;
            --card: #111a2e;
            --border: rgba(255, 255, 255, .1);
            --text: #e2e8f0;
            --muted: rgba(255, 255, 255, .7);
            --primary: #1e40af;
            --primary-hover: #1d4ed8;
            --danger: #f87171;
        }

        html, body { margin: 0; padding: 0; }

        body {
            background: {{ $embed ? 'transparent' : 'var(--bg)' }};
            color: var(--text);
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, Arial, sans-serif;
            font-size: 14px;
            line-height: 1.5;
        }

        .wrap { max-width: 1100px; margin: 0 auto; padding: 24px 16px; }
        .wrap.page { min-height: 100vh; }

        .card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 32px;
            margin-bottom: 24px;
        }

        .card h1 { text-align: center; font-size: 20px; font-weight: 500; margin: 0 0 32px; color: #fff; }
        .card.thanks { text-align: center; }
        .card.thanks h1 { margin-bottom: 8px; }
        .card.thanks p { color: var(--muted); margin: 0 0 24px; }

        label.lbl { display: block; margin-bottom: 8px; color: #fff; }
        .field { margin-bottom: 24px; }
        .hint { font-size: 13px; color: #fff; margin-top: 8px; }
        .error { font-size: 13px; color: var(--danger); margin-top: 4px; }

        .input, select.input, textarea.input {
            width: 100%;
            background: rgba(255, 255, 255, .04);
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 8px 12px;
            color: var(--text);
            font: inherit;
        }
        .input:focus { outline: none; border-color: #3b82f6; box-shadow: 0 0 0 3px rgba(59, 130, 246, .15); }
        .input:disabled { opacity: .6; cursor: not-allowed; }
        select.input option { background: #0f172a; color: #fff; }
        textarea.input { resize: vertical; }
        input[type="file"].input { cursor: pointer; padding: 6px 8px; }

        /* rating table */
        .table-wrap { overflow-x: auto; border: 1px solid var(--border); border-radius: 6px; }
        table.rating { width: 100%; border-collapse: collapse; min-width: 560px; text-align: left; }
        table.rating th, table.rating td { border: 1px solid var(--border); padding: 12px 16px; color: #fff; }
        table.rating th { font-weight: 600; text-align: center; }
        table.rating th:first-child, table.rating td:first-child { text-align: left; background: var(--card); }
        table.rating td { text-align: center; background: var(--card); }
        .th-vgood { background: #15803d; }
        .th-good  { background: #65a30d; }
        .th-ok    { background: #eab308; }
        .th-poor  { background: #b45309; }
        .th-vpoor { background: #b91c1c; }

        input[type="radio"] { width: 18px; height: 18px; accent-color: #2563eb; cursor: pointer; }

        .row { display: flex; gap: 16px; margin-top: 24px; align-items: flex-start; }
        .row > .col { flex: 1; width: 100%; min-width: 0; }
        .row.end { align-items: flex-end; }

        .radios { display: flex; flex-wrap: wrap; gap: 16px; }
        .radios label { display: flex; align-items: center; gap: 8px; cursor: pointer; color: #fff; }

        /* country picker */
        .country-row { display: flex; gap: 8px; }
        .country { position: relative; flex: 0 0 auto; width: 190px; }
        .country-btn {
            width: 100%;
            display: flex; align-items: center; justify-content: space-between; gap: 8px;
            background: #0f172a; border: 1px solid var(--border);
            border-radius: 8px; padding: 8px 12px; color: #fff; font: inherit; cursor: pointer;
        }
        .country-btn .cur { display: flex; align-items: center; gap: 8px; min-width: 0; }
        .country-btn img { width: 24px; height: 18px; object-fit: cover; border-radius: 2px; }
        .country-btn .name { overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .country-list {
            position: absolute; z-index: 20; top: 100%; left: 0; margin: 4px 0 0; padding: 0; list-style: none;
            width: 280px; max-height: 280px; overflow-y: auto;
            background: #0f172a; border: 1px solid var(--border); border-radius: 8px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, .4); display: none;
        }
        .country-list.open { display: block; }
        .country-list li { display: flex; align-items: center; gap: 8px; padding: 8px 12px; cursor: pointer; color: #fff; }
        .country-list li:hover, .country-list li.sel { background: #1e293b; }
        .country-list img { width: 22px; height: 16px; object-fit: cover; border-radius: 2px; }
        .pin { flex: 1; min-width: 0; }

        .actions { margin-top: 20px; display: flex; align-items: center; gap: 12px; }
        .btn {
            border: 0; border-radius: 6px; padding: 10px 24px; font: inherit; font-weight: 500;
            color: #fff; background: var(--primary); cursor: pointer; transition: background .15s;
        }
        .btn:hover { background: var(--primary-hover); }
        .btn.ghost { background: transparent; border: 1px solid var(--border); font-weight: 400; }
        .btn.ghost:hover { background: rgba(255, 255, 255, .05); }

        .alert { border-radius: 8px; padding: 12px 16px; margin-bottom: 16px; font-size: 14px; }
        .alert.ok  { background: rgba(34, 197, 94, .15); border: 1px solid rgba(34, 197, 94, .4); }
        .alert.bad { background: rgba(248, 113, 113, .12); border: 1px solid rgba(248, 113, 113, .4); }
        .alert ul { margin: 0; padding-left: 18px; }

        @media (max-width: 800px) {
            .row { flex-direction: column; align-items: stretch; }
            .country-row { flex-direction: column; }
            .country { width: 100%; }
            .card { padding: 20px; }
        }
    </style>
</head>

<body>
<div class="wrap {{ $embed ? '' : 'page' }}">

    {{-- flash + validation messages (replaces <x-globalresponse />) --}}
    @if (session('success'))
        <div class="alert ok">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert bad">{{ session('error') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert bad">
            <ul>
                @foreach ($errors->all() as $message)
                    <li>{{ $message }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if ($submitted)
        <div class="card thanks">
            <h1>Thank you for your feedback</h1>
            <p>This window will close automatically.</p>
            <button type="button" class="btn" onclick="closeFeedbackModal()">Close</button>
        </div>
    @else
        <form action="{{ route('feedback-store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="orga_uin" value="{{ $orgaUin }}">
            @if ($embed)
                <input type="hidden" name="embed" value="1">
            @endif

            {{-- ===== Page rating ===== --}}
            <div class="card">
                <h1>Page Experience Review</h1>

                @php
                    $isLocked     = filled($lockedPageUin);
                    $selectedPage = $isLocked ? $lockedPageUin : old('page_uin');
                @endphp

                <div class="field">
                    <label class="lbl" for="page_uin">Which page are you reviewing?</label>
                    <select id="page_uin" class="input" required
                            @unless ($isLocked) name="page_uin" @endunless
                            @disabled($isLocked)>
                        @forelse ($pages as $p)
                            <option value="{{ $p->Page_UIN }}"
                                @selected((string) $selectedPage === (string) $p->Page_UIN)>
                                {{ $p->Page_name }}
                            </option>
                        @empty
                            <option value="" disabled>No pages available</option>
                        @endforelse
                    </select>
                    @if ($isLocked)
                        <input type="hidden" name="page_uin" value="{{ $lockedPageUin }}">
                    @endif
                </div>

                <p style="margin:0 0 12px;color:#fff;">How satisfied were you using this page?</p>

                @php
                    $rows = [
                        'page_load_speed'     => 'Page Load Speed',
                        'page_design'         => 'Page Design',
                        'ease_of_use'         => 'Ease of Use',
                        'information_clarity' => 'Information Clarity',
                        'overall_experience'  => 'Overall Experience',
                    ];
                    $columns = ['very_good', 'good', 'ok', 'poor', 'very_poor'];
                @endphp

                <div class="table-wrap">
                    <table class="rating">
                        <thead>
                            <tr>
                                <th>Page Rating</th>
                                <th class="th-vgood">Very Good</th>
                                <th class="th-good">Good</th>
                                <th class="th-ok">Ok</th>
                                <th class="th-poor">Poor</th>
                                <th class="th-vpoor">Very Poor</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($rows as $rowKey => $rowLabel)
                                <tr>
                                    <td>{{ $rowLabel }}</td>
                                    @foreach ($columns as $col)
                                        <td>
                                            <input type="radio" name="{{ $rowKey }}" value="{{ $col }}"
                                                   @checked(old($rowKey) === $col)>
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @foreach (array_keys($rows) as $key)
                    @error($key) <p class="error">{{ $message }}</p> @enderror
                @endforeach

                <p class="hint">Tick mark one of the cells</p>
            </div>

            {{-- ===== Feedback ===== --}}
            <div class="card">
                <h1>Share Your Feedback</h1>

                <div class="row" style="margin-top:0;">
                    <div class="col">
                        <label class="lbl" for="feedback_type">Page Feedback</label>
                        <select id="feedback_type" name="feedback_type" class="input">
                            <option value="" disabled {{ old('feedback_type') ? '' : 'selected' }}>Select a type</option>
                            @foreach ([
                                'Query/Question',
                                'Page Bug/Error',
                                'Incorrect Information',
                                'Compliment / Positive Feedback',
                                ' Suggestion for Improvement',
                                'Idea/New Features',
                                'General Feedback',
                                'Other',
                            ] as $type)
                                <option value="{{ $type }}" @selected(old('feedback_type') === $type)>{{ trim($type) }}</option>
                            @endforeach
                        </select>
                        @error('feedback_type') <p class="error">{{ $message }}</p> @enderror
                    </div>

                    <div class="col">
                        <div class="country-row">
                            <div class="country" id="countryBox">
                                <label class="lbl">Country</label>
                                <input type="hidden" name="country_uin" id="country_uin" value="{{ old('country_uin', 101107) }}">

                                <button type="button" class="country-btn" id="countryBtn">
                                    <span class="cur">
                                        <img id="countryFlag" alt="" style="display:none;">
                                        <span class="name" id="countryName">Select Country</span>
                                    </span>
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                                    </svg>
                                </button>

                                <ul class="country-list" id="countryList"></ul>
                            </div>

                            <div class="pin">
                                <label class="lbl" for="pincode">Present Location Pincode</label>
                                <input id="pincode" type="text" name="pincode" class="input"
                                       value="{{ old('pincode') }}" placeholder="Enter your pin code">
                            </div>
                        </div>
                        @error('pincode') <p class="error">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="field" style="margin-top:24px;">
                    <label class="lbl" for="comments">Tell Us More</label>
                    <textarea id="comments" name="comments" rows="4" class="input"
                              placeholder="Comments here">{{ old('comments') }}</textarea>
                    @error('comments') <p class="error">{{ $message }}</p> @enderror
                </div>

                <div class="row">
                    <div class="col">
                        <label class="lbl">Did you find what you were looking for?</label>
                        <div class="radios">
                            <label><input type="radio" name="Lokn_for" value="Yes" @checked(old('Lokn_for') === 'Yes')> Yes</label>
                            <label><input type="radio" name="Lokn_for" value="No"  @checked(old('Lokn_for') === 'No')> No</label>
                        </div>
                        @error('Lokn_for') <p class="error">{{ $message }}</p> @enderror
                    </div>

                    <div class="col">
                        <label class="lbl">Would you recommend this page to others?</label>
                        <div class="radios">
                            <label><input type="radio" name="Rcmd_Page" value="Yes" @checked(old('Rcmd_Page') === 'Yes')> Yes</label>
                            <label><input type="radio" name="Rcmd_Page" value="No"  @checked(old('Rcmd_Page') === 'No')> No</label>
                        </div>
                        @error('Rcmd_Page') <p class="error">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="row end">
                    <div class="col">
                        <label class="lbl">Would You Like Us to Contact You?</label>
                        <div class="radios">
                            <label><input type="radio" name="Cnta_Us" value="Yes" @checked(old('Cnta_Us') === 'Yes')> Yes</label>
                            <label><input type="radio" name="Cnta_Us" value="No"  @checked(old('Cnta_Us') === 'No')> No</label>
                        </div>
                        @error('Cnta_Us') <p class="error">{{ $message }}</p> @enderror
                    </div>

                    <div class="col">
                        <label class="lbl" for="attachment">Attachment</label>
                        <input type="file" id="attachment" name="attachment" class="input" accept=".png,.pdf,.jpg,.jpeg">
                        @error('attachment') <p class="error">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="actions">
                    <button type="submit" class="btn">Submit</button>
                    @if ($embed)
                        <button type="button" class="btn ghost" onclick="closeFeedbackModal()">Cancel</button>
                    @endif
                </div>
            </div>
        </form>
    @endif
</div>

<script>
    /* ---------- close the modal from inside the iframe ---------- */
    window.FEEDBACK_PARENT_ORIGIN = @js(collect(config('services.feedback_allowed_parents'))->first() ?? '');

    function closeFeedbackModal() {
        if (window.parent === window) return;
        window.parent.postMessage({ type: 'feedback-close' }, window.FEEDBACK_PARENT_ORIGIN || '*');
    }

    @if ($embed && $submitted)
        setTimeout(closeFeedbackModal, 1500);
    @endif

    /* ---------- country picker (vanilla JS) ---------- */
    (function () {
        var box = document.getElementById('countryBox');
        if (!box) return;

        var countries = @json($countryDetails);
        var input = document.getElementById('country_uin');
        var btn   = document.getElementById('countryBtn');
        var list  = document.getElementById('countryList');
        var flag  = document.getElementById('countryFlag');
        var nameEl = document.getElementById('countryName');

        function flagUrl(code, size) {
            return 'https://flagsapi.com/' + String(code || '').trim() + '/flat/' + size + '.png';
        }

        function findSelected() {
            return countries.find(function (c) { return String(c.Admn_Cutr_Mast_UIN) === String(input.value); }) || null;
        }

        function renderButton() {
            var c = findSelected();
            if (c) {
                flag.src = flagUrl(c.Code, 24);
                flag.style.display = '';
                nameEl.textContent = c.Name;
            } else {
                flag.style.display = 'none';
                nameEl.textContent = 'Select Country';
            }
        }

        function renderList() {
            list.innerHTML = '';
            countries.forEach(function (c) {
                var li = document.createElement('li');
                if (String(c.Admn_Cutr_Mast_UIN) === String(input.value)) li.className = 'sel';

                var img = document.createElement('img');
                img.src = flagUrl(c.Code, 64);
                img.loading = 'lazy';
                img.alt = '';

                var span = document.createElement('span');
                span.textContent = c.Name;

                li.appendChild(img);
                li.appendChild(span);
                li.addEventListener('click', function () {
                    input.value = c.Admn_Cutr_Mast_UIN;
                    list.classList.remove('open');
                    renderButton();
                    renderList();
                });
                list.appendChild(li);
            });
        }

        btn.addEventListener('click', function (e) {
            e.stopPropagation();
            list.classList.toggle('open');
        });
        document.addEventListener('click', function (e) {
            if (!box.contains(e.target)) list.classList.remove('open');
        });

        renderButton();
        renderList();
    })();
</script>

<script>var AGREEMENTS_URL = "";</script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/4.0.0/jquery.min.js"></script>
<script src="{{ asset('assets/feedback-page-functions.js') }}"></script>
<script src="{{ asset('assets/common.js') }}"></script>
</body>
</html>