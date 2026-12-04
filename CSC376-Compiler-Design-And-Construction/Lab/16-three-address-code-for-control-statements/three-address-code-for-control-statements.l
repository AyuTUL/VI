/* Sample Input :
if (a < b) x = y + 1; else x = y - 1;
while (x < 10) x = x + 1;

*/

%option noyywrap
%{
#include "three-address-code-for-control-statements.tab.h"
#include <string.h>
#include <stdlib.h>
%}
%%
"if"                    { return IF; }
"else"                  { return ELSE; }
"while"                 { return WHILE; }
"<="|">="|"=="|"!="|"<"|">" { yylval.str=strdup(yytext); return RELOP; }
[0-9]+(\.[0-9]+)?       { yylval.str=strdup(yytext); return ATOM; }
[a-zA-Z_][a-zA-Z0-9_]*  { yylval.str=strdup(yytext); return ID; }
[ \t\r\n]+              ;
.                         { return yytext[0]; }
%%
