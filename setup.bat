@echo off
cd /d "%~dp0"
where php >nul 2>nul || (echo PHP belum terpasang. Lihat README.md bagian "Yang perlu dipasang". & pause & exit /b 1)
where composer >nul 2>nul || (echo Composer belum terpasang. Lihat README.md bagian "Yang perlu dipasang". & pause & exit /b 1)
call composer run-script setup || (echo Pemasangan gagal. Baca pesan di atas. & pause & exit /b 1)
echo.
echo Sekarang buat akun admin.
php artisan admin:buat
echo.
echo Selesai. Klik dua kali jalankan.bat untuk membuka website.
pause
