<?php
$pageTitle = 'Exercices & TP Exécutables | Portfolio Dorian JACQUES';
include __DIR__ . '/includes/header.php';

// Charge le fichier depuis exercices/ s'il existe, sinon utilise l'équivalent fourni
function loadExoCode(string $relativePath, string $fallback): string {
    $fullPath = __DIR__ . '/exercices/' . $relativePath;
    if (file_exists($fullPath)) {
        $content = file_get_contents($fullPath);
        if ($content !== false && trim($content) !== '') {
            return $content;
        }
    }
    return $fallback;
}

$exercices = [
    [
        'id' => 'pair_impair',
        'categorie' => 'bases',
        'badge' => 'Bases • Conditions',
        'titre' => '01. Nombre Pair ou Impair',
        'description' => 'Détermine si un entier saisi par l\'utilisateur est pair ou impair grâce au reste de la division euclidienne (modulo 2).',
        'files' => ['algo' => 'pair_impair.txt', 'cpp' => 'pair_impair.cpp', 'php' => 'pair_impair.php'],
        'codes' => [
            'algo' => loadExoCode('algo/pair_impair.txt', "Algorithme Pair_Impair\nVariables\n    n : Entier\nDébut\n    Ecrire(\"Entrez un nombre entier : \")\n    Lire(n)\n    Si (n MOD 2 = 0) Alors\n        Ecrire(n, \" est un nombre PAIR.\")\n    Sinon\n        Ecrire(n, \" est un nombre IMPAIR.\")\n    FinSi\nFin"),
            'cpp'  => loadExoCode('cpp/pair_impair.cpp', "#include <iostream>\nusing namespace std;\n\nint main() {\n    int n;\n    cout << \"Entrez un nombre entier : \";\n    cin >> n;\n    if (n % 2 == 0)\n        cout << n << \" est un nombre PAIR.\" << endl;\n    else\n        cout << n << \" est un nombre IMPAIR.\" << endl;\n    return 0;\n}"),
            'php'  => loadExoCode('php/pair_impair.php', "<?php\n\$n = 14;\nif (\$n % 2 === 0) {\n    echo \"\$n est un nombre PAIR.\";\n} else {\n    echo \"\$n est un nombre IMPAIR.\";\n}\n?>")
        ],
        'inputs' => [
            ['name' => 'n', 'label' => 'Nombre entier (n)', 'type' => 'number', 'value' => '14']
        ]
    ],
    [
        'id' => 'nombres_pairs',
        'categorie' => 'bases',
        'badge' => 'Bases • Boucles',
        'titre' => '02. Affichage des Nombres Pairs',
        'description' => 'Parcourt tous les entiers de 0 jusqu\'à une limite N et affiche uniquement les nombres pairs.',
        'files' => ['algo' => 'nombres_pairs.txt', 'cpp' => 'nombres_pairs.cpp', 'php' => 'nombres_pairs.php'],
        'codes' => [
            'algo' => loadExoCode('algo/nombres_pairs.txt', "Algorithme Nombres_Pairs\nVariables\n    i, max : Entier\nDébut\n    Ecrire(\"Afficher les nombres pairs jusqu'à : \")\n    Lire(max)\n    Pour i <- 0 à max Pas 2 Faire\n        Ecrire(i)\n    FinPour\nFin"),
            'cpp'  => loadExoCode('cpp/nombres_pairs.cpp', "#include <iostream>\nusing namespace std;\n\nint main() {\n    int max = 20;\n    for (int i = 0; i <= max; i += 2) {\n        cout << i << \" \";\n    }\n    cout << endl;\n    return 0;\n}"),
            'php'  => loadExoCode('php/nombres_pairs.php', "<?php\n\$max = 20;\nfor (\$i = 0; \$i <= \$max; \$i += 2) {\n    echo \$i . \" \";\n}\n?>")
        ],
        'inputs' => [
            ['name' => 'max', 'label' => 'Limite maximale (N)', 'type' => 'number', 'value' => '20']
        ]
    ],
    [
        'id' => 'table',
        'categorie' => 'bases',
        'badge' => 'Bases • Boucles',
        'titre' => '03. Table de Multiplication',
        'description' => 'Génère la table de multiplication complète (de 1 à 10) pour le nombre choisi.',
        'files' => ['algo' => 'table.txt', 'cpp' => 'table.cpp', 'php' => 'table.php'],
        'codes' => [
            'algo' => loadExoCode('algo/table.txt', "Algorithme Table_Multiplication\nVariables\n    n, i : Entier\nDébut\n    Ecrire(\"Entrez un nombre : \")\n    Lire(n)\n    Pour i <- 1 à 10 Faire\n        Ecrire(n, \" x \", i, \" = \", n * i)\n    FinPour\nFin"),
            'cpp'  => loadExoCode('cpp/table.cpp', "#include <iostream>\nusing namespace std;\n\nint main() {\n    int n;\n    cout << \"Entrez un nombre : \";\n    cin >> n;\n    for (int i = 1; i <= 10; i++) {\n        cout << n << \" x \" << i << \" = \" << n * i << endl;\n    }\n    return 0;\n}"),
            'php'  => loadExoCode('php/table.php', "<?php\n\$n = 7;\nfor (\$i = 1; \$i <= 10; \$i++) {\n    echo \"\$n x \$i = \" . (\$n * \$i) . \"\\n\";\n}\n?>")
        ],
        'inputs' => [
            ['name' => 'n', 'label' => 'Table du nombre', 'type' => 'number', 'value' => '7']
        ]
    ],
    [
        'id' => 'diviseurs',
        'categorie' => 'bases',
        'badge' => 'Bases • Arithmétique',
        'titre' => '04. Diviseurs d\'un Nombre',
        'description' => 'Recherche et liste l\'ensemble des diviseurs entiers positifs d\'un nombre donné.',
        'files' => ['algo' => 'diviseurs.txt', 'cpp' => 'diviseurs.cpp', 'php' => 'diviseurs.php'],
        'codes' => [
            'algo' => loadExoCode('algo/diviseurs.txt', "Algorithme Diviseurs\nVariables\n    n, i : Entier\nDébut\n    Ecrire(\"Entrez un entier positif : \")\n    Lire(n)\n    Pour i <- 1 à n Faire\n        Si (n MOD i = 0) Alors\n            Ecrire(i, \" est un diviseur de \", n)\n        FinSi\n    FinPour\nFin"),
            'cpp'  => loadExoCode('cpp/diviseurs.cpp', "#include <iostream>\nusing namespace std;\n\nint main() {\n    int n;\n    cout << \"Entrez un entier positif : \";\n    cin >> n;\n    cout << \"Diviseurs de \" << n << \" : \";\n    for (int i = 1; i <= n; i++) {\n        if (n % i == 0) cout << i << \" \";\n    }\n    cout << endl;\n    return 0;\n}"),
            'php'  => loadExoCode('php/diviseurs.php', "<?php\n\$n = 24;\n\$diviseurs = [];\nfor (\$i = 1; \$i <= \$n; \$i++) {\n    if (\$n % \$i === 0) \$diviseurs[] = \$i;\n}\necho \"Diviseurs de \$n : \" . implode(', ', \$diviseurs);\n?>")
        ],
        'inputs' => [
            ['name' => 'n', 'label' => 'Entier positif (n)', 'type' => 'number', 'value' => '24']
        ]
    ],
    [
        'id' => 'moyenne',
        'categorie' => 'tableaux',
        'badge' => 'Tableaux • Calculs',
        'titre' => '05. Calcul de Moyenne',
        'description' => 'Calcule la moyenne arithmétique d\'une série de notes et indique si la moyenne générale est validée.',
        'files' => ['algo' => 'moyenne.txt', 'cpp' => 'moyenne.cpp', 'php' => 'moyenne.php'],
        'codes' => [
            'algo' => loadExoCode('algo/moyenne.txt', "Algorithme Calcul_Moyenne\nVariables\n    i, n : Entier\n    note, somme, moyenne : Réel\nDébut\n    somme <- 0\n    Ecrire(\"Nombre de notes : \")\n    Lire(n)\n    Pour i <- 1 à n Faire\n        Ecrire(\"Note \", i, \" : \")\n        Lire(note)\n        somme <- somme + note\n    FinPour\n    moyenne <- somme / n\n    Ecrire(\"Moyenne = \", moyenne)\nFin"),
            'cpp'  => loadExoCode('cpp/moyenne.cpp', "#include <iostream>\n#include <vector>\nusing namespace std;\n\nint main() {\n    vector<double> notes = {14, 16.5, 11, 15};\n    double somme = 0;\n    for (double note : notes) somme += note;\n    cout << \"Moyenne : \" << somme / notes.size() << \" / 20\" << endl;\n    return 0;\n}"),
            'php'  => loadExoCode('php/moyenne.php', "<?php\n\$notes = [14, 16.5, 11, 15];\n\$moyenne = array_sum(\$notes) / count(\$notes);\necho \"Moyenne : \" . round(\$moyenne, 2) . \" / 20\";\n?>")
        ],
        'inputs' => [
            ['name' => 'notes', 'label' => 'Notes (séparées par des virgules)', 'type' => 'text', 'value' => '14, 16.5, 11, 15']
        ]
    ],
    [
        'id' => 'occurence',
        'categorie' => 'tableaux',
        'badge' => 'Tableaux • Recherche',
        'titre' => '06. Recherche d\'Occurrences',
        'description' => 'Compte combien de fois une valeur recherchée apparaît dans un tableau d\'éléments.',
        'files' => ['algo' => 'occurence.txt', 'cpp' => 'occurence.cpp', 'php' => 'occurence.php'],
        'codes' => [
            'algo' => loadExoCode('algo/occurence.txt', "Algorithme Nb_Occurrences\nVariables\n    tab[100] : Entier\n    n, i, cible, compteur : Entier\nDébut\n    compteur <- 0\n    Ecrire(\"Valeur recherchée : \")\n    Lire(cible)\n    Pour i <- 0 à n - 1 Faire\n        Si (tab[i] = cible) Alors\n            compteur <- compteur + 1\n        FinSi\n    FinPour\n    Ecrire(\"Nombre d'occurrences : \", compteur)\nFin"),
            'cpp'  => loadExoCode('cpp/occurence.cpp', "#include <iostream>\n#include <vector>\nusing namespace std;\n\nint main() {\n    vector<int> tab = {4, 7, 2, 7, 9, 7, 1};\n    int cible = 7, compteur = 0;\n    for (int x : tab) {\n        if (x == cible) compteur++;\n    }\n    cout << \"La valeur \" << cible << \" apparaît \" << compteur << \" fois.\" << endl;\n    return 0;\n}"),
            'php'  => loadExoCode('php/occurence.php', "<?php\n\$tab = [4, 7, 2, 7, 9, 7, 1];\n\$cible = 7;\n\$compteur = 0;\nforeach (\$tab as \$val) {\n    if (\$val == \$cible) \$compteur++;\n}\necho \"La valeur \$cible apparaît \$compteur fois.\";\n?>")
        ],
        'inputs' => [
            ['name' => 'liste', 'label' => 'Liste de valeurs (virgules)', 'type' => 'text', 'value' => '4, 7, 2, 7, 9, 7, 1'],
            ['name' => 'cible', 'label' => 'Valeur recherchée', 'type' => 'text', 'value' => '7']
        ]
    ],
    [
        'id' => 'equation1',
        'categorie' => 'maths',
        'badge' => 'Maths • Algèbre',
        'titre' => '07. Équation du 1er Degré (ax + b = 0)',
        'description' => 'Résout l\'équation linéaire ax + b = 0 en traitant les cas particuliers (a = 0, infinité de solutions ou impossible).',
        'files' => ['algo' => 'equation1.txt', 'cpp' => 'equation1.cpp', 'php' => 'equation.php'],
        'codes' => [
            'algo' => loadExoCode('algo/equation1.txt', "Algorithme Equation_1er_Degre\nVariables\n    a, b, x : Réel\nDébut\n    Ecrire(\"Entrez a et b pour ax + b = 0 : \")\n    Lire(a, b)\n    Si (a = 0) Alors\n        Si (b = 0) Alors\n            Ecrire(\"Infinité de solutions (R)\")\n        Sinon\n            Ecrire(\"Aucune solution\")\n        FinSi\n    Sinon\n        x <- -b / a\n        Ecrire(\"Solution unique : x = \", x)\n    FinSi\nFin"),
            'cpp'  => loadExoCode('cpp/equation1.cpp', "#include <iostream>\nusing namespace std;\n\nint main() {\n    double a, b;\n    cout << \"Entrez a et b : \";\n    cin >> a >> b;\n    if (a == 0) {\n        cout << (b == 0 ? \"Infinité de solutions\" : \"Aucune solution\") << endl;\n    } else {\n        cout << \"Solution : x = \" << (-b / a) << endl;\n    }\n    return 0;\n}"),
            'php'  => loadExoCode('php/equation.php', "<?php\n\$a = 4;\n\$b = -12;\nif (\$a == 0) {\n    echo (\$b == 0) ? \"Infinité de solutions\" : \"Aucune solution\";\n} else {\n    \$x = -\$b / \$a;\n    echo \"Solution : x = \$x\";\n}\n?>")
        ],
        'inputs' => [
            ['name' => 'a', 'label' => 'Coefficient a', 'type' => 'number', 'value' => '4'],
            ['name' => 'b', 'label' => 'Coefficient b', 'type' => 'number', 'value' => '-12']
        ]
    ],
    [
        'id' => 'equation2',
        'categorie' => 'maths',
        'badge' => 'Maths • Discriminant Δ',
        'titre' => '08. Équation du 2nd Degré (ax² + bx + c = 0)',
        'description' => 'Calcule le discriminant Δ = b² - 4ac et détermine les racines réelles (Δ < 0, Δ = 0 ou Δ > 0).',
        'files' => ['algo' => 'equation2.txt', 'cpp' => 'equation2.cpp', 'php' => 'equation2.php'],
        'codes' => [
            'algo' => loadExoCode('algo/equation2.txt', "Algorithme Equation_2nd_Degre\nVariables\n    a, b, c, delta, x1, x2 : Réel\nDébut\n    Lire(a, b, c)\n    delta <- b*b - 4*a*c\n    Si (delta < 0) Alors\n        Ecrire(\"Aucune solution réelle\")\n    SinonSi (delta = 0) Alors\n        x1 <- -b / (2*a)\n        Ecrire(\"Solution double : x0 = \", x1)\n    Sinon\n        x1 <- (-b - Racine(delta)) / (2*a)\n        x2 <- (-b + Racine(delta)) / (2*a)\n        Ecrire(\"Deux solutions : x1 = \", x1, \" et x2 = \", x2)\n    FinSi\nFin"),
            'cpp'  => loadExoCode('cpp/equation2.cpp', "#include <iostream>\n#include <cmath>\nusing namespace std;\n\nint main() {\n    double a, b, c;\n    cin >> a >> b >> c;\n    double delta = b * b - 4 * a * c;\n    if (delta < 0) cout << \"Aucune solution réelle\" << endl;\n    else if (delta == 0) cout << \"Solution unique : \" << -b / (2 * a) << endl;\n    else {\n        cout << \"x1 = \" << (-b - sqrt(delta)) / (2 * a) << endl;\n        cout << \"x2 = \" << (-b + sqrt(delta)) / (2 * a) << endl;\n    }\n    return 0;\n}"),
            'php'  => loadExoCode('php/equation2.php', "<?php\n\$a = 1; \$b = -5; \$c = 6;\n\$delta = \$b * \$b - 4 * \$a * \$c;\nif (\$delta < 0) {\n    echo \"Aucune solution réelle (Delta = \$delta)\";\n} elseif (\$delta == 0) {\n    echo \"Solution double : x0 = \" . (-\$b / (2 * \$a));\n} else {\n    \$x1 = (-\$b - sqrt(\$delta)) / (2 * \$a);\n    \$x2 = (-\$b + sqrt(\$delta)) / (2 * \$a);\n    echo \"Delta = \$delta | x1 = \$x1 ; x2 = \$x2\";\n}\n?>")
        ],
        'inputs' => [
            ['name' => 'a', 'label' => 'a (x²)', 'type' => 'number', 'value' => '1'],
            ['name' => 'b', 'label' => 'b (x)', 'type' => 'number', 'value' => '-5'],
            ['name' => 'c', 'label' => 'c', 'type' => 'number', 'value' => '6']
        ]
    ],
    [
        'id' => 'prix',
        'categorie' => 'gestion',
        'badge' => 'Gestion • Facturation',
        'titre' => '09. Calcul de Prix TTC & Remise',
        'description' => 'Calcule le montant total HT, applique une remise éventuelle et calcule la TVA ainsi que le prix final TTC.',
        'files' => ['algo' => 'prix.txt', 'cpp' => 'prix.cpp', 'php' => 'prix.php'],
        'codes' => [
            'algo' => loadExoCode('algo/prix.txt', "Algorithme Calcul_Prix_TTC\nVariables\n    prixHT, qte, tva, remise, totalHT, totalTTC : Réel\nDébut\n    Lire(prixHT, qte, tva, remise)\n    totalHT <- (prixHT * qte) * (1 - remise / 100)\n    totalTTC <- totalHT * (1 + tva / 100)\n    Ecrire(\"Total HT remisé : \", totalHT, \" € | Total TTC : \", totalTTC, \" €\")\nFin"),
            'cpp'  => loadExoCode('cpp/prix.cpp', "#include <iostream>\nusing namespace std;\n\nint main() {\n    double prixHT = 120, tva = 20, remise = 10;\n    int qte = 3;\n    double htNet = (prixHT * qte) * (1 - remise / 100.0);\n    double ttc = htNet * (1 + tva / 100.0);\n    cout << \"Total TTC : \" << ttc << \" EUR\" << endl;\n    return 0;\n}"),
            'php'  => loadExoCode('php/prix.php', "<?php\n\$prixHT = 120; \$qte = 3; \$tva = 20; \$remise = 10;\n\$htNet = (\$prixHT * \$qte) * (1 - \$remise / 100);\n\$ttc = \$htNet * (1 + \$tva / 100);\necho \"Total HT : \" . round(\$htNet, 2) . \" € | Total TTC : \" . round(\$ttc, 2) . \" €\";\n?>")
        ],
        'inputs' => [
            ['name' => 'prixHT', 'label' => 'Prix unitaire HT (€)', 'type' => 'number', 'value' => '120'],
            ['name' => 'qte', 'label' => 'Quantité', 'type' => 'number', 'value' => '3'],
            ['name' => 'tva', 'label' => 'TVA (%)', 'type' => 'number', 'value' => '20'],
            ['name' => 'remise', 'label' => 'Remise (%)', 'type' => 'number', 'value' => '10']
        ]
    ],
    [
        'id' => 'le_temps',
        'categorie' => 'gestion',
        'badge' => 'Conversions • Division entière',
        'titre' => '10. Conversion du Temps (Secondes → H/M/S)',
        'description' => 'Convertit une durée exprimée en secondes en heures, minutes et secondes restantes.',
        'files' => ['algo' => 'Le_temps.txt', 'cpp' => 'Le_temps.cpp', 'php' => 'Le_temps.php'],
        'codes' => [
            'algo' => loadExoCode('algo/Le_temps.txt', "Algorithme Conversion_Temps\nVariables\n    totalSec, h, m, s : Entier\nDébut\n    Ecrire(\"Durée en secondes : \")\n    Lire(totalSec)\n    h <- totalSec DIV 3600\n    m <- (totalSec MOD 3600) DIV 60\n    s <- totalSec MOD 60\n    Ecrire(h, \"h \", m, \"min \", s, \"s\")\nFin"),
            'cpp'  => loadExoCode('cpp/Le_temps.cpp', "#include <iostream>\nusing namespace std;\n\nint main() {\n    int totalSec = 3725;\n    int h = totalSec / 3600;\n    int m = (totalSec % 3600) / 60;\n    int s = totalSec % 60;\n    cout << h << \"h \" << m << \"min \" << s << \"s\" << endl;\n    return 0;\n}"),
            'php'  => loadExoCode('php/Le_temps.php', "<?php\n\$totalSec = 3725;\n\$h = intdiv(\$totalSec, 3600);\n\$m = intdiv(\$totalSec % 3600, 60);\n\$s = \$totalSec % 60;\necho \"\$totalSec secondes = {\$h}h {\$m}min {\$s}s\";\n?>")
        ],
        'inputs' => [
            ['name' => 'secondes', 'label' => 'Durée totale en secondes', 'type' => 'number', 'value' => '3725']
        ]
    ],
    [
        'id' => 'rectangle',
        'categorie' => 'maths',
        'badge' => 'Géométrie • Fonctions',
        'titre' => '11. Périmètre & Aire d\'un Rectangle',
        'description' => 'Calcule le périmètre et la surface d\'un rectangle à partir de sa longueur et de sa largeur.',
        'files' => ['algo' => 'rectangle.txt', 'cpp' => 'rectangle.cpp', 'php' => 'rectangle.php'],
        'codes' => [
            'algo' => loadExoCode('algo/rectangle.txt', "Algorithme Rectangle\nVariables\n    L, l, perimetre, aire : Réel\nDébut\n    Lire(L, l)\n    perimetre <- 2 * (L + l)\n    aire <- L * l\n    Ecrire(\"Périmètre = \", perimetre, \" | Aire = \", aire)\nFin"),
            'cpp'  => loadExoCode('cpp/rectangle.cpp', "#include <iostream>\nusing namespace std;\n\nint main() {\n    double L = 12, l = 5;\n    cout << \"Périmètre : \" << 2 * (L + l) << endl;\n    cout << \"Aire : \" << L * l << endl;\n    return 0;\n}"),
            'php'  => loadExoCode('php/rectangle.php', "<?php\n\$longueur = 12;\n\$largeur = 5;\n\$perimetre = 2 * (\$longueur + \$largeur);\n\$aire = \$longueur * \$largeur;\necho \"Périmètre : \$perimetre | Aire : \$aire\";\n?>")
        ],
        'inputs' => [
            ['name' => 'longueur', 'label' => 'Longueur (L)', 'type' => 'number', 'value' => '12'],
            ['name' => 'largeur', 'label' => 'Largeur (l)', 'type' => 'number', 'value' => '5']
        ]
    ],
    [
        'id' => 'salaire',
        'categorie' => 'gestion',
        'badge' => 'Gestion • Paie',
        'titre' => '12. Calcul de Salaire Brut & Net',
        'description' => 'Calcule le salaire brut mensuel selon le volume horaire et le taux horaire, puis déduit les cotisations sociales.',
        'files' => ['algo' => 'salaire.txt', 'cpp' => 'salaire.cpp', 'php' => 'salaire.php'],
        'codes' => [
            'algo' => loadExoCode('algo/salaire.txt', "Algorithme Calcul_Salaire\nVariables\n    heures, taux, charges, brut, net : Réel\nDébut\n    Lire(heures, taux, charges)\n    brut <- heures * taux\n    net <- brut * (1 - charges / 100)\n    Ecrire(\"Salaire Brut : \", brut, \" € | Salaire Net : \", net, \" €\")\nFin"),
            'cpp'  => loadExoCode('cpp/salaire.cpp', "#include <iostream>\nusing namespace std;\n\nint main() {\n    double heures = 151.67, taux = 12.50, charges = 22.0;\n    double brut = heures * taux;\n    double net = brut * (1 - charges / 100.0);\n    cout << \"Brut : \" << brut << \" EUR | Net : \" << net << \" EUR\" << endl;\n    return 0;\n}"),
            'php'  => loadExoCode('php/salaire.php', "<?php\n\$heures = 151.67; \$taux = 12.50; \$charges = 22;\n\$brut = \$heures * \$taux;\n\$net = \$brut * (1 - \$charges / 100);\necho \"Salaire Brut : \" . round(\$brut, 2) . \" € | Salaire Net : \" . round(\$net, 2) . \" €\";\n?>")
        ],
        'inputs' => [
            ['name' => 'heures', 'label' => 'Heures travaillées', 'type' => 'number', 'value' => '151.67'],
            ['name' => 'taux', 'label' => 'Taux horaire brut (€)', 'type' => 'number', 'value' => '12.50'],
            ['name' => 'charges', 'label' => 'Cotisations (%)', 'type' => 'number', 'value' => '22']
        ]
    ]
];
?>

