#include <stdio.h>
#include <math.h>
 
int main() {
    float a, b, c, d, x, x1, x2;
    printf("Donner les 3 coefficients : ");
    scanf("%f %f %f", &a, &b, &c);
    if (a == 0){
    	if(b == 0){
    		if(c == 0){
    			printf("ensemble des solutions R\n");
			} else {
				printf("ensemble des solutions est vide\n");
			}
		} else{
			x= -c/b;
			printf("solution:%f",x);
		}
	} else {
		d= b*b-4*a*c;
		if (d>0){
			x1 = (-b-sqrt(d))/2*a;
			x2 = (-b+sqrt(d))/2*a;
			printf("Premiere solution : %f", x1);
            printf("Deuxieme solution : %f", x2);
		} else if(d == 0){
			x=-b/2*a;
			printf("solution x:%f",x);
		}else{
			printf("pas de solution\n");
		}
	}
	return 0;
}
