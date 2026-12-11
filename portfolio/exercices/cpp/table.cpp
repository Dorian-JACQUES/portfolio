#include <stdio.h>

int main() {
    int nb, mult, res;

    printf("Donner un nombre entier : ");
    scanf("%d", &nb);

    for (mult = 1; mult <= 10; mult++) {
        res = nb * mult;
        printf("%d * %d = %d\n", mult, nb, res);
    }

    return 0;
}
