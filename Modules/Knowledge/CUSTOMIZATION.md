# KNW-MF-01 · Bản riêng từ WebProject-Tuan1

Đề xuất local cho KNW-FR-01 / KNW-MF-01 / KNW-AC-01 / KNW-RQ-CORE-01. Căn cứ mục 6–8 và 11–13 của [Knowledge](REQUIREMENTS.md), [yêu cầu chung](../../REQUIREMENTS.md) và [Odoo 18 Knowledge](https://www.odoo.com/documentation/18.0/applications/productivity/knowledge.html). Giữ phần D và kiểm soát quyền cũ. Bổ sung cây bài, Markdown an toàn, xem trước, tìm nháp, phiên bản, trích dẫn và liên kết đến nguồn riêng do Documents sở hữu. Kiểm tra quyền trước đọc và ngay khi lưu. Không gọi model ngoài. Kiểm thử và chỉ dẫn nâng cấp trong [hồ sơ MF01](../../KNW-MF-01.md).

Chờ G0 xác nhận phạm vi đơn vị, trách nhiệm tác giả, quy tắc bắt buộc nguồn và quyền liên kết. Bản demo dùng dữ liệu giả lập cấu hình riêng. Leader cần review migration bổ sung, tích hợp Documents, Compose và duyệt PR trước khi đưa lên môi trường chung. Chưa có phê duyệt hay phát hành. Các ghi chú tuần 1 bên dưới mô tả bản nền.

# Khai báo thay đổi Knowledge cho tuần 1

**Mã KNW-W01. Bản đề xuất chờ nhóm xác nhận.** Bản ghép dựa trên `9d1c9b3`, dùng phần D đang phát triển từ `4ad1f4f`. Bảng người phụ trách và nhánh làm việc nằm ở [phân công tuần](Docs/Tuan-01/README.md). Ngày xác nhận: ____ . Người duyệt nghiệp vụ: ____ . Leader tích hợp: ____ . PR tài liệu: ____ .

## Phần thực hiện và căn cứ

| Mã truy vết | Hành vi cần chứng minh tuần này | Bằng chứng dự kiến |
|---|---|---|
| KNW-FR-01 / KNW-MF-01 / KNW-RQ-CORE-01 | Chọn chủ đề, lưu bản nháp có tác giả và v1, không tạo cây vòng. | K03–K09, K12 và K14 |
| KNW-AC-01 | Chỉ người còn quyền mới thấy nháp qua danh sách và URL. | K02, K10, K11, K13 và K16. Còn phải thử tìm kiếm khi có chức năng đó. |
| KNW-FR-06 / KNW-MF-06 / KNW-AC-06 | Khảo sát nguồn và nhãn cho tìm kiếm theo câu hỏi. | [Phiếu D](Docs/Tuan-01/AI-01.md), chưa nghiệm thu AI. |
| KNW-FR-07 / KNW-MF-07 / KNW-AC-07 | Khảo sát cặp ticket và bài được phép sử dụng. | [Phiếu E](Docs/Tuan-01/AI-02.md), chưa nghiệm thu AI. |

Theo mục 11 của `Modules/Knowledge/REQUIREMENTS.md` và `REFERENCE_SOURCES.md`, [Odoo 18 Knowledge](https://www.odoo.com/documentation/18.0/applications/productivity/knowledge.html) là căn cứ cho biên soạn, chia sẻ và lịch sử. Bản ghi nguồn trong `docs/requirements/source_manifest.json` có đường dẫn `productivity/knowledge`. Quy trình duyệt, quyền chi tiết và cách lưu v1 là thiết kế ERP.Core cần xác nhận.

**Chưa làm trong tuần 1:** trình soạn thảo đầy đủ, xem trước Markdown đã lọc, kiểm tra liên kết, nguồn Documents, duyệt và công bố, tìm kiếm, đối chiếu và phục hồi lịch sử, liên kết, lưu trữ, hai model. Giữ nguyên đích cuối gồm năm luồng nghiệp vụ và hai luồng AI. Chưa ghi nhận đạt trọn KNW-AC-01.

## G0 cần ghi lại trước khi hiện thực quy tắc liên quan

| Câu hỏi | Ai xin xác nhận | Quyết định, người duyệt và ngày |
|---|---|---|
| Chọn phạm vi doanh nghiệp/đơn vị từ nguồn nào? Có cho phép demo bằng hai tài khoản thử cùng đơn vị không? | E và nhóm lõi | Chưa chốt |
| Ai tạo chủ đề gốc, ai tạo con, ai soạn, ai được xem nháp? Có ngoại lệ Super Admin không? | D, E | Chưa chốt |
| Khi nào phải có nguồn? Ai duyệt, ai được tự duyệt, thời điểm công bố, chu kỳ rà soát và quy tắc lưu trữ? | A, B | Chưa chốt |
| Nhóm dùng nhánh nào, ai có quyền tích hợp, ai làm đầu mối Documents, AI, Helpdesk, Discuss? | A | Chưa chốt |
| Dữ liệu hợp lệ cho từng AI, người gán nhãn, ngưỡng, máy chạy, protocol và phương án khi thiếu dữ liệu? | D, E | Chưa chốt |

Chỉ triển khai policy đã được xác nhận. Trong lúc chờ, nhóm có thể chuẩn bị giao diện bằng dữ liệu giả, sơ đồ, test và tài liệu. Khi không xác định được phạm vi, máy chủ từ chối truy cập. Không coi chức năng đã hoàn tất bằng dữ liệu giả.

## Khai báo kỹ thuật

- **Kiến trúc.** Code trong `Modules/Knowledge`. A giữ provider, route và nhật ký. B giữ bài viết và v1. C giữ Blade. D giữ chủ đề. E giữ quyền. Đọc [kiến trúc, lược đồ và ràng buộc](Docs/Tuan-01/01-Thiet-ke.md).
- **HTTP.** Đề xuất năm route web đọc và tạo chủ đề, bài nháp. Điều chỉnh redirect trang chủ cũ khi đủ thành phần, giữ `ExampleRoutes::register`. Tên route, method, dữ liệu, lỗi và quyền được ghi ở [hợp đồng](Docs/Tuan-01/02-Hop-dong.md).
- **Quyền.** `web`, `module.active:Knowledge`, `auth`, `can:access Knowledge` và kiểm tra ở máy chủ theo người, đơn vị, chủ đề, hồ sơ. Seeder riêng chỉ tạo permission đã duyệt. Không cấp rộng hay sửa quyền tài khoản lớp học.
- **Dữ liệu.** Thêm ba bảng nghiệp vụ và một bảng nhật ký dùng trong Knowledge. Tài khoản thuộc Core. Không chuyển hay đổi tên `training_*`, `ai_*`. Migration chỉ thêm mới theo thứ tự đã ghi. Dùng Schema Builder, kiểm tra trên cài đặt mới lẫn nâng cấp. Đã chạy thử trên ba hệ quản trị ở DB cô lập. Xem chi tiết thay đổi SQL Server bên dưới.
- **Giao dịch.** Tạo chủ đề hoặc tạo bài kèm v1 và nhật ký trong một giao dịch tương ứng. Khóa yêu cầu và unique index bảo vệ khi gửi lại. Không gọi model hoặc dịch vụ ngoài trong yêu cầu web.
- **Hạ tầng.** Bản riêng có cấu hình Compose tùy chọn để chạy demo web bằng image ERP và MySQL sẵn có. Không bổ sung thư viện PHP. Worker `examples` chỉ phục vụ mẫu. Công việc AI về sau phải có hàng đợi do nhóm vận hành, timeout, retry giới hạn, kiểm tra quyền và phiên bản lại, trạng thái lỗi, chống trùng và vô hiệu kết quả cũ.
- **Phụ thuộc.** Documents giữ file và quyền file. AI nhận nội dung đã công bố còn quyền. Helpdesk giữ ticket đã xác nhận. Discuss nhận tham chiếu không tự cấp quyền. Mỗi tích hợp tương lai cần ID hồ sơ, phiên bản, mã sự kiện, xác nhận và đối soát. Chưa kết nối thật thì đánh dấu chờ.
- **Hai AI.** Xem hai phiếu D/E. Chuẩn bị nguồn có quyền, tập tách, code huấn luyện và đánh giá, checkpoint có checksum, hai đối chứng, ít nhất hai thí nghiệm bỏ thành phần mỗi task. Chạy nội bộ, không dùng API AI bên thứ ba. Đối chiếu `AI_REQUIREMENTS_STANDARD.md` mục 3–8 trước khi train.
- **Kiểm thử và phát hành.** [Bộ ca kiểm tra, thứ tự ghép và khôi phục](Docs/Tuan-01/03-Ghep-va-test.md). [Báo cáo và bằng chứng](Docs/Tuan-01/04-Bao-cao.md). Kết quả kỹ thuật và phần chờ xác nhận nằm trong báo cáo. Mỗi thay đổi phải kèm cách thử và phần còn mở. Chỉ Leader tích hợp ở repo gốc.

## Phạm vi bổ sung của bản ghép thử

- Cấu hình demo dùng ánh xạ trong `Config/scopes.php` và các chủ đề bị loại riêng cho thao tác tạo con hoặc viết bài trong `Config/topic_exclusions.php`. Chỉ hoạt động ở local/testing. Thiếu đơn vị thì từ chối. Super Admin không tự động được đọc nháp của người khác. Đây là hành vi thử chờ G0 xác nhận.
- Tất cả lớp cha phải hợp lệ ở lúc xem danh sách, đọc và ghi kể cả yêu cầu lặp. Chủ đề bị ngừng hoặc bị loại khỏi quyền viết sẽ làm ẩn cả nhánh và nháp liên quan trong bản thử. Không xóa hồ sơ.
- Cài sạch dùng một migration chủ đề ngày 28/12 theo thứ tự A, D, B. Không áp dụng nguyên bản này lên DB đã tạo bảng với tên migration ngày 26.
- Hai thay đổi ngoài Knowledge cần Leader xem xét trước khi ghép về nguồn chung. Migration tạo bảng AI dùng `NO ACTION` để chặn xóa bản ghi đang được tham chiếu, tránh lỗi cú pháp SQL Server với `RESTRICT`. Ở migration tạo ví dụ đào tạo, riêng SQL Server dùng `NO ACTION` cho tham chiếu trực tiếp từ `training_runs.requested_by` và `training_audits.actor_id` đến users để tránh hai đường cascade. Xóa user còn tham chiếu có thể bị chặn. Các DB khác vẫn giữ cascade của hai trường đó. Không tác động DB nhóm.
- Tất cả thử nghiệm dùng dữ liệu giả. Không áp dụng ánh xạ email demo cho môi trường triển khai thực. Dùng hướng dẫn ở [trang chạy thử](../../TUAN-1.md).

- Hai lớp `app/Training/Drafts.php` và `app/Training/CheckDraft.php` dùng chung cách tạo UUID. SQL Server trả uniqueidentifier dạng chữ hoa, nên chuẩn hóa ngay khi tạo ID và mã nhận tác vụ trên driver này. Đã chạy lại bộ Training gốc, không thay đổi các điều kiện kiểm tra.
