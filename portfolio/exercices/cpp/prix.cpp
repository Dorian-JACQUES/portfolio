#include <stdio.h>

int main() {
    float tabprix[10];
    float prixmin, prixmax, moy, mediane, somme;
    int i;

    // saisir et stocker les prix dans le tableau tabprix
    for (i = 0; i < 10; i++) {
        printf("Saisir le prix %d : ", i + 1);
        scanf("%f", &tabprix[i]);
    }

    // on détermine le prix min, max et moyen
    somme = 0;
    prixmin = tabprix[0];
    prixmax = tabprix[0];
    for (i = 0; i < 10; i++) {
        if (tabprix[i] < prixmin) {
            prixmin = tabprix[i];
        }
        if (tabprix[i] > prixmax) {
            prixmax = tabprix[i];
        }
        somme = somme + tabprix[i];
    }

    // on calcule la mediane et la moyenne
    moy = somme / 10;
    mediane = (prixmin + prixmax) / 2;

    // on affiche les résultats
    printf("Le prix min est de : %.2f\n", prixmin);
    printf("Le prix max est de : %.2f\n", prixmax);
    printf("La moyenne des prix est de : %.2f\n", moy);
    printf("La mediane des prix est de : %.2f\n", mediane);

    return 0;
}
