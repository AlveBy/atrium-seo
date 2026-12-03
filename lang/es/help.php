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
        'seo' => 'Lo que ven los buscadores: títulos y descripciones, redirecciones, direcciones que faltan y una revisión de cada página.',
    ],

    'pages' => [
        'seo_issues' => [
            'summary' => 'Problemas encontrados en las páginas públicas: sin título, descripciones duplicadas, enlaces rotos, imágenes pesadas.',
            'about' => 'La revisión recorre cada página pública del sitio en cada idioma y muestra una fila por página y problema. Cada fila lleva al formulario del registro que hay que corregir. La revisión se vuelve a ejecutar al abrir la lista si el contenido ha cambiado o si la última pasada tiene más de una hora.',
            'steps' => [
                'Haga clic en el nombre de un problema para ver solo ese tipo.',
                'Haga clic en la página para abrir el formulario de su registro y corregirlo allí.',
                'Vuelva a la lista: los problemas corregidos desaparecen tras la siguiente pasada.',
            ],
            'empty' => 'Aquí aparecen los problemas que la revisión encuentra en las páginas públicas. Una lista vacía tras una pasada significa que no se encontró ninguno.',
            'related' => ['seo_templates', 'seo_pages', 'seo_redirects'],
        ],
        'seo_redirects' => [
            'summary' => 'Direcciones antiguas que envían a visitantes y buscadores a las nuevas, con el número de visitas.',
            'about' => 'Una redirección envía una dirección antigua a una nueva: 301 cuando la página se ha mudado para siempre, 302 por un tiempo, 410 cuando ya no existe. /old/* en «Desde» abarca toda una sección. La columna «Cadena» muestra cuándo el destino vuelve a redirigir, y una redirección que daría vueltas en círculo no se guarda.',
            'steps' => [
                'Haga clic en «Añadir redirección», rellene «Desde» y «Hacia» y elija el código.',
                'Para muchas direcciones a la vez, suba un archivo CSV en «Importar redirecciones».',
                'Revise la columna «Cadena» y haga que esas redirecciones apunten directamente a la dirección final.',
            ],
            'empty' => 'Las redirecciones aparecen aquí una vez añadidas a mano, importadas de un CSV o dejadas por una página que cambió de dirección.',
            'related' => ['seo_not_found', 'seo_redirect_imports', 'pages'],
        ],
        'seo_not_found' => [
            'summary' => 'Direcciones que los visitantes pidieron y no encontraron, las más solicitadas primero.',
            'about' => 'Cada petición que termina en un 404 añade aquí una fila, o suma una visita más a su dirección, junto con la página que enlazaba a ella. «Crear redirección» abre el formulario de redirección con la dirección ya rellenada; una vez guardada la redirección, la dirección sale del registro.',
            'steps' => [
                'Empiece por las direcciones de arriba: son las más solicitadas.',
                'Haga clic en «Crear redirección» y elija adónde debe llevar la dirección.',
                'Revise «De dónde vinieron»: un enlace roto en su propio sitio es mejor corregirlo en su texto.',
            ],
            'empty' => 'Las direcciones aparecen aquí cuando visitantes o buscadores piden una página que el sitio no tiene.',
            'related' => ['seo_redirects'],
        ],
        'seo_redirect_imports' => [
            'summary' => 'Archivos CSV de redirecciones, cada uno importado al subirlo, con un informe de lo añadido y lo omitido.',
            'about' => 'Una importación añade muchas redirecciones a la vez, por ejemplo cuando un sitio antiguo se traslada aquí. Cada línea del archivo lleva el origen, el destino y un código opcional. Las líneas con un código desconocido, sin destino o con un bucle se omiten, y la página de la importación indica qué línea y por qué.',
            'steps' => [
                'Prepare un archivo con una redirección por línea: source,target o source,target,status.',
                'Haga clic en «Subir CSV», elija el archivo y el código para las líneas que no lo tengan. Marque «Reemplazar redirecciones existentes» para actualizarlas.',
                'Abra la importación para leer su informe y luego compruebe el resultado en «Redirecciones».',
            ],
            'empty' => 'Cada archivo CSV que importe aparece aquí con su resultado.',
            'related' => ['seo_redirects'],
        ],
        'seo_pages' => [
            'summary' => 'Título, descripción y otros meta de una dirección, como la portada o la lista de un módulo.',
            'about' => 'Los meta de página son para direcciones que no son registros: la portada, /catalog, /news?page=2. Tienen prioridad sobre todo lo demás, así que también pueden cambiar los meta de un solo registro. Para los meta de todos los registros de un módulo a la vez, use «Plantillas de meta».',
            'steps' => [
                'Haga clic en «Añadir página» y escriba la dirección sin el dominio, como / o /catalog.',
                'Rellene el título y la descripción.',
                'Elija «Buscadores» y «Dirección canónica» solo cuando la página los necesite.',
            ],
            'empty' => 'Aquí aparecen las direcciones con meta propios. Añada una para la portada o para una lista y fije su título.',
            'related' => ['seo_templates', 'seo_issues'],
        ],
        'seo_templates' => [
            'summary' => 'Títulos y descripciones para todos los registros de un módulo, escritos una vez con variables como {name}.',
            'about' => 'Una plantilla rellena los meta de cada registro que no los tenga en su pestaña «SEO». Variables como {name}, {price} y {site} toman los valores del registro, y una parte entre [corchetes] se omite cuando su variable está vacía. Una plantilla por módulo; «Todos los módulos sin plantilla propia» cubre el resto.',
            'steps' => [
                'Haga clic en «Añadir plantilla» y elija el módulo.',
                'Escriba el título con variables, como {name}[ — {price}].',
                'Abra una página de ese módulo en el sitio para ver el resultado.',
            ],
            'empty' => 'Las plantillas aparecen aquí una vez añadidas. Hasta entonces, las páginas usan los valores por defecto incluidos para su tipo.',
            'related' => ['seo_pages', 'seo_issues'],
        ],
    ],
];
