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
        'seo' => 'Ciò che vedono i motori di ricerca: titoli e descrizioni, reindirizzamenti, indirizzi mancanti e un controllo di ogni pagina.',
    ],

    'pages' => [
        'seo_issues' => [
            'summary' => 'Problemi trovati nelle pagine pubbliche: titolo mancante, descrizioni duplicate, link rotti, immagini pesanti.',
            'about' => 'Il controllo passa per ogni pagina pubblica del sito in ogni lingua ed elenca una riga per pagina e problema. Ogni riga rimanda al modulo di modifica del record da correggere. Il controllo riparte quando si apre l’elenco e i contenuti sono cambiati, o l’ultima esecuzione risale a più di un’ora fa.',
            'steps' => [
                'Clicca sul nome di un problema per vedere solo quel tipo.',
                'Clicca sulla pagina per aprire il modulo di modifica del suo record e correggerlo lì.',
                'Torna all’elenco: i problemi corretti spariscono dopo l’esecuzione successiva.',
            ],
            'empty' => 'Qui compaiono i problemi che il controllo trova nelle pagine pubbliche. Un elenco vuoto dopo un’esecuzione significa che non ne sono stati trovati.',
            'related' => ['seo_templates', 'seo_pages', 'seo_redirects'],
        ],
        'seo_redirects' => [
            'summary' => 'Vecchi indirizzi che mandano visitatori e motori di ricerca a quelli nuovi, con il numero di visite.',
            'about' => 'Un reindirizzamento manda un vecchio indirizzo a uno nuovo: 301 quando la pagina si è spostata per sempre, 302 per un periodo, 410 quando non esiste più. /old/* in «Da» copre un’intera sezione. La colonna «Catena» mostra quando la destinazione reindirizza di nuovo, e un reindirizzamento che girerebbe in tondo non viene salvato.',
            'steps' => [
                'Clicca «Aggiungi reindirizzamento», compila «Da» e «A», e scegli il codice.',
                'Per molti indirizzi insieme, carica un file CSV in «Importa reindirizzamenti».',
                'Controlla la colonna «Catena» e punta quei reindirizzamenti direttamente all’indirizzo finale.',
            ],
            'empty' => 'I reindirizzamenti compaiono qui dopo averli aggiunti a mano, importati da CSV, o lasciati da una pagina spostata a un nuovo indirizzo.',
            'related' => ['seo_not_found', 'seo_redirect_imports', 'pages'],
        ],
        'seo_not_found' => [
            'summary' => 'Indirizzi che i visitatori hanno cercato senza trovarli, i più richiesti per primi.',
            'about' => 'Ogni richiesta che finisce con un 404 aggiunge qui una riga, o conta una visita in più sul suo indirizzo, con la pagina che vi rimandava. «Crea reindirizzamento» apre il modulo di reindirizzamento con l’indirizzo già compilato; una volta salvato il reindirizzamento, l’indirizzo esce dal registro.',
            'steps' => [
                'Inizia dagli indirizzi in cima: sono i più richiesti.',
                'Clicca «Crea reindirizzamento» e scegli dove deve portare l’indirizzo.',
                'Controlla «Provenienza»: un link rotto sul tuo sito è meglio correggerlo nel suo testo.',
            ],
            'empty' => 'Gli indirizzi compaiono qui quando visitatori o motori di ricerca chiedono una pagina che il sito non ha.',
            'related' => ['seo_redirects'],
        ],
        'seo_redirect_imports' => [
            'summary' => 'File CSV di reindirizzamenti, ognuno importato al caricamento, con un report di ciò che è stato aggiunto e saltato.',
            'about' => 'Un’importazione aggiunge molti reindirizzamenti in una volta, per esempio quando un vecchio sito si trasferisce qui. Ogni riga del file contiene «Da», «A» e un codice facoltativo. Le righe con un codice sconosciuto, senza destinazione o con un ciclo vengono saltate, e la pagina dell’importazione dice quale riga e perché.',
            'steps' => [
                'Prepara un file con un reindirizzamento per riga: source,target oppure source,target,status.',
                'Clicca «Carica CSV», scegli il file e il codice per le righe che non ne hanno. Spunta «Sostituisci i reindirizzamenti esistenti» per aggiornarli.',
                'Apri l’importazione per leggerne il report, poi controlla il risultato in «Reindirizzamenti».',
            ],
            'empty' => 'Ogni file CSV che importi compare qui con il suo risultato.',
            'related' => ['seo_redirects'],
        ],
        'seo_pages' => [
            'summary' => 'Titolo, descrizione e altri meta per un indirizzo, come la home page o l’elenco di un modulo.',
            'about' => 'I meta delle pagine servono per gli indirizzi che non sono record: la home page, /catalog, /news?page=2. Hanno la precedenza su tutto il resto, quindi possono anche cambiare i meta di un singolo record. Per i meta di tutti i record di un modulo insieme, usa «Modelli meta».',
            'steps' => [
                'Clicca «Aggiungi pagina» e scrivi l’indirizzo senza dominio, come / o /catalog.',
                'Compila il titolo e la descrizione.',
                'Scegli «Motori di ricerca» e «Indirizzo canonico» solo quando la pagina ne ha bisogno.',
            ],
            'empty' => 'Qui compaiono gli indirizzi con meta propri. Aggiungine uno per la home page o per un elenco per impostarne il titolo.',
            'related' => ['seo_templates', 'seo_issues'],
        ],
        'seo_templates' => [
            'summary' => 'Titoli e descrizioni per tutti i record di un modulo, scritti una volta con variabili come {name}.',
            'about' => 'Un modello compila i meta di ogni record che non li ha nella sua scheda SEO. Variabili come {name}, {price} e {site} prendono i valori del record, e una parte tra [parentesi quadre] viene omessa quando la sua variabile è vuota. Un modello per modulo; «Tutti i moduli senza un modello proprio» copre il resto.',
            'steps' => [
                'Clicca «Aggiungi modello» e scegli il modulo.',
                'Scrivi il titolo con le variabili, come {name}[ — {price}].',
                'Apri sul sito una pagina di quel modulo per vedere il risultato.',
            ],
            'empty' => 'I modelli compaiono qui dopo averli aggiunti. Fino ad allora, le pagine usano i valori predefiniti per il loro tipo.',
            'related' => ['seo_pages', 'seo_issues'],
        ],
    ],
];