<section class="page-banner">
    <div class="container">
        <span class="tag">Algorithmique & Programmation • BTS SIO</span>
        <h1>Exercices Exécutables (Algo, C++, PHP)</h1>
        <p>Sélectionnez un langage sur chaque exercice pour consulter le code source et l'exécuter directement en ligne.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <!-- Filtres par catégorie -->
        <div class="filter-bar" id="exoFilters">
            <button type="button" class="filter-btn active" data-filter="all">Tous les exercices (12)</button>
            <button type="button" class="filter-btn" data-filter="bases">Bases & Boucles</button>
            <button type="button" class="filter-btn" data-filter="tableaux">Tableaux & Recherche</button>
            <button type="button" class="filter-btn" data-filter="maths">Maths & Équations</button>
            <button type="button" class="filter-btn" data-filter="gestion">Gestion & Conversions</button>
        </div>

        <div class="exo-list" id="exoContainer">
            <?php foreach ($exercices as $exo): ?>
                <article class="card exo-card" data-category="<?= htmlspecialchars($exo['categorie']) ?>" data-exo-id="<?= htmlspecialchars($exo['id']) ?>">
                    <div class="exo-top-bar">
                        <div>
                            <span class="tag"><?= htmlspecialchars($exo['badge']) ?></span>
                            <h3 style="margin-top: 0.45rem;"><?= htmlspecialchars($exo['titre']) ?></h3>
                        </div>

                        <!-- Sélecteur de langage (Algo / C++ / PHP) -->
                        <div class="lang-tabs" role="tablist">
                            <button type="button" class="lang-tab active" data-lang="algo">Algo</button>
                            <button type="button" class="lang-tab" data-lang="cpp">C++</button>
                            <button type="button" class="lang-tab" data-lang="php">PHP</button>
                        </div>
                    </div>

                    <p><?= htmlspecialchars($exo['description']) ?></p>

                    <div class="exo-split">
                        <!-- Colonne Gauche : Code source dans le langage choisi -->
                        <div class="exo-code-panel">
                            <div class="code-toolbar">
                                <span class="code-filename" id="fname-<?= htmlspecialchars($exo['id']) ?>">
                                    📄 <?= htmlspecialchars($exo['files']['algo']) ?>
                                </span>
                                <div class="tp-actions">
                                    <button type="button" class="btn-small copy-exo-btn">📋 Copier</button>
                                    <button type="button" class="btn-small download-exo-btn">⬇ Télécharger</button>
                                </div>
                            </div>
                            <pre class="tp-code-box"><code id="code-<?= htmlspecialchars($exo['id']) ?>"><?= htmlspecialchars($exo['codes']['algo']) ?></code></pre>
                        </div>

                        <!-- Colonne Droite : Exécution interactive directe -->
                        <div class="exo-run-panel">
                            <h4>▶ Exécuter le programme</h4>
                            <div class="exo-inputs">
                                <?php foreach ($exo['inputs'] as $inp): ?>
                                    <div class="form-group" style="margin-bottom: 0.65rem;">
                                        <label><?= htmlspecialchars($inp['label']) ?></label>
                                        <input
                                            type="<?= htmlspecialchars($inp['type']) ?>"
                                            step="any"
                                            class="exo-input-field"
                                            data-param="<?= htmlspecialchars($inp['name']) ?>"
                                            value="<?= htmlspecialchars($inp['value']) ?>"
                                        >
                                    </div>
                                <?php endforeach; ?>
                            </div>

                            <button type="button" class="btn btn-primary full-width run-exo-btn">
                                ▶ Lancer l'exécution (<span class="active-lang-label">Algo</span>)
                            </button>

                            <div class="exo-console">
                                <div class="exo-console-cmd" id="cmd-<?= htmlspecialchars($exo['id']) ?>">
                                    $ algo-runner <?= htmlspecialchars($exo['files']['algo']) ?>
                                </div>
                                <pre class="exo-console-out" id="out-<?= htmlspecialchars($exo['id']) ?>">Cliquez sur « Lancer l'exécution » pour tester...</pre>
                            </div>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<script>
