# Knowledge tuần 1 · Kết quả tích hợp ngày 27/12/2026

**Kết luận kỹ thuật** · Đã chạy các tình huống K01–K16 với cấu hình demo. K01–K15 đạt trong phạm vi tuần 1. K16 đạt hành vi kiểm tra trên máy, chờ nhóm xác nhận nguồn đơn vị và chính sách Super Admin. Kết quả chưa thay thế xác nhận nghiệp vụ, thử chéo hay chữ ký của nhóm.

[Bắt đầu demo](../../../../TUAN-1.md) · [Phân công](README.md) · [Ca thử gốc](03-Ghep-va-test.md) · [Khai báo thay đổi](../../CUSTOMIZATION.md)

## Bản đã kiểm tra

- Nền `WebProject-copy` tại `9d1c9b3`. D lấy từ các file đang làm trong nhánh `codex/knw-t1-d-chu-de` trên nền `4ad1f4f`. Bản ghép riêng `integration/knowledge-tuan-1`. Không có commit tích hợp hoặc PR chính thức được tạo.
- Docker cô lập, PHP 8.3.38, Laravel 13.46.0. Cài mới toàn bộ và thử nâng cấp từ dữ liệu thực hành giả lập. Cơ sở dữ liệu riêng cho từng lần chạy. Trình duyệt Edge 159, bản demo MySQL, độ rộng 1280, 375 và 320 px.
- Người thực hiện demo của nhóm, ngày báo cáo trên lớp, người thử chéo và liên kết PR chưa được cung cấp. Không suy đoán tác giả các file từ một commit tổng hợp.

| Hệ quản trị | Kết quả | Bằng chứng |
|---|---|---|
| MySQL 8.0.46 | Cài mới, nâng cấp, kiểm tra quyền, giao dịch, HTTP và 580 phép kiểm tra vùng thực hành đều qua | [Nhật ký MySQL](bang-chung/mysql.txt) |
| PostgreSQL 15.20 | Cùng phạm vi, đều qua | [Nhật ký PostgreSQL](bang-chung/pgsql.txt) |
| SQL Server 2022 Developer 16.00.4335 | Cùng phạm vi sau sửa tương thích, đều qua | [Nhật ký SQL Server](bang-chung/sqlsrv.txt) |
| SQLite 3.40.1 | Thử riêng dịch vụ chủ đề trong RAM, bỏ qua hai tiến trình | [Nhật ký SQLite](bang-chung/sqlite.txt) |

Bộ test D dùng lớp thay thế cho phạm vi, chính sách và nhật ký để mô phỏng các nhánh khó. Các test tích hợp dùng lớp thật của bản ghép với tài khoản local. HTTP sử dụng phiên đăng nhập, CSRF bật, dữ liệu thử và máy chủ web cùng DB. 580 phép kiểm tra thuộc `tests/Training/verify.php` của toàn ERP, tách riêng với 16 ca Knowledge.

## Phạm vi từng phần

| Mã | Bàn giao trong thư mục này |
|---|---|
| A | Provider, route, kiểm tra route, nhật ký, tài liệu, cấu hình demo tách biệt |
| B | Lưu bài, v1 và sự kiện cùng giao dịch. Kiểm tra cả chuỗi cha lúc ghi và khi gửi lại |
| C | Danh sách, thanh bên, form và trang đọc. Hiển thị lỗi khóa ẩn và trường thừa, giữ định dạng, thêm kiểm tra Blade |
| D | Model, migration chủ đề ngày 28 với nội dung phần D, controller, request, service, test độc lập, test tích hợp và [phiếu AI-01](AI-01.md) |
| E | Phân quyền theo tài khoản demo và phạm vi, loại riêng quyền theo chủ đề, kiểm tra chéo, [phiếu AI-02](AI-02.md) |

## Ma trận kiểm thử

