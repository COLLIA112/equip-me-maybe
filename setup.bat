@echo off
setlocal EnableExtensions
 title Equip Me Maybe - Project Setup

 echo.
 echo ================================================
 echo          EQUIP ME MAYBE - SETUP
 echo ================================================
 echo.

 REM Always run from the folder where this BAT file is located.
 cd /d "%~dp0"

 echo [1/7] Checking project folder...
 if not exist "artisan" (
     echo ERROR: artisan was not found.
     echo Put setup.bat in the root of the cloned Laravel project,
     echo beside composer.json, package.json, and artisan.
     goto :fail
 )
 if not exist "composer.json" (
     echo ERROR: composer.json was not found.
     goto :fail
 )
 if not exist "package.json" (
     echo ERROR: package.json was not found.
     goto :fail
 )
 echo Project folder looks correct.
 echo.

 echo [2/7] Checking PHP...
 where php >nul 2>nul
 if errorlevel 1 (
     echo ERROR: PHP was not found in PATH. Install PHP and add it to PATH.
     goto :fail
 )
 php -v
 if errorlevel 1 goto :fail
 echo.

 echo [3/7] Checking required PHP extensions...
 php -r "exit(extension_loaded('fileinfo') && extension_loaded('gd') ? 0 : 1);"
 if errorlevel 1 (
     echo ERROR: PHP extensions fileinfo and/or gd are not enabled.
     echo Run: php --ini
     echo Open the Loaded Configuration File and enable these lines:
     echo extension=fileinfo
     echo extension=gd
     echo Then close and reopen Command Prompt and run setup.bat again.
     goto :fail
 )
 echo fileinfo and gd are enabled.
 echo.

 echo [4/7] Checking Composer...
 where composer >nul 2>nul
 if errorlevel 1 (
     echo ERROR: Composer was not found in PATH. Install Composer first.
     goto :fail
 )
 composer --version
 if errorlevel 1 goto :fail
 echo.

 echo [5/7] Checking Node.js and npm...
 where node >nul 2>nul
 if errorlevel 1 (
     echo ERROR: Node.js was not found in PATH. Install Node.js first.
     goto :fail
 )
 where npm >nul 2>nul
 if errorlevel 1 (
     echo ERROR: npm was not found in PATH. Reinstall Node.js with npm.
     goto :fail
 )
 node --version
 npm --version
 echo.

 echo [6/7] Installing project dependencies...
 if not exist "vendor\autoload.php" (
     echo Installing PHP packages with Composer...
     composer install
     if errorlevel 1 goto :fail
 ) else (
     echo Composer dependencies already appear to be installed; skipping.
 )
 echo.
 if not exist "node_modules" (
     echo Installing frontend packages with npm...
     call npm install
     if errorlevel 1 goto :fail
 ) else (
     echo node_modules already exists; running npm install to sync packages...
     call npm install
     if errorlevel 1 goto :fail
 )
 echo.

 echo [7/7] Preparing Laravel environment...
 if not exist ".env" (
     if not exist ".env.example" (
         echo ERROR: .env.example was not found.
         goto :fail
     )
     copy ".env.example" ".env" >nul
     if errorlevel 1 goto :fail
     echo Created .env from .env.example.
     set "NEW_ENV=1"
 ) else (
     echo Existing .env found; leaving it unchanged.
 )

 findstr /C:"APP_KEY=" .env >nul
 if errorlevel 1 (
     echo ERROR: APP_KEY entry was not found in .env.
     echo Check your .env file manually.
     goto :fail
 )
 findstr /R /C:"^APP_KEY=$" .env >nul
 if not errorlevel 1 (
     echo Generating Laravel application key...
     php artisan key:generate
     if errorlevel 1 goto :fail
 ) else (
     echo APP_KEY already has a value; leaving it unchanged.
 )

 echo.
 echo ================================================
 echo              SETUP COMPLETED
 echo ================================================
 echo.
 echo NEXT STEPS:
 echo 1. Open .env and configure your own database settings.
 echo 2. Create the MySQL database specified by DB_DATABASE.
 echo 3. Run: php artisan migrate --seed
 echo 4. In one terminal run: php artisan serve
 echo 5. In another terminal run: npm run dev
 echo 6. Open http://127.0.0.1:8000 in your browser.
 echo.
 echo NOTE: This script did NOT run migrations or change database settings.
 echo Each groupmate must configure their own local database first.
 echo.
 pause
 exit /b 0

:fail
 echo.
 echo ================================================
 echo                 SETUP FAILED
 echo ================================================
 echo Fix the error shown above, then run setup.bat again.
 echo.
 pause
 exit /b 1
