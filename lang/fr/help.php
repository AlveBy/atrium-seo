<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.

/*
 * The built-in help of the SEO module's pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/seo',

    'groups' => [
        'seo' => 'Ce que voient les moteurs de recherche : titres et descriptions, redirections, adresses introuvables et une vérification de chaque page.',
    ],

    'pages' => [
        'seo_issues' => [
            'summary' => 'Les problèmes trouvés sur les pages publiques : pas de titre, descriptions en double, liens cassés, images trop lourdes.',
            'about' => 'La vérification parcourt chaque page publique du site dans chaque langue et liste une ligne par page et par problème. Chaque ligne mène au formulaire de l’enregistrement à corriger. La vérification se relance à l’ouverture de la liste si le contenu a changé ou si le dernier passage date de plus d’une heure.',
            'steps' => [
                'Cliquez sur le nom d’un problème pour ne voir que ce type.',
                'Cliquez sur la page pour ouvrir le formulaire de son enregistrement et la corriger là.',
                'Revenez à la liste : les problèmes corrigés disparaissent après le passage suivant.',
            ],
            'empty' => 'Les problèmes que la vérification trouve sur les pages publiques apparaissent ici. Une liste vide après un passage signifie qu’aucun n’a été trouvé.',
            'related' => ['seo_templates', 'seo_pages', 'seo_redirects'],
        ],
        'seo_redirects' => [
            'summary' => 'Les anciennes adresses qui envoient visiteurs et moteurs de recherche vers les nouvelles, avec le nombre de visites.',
            'about' => 'Une redirection envoie une ancienne adresse vers une nouvelle : 301 quand la page a déménagé pour de bon, 302 pour un temps, 410 quand elle n’existe plus. /old/* dans « De » couvre toute une rubrique. La colonne « Chaîne » indique quand la cible redirige à nouveau, et une redirection qui tournerait en rond n’est pas enregistrée.',
            'steps' => [
                'Cliquez sur « Ajouter une redirection », remplissez « De » et « Vers », et choisissez le code.',
                'Pour de nombreuses adresses à la fois, téléversez un fichier CSV dans « Import de redirections ».',
                'Vérifiez la colonne « Chaîne » et faites pointer ces redirections directement vers l’adresse finale.',
            ],
            'empty' => 'Les redirections apparaissent ici une fois ajoutées à la main, importées d’un CSV ou laissées par une page qui a changé d’adresse.',
            'related' => ['seo_not_found', 'seo_redirect_imports', 'pages'],
        ],
        'seo_not_found' => [
            'summary' => 'Les adresses demandées par les visiteurs et introuvables, les plus demandées en premier.',
            'about' => 'Chaque requête qui aboutit à une erreur 404 ajoute une ligne ici, ou compte une visite de plus sur son adresse, avec la page qui y menait. « Créer une redirection » ouvre le formulaire de redirection avec l’adresse déjà remplie ; une fois la redirection enregistrée, l’adresse quitte le journal.',
            'steps' => [
                'Commencez par les adresses en haut : ce sont les plus demandées.',
                'Cliquez sur « Créer une redirection » et choisissez où l’adresse doit mener.',
                'Vérifiez « Provenance » : mieux vaut corriger un lien cassé de votre propre site dans son texte.',
            ],
            'empty' => 'Les adresses apparaissent ici quand des visiteurs ou des moteurs de recherche demandent une page que le site n’a pas.',
            'related' => ['seo_redirects'],
        ],
        'seo_redirect_imports' => [
            'summary' => 'Des fichiers CSV de redirections, chacun importé au téléversement, avec un rapport de ce qui a été ajouté et ignoré.',
            'about' => 'Un import ajoute de nombreuses redirections d’un coup, par exemple quand un ancien site déménage ici. Chaque ligne du fichier contient la source, la cible et un code facultatif. Les lignes avec un code inconnu, sans cible ou formant une boucle sont ignorées, et la page de l’import indique quelle ligne et pourquoi.',
            'steps' => [
                'Préparez un fichier avec une redirection par ligne : source,target ou source,target,status.',
                'Cliquez sur « Importer un CSV », choisissez le fichier et le code pour les lignes qui n’en ont pas. Cochez « Remplacer les redirections existantes » pour les mettre à jour.',
                'Ouvrez l’import pour lire son rapport, puis vérifiez le résultat dans « Redirections ».',
            ],
            'empty' => 'Chaque fichier CSV que vous importez apparaît ici avec son résultat.',
            'related' => ['seo_redirects'],
        ],
        'seo_pages' => [
            'summary' => 'Le titre, la description et les autres méta d’une adresse, comme la page d’accueil ou la liste d’un module.',
            'about' => 'Les méta de page servent aux adresses qui ne sont pas des enregistrements : la page d’accueil, /catalog, /news?page=2. Elles l’emportent sur tout le reste et peuvent donc aussi changer les méta d’un seul enregistrement. Pour les méta de tous les enregistrements d’un module à la fois, utilisez « Modèles de méta ».',
            'steps' => [
                'Cliquez sur « Ajouter une page » et saisissez l’adresse sans le domaine, comme / ou /catalog.',
                'Remplissez le titre et la description.',
                'Ne choisissez « Moteurs de recherche » et « Adresse canonique » que si la page en a besoin.',
            ],
            'empty' => 'Les adresses qui ont leurs propres méta apparaissent ici. Ajoutez-en une pour la page d’accueil ou une liste afin de définir son titre.',
            'related' => ['seo_templates', 'seo_issues'],
        ],
        'seo_templates' => [
            'summary' => 'Des titres et descriptions pour tous les enregistrements d’un module, écrits une fois avec des variables comme {name}.',
            'about' => 'Un modèle remplit les méta de chaque enregistrement qui n’en a pas dans son onglet « SEO ». Les variables comme {name}, {price} et {site} prennent les valeurs de l’enregistrement, et une partie entre [crochets] est omise quand sa variable est vide. Un modèle par module ; « Tous les modules sans modèle propre » couvre le reste.',
            'steps' => [
                'Cliquez sur « Ajouter un modèle » et choisissez le module.',
                'Écrivez le titre avec des variables, comme {name}[ — {price}].',
                'Ouvrez une page de ce module sur le site pour voir le résultat.',
            ],
            'empty' => 'Les modèles apparaissent ici une fois ajoutés. D’ici là, les pages utilisent les valeurs par défaut intégrées pour leur type.',
            'related' => ['seo_pages', 'seo_issues'],
        ],
    ],
];
