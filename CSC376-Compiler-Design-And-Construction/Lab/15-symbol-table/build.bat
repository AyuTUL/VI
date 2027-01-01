@echo off
setlocal
set "STATUS=0"

set "BISON_DIR=D:\Ayu\CSIT\Flex Windows\Bison"
set "GCC=D:\Ayu\CSIT\MSYS2\mingw64\bin\gcc.exe"

set "NAME=symbol-table"

cd /d "%~dp0"
subst X: "%BISON_DIR%\.." >nul

X:\Lex\bin\flex.exe "%NAME%.l"
if errorlevel 1 goto error

"%GCC%" -std=c99 lex.yy.c -o "%NAME%.exe"
if errorlevel 1 goto error

echo Compilation successful: %NAME%.exe
goto end

:error
echo Compilation failed.
set "STATUS=1"

:end
subst X: /d >nul
pause
exit /b %STATUS%