const EXERCICES_DATA = <?= json_encode($exercices, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE) ?>;
const exoMap = {};
EXERCICES_DATA.forEach(item => { exoMap[item.id] = item; });

// Moteur d'exécution pour chacun des 12 exercices
function executeExercice(id, params) {
    switch (id) {
        case 'pair_impair': {
            const n = parseInt(params.n, 10);
            if (isNaN(n)) return 'Erreur : veuillez saisir un nombre entier valide.';
            return `Entrez un nombre entier : ${n}\n=> ${n} est un nombre ${n % 2 === 0 ? 'PAIR' : 'IMPAIR'}.`;
        }
        case 'nombres_pairs': {
            const max = parseInt(params.max, 10);
            if (isNaN(max) || max < 0) return 'Erreur : entrez un entier positif.';
            const res = [];
            for (let i = 0; i <= max; i += 2) res.push(i);
            return `Nombres pairs de 0 à ${max} (${res.length} valeurs) :\n${res.join(' ')}`;
        }
        case 'table': {
            const n = parseFloat(params.n);
            if (isNaN(n)) return 'Erreur : nombre invalide.';
            const lines = [`Table de multiplication de ${n} :`];
            for (let i = 1; i <= 10; i++) {
                lines.push(`${n} x ${i} = ${Number((n * i).toFixed(4))}`);
            }
            return lines.join('\n');
        }
        case 'diviseurs': {
            const n = parseInt(params.n, 10);
            if (isNaN(n) || n <= 0) return 'Erreur : entrez un entier strictement positif.';
            const divs = [];
            for (let i = 1; i <= n; i++) {
                if (n % i === 0) divs.push(i);
            }
            return `Diviseurs de ${n} (${divs.length} trouvés) :\n${divs.join(', ')}`;
        }
        case 'moyenne': {
            const notes = params.notes.split(/[,;\s]+/).map(Number).filter(v => !isNaN(v));
            if (notes.length === 0) return 'Erreur : saisissez au moins une note valide.';
            const sum = notes.reduce((a, b) => a + b, 0);
            const avg = sum / notes.length;
            const min = Math.min(...notes);
            const max = Math.max(...notes);
            const mention = avg >= 16 ? 'Très Bien' : avg >= 14 ? 'Bien' : avg >= 12 ? 'Assez Bien' : avg >= 10 ? 'Admis' : 'Ajourné';
            return `Notes analysées (${notes.length}) : ${notes.join(' | ')}\nMoyenne générale : ${avg.toFixed(2)} / 20\nNote min : ${min} | Note max : ${max}\nRésultat : ${mention}`;
        }
        case 'occurence': {
            const items = params.liste.split(/[,;\s]+/).map(s => s.trim()).filter(Boolean);
            const cible = params.cible.trim();
            if (items.length === 0 || cible === '') return 'Erreur : remplissez la liste et la valeur recherchée.';
            const positions = [];
            items.forEach((val, idx) => { if (val === cible) positions.push(idx); });
            return `Tableau : [${items.join(', ')}]\nValeur recherchée : "${cible}"\nNombre d'occurrences : ${positions.length}` +
                   (positions.length > 0 ? `\nIndex trouvés : ${positions.join(', ')}` : '');
        }
        case 'equation1': {
            const a = parseFloat(params.a), b = parseFloat(params.b);
            if (isNaN(a) || isNaN(b)) return 'Erreur : coefficients invalides.';
            let out = `Équation : (${a})x + (${b}) = 0\n`;
            if (a === 0) {
                out += (b === 0) ? '=> Infinité de solutions (tout réel x est solution).' : '=> Aucune solution (équation impossible).';
            } else {
                const x = -b / a;
                out += `=> Solution unique : x = ${Number(x.toFixed(4))}`;
            }
            return out;
        }
        case 'equation2': {
            const a = parseFloat(params.a), b = parseFloat(params.b), c = parseFloat(params.c);
            if (isNaN(a) || isNaN(b) || isNaN(c)) return 'Erreur : coefficients invalides.';
            if (a === 0) return executeExercice('equation1', { a: b, b: c });
            const delta = b * b - 4 * a * c;
            let out = `Équation : (${a})x² + (${b})x + (${c}) = 0\nDiscriminant Δ = ${Number(delta.toFixed(4))}\n`;
            if (delta < 0) {
                out += '=> Δ < 0 : Aucune solution réelle.';
            } else if (delta === 0) {
                const x0 = -b / (2 * a);
                out += `=> Δ = 0 : Solution double x0 = ${Number(x0.toFixed(4))}`;
            } else {
                const x1 = (-b - Math.sqrt(delta)) / (2 * a);
                const x2 = (-b + Math.sqrt(delta)) / (2 * a);
                out += `=> Δ > 0 : Deux solutions réelles :\n   x1 = ${Number(x1.toFixed(4))}\n   x2 = ${Number(x2.toFixed(4))}`;
            }
            return out;
        }
        case 'prix': {
            const ht = parseFloat(params.prixHT), qte = parseFloat(params.qte);
            const tva = parseFloat(params.tva), rem = parseFloat(params.remise);
            if ([ht, qte, tva, rem].some(isNaN)) return 'Erreur : valeurs numériques invalides.';
            const brutHT = ht * qte;
            const montantRemise = brutHT * (rem / 100);
            const netHT = brutHT - montantRemise;
            const montantTVA = netHT * (tva / 100);
            const ttc = netHT + montantTVA;
            return `Total HT brut : ${brutHT.toFixed(2)} €\nRemise (${rem}%) : -${montantRemise.toFixed(2)} €\nTotal HT net : ${netHT.toFixed(2)} €\nTVA (${tva}%) : +${montantTVA.toFixed(2)} €\n=> Total TTC à payer : ${ttc.toFixed(2)} €`;
        }
        case 'le_temps': {
            const total = parseInt(params.secondes, 10);
            if (isNaN(total) || total < 0) return 'Erreur : entrez un nombre de secondes positif.';
            const h = Math.floor(total / 3600);
            const m = Math.floor((total % 3600) / 60);
            const s = total % 60;
            return `${total} secondes correspondent à :\n=> ${h} heure(s), ${m} minute(s) et ${s} seconde(s)`;
        }
        case 'rectangle': {
            const L = parseFloat(params.longueur), l = parseFloat(params.largeur);
            if (isNaN(L) || isNaN(l) || L <= 0 || l <= 0) return 'Erreur : dimensions invalides.';
            const perim = 2 * (L + l);
            const aire = L * l;
            return `Dimensions : Longueur = ${L} | Largeur = ${l}\n=> Périmètre = ${Number(perim.toFixed(4))}\n=> Aire (Surface) = ${Number(aire.toFixed(4))}`;
        }
        case 'salaire': {
            const h = parseFloat(params.heures), taux = parseFloat(params.taux), ch = parseFloat(params.charges);
            if ([h, taux, ch].some(isNaN)) return 'Erreur : valeurs invalides.';
            const brut = h * taux;
            const retenue = brut * (ch / 100);
            const net = brut - retenue;
            return `Volume : ${h}h à ${taux.toFixed(2)} €/h\nSalaire Brut : ${brut.toFixed(2)} €\nCotisations (${ch}%) : -${retenue.toFixed(2)} €\n=> Salaire Net estimé : ${net.toFixed(2)} €`;
        }
        default:
            return 'Exercice exécuté.';
    }
}

