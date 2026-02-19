# 🛠️ PANDUAN SETUP WORDPRESS "MAGANGG" DI LAPTOP TEMAN

## ❗ Kenapa Muncul "Not Found"?

Error **"Not Found"** biasanya terjadi karena:

1. **Laragon belum di-Start** (Apache & MySQL belum jalan)
2. **Folder tidak ditaruh di tempat yang benar** (harus di `C:\laragon\www\`)
3. **Database belum dibuat** (WordPress butuh database untuk jalan)
4. **URL yang diketik salah**

---

## ✅ LANGKAH-LANGKAH SETUP (IKUTI URUTAN INI!)

---

### LANGKAH 1: Install Laragon

1. Download Laragon **Full** dari: https://laragon.org/download/
2. Install seperti biasa (Next → Next → Finish)
3. Buka Laragon

---

### LANGKAH 2: Taruh File WordPress di Folder yang Benar

1. Buka **File Explorer**
2. Pergi ke folder: `C:\laragon\www\`
3. **Copy** seluruh folder `WORDPRESS MAGANGG` ke sini
4. Pastikan hasilnya seperti ini:

```
C:\laragon\www\
  └── WORDPRESS MAGANGG\
        ├── wp-config.php        ← HARUS ADA
        ├── wp-admin\
        ├── wp-content\
        ├── wp-includes\
        ├── index.php
        └── ... (file lainnya)
```

> ⚠️ **PENTING:** Pastikan file `wp-config.php`, `index.php`, dan folder `wp-admin`
> ada langsung di dalam `WORDPRESS MAGANGG\`, BUKAN di dalam subfolder lagi!
>
> ❌ SALAH: `C:\laragon\www\WORDPRESS MAGANGG\WORDPRESS MAGANGG\index.php`
> ✅ BENAR: `C:\laragon\www\WORDPRESS MAGANGG\index.php`

---

### LANGKAH 3: Start Laragon

1. Buka aplikasi **Laragon**
2. Klik tombol **"Start All"**
3. Tunggu sampai **Apache** dan **MySQL** berwarna **HIJAU** ✅
4. Kalau sudah hijau, lanjut ke langkah berikutnya

---

### LANGKAH 4: Buat Database (dari Terminal Laragon)

1. Di Laragon, klik kanan → pilih **"Terminal"**
   (atau klik tombol **Terminal** di bagian bawah Laragon)

2. Ketik perintah ini lalu tekan **Enter**:

```
mysql -u root
```

3. Kamu akan masuk ke MySQL (tampilan berubah jadi `MariaDB [(none)]>` atau `mysql>`)

4. Ketik perintah ini lalu tekan **Enter**:

```sql
CREATE DATABASE wordpress_magangg;
```

5. Harus muncul tulisan: `Query OK, 1 row affected`

6. Ketik ini untuk keluar dari MySQL:

```sql
EXIT;
```

---

### LANGKAH 5: Test Koneksi Database (Opsional tapi Disarankan)

Masih di Terminal Laragon, ketik:

```
php "C:\laragon\www\WORDPRESS MAGANGG\db-test.php"
```

Kalau berhasil, akan muncul:
```
Connection successful! Server version: ...
```

Kalau error, cek ulang Langkah 4.

---

### LANGKAH 6: Buka di Browser

1. Buka **browser** (Chrome/Firefox/Edge)
2. Ketik di address bar:

```
http://localhost/WORDPRESS%20MAGANGG/
```

> 💡 **TIPS:** Karena nama folder ada spasi, gunakan `%20` sebagai pengganti spasi.
> Atau bisa juga coba: `http://localhost/WORDPRESS MAGANGG/`

3. Kalau berhasil, akan muncul **halaman instalasi WordPress**! 🎉

---

### LANGKAH 7: Install WordPress

Di halaman instalasi WordPress:

1. **Pilih bahasa** → Bahasa Indonesia atau English → klik "Lanjutkan"
2. **Isi informasi:**
   - **Judul Situs**: (nama website kamu, bebas)
   - **Nama Pengguna**: admin (atau terserah)
   - **Sandi**: (buat password yang kuat)
   - **Email**: (email kamu)
3. Klik **"Install WordPress"**
4. Klik **"Masuk"** / **"Log In"**
5. Login dengan username & password yang tadi dibuat
6. **SELESAI!** 🎉🎉🎉

---

## 🔧 TROUBLESHOOTING (Kalau Masih Error)

### Error: "Not Found" atau "404"
- Pastikan folder ada di `C:\laragon\www\WORDPRESS MAGANGG\`
- Pastikan Laragon sudah di-**Start All** (hijau semua)
- Coba restart Laragon: Stop All → Start All
- Pastikan URL benar: `http://localhost/WORDPRESS%20MAGANGG/`

### Error: "Error establishing a database connection"
- Database belum dibuat → ulangi Langkah 4
- MySQL belum jalan → cek Laragon, pastikan MySQL hijau

### Error: "This site can't be reached"
- Laragon belum di-Start
- Apache belum jalan → cek Laragon, pastikan Apache hijau

### Error: "Table doesn't exist"
- Database sudah dibuat tapi belum di-install → buka URL dan ikuti wizard instalasi WordPress

---

## 📋 RINGKASAN PERINTAH TERMINAL

```bash
# 1. Masuk MySQL
mysql -u root

# 2. Buat database (ketik di dalam MySQL)
CREATE DATABASE wordpress_magangg;

# 3. Keluar MySQL
EXIT;

# 4. Test koneksi (opsional)
php "C:\laragon\www\WORDPRESS MAGANGG\db-test.php"
```

Setelah semua selesai, buka browser: `http://localhost/WORDPRESS%20MAGANGG/`

---

**Dibuat pada: 13 Februari 2026**
