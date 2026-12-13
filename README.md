# compucha – KOMS Kombucha landing page

Website giới thiệu KOMS Kombucha, xây bằng **Laravel 13** (PHP 8.3, Blade, SQLite).
Bố cục tham khảo mẫu landing page nước ép; hình ảnh, logo, bảng màu lấy từ moodboard Canva "KOMS Kombucha".

## Chạy local

```powershell
composer install
copy .env.example .env   # nếu chưa có .env
php artisan key:generate
php artisan migrate
php artisan serve
```

Mở http://127.0.0.1:8000

## Cấu trúc chính

| Đường dẫn | Nội dung |
|---|---|
| `config/koms.php` | Dữ liệu 3 hương vị (tên, mô tả, màu, ảnh) |
| `resources/views/home.blade.php` | Trang chủ: Hero slider, Về chúng tôi, Hương vị, Đặt hàng |
| `resources/views/layouts`, `partials` | Layout, header, footer |
| `public/css/app.css`, `public/js/app.js` | Giao diện & tương tác (không cần build npm) |
| `public/images/` | Ảnh cắt từ thiết kế Canva (WebP) |
| `app/Http/Controllers/OrderController.php` | Nhận form đặt hàng, lưu vào bảng `orders` |

## Test

```powershell
php artisan test
```
