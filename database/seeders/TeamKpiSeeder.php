<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Team;
use App\Models\Kpi;
use App\Models\Badge;
use App\Models\ReportTemplate;
use Illuminate\Support\Str;

class TeamKpiSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Dữ liệu Kịch bản mẫu và KPIs
        $templates = [
            [
                'name' => 'Kịch bản Báo cáo Media',
                'description' => 'Mẫu báo cáo chuẩn dành cho team Media',
                'kpis' => [
                    // Daily
                    ['name' => 'Số content đăng', 'cycle' => 'daily', 'type' => 'number', 'question' => 'Số content đăng hôm nay?'],
                    ['name' => 'Tổng view', 'cycle' => 'daily', 'type' => 'number', 'question' => 'Tổng view hôm nay là bao nhiêu?'],
                    ['name' => 'Reach', 'cycle' => 'daily', 'type' => 'number', 'question' => 'Lượt reach hôm nay là bao nhiêu?'],
                    ['name' => 'Engagement', 'cycle' => 'daily', 'type' => 'number', 'question' => 'Lượt engagement hôm nay?'],
                    ['name' => 'Leads', 'cycle' => 'daily', 'type' => 'number', 'question' => 'Số leads tạo ra hôm nay?'],
                    ['name' => 'Content tốt nhất', 'cycle' => 'daily', 'type' => 'text', 'question' => 'Content tốt nhất hôm nay là gì?'],
                    ['name' => 'Content fail', 'cycle' => 'daily', 'type' => 'text', 'question' => 'Content nào bị fail hôm nay?'],
                    ['name' => 'Vấn đề', 'cycle' => 'daily', 'type' => 'text', 'question' => 'Có vấn đề gì gặp phải không?'],
                    ['name' => 'Kế hoạch ngày mai', 'cycle' => 'daily', 'type' => 'text', 'question' => 'Kế hoạch cho ngày mai là gì?'],
                    
                    // Weekly
                    ['name' => 'Tổng content', 'cycle' => 'weekly', 'type' => 'number', 'question' => 'Tổng số content đã đăng tuần này?'],
                    ['name' => 'Tổng reach', 'cycle' => 'weekly', 'type' => 'number', 'question' => 'Tổng reach tuần này là bao nhiêu?'],
                    ['name' => 'Growth', 'cycle' => 'weekly', 'type' => 'text', 'question' => 'Tỷ lệ tăng trưởng (Growth) tuần này (%)?'],
                    ['name' => 'Leads', 'cycle' => 'weekly', 'type' => 'number', 'question' => 'Số leads tạo ra tuần này?'],
                    ['name' => 'CPL', 'cycle' => 'weekly', 'type' => 'number', 'question' => 'Chi phí trên mỗi lead (CPL) là bao nhiêu?'],
                    ['name' => 'Kênh mạnh nhất', 'cycle' => 'weekly', 'type' => 'text', 'question' => 'Kênh nào hoạt động mạnh nhất tuần qua?'],
                    ['name' => 'Kế hoạch tuần sau', 'cycle' => 'weekly', 'type' => 'text', 'question' => 'Kế hoạch cho tuần sau là gì?'],

                    // Monthly
                    ['name' => 'Tổng chiến dịch', 'cycle' => 'monthly', 'type' => 'number', 'question' => 'Tổng số chiến dịch đã chạy trong tháng?'],
                    ['name' => 'ROI content', 'cycle' => 'monthly', 'type' => 'text', 'question' => 'ROI của các content trong tháng là bao nhiêu?'],
                    ['name' => 'Follower growth', 'cycle' => 'monthly', 'type' => 'number', 'question' => 'Số lượng follower tăng trưởng (Follower growth)?'],
                    ['name' => 'Top campaign', 'cycle' => 'monthly', 'type' => 'text', 'question' => 'Chiến dịch thành công nhất (Top campaign) là gì?'],
                    ['name' => 'KPI tháng tới', 'cycle' => 'monthly', 'type' => 'text', 'question' => 'Mục tiêu KPI cho tháng tới là gì?'],
                ]
            ],
            [
                'name' => 'Kịch bản Báo cáo Sales',
                'description' => 'Mẫu báo cáo chuẩn dành cho team Sales',
                'kpis' => [
                    // Daily
                    ['name' => 'Leads mới', 'cycle' => 'daily', 'type' => 'number', 'question' => 'Số leads mới hôm nay?'],
                    ['name' => 'Leads follow', 'cycle' => 'daily', 'type' => 'number', 'question' => 'Số leads đã follow hôm nay?'],
                    ['name' => 'Khách chốt', 'cycle' => 'daily', 'type' => 'number', 'question' => 'Số khách đã chốt đơn?'],
                    ['name' => 'Doanh thu', 'cycle' => 'daily', 'type' => 'number', 'question' => 'Doanh thu hôm nay?'],
                    ['name' => 'Tỷ lệ chuyển đổi', 'cycle' => 'daily', 'type' => 'number', 'question' => 'Tỷ lệ chuyển đổi (%)?'],
                    ['name' => 'Khách hẹn', 'cycle' => 'daily', 'type' => 'number', 'question' => 'Số khách đã hẹn?'],
                    ['name' => 'Lý do fail', 'cycle' => 'daily', 'type' => 'text', 'question' => 'Lý do fail các case là gì?'],
                    ['name' => 'Kế hoạch ngày mai', 'cycle' => 'daily', 'type' => 'text', 'question' => 'Kế hoạch cho ngày mai là gì?'],

                    // Weekly
                    ['name' => 'Tổng doanh thu', 'cycle' => 'weekly', 'type' => 'number', 'question' => 'Tổng doanh thu tuần này?'],
                    ['name' => 'Tổng khách', 'cycle' => 'weekly', 'type' => 'number', 'question' => 'Tổng số khách tuần này?'],
                    ['name' => 'Conversion', 'cycle' => 'weekly', 'type' => 'number', 'question' => 'Tỷ lệ chuyển đổi (Conversion) tuần này (%)?'],
                    ['name' => 'Top sales', 'cycle' => 'weekly', 'type' => 'text', 'question' => 'Ai là Top Sales tuần này?'],
                    ['name' => 'KPI đạt', 'cycle' => 'weekly', 'type' => 'text', 'question' => 'Tỷ lệ đạt KPI tuần này?'],
                    ['name' => 'Kế hoạch tuần sau', 'cycle' => 'weekly', 'type' => 'text', 'question' => 'Kế hoạch cho tuần sau là gì?'],

                    // Monthly
                    ['name' => 'Khách hàng tiềm năng', 'cycle' => 'monthly', 'type' => 'number', 'question' => 'Tổng số khách hàng tiềm năng (Leads) tháng này?'],
                    ['name' => 'Tỷ lệ chuyển đổi', 'cycle' => 'monthly', 'type' => 'number', 'question' => 'Tỷ lệ chuyển đổi (Conversion) tháng này (%)?'],
                    ['name' => 'Doanh thu', 'cycle' => 'monthly', 'type' => 'number', 'question' => 'Tổng doanh thu tháng này?'],
                    ['name' => 'Giá trị đơn hàng TB', 'cycle' => 'monthly', 'type' => 'number', 'question' => 'Giá trị đơn hàng trung bình (AOV)?'],
                    ['name' => 'Tỷ lệ KH quay lại', 'cycle' => 'monthly', 'type' => 'number', 'question' => 'Tỷ lệ khách hàng quay lại (Retention) (%)?'],
                    ['name' => 'Doanh thu Upsell', 'cycle' => 'monthly', 'type' => 'number', 'question' => 'Doanh thu nâng cấp dịch vụ (Upsell)?'],
                    ['name' => 'KPI tháng sau', 'cycle' => 'monthly', 'type' => 'text', 'question' => 'Mục tiêu KPI tháng sau là gì?'],
                ]
            ],
            [
                'name' => 'Kịch bản Báo cáo Livetrade',
                'description' => 'Mẫu báo cáo chuẩn dành cho team Livetrade',
                'kpis' => [
                    // Daily
                    ['name' => 'Giờ livestream', 'cycle' => 'daily', 'type' => 'number', 'question' => 'Tổng số giờ livestream hôm nay?'],
                    ['name' => 'Tổng lượt xem', 'cycle' => 'daily', 'type' => 'number', 'question' => 'Tổng lượt xem livestream hôm nay?'],
                    ['name' => 'Lượt xem cao nhất', 'cycle' => 'daily', 'type' => 'number', 'question' => 'Lượt xem cao nhất cùng lúc (peak)?'],
                    ['name' => 'Tương tác', 'cycle' => 'daily', 'type' => 'number', 'question' => 'Tổng số bình luận/tương tác?'],
                    ['name' => 'Số lượng inbox', 'cycle' => 'daily', 'type' => 'number', 'question' => 'Số lượng inbox nhận được?'],
                    ['name' => 'Khách hàng tiềm năng', 'cycle' => 'daily', 'type' => 'number', 'question' => 'Số khách hàng tiềm năng từ livestream?'],
                    ['name' => 'Nội dung hiệu quả', 'cycle' => 'daily', 'type' => 'text', 'question' => 'Nội dung livestream nào hiệu quả nhất?'],
                    ['name' => 'Vấn đề gặp phải', 'cycle' => 'daily', 'type' => 'text', 'question' => 'Có vấn đề gì gặp phải không?'],
                    ['name' => 'Kế hoạch livestream', 'cycle' => 'daily', 'type' => 'text', 'question' => 'Kế hoạch livestream tiếp theo?'],

                    // Weekly
                    ['name' => 'Giờ livestream', 'cycle' => 'weekly', 'type' => 'number', 'question' => 'Tổng số giờ livestream tuần này?'],
                    ['name' => 'Tổng lượt xem', 'cycle' => 'weekly', 'type' => 'number', 'question' => 'Tổng lượt xem livestream tuần này?'],
                    ['name' => 'Khách hàng tiềm năng', 'cycle' => 'weekly', 'type' => 'number', 'question' => 'Tổng khách hàng tiềm năng tuần này?'],
                    ['name' => 'Tỷ lệ chuyển đổi', 'cycle' => 'weekly', 'type' => 'number', 'question' => 'Tỷ lệ chuyển đổi tuần này (%)?'],
                    ['name' => 'Chủ đề hiệu quả', 'cycle' => 'weekly', 'type' => 'text', 'question' => 'Chủ đề livestream hiệu quả nhất tuần?'],
                    ['name' => 'Kế hoạch tuần sau', 'cycle' => 'weekly', 'type' => 'text', 'question' => 'Kế hoạch cho tuần sau là gì?'],

                    // Monthly
                    ['name' => 'Tổng lượt xem', 'cycle' => 'monthly', 'type' => 'number', 'question' => 'Tổng lượt xem livestream tháng này?'],
                    ['name' => 'Phiên xem cao nhất', 'cycle' => 'monthly', 'type' => 'text', 'question' => 'Phiên livestream có lượt xem cao nhất?'],
                    ['name' => 'Tổng khách đăng ký', 'cycle' => 'monthly', 'type' => 'number', 'question' => 'Tổng số khách hàng đăng ký từ livestream?'],
                    ['name' => 'Tỷ lệ chuyển đổi', 'cycle' => 'monthly', 'type' => 'number', 'question' => 'Tỷ lệ chuyển đổi tháng này (%)?'],
                    ['name' => 'Người dẫn hiệu quả', 'cycle' => 'monthly', 'type' => 'text', 'question' => 'Người dẫn livestream hiệu quả nhất?'],
                    ['name' => 'KPI tháng tới', 'cycle' => 'monthly', 'type' => 'text', 'question' => 'Mục tiêu KPI cho tháng tới là gì?'],
                ]
            ],
            [
                'name' => 'Kịch bản Báo cáo Vận hành',
                'description' => 'Mẫu báo cáo chuẩn dành cho team Vận hành',
                'kpis' => [
                    // Daily
                    ['name' => 'Task hoàn thành', 'cycle' => 'daily', 'type' => 'number', 'question' => 'Số task hoàn thành hôm nay?'],
                    ['name' => 'Deadline', 'cycle' => 'daily', 'type' => 'text', 'question' => 'Tình trạng đúng deadline thế nào?'],
                    ['name' => 'Task tồn', 'cycle' => 'daily', 'type' => 'number', 'question' => 'Số task đang tồn đọng?'],
                    ['name' => 'Vấn đề nội bộ', 'cycle' => 'daily', 'type' => 'text', 'question' => 'Có vấn đề nội bộ nào cần giải quyết không?'],
                    ['name' => 'Bộ phận hỗ trợ', 'cycle' => 'daily', 'type' => 'text', 'question' => 'Đã hỗ trợ bộ phận nào hôm nay?'],
                    ['name' => 'Đề xuất cải thiện', 'cycle' => 'daily', 'type' => 'text', 'question' => 'Có đề xuất cải thiện quy trình nào không?'],

                    // Weekly
                    ['name' => 'Tổng task', 'cycle' => 'weekly', 'type' => 'number', 'question' => 'Tổng số task trong tuần?'],
                    ['name' => 'Đúng deadline', 'cycle' => 'weekly', 'type' => 'number', 'question' => 'Số lượng task đúng deadline?'],
                    ['name' => 'Task trễ', 'cycle' => 'weekly', 'type' => 'number', 'question' => 'Số lượng task bị trễ deadline?'],
                    ['name' => 'Sự cố', 'cycle' => 'weekly', 'type' => 'number', 'question' => 'Số sự cố xảy ra tuần này?'],
                    ['name' => 'Điểm nghẽn', 'cycle' => 'weekly', 'type' => 'text', 'question' => 'Có điểm nghẽn nào trong vận hành tuần qua không?'],
                    ['name' => 'Kế hoạch tuần sau', 'cycle' => 'weekly', 'type' => 'text', 'question' => 'Kế hoạch cho tuần sau là gì?'],

                    // Monthly
                    ['name' => 'Hiệu suất vận hành', 'cycle' => 'monthly', 'type' => 'text', 'question' => 'Đánh giá chung hiệu suất vận hành tháng này?'],
                    ['name' => 'Quy trình tối ưu', 'cycle' => 'monthly', 'type' => 'text', 'question' => 'Những quy trình nào đã được tối ưu?'],
                    ['name' => 'Hệ thống lỗi', 'cycle' => 'monthly', 'type' => 'text', 'question' => 'Các lỗi hệ thống đã xảy ra trong tháng?'],
                    ['name' => 'KPI tháng tới', 'cycle' => 'monthly', 'type' => 'text', 'question' => 'Mục tiêu KPI tháng tới là gì?'],
                ]
            ],
            [
                'name' => 'Kịch bản Báo cáo Tech',
                'description' => 'Mẫu báo cáo chuẩn dành cho team Tech / Technical Operation',
                'kpis' => [
                    // Daily
                    ['name' => 'Task được giao', 'cycle' => 'daily', 'type' => 'number', 'question' => 'Số task được giao hôm nay?'],
                    ['name' => 'Task hoàn thành', 'cycle' => 'daily', 'type' => 'number', 'question' => 'Số task hoàn thành hôm nay?'],
                    ['name' => 'Landing page', 'cycle' => 'daily', 'type' => 'text', 'question' => 'Tình hình setup Landing page?'],
                    ['name' => 'Chatbot setup', 'cycle' => 'daily', 'type' => 'text', 'question' => 'Tình hình setup Chatbot?'],
                    ['name' => 'Automation', 'cycle' => 'daily', 'type' => 'text', 'question' => 'Tình trạng hệ thống Automation?'],
                    ['name' => 'Ads support', 'cycle' => 'daily', 'type' => 'text', 'question' => 'Đã support Ads những gì?'],
                    ['name' => 'Livetrade support', 'cycle' => 'daily', 'type' => 'text', 'question' => 'Đã support Livetrade những gì?'],
                    ['name' => 'Lỗi phát sinh', 'cycle' => 'daily', 'type' => 'text', 'question' => 'Có lỗi phát sinh nào không?'],
                    ['name' => 'Pending', 'cycle' => 'daily', 'type' => 'text', 'question' => 'Các task đang pending là gì?'],
                    ['name' => 'Kế hoạch ngày mai', 'cycle' => 'daily', 'type' => 'text', 'question' => 'Kế hoạch cho ngày mai?'],

                    // Weekly
                    ['name' => 'Tổng task', 'cycle' => 'weekly', 'type' => 'number', 'question' => 'Tổng task hoàn thành tuần này?'],
                    ['name' => 'Landing page', 'cycle' => 'weekly', 'type' => 'text', 'question' => 'Báo cáo triển khai Landing page tuần qua?'],
                    ['name' => 'Chatbot', 'cycle' => 'weekly', 'type' => 'text', 'question' => 'Báo cáo triển khai Chatbot tuần qua?'],
                    ['name' => 'Automation', 'cycle' => 'weekly', 'type' => 'text', 'question' => 'Báo cáo hệ thống Automation tuần qua?'],
                    ['name' => 'Ads support', 'cycle' => 'weekly', 'type' => 'text', 'question' => 'Báo cáo các case support Ads tuần qua?'],
                    ['name' => 'Livetrade support', 'cycle' => 'weekly', 'type' => 'text', 'question' => 'Báo cáo các case support Livetrade tuần qua?'],
                    ['name' => 'Deadline rate', 'cycle' => 'weekly', 'type' => 'number', 'question' => 'Tỷ lệ hoàn thành đúng deadline tuần này (%)?'],
                    ['name' => 'Vấn đề kỹ thuật', 'cycle' => 'weekly', 'type' => 'text', 'question' => 'Có vấn đề kỹ thuật nào cần lưu ý không?'],
                    ['name' => 'Kế hoạch tuần sau', 'cycle' => 'weekly', 'type' => 'text', 'question' => 'Kế hoạch cho tuần sau là gì?'],

                    // Monthly
                    ['name' => 'Tổng dự án', 'cycle' => 'monthly', 'type' => 'number', 'question' => 'Tổng số dự án đã tham gia tháng này?'],
                    ['name' => 'Hệ thống triển khai', 'cycle' => 'monthly', 'type' => 'text', 'question' => 'Các hệ thống mới nào đã được triển khai?'],
                    ['name' => 'Automation hoạt động', 'cycle' => 'monthly', 'type' => 'text', 'question' => 'Tình trạng hoạt động của Automation tháng qua?'],
                    ['name' => 'Support Ads', 'cycle' => 'monthly', 'type' => 'text', 'question' => 'Tổng kết hoạt động support Ads tháng qua?'],
                    ['name' => 'Support Livetrade', 'cycle' => 'monthly', 'type' => 'text', 'question' => 'Tổng kết hoạt động support Livetrade tháng qua?'],
                    ['name' => 'Tỷ lệ lỗi', 'cycle' => 'monthly', 'type' => 'number', 'question' => 'Tỷ lệ phát sinh lỗi hệ thống tháng này (%)?'],
                    ['name' => 'KPI tháng tới', 'cycle' => 'monthly', 'type' => 'text', 'question' => 'Mục tiêu KPI kỹ thuật tháng tới là gì?'],
                ]
            ],
        ];

        // Tạo mảng map template name => template id để gán cho Team sau này
        $createdTemplates = [];

        foreach ($templates as $tData) {
            $template = ReportTemplate::updateOrCreate(
                ['slug' => Str::slug($tData['name'])],
                [
                    'name' => $tData['name'],
                    'description' => $tData['description'],
                ]
            );
            
            $createdTemplates[$tData['name']] = $template->id;

            foreach ($tData['kpis'] as $kData) {
                Kpi::updateOrCreate(
                    [
                        'report_template_id' => $template->id,
                        'name' => $kData['name'],
                        'cycle' => $kData['cycle'],
                    ],
                    [
                        'question_text' => $kData['question'],
                        'type' => $kData['type'],
                    ]
                );
            }
        }

        // 2. Tạo Teams và tự động gán Report Template
        $teams = [
            ['name' => 'Team Media', 'slug' => 'media', 'template' => 'Kịch bản Báo cáo Media'],
            ['name' => 'Team Sales', 'slug' => 'sales', 'template' => 'Kịch bản Báo cáo Sales'],
            ['name' => 'Team Livetrade', 'slug' => 'livetrade', 'template' => 'Kịch bản Báo cáo Livetrade'],
            ['name' => 'Team Vận hành', 'slug' => 'van-hanh', 'template' => 'Kịch bản Báo cáo Vận hành'],
            ['name' => 'Team Tech', 'slug' => 'tech', 'template' => 'Kịch bản Báo cáo Tech'],
        ];

        foreach ($teams as $t) {
            Team::updateOrCreate(
                ['slug' => $t['slug']],
                [
                    'name' => $t['name'],
                    'report_template_id' => $createdTemplates[$t['template']] ?? null,
                ]
            );
        }

        // 3. Tạo Dữ liệu Huy hiệu (Badges)
        $badges = [
            ['name' => 'Mầm non', 'code' => 'mam_non', 'icon' => '🌱', 'description' => 'Báo cáo đầy đủ 5 ngày làm việc đầu tiên'],
            ['name' => 'Tia chớp', 'code' => 'tia_chop', 'icon' => '⚡', 'description' => 'Top 3 báo cáo nhanh nhất 1 tuần'],
            ['name' => 'Xạ thủ', 'code' => 'xa_thu', 'icon' => '🎯', 'description' => 'Vượt KPI cá nhân 3 tuần liên tiếp'],
            ['name' => 'Lửa thiêng', 'code' => 'lua_thieng', 'icon' => '🔥', 'description' => 'Streak 20 ngày làm việc liên tiếp'],
        ];

        foreach ($badges as $badge) {
            Badge::updateOrCreate(
                ['code' => $badge['code']],
                $badge
            );
        }
    }
}
