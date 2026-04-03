@echo off
php -r "echo 'Testing hash verification...' . PHP_EOL; $hash = '$2y$10$YVPyCv5tu5L9rSAKpDxAD.xfh8hR1SphtJ2zo.kmoNPU63l3STJYe'; $result = password_verify('password123', $hash); echo 'Result: ' . ($result ? 'SUCCESS - Password works!' : 'FAILED - Password does not match') . PHP_EOL;"
pause
