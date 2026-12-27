# Knowledge · KNW-MF-01

Bản chạy riêng từ WebProject-Tuan1, ngày 27/12/2026. Đã triển khai và kiểm thử luồng **soạn bài tri thức có cấu trúc** trên môi trường local. Hai tệp gốc [REQUIREMENTS chung](REQUIREMENTS.md) và [REQUIREMENTS Knowledge](Modules/Knowledge/REQUIREMENTS.md) được giữ nguyên. Các tài liệu trong thư mục Tuan-01 ghi lại phạm vi cũ.

## Mở ứng dụng

1. Giải nén trọn thư mục nếu nhận ZIP. Mở Docker Desktop ở chế độ Linux containers. Dùng Compose hỗ trợ `dockerfile_inline` và `--wait`. Lần dựng đầu trên máy khác có thể cần mạng để tải image và dependency. Bản demo dùng `erp-app:latest` có cùng composer.lock hoặc dựng bằng Dockerfile của dự án nếu thiếu image.
2. Chạy **Chay-MF01.cmd**. Vào [Knowledge](http://127.0.0.1:8182/modules/knowledge). Nếu đi qua trang chủ ERP thì mở lại liên kết này sau khi đăng nhập.
3. Dùng hai hồ sơ trình duyệt hoặc cửa sổ riêng tư để thử hai vai trò. Mật khẩu mẫu chung chỉ dùng cho máy local là `Demo-local-12345`.

| Tài khoản | Có thể thử |
|---|---|
| `tacgia@erp.test` | Tạo chủ đề, viết, gắn nguồn, xem trước, sửa và xem lịch sử nháp của mình |
| `nguoidoc@erp.test` | Tìm kiếm, thử URL nháp, URL phiên bản và URL tải tệp để kiểm tra từ chối |

Máy thực hiện kiểm thử có sẵn một bài mẫu gồm v1 và v2, một bài con thiếu nguồn và một tệp Markdown minh họa. Nội dung ví dụ không phải quy định của doanh nghiệp. ZIP chỉ chứa mã, hướng dẫn và bằng chứng, không đưa volume dữ liệu, phiên đăng nhập hay tệp riêng từ DB vào bản gửi. Khi chạy lần đầu trên máy mới, tạo chủ đề trước.

Bản này chạy trên loopback cổng 8182 với project Compose `knowledge-mf01`, cookie và volume MySQL riêng. Để dừng mà giữ dữ liệu, chạy `docker compose -f compose.mf01.yaml stop`. Chạy lại bằng file CMD. Bản tuần 1 ở cổng 8181 độc lập.

## Kịch bản trình bày

1. Tạo chủ đề “Hướng dẫn nội bộ”. Bấm **Soạn bài** và chọn chủ đề. Chọn **Bài gốc** hoặc một bài cha cùng chủ đề.
2. Nhập tiêu đề và nội dung. Thanh công cụ hỗ trợ đề mục, danh sách, các bước đánh số, bảng, ví dụ và liên kết. Chọn một đoạn trước khi nhấn nút để định dạng đoạn đó.
3. Nhấn **Xem trước và kiểm tra**. Chưa có nguồn sẽ thấy **Cần bổ sung nguồn**. Lưu nháp, mở lại và nhấn **Sửa bản mới nhất**.
4. Chọn một tệp .txt hoặc .md UTF-8, PDF, JPEG hay PNG tối đa 1 MiB. Nhấn **Tải lên và gắn**. Mỗi lần tải lưu một phiên bản riêng trong Documents, kể cả khi chưa lưu bài. Các ô đánh dấu quyết định phiên bản gắn vào bài. Có thể tải v2 bằng cách chọn tài liệu thay cho “Tài liệu mới”. Tệp cũ vẫn mở đúng v1.
5. Điền liên kết mỗi dòng một địa chỉ hoặc dùng Markdown trong nội dung. Ví dụ đường dẫn bài nội bộ là `/modules/knowledge/articles/1` nếu có quyền với bài số 1. Có thể dán đường dẫn tải phiên bản tệp từ trang chi tiết. Với liên kết web, hệ thống kiểm tra định dạng và giao thức, sau đó người dùng mở liên kết trong bản xem trước để kiểm tra đích. Máy chủ không gọi URL do người dùng nhập và không chứng nhận trang ngoài còn hoạt động.
6. Nhập lý do thay đổi và lưu. Kiểm tra v1, v2, người phụ trách, giờ Việt Nam và liên kết tải. Mở hai cửa sổ sửa cùng một phiên bản để thử xung đột. Phiên lưu sau phải mở lại phiên bản mới nhất.
7. Dùng người đọc tìm theo từ khóa, dán URL bài hoặc lịch sử và thử URL tệp. Kết quả không chứa nháp. Truy cập bài trả 404, tải tệp trái quyền trả 403 hoặc 404.
8. Chỉ thử **Thu hồi** với tệp mẫu có thể bỏ. Chọn đúng tài liệu tại ô lưu tệp, mở mục thu hồi và ghi lý do. Thao tác làm mất quyền truy cập mọi phiên bản của tài liệu đó, kể cả qua URL cũ. Với bài viết tay, bài vẫn còn và báo thiếu nguồn. Bài từ đề nghị AI mất quyền nguồn sẽ bị ẩn.

## Đối chiếu phạm vi

| Yêu cầu | Cách kiểm chứng | Bằng chứng |
|---|---|---|
| KNW-FR-01, MF-01 bước 1 | Quyền đóng góp theo người và đơn vị. Cây chủ đề phần D, cây bài cha cùng chủ đề, chặn vòng lặp | K01–K04, K11, M11–M12, M15 |
| Bước 2, RQ-CORE-01 | CommonMark với bảng, HTML được escape, chặn ảnh nhúng, URL nguy hiểm và trường giả mạo | K06, K12, M01–M03 |
| Bước 3, mục 7 và ranh giới dữ liệu chung | Documents giữ byte riêng, mã tài liệu, phiên bản, SHA-256, người thao tác và khóa yêu cầu. Knowledge chỉ lưu tham chiếu theo từng phiên bản bài | M05–M08, M15, M18, M20–M22 |
| Bước 4 | Dùng chung bộ kiểm tra khi xem trước và khi ghi. Kiểm tra quyền bài và tệp nội bộ, chỉ dẫn kiểm tra thủ công đích ngoài. Xem trước không tạo phiên bản | M01–M03, M08, M15 |
| Bước 5, hai ngoại lệ | Máy chủ gán tác giả đăng nhập làm người phụ trách. Lưu nháp v1, bổ sung v2 có lý do, nhật ký và lịch sử. Cờ thiếu nguồn được lưu, tình trạng truy cập được kiểm tra lại | K05, M04, M09–M10, M18–M22 |
| KNW-AC-01 | Lọc trước khi trả danh sách, tìm tiêu đề hoặc nội dung, mở chi tiết, xem lịch sử và sửa. Thử người đọc và tác giả khác có quyền Documents | K10–K11, K16, M07, M13–M15 |
| RQ-CORE-01 với đề nghị AI | Hàm nội bộ `ArticleService::acceptSuggestion` đòi xác nhận, mã đề nghị, phiên bản hiện hành, vị trí ký tự Unicode [start, end) và SHA-256 đoạn nguồn. Giữ nháp và trích dẫn khi sửa, chặn truy cập sau thu hồi | M16–M19, M22 |
| Mục 8 và yêu cầu chung | CSRF, chống gửi lặp, kiểm tra phiên bản, hai phiên cạnh tranh, rollback, tắt module và thử nâng cấp bản cũ | K07–K09, K13–K15, M09, M20, M23–M24 |

## Kết quả kiểm thử ngày 27/12/2026

PHP 8.3.38, Laravel 13.46.0. Các bộ thử dùng DB trống riêng, tạo dữ liệu tuần 1 trước khi nâng cấp. Đã chạy lại các bài kiểm tra K01–K16, M01–M24 và 580 kiểm tra mẫu ERP trên từng hệ quản trị.

| Cơ sở dữ liệu | Nâng cấp, HTTP, quyền, phiên bản, lỗi giữa giao dịch | Phần D, hai tiến trình |
|---|---|---|
| MySQL 8.0.46 | [Đạt](Modules/Knowledge/Docs/MF01/mysql.txt) | [Đạt](Modules/Knowledge/Docs/MF01/phan-D-mysql.txt) |
| PostgreSQL 15.20 | [Đạt](Modules/Knowledge/Docs/MF01/pgsql.txt) | [Đạt](Modules/Knowledge/Docs/MF01/phan-D-pgsql.txt) |
| SQL Server 2022 Developer 16.00.4335 | [Đạt](Modules/Knowledge/Docs/MF01/sqlsrv.txt) | [Đạt](Modules/Knowledge/Docs/MF01/phan-D-sqlsrv.txt) |

Dòng SKIP K07 trong phần chạy SQLite bộ cũ ghi nhận SQLite trong RAM không chạy hai tiến trình. Có log kiểm tra hai tiến trình thật cho K07/K08 trên từng máy chủ ở cột cuối. K07 HTTP chạy cả tạo chủ đề và tạo nháp đồng thời. M23 kiểm tra hai phiên cùng sửa v1, M24 kiểm tra lỗi khi ghi audit và gửi lại.

**M25 tham khảo** dùng MySQL, 7 bài, 100 phiên độc lập trên 2 tài khoản, 1 lượt GET tìm kiếm mỗi phiên gửi cùng lúc, máy chủ PHP CLI với PHP_CLI_SERVER_WORKERS=3. Cả 100 phản hồi đúng quyền và dưới 5 giây, p90 là 0,523 giây. Chưa đo 100 người dùng khác nhau trên tập dữ liệu và cấu hình được duyệt. Không dùng kết quả này để cam kết SLA.

**Kiểm tra Edge** tại 1366 px và mô phỏng khung nhìn 390 px. Đã thử các nút định dạng, tải tệp hai phiên bản, thu hồi, tải lại đúng byte, xem trước và sửa bài, kiểm tra liên kết sai, tìm kiếm và truy cập URL bằng người đọc. Ảnh gồm [soạn](Modules/Knowledge/Docs/MF01/01-soan.png), [xem trước](Modules/Knowledge/Docs/MF01/02-xem-truoc.png), [chi tiết](Modules/Knowledge/Docs/MF01/03-chi-tiet.png), [cây bài](Modules/Knowledge/Docs/MF01/04-cay-bai.png), [màn hình nhỏ](Modules/Knowledge/Docs/MF01/05-dien-thoai.png), [sửa bài](Modules/Knowledge/Docs/MF01/06-bien-tap-nho.png) và [người đọc](Modules/Knowledge/Docs/MF01/07-nguoi-doc.png).

## Chạy lại và quản lý dữ liệu

- Trên Windows, mở Docker Desktop rồi chạy **Kiem-tra-MF01.cmd**. Script dùng Compose riêng với MySQL tạm trong RAM, không mở cổng, không kết nối DB demo và tự dọn môi trường thử. Đợi dòng PASS MF-01 MySQL. Có thể dùng cờ `--no-pause`.
- Với hệ quản trị khác, đặt kết nối của container PHP vào DB thử **trống dùng một lần** tên `knw_test_...`. Đặt APP_ENV=local, APP_URL=http://127.0.0.1:8250 với cổng rảnh trong container, APP_KEY sinh riêng, DB_CONNECTION=pgsql hoặc sqlsrv, DB_HOST, DB_USERNAME, DB_PASSWORD, DB_DATABASE, CACHE_STORE=array, SESSION_DRIVER=file, KNW_REQUIRE_SOURCES=true. Tại gốc dự án chạy `sh Modules/Knowledge/Tests/run_mf01.sh`. Thêm `--load` để đo M25. Bộ kiểm thử tạo tài khoản thử, tạo bảng và tạm đổi trạng thái module nên không dùng DB thật.
- Ca phần D độc lập cần thêm một DB trống riêng. Chạy `php Modules/Knowledge/Tests/topics.php --mysql`, thay cờ theo hệ quản trị. Lớp thử riêng của phần D chỉ được nạp trong tiến trình này.
- Khi nâng cấp dữ liệu cũ, sao lưu DB trước và thử trên bản sao. Chạy `php artisan migrate --force` để thêm bảng nguồn, trường cha, dữ liệu phiên bản và mã cập nhật. Cấp quyền qua seeder của từng module rồi gán quyền theo phê duyệt. Tài khoản cũ không được tự cấp quyền mới. Nếu phải phục hồi, dừng ghi và khôi phục cả DB lẫn mã từ cùng thời điểm sao lưu. Gỡ migration mới sau khi nhập dữ liệu sẽ mất tham chiếu và tệp nguồn.

## Giới hạn nghiệm thu

- Đây là phạm vi MF-01. Chưa thực hiện các luồng MF-02 đến MF-07. Phần AI ở đây chỉ kiểm thử hợp đồng tiếp nhận dữ liệu đề nghị có nguồn. Chưa có model huấn luyện, suy luận hay kết quả nghiệm thu AI. Không gửi nội dung ra dịch vụ AI bên ngoài.
- Chờ G0 xác nhận quy tắc nguồn bắt buộc, người phụ trách, quyền liên kết và nguồn dữ liệu đơn vị. Demo bật `KNW_REQUIRE_SOURCES=true`, dùng phạm vi email local/testing của bản tuần 1, tác giả chịu trách nhiệm, chỉ chủ sở hữu có quyền Documents và `documents.sources.manage` được dùng kho tệp riêng. Không cấp quyền tự động qua liên kết. Các tệp nhỏ được lưu dạng base64 trong DB Documents. Chưa triển khai toàn bộ nghiệp vụ Documents.
- Demo nội bộ dùng HTTP trên loopback. Trước triển khai cần ánh xạ đơn vị thực tế, rà soát quyền và chính sách tệp, thay thông tin demo, cấu hình HTTPS/TLS và để Leader duyệt thay đổi. Xem [khai báo Knowledge](Modules/Knowledge/CUSTOMIZATION.md) và [khai báo Documents](Modules/Documents/CUSTOMIZATION.md).
