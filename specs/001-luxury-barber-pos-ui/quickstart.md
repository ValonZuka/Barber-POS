# Quickstart: Luxury Dark-Mode Barber POS UI

## Start the application

```powershell
Set-Location C:\Users\lonzi\Barber-POS
C:\xampp\php\php.exe -d "extension=C:\xampp\php\ext\php_sqlite3.dll" -S 127.0.0.1:8000
```

Initialize the database once:

```powershell
C:\xampp\php\php.exe -d "extension=C:\xampp\php\ext\php_sqlite3.dll" backend\init.php
```

Open:

- POS: http://127.0.0.1:8000/index.php
- Stock: http://127.0.0.1:8000/stock.php
- Sales: http://127.0.0.1:8000/Realisation.php
