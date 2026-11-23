# Modul 10 - Controller dan View pada Laravel 13

Seluruh kode Bab 2-6 sudah ada. Tailwind sudah dihapus, Bootstrap sudah ada di package.json,
.env sudah dibuat (APP_KEY terisi, session/cache pakai file, tanpa database).

## Menjalankan
    composer install
    npm install
Lalu 2 terminal:
    npm run dev
    php artisan serve
Buka http://localhost:8000

## Halaman yang harus dicek
/  /home  /profile  /employees  /employees/create
Tombol Home di welcome -> /home.

## Screenshot untuk laporan
1. Welcome (/), Home, Profile, Employee List
2. php artisan route:list --except-vendor   (soal 5.6 no.2)
3. Form create: 3 kasus tabel 6.4 (kosong, format salah [Gambar 5], input benar)
4. Bukti CSRF (soal 6.5 no.3) dengan curl:
   Windows PowerShell:
     curl.exe -i -X POST http://localhost:8000/employees -d "firstName=Siti&lastName=Aminah&email=siti@example.com&age=22"
   macOS/Linux:
     curl -i -X POST http://localhost:8000/employees -d "firstName=Siti&lastName=Aminah&email=siti@example.com&age=22"
   Hasil: HTTP 419 Page Expired
5. Screenshot kode: HomeController, ProfileController, EmployeeController,
   routes/web.php, semua file view.

Jawaban soal Pertanyaan ada di JAWABAN-PERTANYAAN.md

## GitHub (repository public baru, tanpa README/.gitignore/license)
    git init
    git add .
    git commit -m "Modul 10"
    git branch -M main
    git remote add origin <URL repository>
    git push -u origin main
