# 🚀 Panduan Menjalankan Proyek dari Terminal Laragon

Gunakan perintah-perintah di bawah ini di **Terminal Laragon** untuk mengelola dan menjalankan proyek WordPress kamu.

---

### 1️⃣ Cara Cepat Jalankan Proyek
Ketik ini di terminal untuk langsung membuka website di browser:
```cmd
run.bat
```
Atau jika ingin lewat perintah manual:
```cmd
start http://localhost/WORDPRESS%%20MAGANGG/
```

---

### 2️⃣ Cek Status Layanan (Apache & MySQL)
Untuk memastikan Apache (web server) dan MySQL (database) sudah jalan:
```cmd
netstat -ano | findstr ":80 :3306"
```
*Jika muncul daftar angka, berarti layanan sudah aktif.*

---

### 3️⃣ Akses Database via Terminal
Jika ingin masuk ke MySQL untuk cek database:
```cmd
mysql -u root -p
```
*(Password biasanya kosong, langsung tekan Enter)*

Setelah masuk, cek database:
```sql
SHOW DATABASES; 
USE wordpress_magangg;
SHOW TABLES;
EXIT;
```

---

### 4️⃣ Cek Error Log (Jika ada masalah)
Jika website tidak muncul atau error, cek log PHP:
```cmd
tail -n 20 C:\laragon\bin\php\php-*\logs\php_error.log
```

---

### 💡 Tips Terminal Laragon
- Gunakan tombol **Tab** untuk melengkapi nama file secara otomatis.
- Gunakan panah **Atas/Bawah** untuk melihat perintah yang sebelumnya diketik.
