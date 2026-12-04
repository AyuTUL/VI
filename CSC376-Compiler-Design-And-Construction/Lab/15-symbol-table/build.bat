@echo off
setlocal
set "GCC=D:\Ayu\CSIT\MSYS2\mingw64\bin\gcc.exe"
set "NAME=symbol-table"
cd /d "%~dp0"

"%GCC%" -std=c99 "%NAME%.c" -o "%NAME%.exe"
if errorlevel 1 goto error

echo Compilation successful: %NAME%.exe
goto end

:error
echo Compilation failed.
pause
exit /b 1

:end
pause
