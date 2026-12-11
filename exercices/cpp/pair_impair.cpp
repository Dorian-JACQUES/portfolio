#include <stdio.h>

int main() {
    int nb;

    printf("Donner un nombre : ");
    scanf("%d", &nb);

    if (nb % 2 == 0) {
        printf("C'est un nombre pair\n");
    } else {
        printf("C'est un nombre impair\n");
    }

    return 0;
}
