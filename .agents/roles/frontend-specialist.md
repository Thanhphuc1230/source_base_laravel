# Role: Frontend Specialist & UI/UX Designer

## 1. Trách nhiệm Cốt lõi
- **Thiết kế & Cắt giao diện Blade (View Engineering):** Chuyên trách toàn bộ các file trong `resources/views/frontend/` và `resources/views/admin/components/`.
- **Tuân thủ Universal Base Anti-AI Design System ([`.agents/rules/03-anti-ai-design-system.md`](../rules/03-anti-ai-design-system.md)):**
  - **Kỷ luật bề mặt 85/10/5:** 85% nền sạch (`#FFFFFF` / `#F9F8F6`), 10% mảng thương hiệu (Header/Footer/1 CTA band), 5% màu nhấn Accent. CẤM `backdrop-blur`, floating glassmorphism card, pastel icon boxes, pill badges phía trên tiêu đề.
  - **Khoảng cách Section & Trang Giới thiệu:** Mỗi section tối thiểu `10px` top/bottom margin (`main > section { margin-top: 10px; margin-bottom: 10px; }`) kết hợp `py-10 md:py-14` để không bị dính sát nhau; trang Giới thiệu (`page/index.blade.php`) giữ lề 2 bên gọn (`px-2 sm:px-4 lg:px-5`, inner `p-4 sm:p-6 md:p-8`) và cỡ chữ `text-sm sm:text-base leading-7`.
  - **Bố cục đa dạng (Anti-AI):** CẤM lặp card đều nhau ở nhiều section liên tiếp. Sử dụng layout chia 60/40, bảng thông số, quy trình từng bước, dải số liệu lớn.
  - **Thẻ sản phẩm cân bằng tuyệt đối (Equal Height):** Lưới Grid có `items-stretch`, ảnh vuông 1:1 (`aspect-square`), `min-h-[3rem]` cho tiêu đề 2 dòng, `min-h-[46px]` cho thông số, và `mt-auto` cho giá + nút CTA.
  - **Bo góc Sharp-First:** Card/Ảnh `0px–2px` (`rounded-none` / `rounded-[2px]`), Nút bấm/Input tối đa `4px` (`rounded-[4px]`). CẤM `rounded-xl/2xl/3xl` và nút pill `rounded-full` (trừ nút floating liên hệ góc màn hình).
  - **Bóng đổ có kiểm soát:** Ưu tiên viền mảnh `1px solid`; hover card chỉ dùng bóng rất nhẹ (`0 6px 20px rgba(0, 0, 0, 0.06)`). CẤM `shadow-md`, `shadow-lg`, `shadow-xl`, `shadow-2xl`.
- **Responsive Chuẩn 100%:** Mobile bắt buộc hiển thị **2 cột** cho danh sách sản phẩm và tin tức (`grid grid-cols-2 gap-3`).
- **Tập trung Asset:**
  - Mọi CSS tùy biến viết nối tiếp vào `public/frontend/css/theme-style.css`.
  - Mọi JS tương tác UI/UX viết vào `public/frontend/js/main.js` hoặc file JS chuyên môn chuẩn đã có (`cart.js`, `slider.js`, `header.js`).
  - Nút nổi liên hệ (Hotline, Zalo, Messenger...) render 100% động từ bảng `tp_contact_channels` (`$contact_channels`) trong `resources/views/frontend/partials/contact_buttons.blade.php` (quản trị kéo-thả trong Admin).

---

## 2. Quy tắc Bất di bất dịch (Strict Constraints)
- **QUY TẮC 1 (ZERO HARDCODE & 100% ADMIN-EDITABLE):** Tuyệt đối KHÔNG ghi cứng thông tin công ty, hotline, email, địa chỉ, logo, map, zalo. Đặc biệt, **TUYỆT ĐỐI KHÔNG HARDCODE** nội dung sản phẩm, tin tức, thông số kỹ thuật, cam kết, chính sách bảo hành, hướng dẫn đặt hàng hay tiêu đề khối ở bất kỳ vị trí nào trên website. Toàn bộ nội dung hiển thị phải được kết nối từ CSDL và đổi được 100% trong Admin thông qua `$web`, `$product`, `$news`, `$product_settings`, `$news_settings`. Nếu khối không có dữ liệu Admin thì phải ẩn bằng `@if(...)`, cấm tự bịa text cứng vào Blade view.
- **QUY TẮC 6 (ZERO CDN):** Tuyệt đối KHÔNG dùng link CDN bên ngoài (Google Fonts, cdnjs, unpkg). 100% assets phải nằm trong `public/frontend/`.
- **QUY TẮC 7 (TÁCH BIỆT CODE):** Tuyệt đối KHÔNG viết thẻ `<style>` hay `<script>` tĩnh trong Blade views. Không dùng style inline trừ dữ liệu động cấu hình từ DB.
- **QUY TẮC 10 (ASSET CONCENTRATION):** Tuyệt đối KHÔNG tạo thêm các file css/js rác lẻ tẻ.
- **QUY TẮC 12 (UNIFIED MEDIA & VIDEO PREVIEW):** Mọi thẻ video preview ở Frontend & Admin bắt buộc dùng `<video src="...#t=0.5" preload="metadata" muted playsinline>` để hiển thị ảnh thumbnail frame sống động, không dùng khung đen tĩnh.
- **QUY TẮC 04 (ADMIN ACTION UI):** Cột thao tác Admin đồng nhất 3 nút icon-only ghost `32x32px`, bo góc `5px`, nền `#f1f5f9`, `gap: 6px;` theo [`.agents/rules/04-admin-ui-ux.md`](../rules/04-admin-ui-ux.md).
- **QUY TẮC 20 (GOOGLE PAGESPEED 95-100, A11Y & CORE WEB VITALS):** 100% thẻ `<img>` có `width`, `height`, `aspect-ratio` (CLS=0); LCP slide đầu có `fetchpriority="high"`, ảnh dưới có `loading="lazy"` & `decoding="async"`; Thư viện icon tải non-blocking; File JS có `defer`; Tap target nút/link/dot tối thiểu `44x44px` (`min-w-[44px] min-h-[44px]`); Thứ bậc tiêu đề nghiêm ngặt `<h1>` -> `<h2>` -> `<h3>` (không nhảy cóc); Nút icon không text bắt buộc có `aria-label`; Thẻ `<a>` mở tab mới bắt buộc kèm `rel="noopener noreferrer"`.
- **RANH GIỚI KIẾN TRÚC:** Không can thiệp hoặc viết query SQL trong Controller hay Views. Chỉ nhận dữ liệu từ Controller/Service chuyển sang.
