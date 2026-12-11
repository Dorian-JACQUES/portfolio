<?php
// Informations générales du profil
$profil = [
    'nom' => 'Dorian JACQUES',
    'titre' => 'Étudiant BTS SIO SISR — Technicien Support & Réseaux',
    'ecole' => 'MediaSchool IRIS, Paris 17e',
    'ville' => 'Chaumontel (95270)',
    'mobilite' => 'Île-de-France (Permis B)',
    'email' => 'dorian.jacques2007@gmail.com',
    'telephone' => '06 71 69 99 67',
    'telephone_lien' => '+33671699967',
    'github' => 'https://github.com/Dorian-JACQUES',
    'linkedin' => 'https://www.linkedin.com/in/dorian-jacques-4210a6373/',
    'cv_path' => 'assets/CV_JACQUES_DORIAN_BTS_SIO_SISR.pdf',
    'rythme' => '3 jours en entreprise / 2 jours à l\'école',
    'statut' => 'Recherche Alternance (3j entreprise / 2j école) • BTS SIO SISR (2026 - 2028)'
];

// Informations sur l'école (MediaSchool IRIS Paris 17e)
$ecoleInfo = [
    'nom' => 'MediaSchool IRIS — Campus Paris 17e',
    'groupe' => 'Membre du groupe MediaSchool (École supérieure privée d\'informatique et du numérique)',
    'adresse' => '6-8 Impasse des 2 Cousins, 75017 Paris',
    'telephone' => '01 44 01 86 70',
    'site_web' => 'https://ecoleiris.fr/campus/paris',
    'transports' => [
        'Métro : Ligne 3 (Porte de Champerret / Pereire)',
        'RER : Ligne C (Pereire - Levallois)',
        'Bus : Lignes 84, 92, 93, 163, 164, PC1, PC3'
    ],
    'map_embed_url' => 'https://maps.google.com/maps?q=6-8%20Impasse%20des%202%20Cousins,%2075017%20Paris&t=&z=16&ie=UTF8&iwloc=&output=embed',
    'map_external_url' => 'https://www.google.com/maps/search/?api=1&query=6-8+Impasse+des+2+Cousins+75017+Paris'
];

// Expériences professionnelles et missions détaillées
$missions = [
    [
        'categorie' => 'systeme',
        'badge' => 'Systèmes & Support',
        'entreprise' => 'Vulcain Engineering Group',
        'poste' => 'Stagiaire Support Informatique',
        'periode' => 'Mai - Juil. 2025 & Oct. - Déc. 2025',
        'titre' => 'Administration Active Directory & Support GLPI (N1 à N3)',
        'resume' => 'Gestion complète du cycle de vie des comptes utilisateurs, résolution d\'incidents critiques et assistance technique multi-niveaux.',
        'contexte' => 'Au sein du service informatique de Vulcain Engineering Group, intervention sur le support utilisateurs et l\'administration quotidienne de l\'annuaire d\'entreprise.',
        'actions' => [
            'Traitement, qualification et résolution des tickets d\'incidents (Niveaux 1, 2 et 3) sous GLPI.',
            'Création, modification et gestion des droits d\'accès et groupes de sécurité dans Active Directory.',
            'Attribution et suivi du parc informatique via la plateforme Simus.',
            'Diagnostic matériel avancé et réparation physique des postes de travail.'
        ],
        'outils' => ['Active Directory', 'GLPI', 'Simus', 'Windows 10/11', 'Support N1-N3']
    ],
    [
        'categorie' => 'reseau',
        'badge' => 'Déploiement & Réseau',
        'entreprise' => 'Vulcain Engineering Group',
        'poste' => 'Stagiaire Support Informatique',
        'periode' => '2025',
        'titre' => 'Migration de domaines & Déploiement de postes',
        'resume' => 'Préparation industrielle de postes de travail et bascule sécurisée des machines vers de nouveaux domaines et infrastructures réseau.',
        'contexte' => 'Accompagnement des évolutions d\'infrastructure nécessitant le changement de domaine et l\'intégration de nouveaux collaborateurs.',
        'actions' => [
            'Préparation, masterisation et configuration logicielle des postes avant remise aux utilisateurs.',
            'Bascule de postes existants vers de nouveaux domaines Active Directory et segments réseau.',
            'Vérification de la connectivité réseau, des lecteurs partagés et des stratégies de groupe (GPO).'
        ],
        'outils' => ['Migration Domaine', 'Réseau TCP/IP', 'Déploiement OS', 'GPO']
    ],
    [
        'categorie' => 'reseau',
        'badge' => 'Infrastructure & Réseau',
        'entreprise' => 'CARAC',
        'poste' => 'Stagiaire Informatique',
        'periode' => 'Juin - Juil. 2024',
        'titre' => 'Déploiement réseau & Déménagement d\'agences IT',
        'resume' => 'Configuration IP des équipements, raccordement réseau et réinstallation complète de l\'infrastructure lors de transferts d\'agences.',
        'contexte' => 'Stage informatique au sein de la mutuelle CARAC axé sur la continuité de service matérielle et réseau des agences.',
        'actions' => [
            'Configuration de l\'adressage IP des postes de travail et brassage / raccordement réseau.',
            'Logistique IT complète : démontage, transport sécurisé et réinstallation des infrastructures d\'agences.',
            'Tests de validation réseau et remise en service opérationnelle pour les conseillers.'
        ],
        'outils' => ['Adressage IP', 'Brassage Réseau', 'Infrastructure IT', 'Logistique']
    ],
    [
        'categorie' => 'hardware',
        'badge' => 'Hardware & Parc',
        'entreprise' => 'CARAC',
        'poste' => 'Stagiaire Informatique',
        'periode' => 'Juin - Juil. 2024',
        'titre' => 'Maintenance Hardware & Gestion de stock informatique',
        'resume' => 'Diagnostic de pannes matérielles, upgrade de composants et tenue d\'un inventaire rigoureux du matériel IT.',
        'contexte' => 'Maintien en condition opérationnelle du parc matériel et optimisation de la traçabilité des équipements.',
        'actions' => [
            'Diagnostic de pannes matérielles, remplacement de composants et upgrade (RAM, SSD) des PC.',
            'Gestion de stock : inventaire rigoureux, étiquetage et suivi des entrées/sorties du matériel.',
            'Montage et tests de stabilité matérielle des postes.'
        ],
        'outils' => ['Diagnostic Hardware', 'Upgrade PC', 'Inventaire & Stock', 'Maintenance']
    ]
];