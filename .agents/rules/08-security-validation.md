# Rule 08: Security, Validation, CI/CD & Data Integrity

> **Mục tiêu:** Bảo đảm toàn vẹn dữ liệu, chống leo thang đặc quyền, chống RCE/XSS/IDOR/Path Traversal ở mọi tầng từ CI/CD, Web Server đến Request và Blade View.

---

## 1. Input Validation, Mass Assignment & RBAC
- Mọi endpoint `POST`/`PUT`/`PATCH` từ Frontend và Admin bắt buộc đi qua `FormRequest` hoặc `$request->validate(...)` tường minh.
- **CẤM** truyền `$request->except(...)` trực tiếp vào `$user->update(...)` hoặc `$model->update(...)` trên các Model nhạy cảm (`User`, `Order`, `System`, `MailConfig`). Luôn dùng `$request->only([...])` hoặc `$request->validated()`.
- Kiểm tra `status === 1` trong cả `LoginController` và middleware `CheckAuth` để khóa ngay tài khoản bị vô hiệu hóa; trả thông báo lỗi đăng nhập chung để chống dò tìm tài khoản (Account Enumeration).
- Whitelist toàn bộ cột động trong `orderBy($sortField, $sortDirection)` và cập nhật cột trạng thái (`updateStatusByUuid`).

## 2. Chống XSS & Path Traversal
- Luôn dùng `{{ $value }}` cho dữ liệu text, session flash (`Session::get('error')`) và input khách truy cập.
- Chỉ dùng `{!! $value !!}` cho nội dung rich-text từ Admin (CKEditor).
- Mọi thao tác đọc/ghi/xóa file vật lý (`DataRemovalService`, `FileManagerController`, `ContactChannelService`) bắt buộc làm sạch `..` và kiểm tra `realpath()` nằm gọn trong `public/uploads/` hoặc `storage/app/public/uploads/`.

## 3. An toàn Upload Media & Chống RCE
- Mọi endpoint upload (`MediaController`, `MediaService`, `FileManagerController`, `ContactChannelRequest`, `/filemanager`) bắt buộc kiểm tra **allowlist cả MIME type và extension**; **CẤM** cho phép upload trực tiếp `.php`, `.phtml`, `.phar`, `.html`, `.svg` chưa sanitize.
- Bảo vệ `/filemanager` bằng `['web', 'checkAuth', 'permission:media.view']`.
- Trong `docker/nginx.conf`, block chặn thực thi script trong `/uploads/` (`location ~* ^/uploads/.*\.(php|phtml|phar|sh|pl|py|svg|html|htm)$`) **BẮT BUỘC đặt TRƯỚC** `location ~ \.php$`.

## 4. Chống Price Tampering, IDOR & Rate Limiting
- **Checkout (`CheckoutService`)**: Tổng tiền đơn hàng (`total`) **BẮT BUỘC** tính phía server từ giá sản phẩm trong CSDL/giỏ hàng, tuyệt đối không tin `$request->total` từ client.
- **Giỏ hàng (`CartService`)**: Clamp số lượng `max(1, min(999, (int) $qty))` để chống số lượng âm làm sai lệch tồn kho.
- **Order Success (`CheckoutController`)**: Chỉ hiển thị chi tiết đơn hàng nếu `orderId` thuộc session hiện tại (`authorized_order_ids`) hoặc là Admin đã đăng nhập (chống sequential IDOR lộ PII).
- Tăng bộ đếm rate limit cho mọi lần submit checkout/login/contact (không chỉ khi gặp exception).
- So sánh API token bằng `hash_equals()` và đọc từ `config()`, không dùng `env()` trực tiếp trong middleware.

## 5. Security Headers & CI/CD Hygiene
- Luôn cấu hình `X-Frame-Options: SAMEORIGIN`, `X-Content-Type-Options: nosniff`, `Referrer-Policy: strict-origin-when-cross-origin`, `Permissions-Policy` trên cả Nginx (`docker/nginx.conf`) và Apache (`public/.htaccess`).
- Workflow GitHub Actions (`.github/workflows/tests.yml`) bắt buộc có bước `composer install --no-interaction --prefer-dist --optimize-autoloader`, cache Composer, tạo `storage/framework/*`, và env testing (`CACHE_STORE=array`, `SESSION_DRIVER=array`).
- Không đặt tên script Composer là `"audit"` (tránh đè lệnh `composer audit`); dùng `"audit:arch"` và chạy `composer audit` định kỳ để vá lỗ hổng phụ thuộc.
- **Strict Git Protocol**: AI tuyệt đối **KHÔNG tự ý `git commit` hoặc `git push`** khi người dùng chưa yêu cầu trực tiếp. Commit message luôn dùng tiếng Anh chuẩn Conventional Commits (`feat:`, `fix:`, `security:`, `refactor:`, `chore:`).
