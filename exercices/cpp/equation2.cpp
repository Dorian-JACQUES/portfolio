#include <stdio.h>
#include <math.h>

int main() {
    float a, b, c, x, d, x1, x2;

    printf("Donner le premier coeff : ");
    scanf("%f", &a);
    printf("Donner le deuxieme coeff : ");
    scanf("%f", &b);
    printf("Donner le troisieme coeff : ");
    scanf("%f", &c);

    if (a == 0) {
        if (b == 0) {
            if (c == 0) {
                printf("Ens solution est R\n");
            } else {
                printf("Ens solution vide\n");
            }
        } else {
            x = -c / b;
            printf("La solution est : %f\n", x);
        }
    } else {
        d = b * b - 4 * a * c;
        if (d > 0) {
            x1 = (-b + sqrt(d)) / (2 * a);
            x2 = (-b - sqrt(d)) / (2 * a);
            printf("Premiere solution : %f\n", x1);
            printf("Deuxieme solution : %f\n", x2);
        } else if (d == 0) {
            x = -b / (2 * a);
            printf("Solution double : %f\n", x);
        } else {
            printf("Pas de solution\n");
        }
    }

    return 0;
}
