echo start @ %date% %time%  >> C:\logKeico\log.txt
start "Proses Automatic Daily Keico" "C:\xampp\php\php.exe" -f C:\xampp\htdocs\absensi\web\proses_daily_auto.php
echo end @ %date% %time%    >> C:\logKeico\log.txt