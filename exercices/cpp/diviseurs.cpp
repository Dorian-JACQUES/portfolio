#include <stdio.h>
int main (){
    int nb, div;
    printf("Donner un nombre entier :");
    scanf("%d", &nb);
    for (div = 1 ; div <= nb ; div ++){
        if (nb % div ==0){
            printf("Diviseur : %d", div);
        }
    }
    return 0;
}
