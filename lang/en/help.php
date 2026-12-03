<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

/*
 * The built-in help of the SEO module's pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/seo',

    'groups' => [
        'seo' => 'What search engines see: titles and descriptions, redirects, missing addresses and a check of every page.',
    ],

    'pages' => [
        'seo_issues' => [
            'summary' => 'Problems found on the public pages: no title, duplicate descriptions, broken links, heavy pictures.',
            'about' => 'The check goes through every public page of the site in every language and lists one row per page and problem. Each row links to the form of the record to fix. The check runs again when the list is opened and the content has changed, or the last run is over an hour old.',
            'steps' => [
                'Click the name of a problem to see only that kind.',
                'Click the page to open the form of its record and fix it there.',
                'Come back to the list: fixed problems are gone after the next run.',
            ],
            'empty' => 'Problems the check finds on the public pages appear here. An empty list after a run means none were found.',
            'related' => ['seo_templates', 'seo_pages', 'seo_redirects'],
        ],
        'seo_redirects' => [
            'summary' => 'Old addresses that send visitors and search engines to new ones, with the number of visits.',
            'about' => 'A redirect sends an old address to a new one: 301 when the page moved for good, 302 for a while, 410 when it is gone. /old/* in From covers a whole section. The Chain column shows when the target redirects again, and a redirect that would go round in a circle is not saved.',
            'steps' => [
                'Click Add redirect, fill in From and To, and pick the code.',
                'For many addresses at once, upload a CSV file in Redirect imports.',
                'Check the Chain column and point such redirects straight at the final address.',
            ],
            'empty' => 'Redirects appear here once added by hand, imported from CSV, or left behind by a page that moved to a new address.',
            'related' => ['seo_not_found', 'seo_redirect_imports', 'pages'],
        ],
        'seo_not_found' => [
            'summary' => 'Addresses visitors asked for and did not find, the most requested first.',
            'about' => 'Every request that ends in a 404 adds a row here, or counts one more hit on its address, with the page that linked to it. Create a redirect opens the redirect form with the address filled in; once the redirect is saved, the address leaves the log.',
            'steps' => [
                'Start with the addresses at the top: they are asked for most.',
                'Click Create a redirect and choose where the address should lead.',
                'Check Came from: a broken link on your own site is better fixed in its text.',
            ],
            'empty' => 'Addresses appear here when visitors or search engines ask for a page the site does not have.',
            'related' => ['seo_redirects'],
        ],
        'seo_redirect_imports' => [
            'summary' => 'CSV files of redirects, each imported when uploaded, with a report of what was added and skipped.',
            'about' => 'An import adds many redirects at once, for example when an old site moves here. Each line of the file is From, To and an optional code. Lines with an unknown code, no target or a loop are skipped, and the import\'s page says which line and why.',
            'steps' => [
                'Prepare a file with one redirect per line: source,target or source,target,status.',
                'Click Import CSV, choose the file and the code for lines that have none. Tick Replace redirects that already exist to update them.',
                'Open the import to read its report, then check the result in Redirects.',
            ],
            'empty' => 'Each CSV file you import appears here with its result.',
            'related' => ['seo_redirects'],
        ],
        'seo_pages' => [
            'summary' => 'Title, description and other meta for one address, such as the home page or a module\'s list.',
            'about' => 'Page meta is for addresses that are not records: the home page, /catalog, /news?page=2. It wins over everything else, so it can also change the meta of one record. For the meta of every record of a module at once, use Meta templates.',
            'steps' => [
                'Click Add page and type the address without the domain, such as / or /catalog.',
                'Fill in the title and the description.',
                'Choose Search engines and Canonical address only when the page needs them.',
            ],
            'empty' => 'Addresses with their own meta appear here. Add one for the home page or a list to set its title.',
            'related' => ['seo_templates', 'seo_issues'],
        ],
        'seo_templates' => [
            'summary' => 'Titles and descriptions for every record of a module, written once with variables like {name}.',
            'about' => 'A template fills in the meta of each record that has none on its SEO tab. Variables such as {name}, {price} and {site} take the record\'s values, and a part in [brackets] is left out when its variable is empty. One template per module; Every module without its own template covers the rest.',
            'steps' => [
                'Click Add template and choose the module.',
                'Write the title with variables, such as {name}[ — {price}].',
                'Open a page of that module on the site to see the result.',
            ],
            'empty' => 'Templates appear here once added. Until then, pages use the built-in defaults for their kind.',
            'related' => ['seo_pages', 'seo_issues'],
        ],
    ],
];
