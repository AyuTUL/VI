/* Sample Input :
1
count int global 2
1
total float global 3
2
count
3
4
*/

%option noyywrap
%{
#include <errno.h>
#include <limits.h>
#include <stdio.h>
#include <stdlib.h>
#include <string.h>

#define SIZE 31
enum { TEXT = 256, NUMBER, INVALID };
static long number;
static char text[128];

typedef struct Symbol {
    char name[64], type[32], scope[32];
    int line;
    struct Symbol *next;
} Symbol;

static Symbol *table[SIZE];

static unsigned hash(const char *s) {
    unsigned h = 5381;
    while (*s) h = h * 33 + (unsigned char)*s++;
    return h % SIZE;
}

static Symbol *lookup(const char *name) {
    for (Symbol *p = table[hash(name)]; p; p = p->next)
        if (!strcmp(p->name, name)) return p;
    return NULL;
}

static int insert(const char *name, const char *type, const char *scope, int line) {
    if (lookup(name)) return 0;
    Symbol *p = malloc(sizeof(*p));
    if (!p) {
        fputs("Error: out of memory.\n", stderr);
        exit(1);
    }
    snprintf(p->name, sizeof(p->name), "%s", name);
    snprintf(p->type, sizeof(p->type), "%s", type);
    snprintf(p->scope, sizeof(p->scope), "%s", scope);
    p->line = line;
    unsigned bucket = hash(name);
    p->next = table[bucket];
    table[bucket] = p;
    return 1;
}

static int read_text(char *out, size_t size) {
    int token = yylex();
    if (token != TEXT || yyleng >= (int)size) return 0;
    memcpy(out, text, yyleng + 1);
    return 1;
}

static int read_number(int *out) {
    if (yylex() != NUMBER || number < INT_MIN || number > INT_MAX) return 0;
    *out = (int)number;
    return 1;
}

static void display(void) {
    puts("\nNAME                 TYPE           SCOPE          LINE");
    puts("----------------------------------------------------------");
    for (int i = 0; i < SIZE; i++)
        for (Symbol *p = table[i]; p; p = p->next)
            printf("%-20s %-14s %-14s %d\n", p->name, p->type, p->scope, p->line);
}

static void release_table(void) {
    for (int i = 0; i < SIZE; i++)
        while (table[i]) {
            Symbol *p = table[i];
            table[i] = p->next;
            free(p);
        }
}

int yylex(void);
%}
%%
[+-]?[0-9]+ {
    errno = 0;
    number = strtol(yytext, NULL, 10);
    return errno ? INVALID : NUMBER;
}
[^ \t\r\n]+ {
    if (yyleng >= sizeof(text)) return INVALID;
    memcpy(text, yytext, yyleng);
    text[yyleng] = '\0';
    return TEXT;
}
[ \t\r\n]+ ;
%%
int main(void) {
    int choice, line;
    char name[64], type[32], scope[32];

    for (;;) {
        printf("\n1.Insert  2.Search  3.Display  4.Exit\nChoice: ");
        fflush(stdout);
        int token = yylex();
        if (!token) break;
        if (token != NUMBER || number < 1 || number > 4) {
            puts("Invalid choice.");
            release_table();
            return 1;
        }
        choice = (int)number;

        if (choice == 1) {
            printf("Name Type Scope Line: ");
            fflush(stdout);
            if (!read_text(name, sizeof(name)) ||
                !read_text(type, sizeof(type)) ||
                !read_text(scope, sizeof(scope)) ||
                !read_number(&line)) {
                puts("Invalid input.");
                release_table();
                return 1;
            }
            puts(insert(name, type, scope, line) ? "Inserted." : "Duplicate symbol.");
        } else if (choice == 2) {
            printf("Name: ");
            fflush(stdout);
            if (!read_text(name, sizeof(name))) {
                puts("Invalid input.");
                release_table();
                return 1;
            }
            Symbol *p = lookup(name);
            if (p) printf("Found: %s, type=%s, scope=%s, line=%d\n",
                          p->name, p->type, p->scope, p->line);
            else puts("Not found.");
        } else if (choice == 3) {
            display();
        } else {
            break;
        }
    }
    release_table();
    return 0;
}
