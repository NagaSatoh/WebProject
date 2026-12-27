# Knowledge · KNW-MF-01

Phạm vi KNW-FR-01, KNW-AC-01 và KNW-RQ-CORE-01 của [yêu cầu Knowledge](REQUIREMENTS.md). Căn cứ nghiệp vụ ở mục 11, [Odoo Knowledge](https://www.odoo.com/documentation/18.0/applications/productivity/knowledge.html) và [quy định chung](../../REQUIREMENTS.md). Giữ [phân công tuần 1](Docs/Tuan-01/README.md) và hai phiếu khảo sát AI. Phần tiếp nhận đề nghị có trích dẫn chưa bao gồm huấn luyện mô hình.

## Phạm vi và quyền

Soạn Markdown, cây chủ đề và bài, xem trước, kiểm tra liên kết, lưu nháp có phiên bản, tìm nháp của chính mình và quản lý tệp riêng. Kiểm tra phiên bản, người dùng, đơn vị, quyền và trạng thái tại máy chủ. Tệp tối đa 1 MiB, lưu tại storage/app/private/knowledge/attachments. Tác giả có quyền knowledge.articles.create, tạo chủ đề cần knowledge.topics.create. Không tự cấp quyền cho tài khoản sinh viên.

Cấu hình phạm vi email chỉ áp dụng local/testing. Chờ xác nhận G0 về đơn vị, quyền liên kết, quy tắc bắt buộc nguồn và phương án lưu tệp riêng trong Knowledge thay cho kho dùng chung. Không thay đổi code các module khác khi sử dụng. Giữ các bản sửa tương thích SQL Server của PR #2 trong dự án nhóm.

## Chạy và nâng cấp

Dựng môi trường theo [README](../../README.md). Với DB cũ, dừng ghi, sao lưu DB, mã và vùng lưu tệp, kiểm tra dung lượng rồi thử trên bản sao trước. Trong container app chạy:

```sh
php artisan migrate --seed
php artisan db:seed --class='Modules\Knowledge\Database\Seeders\KnowledgeDemoSeeder'
```

Lệnh thứ hai chỉ dành cho demo local. Đặt mật khẩu khi được hỏi cho tacgia@erp.test và nguoidoc@erp.test. Tài khoản có sẵn giữ nguyên quyền và mật khẩu. Mở /modules/knowledge, tạo chủ đề rồi soạn bài. Kiểm tra tài khoản đọc không thấy nháp qua tìm kiếm hay URL.

Migration 103000 chỉ chuyển dữ liệu nếu có lịch sử migration kho riêng của PR #2. Tệp được kiểm tra SHA-256, giữ phiên bản, quyền sở hữu và trạng thái thu hồi. Liên kết trong bài và trích dẫn được chuyển sang mã mới. Kiểm tra các bài cũ sau khi chạy. URL tải trực tiếp từ Documents trước đây không còn hoạt động. Giữ bảng cũ để đối soát. Khi cần phục hồi, khôi phục mã, dữ liệu và tệp từ cùng bản sao lưu. Không rollback riêng lẻ kho cũ.

## Kiểm thử

Chỉ chạy trên DB trống, dùng một lần tên knw_test_*, APP_ENV=local, APP_URL=http://127.0.0.1:8620, KNW_REQUIRE_SOURCES=true, CACHE_STORE=array và SESSION_DRIVER=file. Đặt biến KNW_TEST_PASSWORD riêng có ít nhất 12 ký tự. Trong container dùng cùng môi trường cho hai terminal. Các ca HTTP tạo tài khoản và tạm tắt module trong DB thử.

```sh
php Modules/Knowledge/Tests/upgrade.php
php artisan migrate --seed
php Modules/Knowledge/Tests/demo_accounts.php
PHP_CLI_SERVER_WORKERS=3 php -S 127.0.0.1:8620 -t public
```

Trong terminal thứ hai chạy từ gốc dự án:

```sh
set -e
for t in routes views access drafts topics_integration topics transactions week1_http mf01 mf01_race attachments
do
    php "Modules/Knowledge/Tests/$t.php"
done
php tests/Training/verify.php
```

K01–K16 bao phủ phần tuần 1. M01–M24 kiểm tra soạn bài, quyền, liên kết, lịch sử, trích dẫn và xung đột. U01–U09 kiểm tra tải tệp, định dạng, quyền, checksum và hoàn tác khi lỗi.
