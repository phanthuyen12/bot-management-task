<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('teams', 'report_template_id')) {
            Schema::table('teams', function (Blueprint $table) {
                $table->foreignId('report_template_id')->nullable()->constrained('report_templates')->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('teams', 'report_template_id')) {
            Schema::table('teams', function (Blueprint $table) {
                $table->dropForeign(['report_template_id']);
                $table->dropColumn('report_template_id');
            });
        }
    }
};
