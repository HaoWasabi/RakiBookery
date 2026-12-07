# Rà soát rủi ro luồng khuyến mãi (nhánh `an`) khi deploy AWS

Ngày: sau khi merge `origin/main` (cb2900b) vào `an`.
Phương pháp: đọc và lần theo code (phân tích tĩnh). Chưa chạy thật, chưa sửa code.

Các file liên quan: `src/app/models/Promo.php`, `src/app/controllers/PromoController.php`,
`OrderController.php`, `PayPalController.php`, `src/routes/routes.php`,
`bookstoredb.sql`, `docs/migration_promo_and_order.sql`.

## 1. Lỗi chặn deploy: schema DB thiếu cột và bảng

`Promo.php` dùng:
- Cột của bảng `promo`: `Type`, `Scope`, `ExpiryDate`, `UsageLimit`, `MilestoneAmount`, `UsedCount`.
- Bảng `user_promo` (cột `UserID`, `PromoID`, `IsUsed`, `UsedAt`).

Không có file SQL nào trong repo tạo chúng (`bookstoredb.sql` và `docs/migration_*.sql`
chỉ tạo `promo` với 5 cột: `PromoID`, `Name`, `Discounted`, `DateCreated`, `Status`).

Hệ quả trên RDS:
- Admin thêm/sửa khuyến mãi thất bại (INSERT/UPDATE có cột không tồn tại).
- Checkout: `validatePromoForUser` lỗi, mọi mã đều bị từ chối ("Có lỗi xảy ra khi kiểm tra mã").
- Trang `/my-account/promos` lỗi vì thiếu bảng `user_promo`.
- `checkAndGrantMilestone` lỗi âm thầm (chỉ ghi log).

Không có bước migrate tự động: `docker-compose.yml` chỉ nạp `bookstoredb.sql` ở lần khởi tạo
đầu của MySQL local. Trên AWS DB là RDS (`rakibookery-db-instance`), `deploy.yml` và
`Dockerfile` không chạy migration, nên phải chạy SQL tay lên RDS.

## 2. Rủi ro logic

1. Dùng mã trùng khi đặt hàng đồng thời: kiểm tra mã xảy ra trước khi tạo đơn, còn
   `incrementUsedCount` chạy sau commit và ngoài transaction. Mã có `UsageLimit` có thể bị
   dùng vượt giới hạn.
2. Lỗi sau commit không rollback: nếu `incrementUsedCount` hoặc `markUserPromoUsed` lỗi,
   đơn vẫn được tạo với giá giảm nhưng bộ đếm không tăng.
3. PayPal: mã chỉ được kiểm tra ở bước tạo order. Bước capture dùng `promoId` trong session,
   không kiểm tra lại. Nếu mã hết hạn/hết lượt giữa hai bước, đơn vẫn được tạo với giá giảm
   và tiền đã bị trừ.
4. Guest dùng PayPal với mã: khi không có `UserID`, code gọi `getActivePromoByName`, bỏ qua
   kiểm tra hạn, giới hạn lượt và mã personal. Cần xác nhận checkout có bắt buộc đăng nhập không.
5. Hủy đơn không hoàn mã: `hasUserUsedPromo` đếm mọi đơn có `PromoID`, kể cả `canceled`.
   `UsedCount` cũng không giảm. Cần chốt chính sách.
6. Mã personal có hai cơ chế "đã dùng" (`order.PromoID` và `user_promo.IsUsed`), có thể lệch nhau.
7. Mốc chi tiêu tính theo `OriginalAmount` của đơn `delivered_success`. Đơn cũ có
   `OriginalAmount` NULL sẽ không được tính nếu chưa chạy bước UPDATE lấp NULL.
8. PayPal so sánh số tiền capture với `totalAmount` quy đổi sang USD (sai số 0.01).
   Giảm giá phần trăm trên giá VND ra số lẻ nên dễ lệch khi quy đổi.
9. Tên khuyến mãi so sánh không phân biệt hoa thường (collation `utf8mb4_0900_ai_ci`):
   `SALE10` và `sale10` bị coi là trùng. Hành vi này hợp lý.

## 3. Việc cần làm trước khi deploy

- [ ] Viết file migration đầy đủ, chạy lặp lại được: 6 cột mới của `promo` và bảng `user_promo`.
      Chạy trên RDS trước khi deploy code mới.
- [ ] Bọc kiểm tra mã, tạo đơn và tăng `UsedCount` trong một transaction. Dùng
      `UPDATE ... SET UsedCount = UsedCount + 1 WHERE UsedCount < UsageLimit` để chặn vượt lượt.
- [ ] Quyết định chính sách hủy đơn (hoàn mã và giảm `UsedCount` hay không).
- [ ] Kiểm tra lại mã ở bước capture PayPal.
- [ ] Xác nhận checkout có bắt buộc đăng nhập không.

## 4. Ghi chú liên quan

- Nhánh `an` chưa được push sau khi merge `origin/main`.
- Địa chỉ web trên AWS: lấy từ output `ALBDNSName` của stack compute, hoặc biến GitHub `APP_URL`.
  Code không lưu giá trị này.
