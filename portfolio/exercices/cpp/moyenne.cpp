#include <stdio.h>

int main() {
    float n1, n2, n3, s, m;

    printf("Note 1 : ");
    scanf("%f", &n1);
    printf("Note 2 : ");
    scanf("%f", &n2);
    printf("Note 3 : ");
    scanf("%f", &n3);

    s = n1 + n2 + n3;
    m = s / 3.0;

    printf("La moyenne est : %.2f\n", m);
    return 0;
}
