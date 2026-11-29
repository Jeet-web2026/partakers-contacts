<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private array $tables = ['admn_user_mast', 'HR_Mast_Job_Aply'];

    public function up(): void
    {
        foreach ($this->tables as $name) {
            if (Schema::hasColumn($name, 'Enga_UIN')) {
                continue;
            }

            Schema::table($name, function (Blueprint $table) {
                $table->unsignedInteger('Enga_UIN')->nullable()->after('Vr_Type')->index();
                $table->string('Pyrl_Aply', 3)->nullable()->after('Enga_UIN');
            });
        }
    }

    public function down(): void
    {
        foreach ($this->tables as $name) {
            if (! Schema::hasColumn($name, 'Enga_UIN')) {
                continue;
            }

            Schema::table($name, function (Blueprint $table) {
                $table->dropIndex(['Enga_UIN']);
                $table->dropColumn(['Enga_UIN', 'Pyrl_Aply']);
            });
        }
    }
};