// Gestion des cartes (Changement de langage, Exécution, Copie, Téléchargement)
document.querySelectorAll('.exo-card').forEach(card => {
    const id = card.dataset.exoId;
    const data = exoMap[id];
    let currentLang = 'algo';

    const codeEl = document.getElementById(`code-${id}`);
    const fnameEl = document.getElementById(`fname-${id}`);
    const cmdEl = document.getElementById(`cmd-${id}`);
    const outEl = document.getElementById(`out-${id}`);
    const runLangLabel = card.querySelector('.active-lang-label');

    function updateLangUI(lang) {
        currentLang = lang;
        const file = data.files[lang];
        codeEl.textContent = data.codes[lang];
        fnameEl.textContent = `📄 ${file}`;

        const labelText = lang === 'algo' ? 'Algo' : lang === 'cpp' ? 'C++' : 'PHP';
        runLangLabel.textContent = labelText;

        if (lang === 'algo') cmdEl.textContent = `$ algo-runner ${file}`;
        if (lang === 'cpp')  cmdEl.textContent = `$ g++ ${file} -o prog && ./prog`;
        if (lang === 'php')  cmdEl.textContent = `$ php ${file}`;
    }

    card.querySelectorAll('.lang-tab').forEach(tab => {
        tab.addEventListener('click', () => {
            card.querySelectorAll('.lang-tab').forEach(t => t.classList.remove('active'));
            tab.classList.add('active');
            updateLangUI(tab.dataset.lang);
        });
    });

    card.querySelector('.run-exo-btn').addEventListener('click', () => {
        const params = {};
        card.querySelectorAll('.exo-input-field').forEach(inp => {
            params[inp.dataset.param] = inp.value;
        });
        outEl.textContent = executeExercice(id, params);
    });

    card.querySelector('.copy-exo-btn').addEventListener('click', btnEvent => {
        navigator.clipboard.writeText(data.codes[currentLang]).then(() => {
            const btn = btnEvent.currentTarget;
            const old = btn.textContent;
            btn.textContent = '✅ Copié';
            setTimeout(() => { btn.textContent = old; }, 1800);
        });
    });

    card.querySelector('.download-exo-btn').addEventListener('click', () => {
        const blob = new Blob([data.codes[currentLang]], { type: 'text/plain;charset=utf-8' });
        const url = URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = data.files[currentLang];
        document.body.appendChild(a);
        a.click();
        a.remove();
        URL.revokeObjectURL(url);
    });
});

// Filtrage par catégorie
document.querySelectorAll('#exoFilters .filter-btn').forEach(btn => {
    btn.addEventListener('click', () => {
        document.querySelectorAll('#exoFilters .filter-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        const filter = btn.dataset.filter;
        document.querySelectorAll('.exo-card').forEach(card => {
            card.style.display = (filter === 'all' || card.dataset.category === filter) ? 'block' : 'none';
        });
    });
});
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>