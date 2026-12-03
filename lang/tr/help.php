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
        'seo' => 'Arama motorlarının gördükleri: başlıklar ve açıklamalar, yönlendirmeler, bulunamayan adresler ve her sayfanın denetimi.',
    ],

    'pages' => [
        'seo_issues' => [
            'summary' => 'Herkese açık sayfalarda bulunan sorunlar: başlık yok, yinelenen açıklamalar, bozuk bağlantılar, ağır resimler.',
            'about' => 'Denetim, sitenin her herkese açık sayfasını her dilde gezer ve her sayfa ve sorun için bir satır listeler. Her satır, düzeltilecek kaydın formuna bağlantı verir. Liste açıldığında içerik değişmişse ya da son çalışmanın üzerinden bir saatten fazla geçmişse denetim yeniden çalışır.',
            'steps' => [
                'Yalnızca o türü görmek için bir sorunun adına tıklayın.',
                'Kaydının formunu açıp orada düzeltmek için sayfaya tıklayın.',
                'Listeye geri dönün: düzeltilen sorunlar bir sonraki çalışmadan sonra kaybolur.',
            ],
            'empty' => 'Denetimin herkese açık sayfalarda bulduğu sorunlar burada görünür. Bir çalışmadan sonra liste boşsa hiç sorun bulunmamıştır.',
            'related' => ['seo_templates', 'seo_pages', 'seo_redirects'],
        ],
        'seo_redirects' => [
            'summary' => 'Ziyaretçileri ve arama motorlarını yeni adreslere gönderen eski adresler, ziyaret sayılarıyla.',
            'about' => 'Bir yönlendirme eski bir adresi yenisine gönderir: sayfa kalıcı olarak taşındıysa 301, bir süreliğine taşındıysa 302, artık yoksa 410. “Nereden” alanındaki /old/* bütün bir bölümü kapsar. “Zincir” sütunu, hedefin yeniden yönlendirdiği durumları gösterir; kendi etrafında dönecek bir yönlendirme kaydedilmez.',
            'steps' => [
                '“Yönlendirme ekle” düğmesine tıklayın, “Nereden” ve “Nereye” alanlarını doldurun ve kodu seçin.',
                'Aynı anda birçok adres için “Yönlendirme içe aktarma” bölümünde bir CSV dosyası yükleyin.',
                '“Zincir” sütununu kontrol edin ve bu tür yönlendirmeleri doğrudan son adrese yöneltin.',
            ],
            'empty' => 'Yönlendirmeler elle eklendiğinde, CSV’den içe aktarıldığında ya da yeni bir adrese taşınan bir sayfadan geride kaldığında burada görünür.',
            'related' => ['seo_not_found', 'seo_redirect_imports', 'pages'],
        ],
        'seo_not_found' => [
            'summary' => 'Ziyaretçilerin isteyip bulamadığı adresler; en çok istenen önce.',
            'about' => '404 ile biten her istek buraya bir satır ekler ya da adresine bir istek daha sayar; ona bağlantı veren sayfayla birlikte. “Yönlendirme oluştur”, adresi doldurulmuş hâlde yönlendirme formunu açar; yönlendirme kaydedildiğinde adres günlükten çıkar.',
            'steps' => [
                'En üstteki adreslerle başlayın: en çok onlar isteniyor.',
                '“Yönlendirme oluştur” düğmesine tıklayın ve adresin nereye gitmesi gerektiğini seçin.',
                '“Nereden geldiler” sütununu kontrol edin: kendi sitenizdeki bozuk bir bağlantıyı metninde düzeltmek daha iyidir.',
            ],
            'empty' => 'Ziyaretçiler veya arama motorları sitede olmayan bir sayfayı istediğinde adresler burada görünür.',
            'related' => ['seo_redirects'],
        ],
        'seo_redirect_imports' => [
            'summary' => 'Yönlendirme CSV dosyaları; her biri yüklendiğinde içe aktarılır, nelerin eklendiğini ve atlandığını gösteren bir raporla.',
            'about' => 'İçe aktarma, örneğin eski bir site buraya taşınırken, aynı anda birçok yönlendirme ekler. Dosyanın her satırı Nereden, Nereye ve isteğe bağlı bir koddur. Bilinmeyen kodlu, hedefsiz veya döngü oluşturan satırlar atlanır ve içe aktarmanın sayfası hangi satırın neden atlandığını söyler.',
            'steps' => [
                'Her satırda bir yönlendirme olan bir dosya hazırlayın: source,target ya da source,target,status.',
                '“CSV yükle” düğmesine tıklayın, dosyayı ve kodu olmayan satırlar için kodu seçin. Mevcut olanları güncellemek için “Mevcut yönlendirmeleri değiştir” seçeneğini işaretleyin.',
                'Raporunu okumak için içe aktarmayı açın, ardından sonucu “Yönlendirmeler” bölümünde kontrol edin.',
            ],
            'empty' => 'İçe aktardığınız her CSV dosyası sonucuyla birlikte burada görünür.',
            'related' => ['seo_redirects'],
        ],
        'seo_pages' => [
            'summary' => 'Ana sayfa veya bir modülün listesi gibi tek bir adres için başlık, açıklama ve diğer meta bilgiler.',
            'about' => 'Sayfa meta bilgileri kayıt olmayan adresler içindir: ana sayfa, /catalog, /news?page=2. Diğer her şeyin önüne geçer; bu yüzden tek bir kaydın meta bilgilerini de değiştirebilir. Bir modülün tüm kayıtlarının meta bilgileri için aynı anda “Meta şablonları” bölümünü kullanın.',
            'steps' => [
                '“Sayfa ekle” düğmesine tıklayın ve adresi alan adı olmadan yazın; örneğin / veya /catalog.',
                'Başlığı ve açıklamayı doldurun.',
                '“Arama motorları” ve “Kanonik adres” seçeneklerini yalnızca sayfanın ihtiyacı olduğunda seçin.',
            ],
            'empty' => 'Kendi meta bilgileri olan adresler burada görünür. Başlığını belirlemek için ana sayfa veya bir liste için bir tane ekleyin.',
            'related' => ['seo_templates', 'seo_issues'],
        ],
        'seo_templates' => [
            'summary' => 'Bir modülün her kaydı için {name} gibi değişkenlerle bir kez yazılan başlıklar ve açıklamalar.',
            'about' => 'Şablon, SEO sekmesinde meta bilgisi olmayan her kaydın meta bilgilerini doldurur. {name}, {price} ve {site} gibi değişkenler kaydın değerlerini alır ve [köşeli parantez] içindeki kısım, değişkeni boşsa çıkarılır. Her modül için bir şablon vardır; “Kendi şablonu olmayan tüm modüller” geri kalanını kapsar.',
            'steps' => [
                '“Şablon ekle” düğmesine tıklayın ve modülü seçin.',
                'Başlığı {name}[ — {price}] gibi değişkenlerle yazın.',
                'Sonucu görmek için sitede o modülün bir sayfasını açın.',
            ],
            'empty' => 'Şablonlar eklendiğinde burada görünür. O zamana kadar sayfalar kendi türlerinin yerleşik varsayılanlarını kullanır.',
            'related' => ['seo_pages', 'seo_issues'],
        ],
    ],
];
