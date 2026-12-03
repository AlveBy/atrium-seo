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
        'seo' => 'O que os buscadores veem: títulos e descrições, redirecionamentos, endereços inexistentes e uma verificação de cada página.',
    ],

    'pages' => [
        'seo_issues' => [
            'summary' => 'Problemas encontrados nas páginas públicas: sem título, descrições duplicadas, links quebrados, imagens pesadas.',
            'about' => 'A verificação percorre todas as páginas públicas do site em todos os idiomas e lista uma linha por página e problema. Cada linha leva ao formulário do registro a corrigir. A verificação roda de novo quando a lista é aberta e o conteúdo mudou, ou a última execução tem mais de uma hora.',
            'steps' => [
                'Clique no nome de um problema para ver só esse tipo.',
                'Clique na página para abrir o formulário do registro dela e corrigir lá.',
                'Volte à lista: os problemas corrigidos somem depois da próxima execução.',
            ],
            'empty' => 'Os problemas que a verificação encontrar nas páginas públicas aparecem aqui. Uma lista vazia depois de uma execução significa que nada foi encontrado.',
            'related' => ['seo_templates', 'seo_pages', 'seo_redirects'],
        ],
        'seo_redirects' => [
            'summary' => 'Endereços antigos que levam visitantes e buscadores aos novos, com o número de visitas.',
            'about' => 'Um redirecionamento leva um endereço antigo a um novo: 301 quando a página mudou de vez, 302 por um tempo, 410 quando ela deixou de existir. /old/* em “De” cobre uma seção inteira. A coluna “Cadeia” mostra quando o destino redireciona de novo, e um redirecionamento que andaria em círculo não é salvo.',
            'steps' => [
                'Clique em “Adicionar redirecionamento”, preencha “De” e “Para” e escolha o código.',
                'Para muitos endereços de uma vez, envie um arquivo CSV em “Importar redirecionamentos”.',
                'Confira a coluna “Cadeia” e aponte esses redirecionamentos direto para o endereço final.',
            ],
            'empty' => 'Os redirecionamentos aparecem aqui depois de adicionados à mão, importados de um CSV ou deixados por uma página que mudou de endereço.',
            'related' => ['seo_not_found', 'seo_redirect_imports', 'pages'],
        ],
        'seo_not_found' => [
            'summary' => 'Endereços que os visitantes pediram e não encontraram, os mais pedidos primeiro.',
            'about' => 'Cada requisição que termina em 404 adiciona uma linha aqui, ou conta mais um acesso ao seu endereço, com a página que apontava para ele. “Criar redirecionamento” abre o formulário de redirecionamento com o endereço já preenchido; depois que o redirecionamento é salvo, o endereço sai do registro.',
            'steps' => [
                'Comece pelos endereços do topo: são os mais pedidos.',
                'Clique em “Criar redirecionamento” e escolha para onde o endereço deve levar.',
                'Confira “De onde vieram”: um link quebrado no seu próprio site é melhor corrigido no texto dele.',
            ],
            'empty' => 'Os endereços aparecem aqui quando visitantes ou buscadores pedem uma página que o site não tem.',
            'related' => ['seo_redirects'],
        ],
        'seo_redirect_imports' => [
            'summary' => 'Arquivos CSV de redirecionamentos, cada um importado ao ser enviado, com um relatório do que foi adicionado e ignorado.',
            'about' => 'Uma importação adiciona muitos redirecionamentos de uma vez, por exemplo quando um site antigo se muda para cá. Cada linha do arquivo traz “De”, “Para” e um código opcional. Linhas com código desconhecido, sem destino ou com um ciclo são ignoradas, e a página da importação diz qual linha e por quê.',
            'steps' => [
                'Prepare um arquivo com um redirecionamento por linha: source,target ou source,target,status.',
                'Clique em “Enviar CSV”, escolha o arquivo e o código para as linhas que não têm um. Marque “Substituir redirecionamentos existentes” para atualizá-los.',
                'Abra a importação para ler o relatório e depois confira o resultado em “Redirecionamentos”.',
            ],
            'empty' => 'Cada arquivo CSV que você importar aparece aqui com o resultado.',
            'related' => ['seo_redirects'],
        ],
        'seo_pages' => [
            'summary' => 'Título, descrição e outras metatags de um endereço, como a página inicial ou a lista de um módulo.',
            'about' => 'As metatags de página servem para endereços que não são registros: a página inicial, /catalog, /news?page=2. Elas têm prioridade sobre todo o resto, então também podem mudar as metatags de um único registro. Para as metatags de todos os registros de um módulo de uma vez, use “Modelos de meta”.',
            'steps' => [
                'Clique em “Adicionar página” e digite o endereço sem o domínio, como / ou /catalog.',
                'Preencha o título e a descrição.',
                'Escolha “Buscadores” e “Endereço canônico” só quando a página precisar deles.',
            ],
            'empty' => 'Os endereços com metatags próprias aparecem aqui. Adicione um para a página inicial ou para uma lista para definir o título.',
            'related' => ['seo_templates', 'seo_issues'],
        ],
        'seo_templates' => [
            'summary' => 'Títulos e descrições para todos os registros de um módulo, escritos uma vez com variáveis como {name}.',
            'about' => 'Um modelo preenche as metatags de cada registro que não as tem na aba SEO. Variáveis como {name}, {price} e {site} recebem os valores do registro, e uma parte entre [colchetes] é omitida quando a variável dela está vazia. Um modelo por módulo; “Todos os módulos sem modelo próprio” cobre o resto.',
            'steps' => [
                'Clique em “Adicionar modelo” e escolha o módulo.',
                'Escreva o título com variáveis, como {name}[ — {price}].',
                'Abra no site uma página desse módulo para ver o resultado.',
            ],
            'empty' => 'Os modelos aparecem aqui depois de adicionados. Até lá, as páginas usam os padrões embutidos para o seu tipo.',
            'related' => ['seo_pages', 'seo_issues'],
        ],
    ],
];
