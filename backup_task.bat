@echo off
echo [%date% %time%] Starting Laragon... >> C:\backup_log.txt
start "" "C:\laragon\laragon.exe" start --quiet
timeout /t 300 >nul
echo [%date% %time%] Running backup... >> C:\backup_log.txt
cd /d C:\laragon\www\your-project
php artisan backup:auto >> C:\backup_log.txt 2>&1
echo [%date% %time%] Backup completed >> C:\backup_log.txt
pause