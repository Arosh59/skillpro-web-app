@echo off
echo Generating correct password hash for 'password123'...
php -r "echo password_hash('password123', PASSWORD_BCRYPT);" > temp_hash.txt
set /p HASH=<temp_hash.txt
del temp_hash.txt

echo Hash generated: %HASH%
echo.
echo Updating database...
mysql -u root skillpro_db -e "UPDATE users SET password = '%HASH%';"

echo.
echo Verifying update...
mysql -u root -e "USE skillpro_db; SELECT id, email, role FROM users;"

echo.
echo =====================================
echo All passwords reset to: password123
echo =====================================
echo.
echo You can now login with:
echo - admin@skillpro.com / password123
echo - sarah@skillpro.com / password123
echo - john@student.com / password123
echo.
pause
