<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class TinTucSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('tin_tucs')->insert([
            [
                'tieude' => 'Laravel 11 chính thức ra mắt',
                'tomtat' => 'Phiên bản mới với nhiều cải tiến về hiệu năng và bảo mật.',
                'noidung' => "Laravel 11 mang đến nhiều tính năng hiện đại, hỗ trợ developer tốt hơn...\nPhiên bản này tối ưu cấu trúc thư mục gọn gàng hơn, tích hợp sẵn Pest làm công cụ testing mặc định, và cải tiến hệ thống Reverb cho WebSocket real-time.",
                'hinhanh' => '1.jpg',
                'ngaydang' => Carbon::now()->subDays(3),
                'category_id' => 2, // Lập trình
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'tieude' => 'PHP 8.3 được cộng đồng đón nhận tích cực',
                'tomtat' => 'Ngôn ngữ PHP tiếp tục phát triển mạnh mẽ với nhiều tính năng mới.',
                'noidung' => "Cộng đồng mã nguồn mở đánh giá cao tốc độ và khả năng tối ưu...\nPHP 8.3 bổ sung thêm Typed Class Constants, hàm json_validate() giúp kiểm tra JSON nhanh chóng, cùng các cải tiến lớn cho Randomizer và JIT compiler.",
                'hinhanh' => '2.jpg',
                'ngaydang' => Carbon::now()->subDays(2),
                'category_id' => 2, // Lập trình
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'tieude' => 'MySQL tung ra bản cập nhật 9.0',
                'tomtat' => 'Bản nâng cấp tăng cường khả năng xử lý dữ liệu lớn và tối ưu query.',
                'noidung' => "Phiên bản mới của MySQL tập trung vào performance tuning...\nMySQL 9.0 giới thiệu thêm kiểu dữ liệu VECTOR cho các bài toán AI/ML, tối ưu Optimizer cho các truy vấn phức tạp và cải thiện bảo mật mặc định.",
                'hinhanh' => '3.jpg',
                'ngaydang' => Carbon::now()->subDays(1),
                'category_id' => 4, // Cơ sở dữ liệu
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'tieude' => 'VS Code trở thành IDE phổ biến nhất năm 2025',
                'tomtat' => 'Báo cáo từ StackOverflow cho thấy VS Code vẫn dẫn đầu.',
                'noidung' => "Với hệ sinh thái mở rộng mạnh mẽ, VS Code chiếm lĩnh cộng đồng lập trình viên...\nCác extension phong phú cùng tích hợp sâu AI Copilot giúp trải nghiệm lập trình trở nên mượt mà và năng suất hơn bao giờ hết.",
                'hinhanh' => '4.jpg',
                'ngaydang' => Carbon::now(),
                'category_id' => 1, // Công nghệ
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'tieude' => 'GitHub ra mắt tính năng AI Commit Summarizer',
                'tomtat' => 'Công cụ giúp tự động sinh mô tả commit bằng AI.',
                'noidung' => "GitHub tiếp tục mở rộng tính năng Copilot nhằm tăng hiệu suất làm việc...\nGiờ đây các lập trình viên có thể tạo commit message chính xác và chi tiết chỉ với một cú click chuột dựa trên phân tích diff thực tế.",
                'hinhanh' => '5.jpg',
                'ngaydang' => Carbon::now(),
                'category_id' => 3, // Trí tuệ nhân tạo
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'tieude' => 'Xu hướng ứng dụng Generative AI trong lập trình năm 2026',
                'tomtat' => 'Trí tuệ nhân tạo đang thay đổi cách các kỹ sư xây dựng phần mềm.',
                'noidung' => "Tự động sinh mã nguồn, viết unit test tự động và hỗ trợ refactor code là những lợi ích rõ rệt nhất mà GenAI mang lại cho ngành phần mềm hiện nay.",
                'hinhanh' => null,
                'ngaydang' => Carbon::now()->subHours(5),
                'category_id' => 3, // Trí tuệ nhân tạo
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