| Ca | Kết quả | Điều đã quan sát |
|---|---|---|
| K01 | Đạt | Một route index nghiệp vụ, tổng 5 route nghiệp vụ và 8 route mẫu. Trang chính và /examples đều trả 200. |
| K02 | Đạt | Khách chuyển đến login, tài khoản thiếu quyền vào module nhận 403. |
| K03 | Đạt | Tạo chủ đề gốc và con, tải lại vẫn chọn đúng trong form viết bài. Cây rỗng thì nút lưu bị khóa. |
| K04 | Đạt | Từ chối cha thiếu, ngừng, khác đơn vị hoặc có chu trình. Không trả nhánh mất cha. Yêu cầu cũ không còn báo thành công sau khi cha ngừng. |
| K05 | Đạt | Một bài draft, đúng tác giả và chủ đề, một v1 và một nhật ký. Đọc lại được sau khi tải trang. |
| K06 | Đạt | Từ chối trường thừa và dữ liệu sai. Form báo lỗi, giữ dữ liệu hợp lệ cùng khóa cũ. Chỉ cấp lại khóa nếu bản thân khóa không hợp lệ. |
| K07 | Đạt | Mỗi POST được thử tuần tự và hai phiên đồng thời. Mỗi khóa chỉ tạo một đối tượng và một sự kiện, bài có đúng một v1. |
| K08 | Đạt | Thay tên hoặc tiêu đề với khóa đã dùng trả 409. Nội dung gốc không đổi. |
| K09 | Đạt | Gây lỗi riêng tại bước thêm v1 và ghi nhật ký. Số lượng bài, v1 và sự kiện đều trở về giá trị trước giao dịch. |
| K10 | Đạt | Người đọc và tác giả khác không thấy tiêu đề hoặc link nháp, URL trực tiếp trả 404. |
| K11 | Đạt | Thu hồi quyền tạo trả 403. Cha ngừng giữa lúc mở và gửi form, khác đơn vị hoặc nhánh mất quyền đều bị chặn. Đã thử quyền viết riêng ở cả cha và con. |
| K12 | Đạt | Thẻ HTML hiện như chữ. Giữ dấu, xuống dòng, khoảng trắng và thụt lề. |
| K13 | Đạt | Tắt Knowledge chặn trang chính, trang mẫu và hai POST bằng 404. Không thêm bản ghi, bật lại đọc được. |
| K14 | Đạt | Bốn bảng Knowledge được tạo đúng thứ tự. Cài nâng cấp giữ nguyên nội dung mẫu training_records, số lượng 1 → 1 trên cả ba DB máy chủ. |
| K15 | Đạt | POST không có CSRF trả 419. Gửi bằng form thật tạo được chủ đề. |
| K16 | Đạt kỹ thuật, chờ G0 | Tài khoản có quyền nhưng thiếu đơn vị nhận 403. Super Admin thử riêng không có quyền trực tiếp không thấy nháp người khác và không tạo được chủ đề. Chưa có xác nhận chính thức về ngoại lệ. |

## Ảnh và kịch bản

[Danh sách của tác giả](bang-chung/danh-sach.png) · [Trang đọc trên màn hình hẹp](bang-chung/bai-viet.png) · [Trang của người chỉ đọc](bang-chung/nguoi-doc.png)

Trên Edge, đã tạo “Hành chính” và “Thẻ nhân viên”, nhập bài cấp lại thẻ, dùng Tab và Enter để lưu, tải lại trang và đọc nháp v1. Đăng xuất rồi dùng tài khoản người đọc, kiểm tra danh sách trống và URL trả 404. Không phát hiện cuộn ngang ở ba độ rộng đã thử trên trang danh sách.

## Cách chạy lại

Dùng môi trường PHP CLI của ERP với các extension DB, curl và pcntl. Chuẩn bị các DB local dùng một lần có tên bắt đầu bằng `knw_test_`. Không chạy bộ tạo fixture trên DB thật. Từ thư mục gốc, chạy từng script bằng tiến trình riêng.

1. DB trống thứ nhất dành cho `php Modules/Knowledge/Tests/topics.php --mysql`, thay cờ bằng `--pgsql` hoặc `--sqlsrv` cho driver tương ứng. Không có cờ sẽ chạy SQLite trong RAM. DB trống thứ hai dành cho `php Modules/Knowledge/Tests/upgrade.php`.
2. DB trống thứ ba dùng `APP_ENV=local`, `APP_DEBUG=false`, `APP_URL=http://127.0.0.1:8123`, khóa ứng dụng mới, cache array và phiên file. Chạy `php artisan migrate --seed`. Trong `Modules/Knowledge/Tests` chạy bằng PHP các file `routes.php`, `views.php`, `access.php`, `topics_integration.php`, `drafts.php`, `demo_accounts.php`, `transactions.php`.
3. Ở thư mục gốc chạy `PHP_CLI_SERVER_WORKERS=3 php -S 127.0.0.1:8123 -t public` trong container Linux. Tại tiến trình khác có cùng cấu hình và DB, chạy `php Modules/Knowledge/Tests/week1_http.php`. Script ghi dữ liệu thử và tạm tắt module trong DB riêng. Kết thúc phải thấy dòng PASS HTTP kèm driver.
4. Chạy `php tests/Training/verify.php`. Đối chiếu dòng kết quả cuối với nhật ký kèm theo. Các test không yêu cầu dịch vụ model.

## Phần cần xác nhận trước khi nộp chính thức

- Leader xác nhận G0 về đơn vị, quyền xem, quyền theo chủ đề và ngoại lệ quản trị. Cấu hình hiện tại chỉ dành cho demo local/testing.
- Nhóm bổ sung đúng tên, PR hoặc commit từng người, kiểm tra chéo và mốc demo nếu cần nộp theo biểu mẫu. Rà soát thay đổi ngoài Knowledge trong khai báo kỹ thuật.
- Phiếu AI-01 và AI-02 ghi nhận 0 mẫu đã có bằng chứng được phép dùng. Tuần 1 chỉ khảo sát. Chưa đủ điều kiện huấn luyện và chưa đánh giá model.
