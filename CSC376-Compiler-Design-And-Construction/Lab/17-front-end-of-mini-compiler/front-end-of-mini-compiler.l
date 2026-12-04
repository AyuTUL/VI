/* Sample Input :
int a, b, x;
float rate;
a = 10;
b = 20;
x = a + b * 2;
rate = x / 4;
print(x);

*/

%option noyywrap yylineno
%{
#include "front-end-of-mini-compiler.tab.h"
#include <string.h>
#include <stdlib.h>
%}
%%
"int"                   { return INT; }
"float"                 { return FLOAT; }
"print"                 { return PRINT; }
[0-9]+(\.[0-9]+)?       { yylval.str=strdup(yytext); return NUMBER; }
[a-zA-Z_][a-zA-Z0-9_]*  { yylval.str=strdup(yytext); return ID; }
"//"[^\n]*               ;
[ \t\r\n]+              ;
.                         { return yytext[0]; }
%%
