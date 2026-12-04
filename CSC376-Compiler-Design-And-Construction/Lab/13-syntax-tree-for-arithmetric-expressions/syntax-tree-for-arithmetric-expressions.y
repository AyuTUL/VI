%code requires {
struct Node;
}
%{
#include <stdio.h>
#include <stdlib.h>
#include <string.h>
typedef struct Node Node;
struct Node { char label[32]; struct Node *left,*right; int a,b,d,h; };
Node *root;
int yylex(void); void yyerror(const char *s);
typedef struct yy_buffer_state *YY_BUFFER_STATE;
YY_BUFFER_STATE yy_scan_string(const char *text);
void yy_delete_buffer(YY_BUFFER_STATE buffer);
Node *mk(const char *lab, Node *l, Node *r){
    Node *n = malloc(sizeof(*n));
    if (!n) { fputs("Out of memory.\n", stderr); exit(1); }
    snprintf(n->label, sizeof(n->label), "%s", lab);
    n->left = l;
    n->right = r;
    n->a = n->b = n->d = n->h = 0;
    return n;
}
static int imax(int x,int y){ return x>y?x:y; }
/* a = columns left of root, b = columns right of root, d = vertical drop to children, h = height */
void measure(Node *n){
    int len=(int)strlen(n->label), la=len/2, rb=len-1-len/2;
    if(!n->left && !n->right){ n->a=la; n->b=rb; n->d=0; n->h=1; return; }
    measure(n->left); measure(n->right);
    int d=(n->left->b + n->right->a + 3)/2;
    if(d<2) d=2;
    n->d=d;
    n->a=imax(la, d+n->left->a);
    n->b=imax(rb, d+n->right->b);
    n->h=d+imax(n->left->h, n->right->h);
}
void draw(char **cv,Node *n,int r,int c){
    int len=(int)strlen(n->label);
    memcpy(&cv[r][c-len/2], n->label, len);
    if(!n->left) return;
    for(int k=1;k<n->d;k++){ cv[r+k][c-k]='/'; cv[r+k][c+k]='\\'; }
    draw(cv,n->left,r+n->d,c-n->d);
    draw(cv,n->right,r+n->d,c+n->d);
}
void print_tree(Node *n){
    if(!n) return;
    measure(n);
    int w=n->a+n->b+1, h=n->h;
    char **cv=malloc(h*sizeof(char*));
    if(!cv){ fputs("Out of memory.\n", stderr); exit(1); }
    for(int i=0;i<h;i++){
        cv[i]=malloc(w+1);
        if(!cv[i]){ fputs("Out of memory.\n", stderr); exit(1); }
        memset(cv[i],' ',w); cv[i][w]='\0';
    }
    draw(cv,n,0,n->a);
    for(int i=0;i<h;i++){
        int e=w; while(e>0 && cv[i][e-1]==' ') e--;
        cv[i][e]='\0'; puts(cv[i]); free(cv[i]);
    }
    free(cv);
}
char *read_expression(void) {
    size_t length = 0;
    size_t capacity = 128;
    char *text = malloc(capacity);
    if (!text) {
        fputs("Out of memory.\n", stderr);
        return NULL;
    }

    int ch;
    while ((ch = getchar()) != EOF && ch != '\r' && ch != '\n') {
        if (length == capacity - 1) {
            if (capacity > (size_t)-1 / 2) {
                fputs("Expression is too long.\n", stderr);
                free(text);
                return NULL;
            }
            capacity *= 2;
            char *resized = realloc(text, capacity);
            if (!resized) {
                fputs("Out of memory.\n", stderr);
                free(text);
                return NULL;
            }
            text = resized;
        }
        text[length++] = (char)ch;
    }
    if (ch == EOF && ferror(stdin)) {
        perror("Input error");
        free(text);
        return NULL;
    }
    text[length] = '\0';
    return text;
}
%}
%union { char *str; struct Node *node; }
%token <str> VALUE
%type <node> expr term factor
%left '+' '-'
%left '*' '/'
%%
input : expr { root=$1; }
      ;
expr  : expr '+' term { $$=mk("+",$1,$3); }
      | expr '-' term { $$=mk("-",$1,$3); }
      | term          { $$=$1; }
      ;
term  : term '*' factor { $$=mk("*",$1,$3); }
      | term '/' factor { $$=mk("/",$1,$3); }
      | factor          { $$=$1; }
      ;
factor: '(' expr ')' { $$=$2; }
      | VALUE        { $$=mk($1,NULL,NULL); free($1); }
      ;
%%
void yyerror(const char*s){ fprintf(stderr,"Parse error: %s\n",s); }
int main(void){
    printf("Enter expression: ");
    fflush(stdout);
    char *text = read_expression();
    if (!text) return 1;
    YY_BUFFER_STATE buffer = yy_scan_string(text);
    int result = yyparse();
    yy_delete_buffer(buffer);
    free(text);
    if (result == 0) {
        puts("\nSyntax Tree:");
        print_tree(root);
    }
    return result;
}
