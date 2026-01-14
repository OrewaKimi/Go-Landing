# Tutorial Lengkap Setup OAuth Google & Facebook di GoLanding

Tutorial ini akan memandu Anda langkah demi langkah untuk mengintegrasikan Google dan Facebook OAuth ke aplikasi GoLanding.

---

## 📋 Daftar Isi
1. [Setup Awal (Install Dependencies)](#setup-awal)
2. [Setup Google OAuth](#setup-google-oauth)
3. [Setup Facebook OAuth](#setup-facebook-oauth)
4. [Konfigurasi File .env](#konfigurasi-env)
5. [Migrasi Database](#migrasi-database)
6. [Testing OAuth](#testing-oauth)

---

## <a name="setup-awal"></a>1️⃣ Setup Awal (Install Dependencies)

### Langkah 1: Install Laravel Socialite Package

Buka terminal/command prompt di folder project dan jalankan:

```bash
composer require laravel/socialite
```

**Output yang diharapkan:**
```
Using version ^5.10 for laravel/socialite
./composer.json has been updated
Loading composer repositories with package information
...
Installing dependencies from lock file
```

> Tunggu sampai instalasi selesai (biasanya 1-2 menit)

### Langkah 2: Verifikasi Instalasi

Pastikan paket sudah terinstall dengan mengecek `composer.json`:

```bash
cat composer.json | grep socialite
```

Anda harus melihat:
```json
"laravel/socialite": "^5.10",
```

✅ **Instalasi selesai!**

---

## <a name="setup-google-oauth"></a>2️⃣ Setup Google OAuth

### Langkah 1: Buka Google Cloud Console

1. Buka browser dan pergi ke: **https://console.cloud.google.com**
2. Login dengan akun Google Anda
3. Klik menu "Select a Project" di kanan atas

### Langkah 2: Buat Project Baru

1. Klik tombol **"NEW PROJECT"** (pojok kanan atas)
2. Isi nama project:
   - **Project name**: `GoLanding OAuth`
   - Klik **"CREATE"**
3. Tunggu sampai project berhasil dibuat (sekitar 1-2 menit)

### Langkah 3: Enable Google+ API

1. Di halaman dashboard, cari kotak pencarian di bagian atas yang bertulisan "Search for APIs and Services"
2. Ketik: `Google+ API`
3. Pilih hasil **"Google+ API"**
4. Klik tombol **"ENABLE"** (warna biru)
5. Tunggu hingga enable selesai

### Langkah 4: Buat OAuth 2.0 Credentials

1. Dari halaman Google+ API, klik **"CREATE CREDENTIALS"** (tombol biru di kanan atas)
2. Atau pergi ke: **Credentials** (dari menu kiri)

3. Klik **"Create Credentials"** → **"OAuth Client ID"**

4. Mungkin diminta setup OAuth consent screen:
   - Pilih **User Type: External**
   - Klik **"CREATE"**
   
5. Isi form OAuth Consent Screen:
   - **App name**: `GoLanding`
   - **User support email**: (isi email Anda)
   - Scroll ke bawah, klik **"SAVE AND CONTINUE"**
   
6. Di halaman "Scopes", langsung klik **"SAVE AND CONTINUE"** (default sudah cukup)

7. Di halaman "Test users", klik **"SAVE AND CONTINUE"**

### Langkah 5: Ambil Client ID & Secret

1. Setelah setup selesai, klik **"Create Credentials"** → **"OAuth Client ID"** lagi

2. Pilih Application type: **Web application**

3. Di bagian "Authorized JavaScript origins", tambahkan:
   ```
   http://localhost:8000
   ```
   Klik tombol **"+ ADD URI"**

4. Di bagian "Authorized redirect URIs", tambahkan:
   ```
   http://localhost:8000/auth/google/callback
   ```
   Klik tombol **"+ ADD URI"**

5. Klik **"CREATE"**

6. **PENTING!** Akan muncul popup dengan:
   - **Client ID**: Salin ini
   - **Client Secret**: Salin ini

> Simpan kedua nilai ini di tempat aman (notepad)

✅ **Google OAuth Setup Selesai!**

---

## <a name="setup-facebook-oauth"></a>3️⃣ Setup Facebook OAuth

### Langkah 1: Buka Facebook Developers

1. Buka browser: **https://developers.facebook.com**
2. Login dengan akun Facebook Anda
3. Jika diminta, lengkapi profil developer Anda

### Langkah 2: Buat Aplikasi Baru

1. Klik **"My Apps"** di menu atas
2. Klik **"Create App"**
3. Pilih **App type: Consumer**
4. Klik **"Next"**

5. Isi detail aplikasi:
   - **App Name**: `GoLanding`
   - **App Contact Email**: (isi email Anda)
   - **App Purpose**: Pilih yang sesuai (misal: Education)
   - Klik **"Create App"**

6. Pilih password dan selesaikan verifikasi jika diminta

### Langkah 3: Tambahkan Facebook Login

1. Di dashboard aplikasi, klik **"+ Add Product"**
2. Cari **"Facebook Login"**
3. Klik **"Set Up"**
4. Pilih platform: **Web**
5. Klik **"Next"** sampai selesai

### Langkah 4: Atur Redirect URI

1. Di menu kiri, pergi ke **Products → Facebook Login → Settings**
2. Di bagian **"Valid OAuth Redirect URIs"**, tambahkan:
   ```
   http://localhost:8000/auth/facebook/callback
   ```
3. Klik **"Save Changes"**

### Langkah 5: Ambil App ID & App Secret

1. Pergi ke **Settings → Basic** (di menu kiri)
2. Di halaman ini Anda akan melihat:
   - **App ID**: Salin ini
   - **App Secret**: Salin ini (klik Show jika belum terlihat)

> Simpan kedua nilai ini di tempat aman

3. Di bagian **"App Domains"**, tambahkan:
   ```
   localhost
   ```

✅ **Facebook OAuth Setup Selesai!**

---

## <a name="konfigurasi-env"></a>4️⃣ Konfigurasi File .env

### Langkah 1: Buka File .env

Buka file `.env` di folder root project Anda dengan text editor

### Langkah 2: Cari Bagian OAuth

Cari baris yang dimulai dengan `GOOGLE_CLIENT_ID=` (biasanya di akhir file)

### Langkah 3: Isi Credentials Google

Ganti nilai berikut dengan kredensial yang Anda dapatkan dari Google Cloud Console:

```env
GOOGLE_CLIENT_ID=PASTE_YOUR_GOOGLE_CLIENT_ID_HERE
GOOGLE_CLIENT_SECRET=PASTE_YOUR_GOOGLE_CLIENT_SECRET_HERE
GOOGLE_REDIRECT_URI=http://localhost:8000/auth/google/callback
```

**Contoh:**
```env
GOOGLE_CLIENT_ID=123456789-abcdefghijklmnop.apps.googleusercontent.com
GOOGLE_CLIENT_SECRET=GOCSPX-abcdefghijklmnop
GOOGLE_REDIRECT_URI=http://localhost:8000/auth/google/callback
```

### Langkah 4: Isi Credentials Facebook

Ganti nilai berikut dengan kredensial dari Facebook Developers:

```env
FACEBOOK_CLIENT_ID=PASTE_YOUR_FACEBOOK_APP_ID_HERE
FACEBOOK_CLIENT_SECRET=PASTE_YOUR_FACEBOOK_APP_SECRET_HERE
FACEBOOK_REDIRECT_URI=http://localhost:8000/auth/facebook/callback
```

**Contoh:**
```env
FACEBOOK_CLIENT_ID=1234567890123456
FACEBOOK_CLIENT_SECRET=abcdefghijklmnop1234567890qrstu
FACEBOOK_REDIRECT_URI=http://localhost:8000/auth/facebook/callback
```

### Langkah 5: Simpan File

Simpan file `.env` Anda (Ctrl+S atau Cmd+S)

✅ **File .env Sudah Dikonfigurasi!**

---

## <a name="migrasi-database"></a>5️⃣ Migrasi Database

### Langkah 1: Jalankan Migration

Buka terminal di folder project dan jalankan:

```bash
php artisan migrate
```

**Output yang diharapkan:**
```
Migrating: 2025_11_29_150000_add_oauth_fields_to_users
Migrated:  2025_11_29_150000_add_oauth_fields_to_users (...)

Migration table created successfully.
```

### Langkah 2: Verifikasi Database

Jika menggunakan SQLite atau MySQL, verifikasi bahwa tabel `users` sekarang memiliki kolom baru:
- `google_id`
- `facebook_id`
- `provider_avatar`

✅ **Database Migration Selesai!**

---

## <a name="testing-oauth"></a>6️⃣ Testing OAuth

### Langkah 1: Jalankan Development Server

```bash
php artisan serve
```

Output:
```
Laravel development server started: http://127.0.0.1:8000
```

### Langkah 2: Buka Aplikasi

1. Buka browser
2. Pergi ke: **http://localhost:8000**
3. Klik **"Login"** atau **"Register"**

### Langkah 3: Test Google Login

1. Klik tombol **"Google"**
2. Anda akan diarahkan ke halaman login Google
3. Login dengan akun Google Anda
4. Setelah autentikasi, Anda akan kembali ke aplikasi dan sudah login ✅

### Langkah 4: Test Facebook Login

1. Logout terlebih dahulu
2. Klik **"Login"** lagi
3. Klik tombol **"Facebook"**
4. Anda akan diarahkan ke halaman login Facebook
5. Login dengan akun Facebook Anda
6. Setelah autentikasi, Anda akan kembali ke aplikasi dan sudah login ✅

---

## 🐛 Troubleshooting

### Error: "Undefined type 'Laravel\Socialite\Facades\Socialite'"

**Penyebab**: Composer packages belum diinstall

**Solusi**:
```bash
composer install
composer require laravel/socialite
```

---

### Error: "Client ID tidak valid" atau "Credential Error"

**Penyebab**: Kredensial di `.env` salah atau belum dikonfigurasi

**Solusi**:
1. Verifikasi kembali credentials dari Google Cloud Console dan Facebook Developers
2. Pastikan tidak ada spasi di awal atau akhir nilai
3. Restart development server: `php artisan serve`

---

### Error: "Redirect URI mismatch"

**Penyebab**: URL redirect di Google/Facebook berbeda dengan yang dikonfigurasi

**Solusi**:
1. Pastikan di Google Cloud Console: URI adalah `http://localhost:8000/auth/google/callback`
2. Pastikan di Facebook Developers: URI adalah `http://localhost:8000/auth/facebook/callback`
3. Pastikan di `.env`: URI sama persis
4. Restart development server

---

### Tidak ada data profil user setelah login

**Kemungkinan**: 
- Database migration belum dijalankan
- Kolom di tabel users belum ada

**Solusi**:
```bash
php artisan migrate
```

---

## ✨ Selesai!

Selamat! Anda sudah berhasil setup OAuth Google dan Facebook untuk aplikasi GoLanding. 

Pengguna sekarang bisa:
- ✅ Login/Register dengan Google
- ✅ Login/Register dengan Facebook
- ✅ Menggunakan email dan password biasa

---

## 📝 Catatan Penting

1. **Untuk Production**: Ganti `localhost:8000` dengan domain asli Anda di Google Cloud Console, Facebook Developers, dan `.env`

2. **Keamanan**: Jangan pernah commit file `.env` ke Git yang berisi credentials asli. Selalu gunakan `.env.example` sebagai template.

3. **Testing di Production**: Setelah deploy, test kembali OAuth di domain production Anda.

---

**Butuh bantuan?** Periksa dokumentasi:
- Google OAuth: https://developers.google.com/identity/protocols/oauth2
- Facebook OAuth: https://developers.facebook.com/docs/facebook-login
- Laravel Socialite: https://laravel.com/docs/socialite
