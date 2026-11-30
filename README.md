# Todo App
    Nama    : Wanhardo Jawak
    NRP     : 5025251155
    Prodi   : Teknik Informatika
    Kelas   : Pemrograman Web (A)
 
 
## Dokumentasi dan Preview E07
 
### Ringkasan Implementasi
Pada E07, Todo App yang sudah dikembangkan pada E06 di-deploy ke Alwaysdata agar bisa diakses secara online melalui HTTPS. Kredensial aplikasi dipindahkan ke file .env, sedangkan database lokal diekspor dan diimpor ke server. Saya juga membuat staging environment tempat percobaan sementara sebelum dipindahkan hasilnya ke production.
 
### Deployment URL
 
| Environment | URL |
|---|---|
| Production | https://todo-wan.alwaysdata.net/ |
| Staging | https://todo-wan.alwaysdata.net/staging |
 
Production adalah versi utama yang dipakai pengguna. Staging adalah salinan aplikasi di alamat terpisah untuk mencoba perubahan sebelum diterapkan ke production. Hosting yang dipakai adalah Alwaysdata.
 
### 1. Konfigurasi environment
- Semua kredensial (koneksi database dan API Key) dipindahkan ke file .env, lalu dibaca aplikasi dari sana. Isi .env.example hanya berupa nama variabel dengan nilai contoh, dan file inilah yang di-commit
![env example](assetsE07/env/env_example.png)
- .env dimasukkan ke .gitignore supaya tidak ikut ter-commit ke repository
![gitignore](assetsE07/env/gitignore.png)
### 2. Database
- Database dari komputer lokal diekspor menjadi file .sql melalui phpMyAdmin.
![export lokal](assetsE07/database/export_lokal.png)
- File .sql tersebut diimport ke database MySQL di Alwaysdata, juga untuk importnya melalui phpMyAdmin
![import server](assetsE07/database/import_server.png)
- Setelah import, tabel-tabel todo sudah ada di database server
![tabel di server](assetsE07/database/tabel_server.png)
### 3. Deployment dan HTTPS
- Aplikasi production dapat dibuka melalui https://todo-wan.alwaysdata.net/
![production](assetsE07/deploy/production.png)
- Aplikasi staging dapat dibuka melalui https://todo-wan.alwaysdata.net/staging
![staging](assetsE07/deploy/staging.png)
- Production diakses lewat HTTPS, dan browser menampilkan koneksi yang aman
![https production](assetsE07/https/https_production.png)
- Staging juga diakses lewat HTTPS dengan hasil yang sama
![https staging](assetsE07/https/https_staging.png)
### 4. Staging environment
Staging digunakan untuk mencoba perubahan sebelum diterapkan ke production. Environment dan database yang digunakan juga terpisah, sehingga perubahan yang dilakukan saat pengujian tidak memengaruhi data pada production.
- Staging berjalan di alamat terpisah dan aplikasinya tampil normal
![staging](assetsE07/staging/staging.png)
### 5. Pengujian setelah deployment
Pengujian dilakukan di URL production menggunakan browser dan Postman dengan header X-API-Key yang benar.
- Production dapat diakses
![akses production](assetsE07/test/akses_production.png)
- Staging dapat diakses
![akses staging](assetsE07/test/akses_staging.png)
- Menu Personal tampil dengan data dari database server
![personal](assetsE07/test/personal.png)
- Menu Shared tampil dengan data dari database server
![shared](assetsE07/test/shared.png)
- Menambah todo berhasil, lalu todo baru muncul dan terpilih
![tambah](assetsE07/test/tambah.png)
- Mengubah todo lewat tombol Edit dan Simpan berhasil
![edit](assetsE07/test/edit.png)
- Mencentang todo berhasil tanpa memuat ulang halaman
![centang](assetsE07/test/centang.png)
- Menghapus todo berhasil dan todo hilang dari daftar
![hapus](assetsE07/test/hapus.png)
- Endpoint API dapat diakses lewat URL production dan menghasilkan 200 OK
![api production](assetsE07/test/api_production.png)
- Todo yang ditambahkan dari aplikasi tersimpan di database server
![database](assetsE07/test/database.png)
- Upload foto dari kamera berfungsi dan foto tampil pada panel detail
![foto](assetsE07/test/foto.png)
- Pada tab Network terlihat request berjalan lewat `https://`
![https](assetsE07/test/https.png)
- Fitur PWA tetap berfungsi pada alamat production, manifest terbaca dan service worker aktif
![pwa](assetsE07/test/pwa.png)
 

 
