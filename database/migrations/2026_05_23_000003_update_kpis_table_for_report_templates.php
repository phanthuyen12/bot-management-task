<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Thêm report_template_id nếu chưa có
        if (!Schema::hasColumn('kpis', 'report_template_id')) {
            Schema::table('kpis', function (Blueprint $table) {
                $table->foreignId('report_template_id')->nullable()->constrained('report_templates')->cascadeOnDelete();
            });
        }

        // Xoá team_id nếu còn tồn tại từ phiên bản cũ
        if (Schema::hasColumn('kpis', 'team_id')) {
            Schema::table('kpis', function (Blueprint $table) {
                // Drop foreign key trước khi drop column để tránh lỗi
                // Tuỳ thuộc vào tên khóa ngoại lúc trước tạo, thường là kpis_team_id_foreign
                $table->dropForeign(['team_id']);
                $table->dropColumn('team_id');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('kpis', 'report_template_id')) {
            Schema::table('kpis', function (Blueprint $table) {
                $table->dropForeign(['report_template_id']);
                $table->dropColumn('report_template_id');
            });
        }
        
        if (!Schema::hasColumn('kpis', 'team_id')) {
            Schema::table('kpis', function (Blueprint $table) {
                $table->foreignId('team_id')->nullable()->constrained('teams')->cascadeOnDelete();
            });
        }
    }
};
