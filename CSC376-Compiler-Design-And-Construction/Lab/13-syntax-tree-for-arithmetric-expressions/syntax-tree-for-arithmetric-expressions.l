/* Sample Input :
a+b*(c-2)
*/

%option noyywrap
%{
#include "syntax-tree-for-arithmetric-expressions.tab.h"
#include <stdio.h>
#include <string.h>
#include <stdlib.h>
static char *copy_text(const char *text) {
    size_t size = strlen(text) + 1;
    char *copy = malloc(size);
    if (copy) memcpy(copy, text, size);
    return copy;
}
%}
%%
[0-9]+(\.[0-9]+)?       { yylval.str = copy_text(yytext); if (!yylval.str) { fputs("Out of memory.\n", stderr); exit(1); } return VALUE; }
[a-zA-Z_][a-zA-Z0-9_]*  { yylval.str = copy_text(yytext); if (!yylval.str) { fputs("Out of memory.\n", stderr); exit(1); } return VALUE; }
[ \t\r\n]+              ;
.                         { return yytext[0]; }
%%
