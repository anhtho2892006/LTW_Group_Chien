# Khai báo custom Subscriptions — Ngày 1

- Mã thay đổi / người phụ trách: SUB-MF-01 / anhtho2892006
- FR, MF, AC liên quan: SUB-FR-01, SUB-MF-01, SUB-AC-01, SUB-RQ-CORE-01.
- Phần mềm tham khảo, phiên bản, URL, mục/trang và hành vi được dẫn chứng: Odoo 18 Subscriptions (nguồn đã được ghi trong CUSTOMIZATION.md cấp G0 và Modules/Subscriptions/REQUIREMENTS.md).
- Phạm vi triển khai đợt này: nền tảng dữ liệu định danh Plan gồm migration bảng sub_plans, PHP enum PlanStatus và Eloquent model Plan.
- Phần chưa triển khai: plan versions, giá/chu kỳ/tiền tệ/quyền lợi, approvals, API, policy công bố/ngừng bán và audit nghiệp vụ. Các phần này cần phối hợp Member 2/3 và các ngày tiếp theo.
- Route, method, tên route, request/response và lỗi: chưa tạo route trong Ngày 1.
- Vai trò, permission, phạm vi doanh nghiệp/bản ghi: chưa tạo endpoint; mọi thao tác sau này phải enforce permission và row-level scope ở server.
- Bảng dữ liệu, khóa, trạng thái, unique/index, dữ liệu gốc thuộc module nào: sub_plans; PK id; unique sub_plans_code_unique; index sub_plans_status_idx, sub_plans_active_ver_idx, sub_plans_created_by_idx. Giá, chu kỳ, tiền tệ và entitlements thuộc các bảng version/entitlement, không thuộc sub_plans.
- Migration mới, chuyển đổi dữ liệu cũ, phục hồi và tương thích phiên bản: tạo mới sub_plans bằng Laravel Schema Builder; rollback drop bảng. Không tạo FK active_version_id trong ngày 1 vì sub_plan_versions chưa có trong nhánh này. Không dùng DB ENUM hoặc raw SQL đặc thù DBMS.
- Service, event/job, queue, timeout, retry, idempotency: chưa áp dụng trong Ngày 1.
- Config/env mới, giá trị mặc định; không ghi secret: không có.
- Module/API nội bộ phụ thuộc; hợp đồng tích hợp: sub_plan_versions và sub_plan_entitlements sẽ tham chiếu Plan ở các phần việc phối hợp sau.
- Kiểm tra ánh xạ từng AC, dữ liệu kiểm tra và kết quả: cần chạy migration/rollback và kiểm thử MySQL, PostgreSQL; chưa xác nhận kiểm thử runtime trong phiên làm việc này.
- Cách triển khai, smoke test và khôi phục: chạy migration trên môi trường phát triển riêng; rollback migration mới nếu cần. Không chạy migrate:fresh hoặc reset database chung.
- Nếu có AI: không thuộc phạm vi Ngày 1.
- Người review / Leader tích hợp / PR: Leader team review và tích hợp qua PR từ fork.
