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
        'seo' => 'Was Suchmaschinen sehen: Titel und Beschreibungen, Weiterleitungen, fehlende Adressen und eine Prüfung jeder Seite.',
    ],

    'pages' => [
        'seo_issues' => [
            'summary' => 'Probleme auf den öffentlichen Seiten: kein Titel, doppelte Beschreibungen, defekte Links, zu schwere Bilder.',
            'about' => 'Die Prüfung geht jede öffentliche Seite der Website in jeder Sprache durch und listet eine Zeile pro Seite und Problem auf. Jede Zeile führt zum Formular des Eintrags, der korrigiert werden muss. Die Prüfung läuft erneut, wenn die Liste geöffnet wird und sich der Inhalt geändert hat oder der letzte Lauf über eine Stunde zurückliegt.',
            'steps' => [
                'Klicken Sie auf den Namen eines Problems, um nur diese Art zu sehen.',
                'Klicken Sie auf die Seite, um das Formular ihres Eintrags zu öffnen und dort zu korrigieren.',
                'Kehren Sie zur Liste zurück: Behobene Probleme sind nach dem nächsten Lauf verschwunden.',
            ],
            'empty' => 'Hier erscheinen die Probleme, die die Prüfung auf den öffentlichen Seiten findet. Eine leere Liste nach einem Lauf heißt, dass keine gefunden wurden.',
            'related' => ['seo_templates', 'seo_pages', 'seo_redirects'],
        ],
        'seo_redirects' => [
            'summary' => 'Alte Adressen, die Besucher und Suchmaschinen zu neuen weiterleiten, mit der Zahl der Aufrufe.',
            'about' => 'Eine Weiterleitung schickt eine alte Adresse zu einer neuen: 301, wenn die Seite dauerhaft umgezogen ist, 302 für eine Weile, 410, wenn es sie nicht mehr gibt. /old/* in „Von“ erfasst einen ganzen Bereich. Die Spalte „Kette“ zeigt, wenn das Ziel erneut weiterleitet, und eine Weiterleitung, die im Kreis führen würde, wird nicht gespeichert.',
            'steps' => [
                'Klicken Sie auf „Weiterleitung hinzufügen“, füllen Sie „Von“ und „Nach“ aus und wählen Sie den Code.',
                'Für viele Adressen auf einmal laden Sie unter „Weiterleitungen importieren“ eine CSV-Datei hoch.',
                'Prüfen Sie die Spalte „Kette“ und lassen Sie solche Weiterleitungen direkt auf die endgültige Adresse zeigen.',
            ],
            'empty' => 'Weiterleitungen erscheinen hier, sobald sie von Hand hinzugefügt, aus einer CSV-Datei importiert oder von einer Seite hinterlassen wurden, die an eine neue Adresse umgezogen ist.',
            'related' => ['seo_not_found', 'seo_redirect_imports', 'pages'],
        ],
        'seo_not_found' => [
            'summary' => 'Adressen, die Besucher aufgerufen und nicht gefunden haben, die meistgefragten zuerst.',
            'about' => 'Jede Anfrage, die mit einem 404 endet, fügt hier eine Zeile hinzu oder zählt einen weiteren Aufruf ihrer Adresse, zusammen mit der Seite, die darauf verlinkt hat. „Weiterleitung anlegen“ öffnet das Weiterleitungsformular mit bereits eingetragener Adresse; sobald die Weiterleitung gespeichert ist, verschwindet die Adresse aus dem Protokoll.',
            'steps' => [
                'Beginnen Sie mit den Adressen ganz oben: Sie werden am häufigsten aufgerufen.',
                'Klicken Sie auf „Weiterleitung anlegen“ und wählen Sie, wohin die Adresse führen soll.',
                'Prüfen Sie „Herkunft“: Einen defekten Link auf Ihrer eigenen Website korrigieren Sie besser in dessen Text.',
            ],
            'empty' => 'Adressen erscheinen hier, wenn Besucher oder Suchmaschinen eine Seite aufrufen, die es auf der Website nicht gibt.',
            'related' => ['seo_redirects'],
        ],
        'seo_redirect_imports' => [
            'summary' => 'CSV-Dateien mit Weiterleitungen, jede beim Hochladen importiert, mit einem Bericht über Hinzugefügtes und Übersprungenes.',
            'about' => 'Ein Import fügt viele Weiterleitungen auf einmal hinzu, etwa wenn eine alte Website hierher umzieht. Jede Zeile der Datei besteht aus Von, Nach und einem optionalen Code. Zeilen mit unbekanntem Code, ohne Ziel oder mit einer Schleife werden übersprungen, und die Seite des Imports nennt die Zeile und den Grund.',
            'steps' => [
                'Bereiten Sie eine Datei mit einer Weiterleitung pro Zeile vor: source,target oder source,target,status.',
                'Klicken Sie auf „CSV hochladen“, wählen Sie die Datei und den Code für Zeilen ohne Code. Haken Sie „Vorhandene Weiterleitungen ersetzen“ an, um diese zu aktualisieren.',
                'Öffnen Sie den Import, um seinen Bericht zu lesen, und prüfen Sie dann das Ergebnis unter „Weiterleitungen“.',
            ],
            'empty' => 'Jede CSV-Datei, die Sie importieren, erscheint hier mit ihrem Ergebnis.',
            'related' => ['seo_redirects'],
        ],
        'seo_pages' => [
            'summary' => 'Titel, Beschreibung und weitere Meta-Angaben für eine Adresse, etwa die Startseite oder die Liste eines Moduls.',
            'about' => 'Seiten-Meta ist für Adressen gedacht, die keine Einträge sind: die Startseite, /catalog, /news?page=2. Sie hat Vorrang vor allem anderen und kann daher auch die Meta-Angaben eines einzelnen Eintrags ändern. Für die Meta-Angaben aller Einträge eines Moduls auf einmal nutzen Sie „Meta-Vorlagen“.',
            'steps' => [
                'Klicken Sie auf „Seite hinzufügen“ und geben Sie die Adresse ohne Domain ein, etwa / oder /catalog.',
                'Füllen Sie Titel und Beschreibung aus.',
                'Wählen Sie „Suchmaschinen“ und „Kanonische Adresse“ nur, wenn die Seite sie braucht.',
            ],
            'empty' => 'Hier erscheinen Adressen mit eigenen Meta-Angaben. Fügen Sie eine für die Startseite oder eine Liste hinzu, um deren Titel festzulegen.',
            'related' => ['seo_templates', 'seo_issues'],
        ],
        'seo_templates' => [
            'summary' => 'Titel und Beschreibungen für alle Einträge eines Moduls, einmal geschrieben mit Variablen wie {name}.',
            'about' => 'Eine Vorlage füllt die Meta-Angaben jedes Eintrags aus, der auf seinem Reiter „SEO“ keine hat. Variablen wie {name}, {price} und {site} übernehmen die Werte des Eintrags, und ein Teil in [eckigen Klammern] entfällt, wenn seine Variable leer ist. Eine Vorlage pro Modul; „Alle Module ohne eigene Vorlage“ deckt den Rest ab.',
            'steps' => [
                'Klicken Sie auf „Vorlage hinzufügen“ und wählen Sie das Modul.',
                'Schreiben Sie den Titel mit Variablen, etwa {name}[ — {price}].',
                'Öffnen Sie eine Seite dieses Moduls auf der Website, um das Ergebnis zu sehen.',
            ],
            'empty' => 'Vorlagen erscheinen hier, sobald sie hinzugefügt wurden. Bis dahin nutzen die Seiten die eingebauten Standardwerte für ihre Art.',
            'related' => ['seo_pages', 'seo_issues'],
        ],
    ],
];
