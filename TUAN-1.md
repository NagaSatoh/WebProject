> Tài liệu lịch sử của bản nền. Trong thư mục hiện tại dùng [KNW-MF-01.md](KNW-MF-01.md) và Chay-MF01.cmd.

# Knowledge · Hướng dẫn chạy bản tuần 1

Bản tích hợp từ WebProject-copy `9d1c9b3` và phần T1-D trong nhánh `codex/knw-t1-d-chu-de` trên máy. Phạm vi gồm cây chủ đề, lưu bản nháp v1, quyền xem và kiểm thử. [Báo cáo và bằng chứng](Modules/Knowledge/Docs/Tuan-01/04-Bao-cao.md) ghi rõ phần đã thử và phần chờ nhóm xác nhận.

## Chạy trên Windows

1. Giải nén toàn bộ thư mục. Cần Docker Desktop với Linux containers và Docker Compose hỗ trợ `dockerfile_inline` và `--wait`.
2. Nhấp đúp **Chay-Tuan1.cmd**. Script dùng image `erp-app:latest` có sẵn trên máy hoặc build bằng Dockerfile của dự án khi chưa có image. Lần dựng đầu trên máy khác có thể cần Internet. Đợi đến khi trình duyệt mở [trang Knowledge](http://127.0.0.1:8181/modules/knowledge).
3. Đăng nhập bằng một trong hai tài khoản dưới đây. Nếu đăng nhập từ trang chủ, mở lại liên kết Knowledge sau khi vào hệ thống.

| Tài khoản local | Mật khẩu mẫu | Thao tác |
|---|---|---|
| `tacgia@erp.test` | `Demo-local-12345` | Tạo chủ đề, soạn và xem bài nháp của mình |
| `nguoidoc@erp.test` | `Demo-local-12345` | Không được xem nháp hoặc tạo bài |

Chỉ dùng tài khoản và dữ liệu giả trên máy riêng. Không cần sao chép `.env` của nhóm. Cấu hình demo tạo khóa ứng dụng trong container, mở web tại 127.0.0.1 cổng 8181, dùng volume MySQL của dự án Compose `knowledge-tuan1` và không công khai cổng DB. Phiên sẽ hết hiệu lực khi tạo lại container app. Mật khẩu tài khoản mẫu đã tồn tại không bị đặt lại. Không chạy chung nhiều bản demo dùng cùng tên Compose.

Dừng demo và giữ dữ liệu bằng lệnh sau tại thư mục dự án.

```powershell
docker compose -f compose.week1.yaml down
```

Để xem nhật ký nếu không mở được web, chạy `docker compose -f compose.week1.yaml logs --tail=40 app`. Nếu image ERP có bộ thư viện khác, bước kiểm tra `composer.lock` sẽ dừng. Dựng lại image từ đúng nguồn bằng môi trường riêng. Không chép thư viện từ một phiên bản ERP khác.

## Demo trong ba phút

1. Tác giả tạo “Hành chính”, sau đó tạo “Thẻ nhân viên” và chọn “Hành chính” làm cha.
2. Chọn **Soạn bài**, chọn “Thẻ nhân viên”, nhập tiêu đề và nội dung, lưu rồi tải lại trang. Mở bài và sao chép URL. Kiểm tra nhãn **Nháp v1**.
3. Đăng xuất, đăng nhập bằng tài khoản người đọc. Kiểm tra danh sách trống và dán URL vừa sao chép. Kết quả mong đợi là 404.
4. Mở [trang mẫu cũ](http://127.0.0.1:8181/modules/knowledge/examples). Bản demo gọn chạy web và MySQL cho tuần 1. Worker của vùng thực hành, dịch vụ AI và mô hình huấn luyện nằm ngoài cấu hình demo này.

## Trước khi ghép về repo chung

- Dùng một migration chủ đề duy nhất. Bản này dành cho cài sạch. Không chạy trực tiếp trên DB đã có migration cùng bảng ngày 26.
- Đọc [khai báo thay đổi](Modules/Knowledge/CUSTOMIZATION.md) về hai migration tương thích SQL Server và cách chuẩn hóa UUID của vùng thực hành. Hai thư mục nguồn ban đầu không thay đổi.
- Phạm vi tài khoản và ngoại lệ quản trị vẫn cần G0 xác nhận. Các thông tin người thực hiện, PR, thử chéo, ngày demo và phê duyệt của nhóm chỉ điền bằng thông tin thực tế.
