@echo off
setlocal
set "STATUS=0"

set "BISON_DIR=D:\Ayu\CSIT\Flex Windows\Bison"
set "GCC=D:\Ayu\CSIT\MSYS2\mingw64\bin\gcc.exe"

set "NAME=front-end-of-mini-compiler"

cd /d "%~dp0"
subst X: "%BISON_DIR%\.." >nul

X:\Bison\bin\bison.exe -d -o "%NAME%.tab.c" "%NAME%.y" <NUL
if errorlevel 1 goto error

X:\Lex\bin\flex.exe "%NAME%.l" <NUL
if errorlevel 1 goto error

"%GCC%" -std=c99 -D_POSIX_C_SOURCE=200809L "%NAME%.tab.c" lex.yy.c symbol_table.c -o "%NAME%.exe" <NUL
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