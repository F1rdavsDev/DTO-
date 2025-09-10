# Workly - Job Board REST API

**Workly** — bu ish beruvchilar va ish qidiruvchilar uchun mo‘ljallangan RESTful API platformasi. Laravel 12 yordamida yaratilgan ushbu loyiha orqali foydalanuvchilar ish topishlari, rezyume yuborishlari, ish beruvchilar esa e’lon joylashtirib, arizalarni boshqarishlari mumkin.

---

## ⚙️ Texnologiyalar

- PHP 8.x
- Laravel 12.x
- Laravel Sanctum (Auth)
- Laravel Queues (Mail notification)
- Laravel Observer (Slug generation)
- Laravel Storage (CV yuklash)
- Mail (SMTP / Log driver)
- Postman (API documentation)
- Laravel Telescope (Debugging va monitoring)

---

## 👥 Rollar

- **Admin** – platformani boshqaradi, barcha foydalanuvchilar, e’lonlar va arizalarni nazorat qiladi.
- **Employer** – ish e’lonlarini yaratadi, arizalarni ko‘rib chiqadi.
- **Job Seeker (User)** – ish izlaydi va ariza yuboradi.

---

## 🧩 Model aloqalari

### `User`
- HasMany: `jobs` (employer uchun)
- HasMany: `applications`

### `Job`
- BelongsTo: `user` (employer)
- BelongsTo: `category`
- HasMany: `applications`

### `Category`
- HasMany: `jobs`
- Recursive: `parent_id`

### `Application`
- BelongsTo: `user`
- BelongsTo: `job`

---

## 🚀 Asosiy imkoniyatlar

### 🔐 Auth
- `POST /register` – Ro‘yxatdan o‘tish (email verification bilan)
- `POST /login` – Tizimga kirish (email tasdiqlangan bo‘lishi shart)
- `POST /logout` – Tizimdan chiqish

### 👤 User (Job Seeker)
- `GET /jobs` – Barcha ishlar (search, filter, pagination)
- `GET /jobs/{slug}` – Bitta ish haqida
- `POST /jobs/{id}/apply` – Ariza yuborish
- `GET /applications` – Foydalanuvchining arizalari
- `DELETE /applications/{id}` – Arizani o‘chirish

### 🧑‍💼 Employer
- `GET /employer/jobs` – O‘zining ish e’lonlari
- `POST /employer/jobs` – Yangi ish e’lon qilish
- `PUT /employer/jobs/{id}` – E’lonni tahrirlash
- `DELETE /employer/jobs/{id}` – O‘chirish
- `GET /employer/jobs/{id}/applications` – E’londagi arizalar

### 🛠 Admin
- `GET /admin/users` – Barcha userlar
- `GET /admin/jobs` – Barcha ishlar
- `GET /admin/categories` – Category CRUD
- `GET /admin/applications` – Barcha arizalar
- `POST /admin/notifications/read` – Notificationlarni o‘qilgan qilish

---

## 📁 Qo‘shimcha imkoniyatlar

- 🔎 **Search va Filter**: `title`, `location`, `salary`, `category` bo‘yicha
- 📤 **File upload**: CV fayllarni saqlash (Laravel Storage)
- 🧠 **Slug generation**: Job va Category uchun observer orqali
- 📬 **Queue & Mail**: Ariza yuborilganda employer'ga xabar jo‘natish
- 🔔 **Notification**: Admin panelda yangi ish yoki ariza haqida ogohlantirish
- 🧾 **Advanced Response**: Resource lar orqali silliq JSON struktura
- ❌ **Error Handling**: Exception lar bilan mustahkamlashtirilgan
- 🧪 **Telescope**: Debug va monitoring

## 🛠 O‘rnatish

```bash
git clone git@github.com:your-private-org/workly-api.git
cd workly-api
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
