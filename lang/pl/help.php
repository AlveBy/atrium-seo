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
        'seo' => 'To, co widzą wyszukiwarki: tytuły i opisy, przekierowania, brakujące adresy i sprawdzenie każdej strony.',
    ],

    'pages' => [
        'seo_issues' => [
            'summary' => 'Problemy znalezione na publicznych stronach: brak tytułu, zduplikowane opisy, niedziałające linki, ciężkie obrazy.',
            'about' => 'Sprawdzenie przechodzi przez każdą publiczną stronę witryny w każdym języku i wypisuje jeden wiersz na stronę i problem. Każdy wiersz prowadzi do formularza rekordu, który trzeba poprawić. Sprawdzenie uruchamia się ponownie po otwarciu listy, jeśli treść się zmieniła lub ostatni przebieg był ponad godzinę temu.',
            'steps' => [
                'Kliknij nazwę problemu, aby zobaczyć tylko ten rodzaj.',
                'Kliknij stronę, aby otworzyć formularz jej rekordu i poprawić go tam.',
                'Wróć do listy: poprawione problemy znikną po następnym przebiegu.',
            ],
            'empty' => 'Tutaj pojawiają się problemy znalezione na publicznych stronach. Pusta lista po przebiegu oznacza, że niczego nie znaleziono.',
            'related' => ['seo_templates', 'seo_pages', 'seo_redirects'],
        ],
        'seo_redirects' => [
            'summary' => 'Stare adresy, które kierują odwiedzających i wyszukiwarki do nowych, z liczbą wejść.',
            'about' => 'Przekierowanie kieruje stary adres na nowy: 301, gdy strona przeniosła się na stałe, 302 na jakiś czas, 410, gdy już nie istnieje. /old/* w polu „Skąd” obejmuje całą sekcję. Kolumna „Łańcuch” pokazuje, kiedy cel przekierowuje dalej, a przekierowanie, które kręciłoby się w kółko, nie zostanie zapisane.',
            'steps' => [
                'Kliknij „Dodaj przekierowanie”, wypełnij „Skąd” i „Dokąd” i wybierz kod.',
                'Dla wielu adresów naraz prześlij plik CSV w „Import przekierowań”.',
                'Sprawdź kolumnę „Łańcuch” i skieruj takie przekierowania prosto na adres docelowy.',
            ],
            'empty' => 'Przekierowania pojawiają się tutaj po dodaniu ręcznie, imporcie z CSV lub gdy zostawi je strona przeniesiona pod nowy adres.',
            'related' => ['seo_not_found', 'seo_redirect_imports', 'pages'],
        ],
        'seo_not_found' => [
            'summary' => 'Adresy, o które pytali odwiedzający i których nie znaleźli, od najczęściej odwiedzanych.',
            'about' => 'Każde żądanie zakończone błędem 404 dodaje tu wiersz albo dolicza kolejne wejście do jego adresu, razem ze stroną, która do niego prowadziła. „Utwórz przekierowanie” otwiera formularz przekierowania z wypełnionym adresem; po zapisaniu przekierowania adres znika z dziennika.',
            'steps' => [
                'Zacznij od adresów na górze: o nie pytano najczęściej.',
                'Kliknij „Utwórz przekierowanie” i wybierz, dokąd ma prowadzić adres.',
                'Sprawdź „Skąd przyszli”: niedziałający link w Twojej własnej witrynie lepiej poprawić w jego tekście.',
            ],
            'empty' => 'Adresy pojawiają się tutaj, gdy odwiedzający lub wyszukiwarki pytają o stronę, której witryna nie ma.',
            'related' => ['seo_redirects'],
        ],
        'seo_redirect_imports' => [
            'summary' => 'Pliki CSV z przekierowaniami, każdy importowany przy przesłaniu, z raportem o tym, co dodano i pominięto.',
            'about' => 'Import dodaje wiele przekierowań naraz, na przykład gdy przenosi się tu stara witryna. Każdy wiersz pliku to „Skąd”, „Dokąd” i opcjonalny kod. Wiersze z nieznanym kodem, bez celu lub z pętlą są pomijane, a strona importu podaje, który wiersz i dlaczego.',
            'steps' => [
                'Przygotuj plik z jednym przekierowaniem w wierszu: source,target lub source,target,status.',
                'Kliknij „Wgraj CSV”, wybierz plik i kod dla wierszy, które go nie mają. Zaznacz „Zastępuj istniejące przekierowania”, aby je zaktualizować.',
                'Otwórz import, aby przeczytać jego raport, a potem sprawdź wynik w „Przekierowania”.',
            ],
            'empty' => 'Każdy zaimportowany plik CSV pojawia się tutaj ze swoim wynikiem.',
            'related' => ['seo_redirects'],
        ],
        'seo_pages' => [
            'summary' => 'Tytuł, opis i inne metadane jednego adresu, na przykład strony głównej lub listy modułu.',
            'about' => 'Meta stron służą adresom, które nie są rekordami: stronie głównej, /catalog, /news?page=2. Mają pierwszeństwo przed wszystkim innym, więc mogą też zmienić metadane jednego rekordu. Dla metadanych wszystkich rekordów modułu naraz użyj „Szablony meta”.',
            'steps' => [
                'Kliknij „Dodaj stronę” i wpisz adres bez domeny, na przykład / lub /catalog.',
                'Wypełnij tytuł i opis.',
                'Wybieraj „Wyszukiwarki” i „Adres kanoniczny” tylko wtedy, gdy strona ich potrzebuje.',
            ],
            'empty' => 'Tutaj pojawiają się adresy z własnymi metadanymi. Dodaj adres strony głównej lub listy, aby ustawić jej tytuł.',
            'related' => ['seo_templates', 'seo_issues'],
        ],
        'seo_templates' => [
            'summary' => 'Tytuły i opisy dla wszystkich rekordów modułu, pisane raz ze zmiennymi takimi jak {name}.',
            'about' => 'Szablon wypełnia metadane każdego rekordu, który nie ma ich na swojej zakładce SEO. Zmienne takie jak {name}, {price} i {site} przyjmują wartości rekordu, a fragment w [nawiasach kwadratowych] jest pomijany, gdy jego zmienna jest pusta. Jeden szablon na moduł; „Wszystkie moduły bez własnego szablonu” obejmuje resztę.',
            'steps' => [
                'Kliknij „Dodaj szablon” i wybierz moduł.',
                'Napisz tytuł ze zmiennymi, na przykład {name}[ — {price}].',
                'Otwórz w witrynie stronę tego modułu, aby zobaczyć wynik.',
            ],
            'empty' => 'Szablony pojawią się tutaj po dodaniu. Do tego czasu strony używają wbudowanych ustawień domyślnych dla swojego rodzaju.',
            'related' => ['seo_pages', 'seo_issues'],
        ],
    ],
];
