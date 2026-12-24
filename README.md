1. Salin semua isi folder ini ke proyek Laravel Anda, timpa file lama.
2. XAMPP: nyalakan MySQL, buat database `lumenlock` di phpMyAdmin.
3. Di `.env`: DB_CONNECTION=mysql, DB_HOST=127.0.0.1, DB_PORT=3306, DB_DATABASE=lumenlock, DB_USERNAME=root, DB_PASSWORD= (hapus tanda #).
4. `php artisan optimize:clear`, `php artisan migrate:fresh --seed`, `php artisan serve`
