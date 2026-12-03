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
        'seo' => 'Qidiruv tizimlari koʻradigan narsalar: sarlavhalar va tavsiflar, yoʻnaltirishlar, mavjud boʻlmagan manzillar va har bir sahifani tekshirish.',
    ],

    'pages' => [
        'seo_issues' => [
            'summary' => 'Ommaviy sahifalarda topilgan muammolar: sarlavha yoʻq, takroriy tavsiflar, buzilgan havolalar, ogʻir rasmlar.',
            'about' => 'Tekshiruv saytning har bir ommaviy sahifasini har bir tilda koʻrib chiqadi va har bir sahifa va muammo uchun bitta qator chiqaradi. Har bir qator tuzatiladigan yozuv formasiga olib boradi. Roʻyxat ochilganda, kontent oʻzgargan yoki oxirgi tekshiruvdan bir soatdan koʻp vaqt oʻtgan boʻlsa, tekshiruv qayta ishga tushadi.',
            'steps' => [
                'Faqat shu turdagilarni koʻrish uchun muammo nomini bosing.',
                'Yozuvi formasini ochib, oʻsha yerda tuzatish uchun sahifani bosing.',
                'Roʻyxatga qayting: tuzatilgan muammolar keyingi tekshiruvdan soʻng yoʻqoladi.',
            ],
            'empty' => 'Tekshiruv ommaviy sahifalarda topgan muammolar shu yerda koʻrinadi. Tekshiruvdan keyingi boʻsh roʻyxat hech narsa topilmaganini bildiradi.',
            'related' => ['seo_templates', 'seo_pages', 'seo_redirects'],
        ],
        'seo_redirects' => [
            'summary' => 'Tashrif buyuruvchilar va qidiruv tizimlarini yangi manzillarga yuboradigan eski manzillar, tashriflar soni bilan.',
            'about' => 'Yoʻnaltirish eski manzilni yangisiga yuboradi: 301 — sahifa butunlay koʻchganda, 302 — vaqtincha, 410 — sahifa endi yoʻq boʻlganda. «Qayerdan» maydonidagi /old/* butun boʻlimni qamraydi. «Zanjir» ustuni yangi manzil yana davomiga yoʻnaltirsa koʻrsatadi, aylana boʻylab ketadigan yoʻnaltirish esa saqlanmaydi.',
            'steps' => [
                '«Yo‘naltirish qo‘shish»ni bosing, «Qayerdan» va «Qayerga»ni toʻldiring va kodni tanlang.',
                'Manzillar koʻp boʻlsa, «Yo‘naltirishlarni import qilish»ga CSV fayl yuklang.',
                '«Zanjir» ustunini tekshiring va bunday yoʻnaltirishlarni toʻgʻridan-toʻgʻri yakuniy manzilga yoʻnaltiring.',
            ],
            'empty' => 'Qoʻlda qoʻshilgan, CSV dan import qilingan yoki yangi manzilga koʻchgan sahifadan qolgan yoʻnaltirishlar shu yerda koʻrinadi.',
            'related' => ['seo_not_found', 'seo_redirect_imports', 'pages'],
        ],
        'seo_not_found' => [
            'summary' => 'Tashrif buyuruvchilar soʻragan, lekin topa olmagan manzillar, eng koʻp soʻralganlari birinchi.',
            'about' => '404 xatosi bilan tugagan har bir soʻrov bu yerga qator qoʻshadi yoki maʼlum manzilga yana bir tashrifni sanaydi, unga havola bergan sahifa bilan birga. «Yo‘naltirish yaratish» manzili toʻldirilgan yoʻnaltirish formasini ochadi; yoʻnaltirish saqlanishi bilan manzil jurnaldan chiqadi.',
            'steps' => [
                'Yuqoridagi manzillardan boshlang: ular eng koʻp soʻraladi.',
                '«Yo‘naltirish yaratish»ni bosing va manzil qayerga olib borishi kerakligini tanlang.',
                '«Qayerdan kelgan»ni tekshiring: oʻz saytingizdagi buzilgan havolani matnida tuzatgan maʼqul.',
            ],
            'empty' => 'Tashrif buyuruvchilar yoki qidiruv tizimlari saytda yoʻq sahifani soʻraganda manzillar shu yerda paydo boʻladi.',
            'related' => ['seo_redirects'],
        ],
        'seo_redirect_imports' => [
            'summary' => 'Yoʻnaltirishlar bor CSV fayllar, har biri yuklanganda import qilinadi, nima qoʻshilgani va nima oʻtkazib yuborilgani haqida hisobot bilan.',
            'about' => 'Import birdaniga koʻp yoʻnaltirish qoʻshadi, masalan eski sayt bu yerga koʻchganda. Faylning har bir qatori — qayerdan, qayerga va ixtiyoriy kod. Nomaʼlum kodli, manzilsiz yoki aylana hosil qiladigan qatorlar oʻtkazib yuboriladi, import sahifasida esa qaysi qator va nima uchun ekani yoziladi.',
            'steps' => [
                'Har qatorga bitta yoʻnaltirishdan fayl tayyorlang: source,target yoki source,target,status.',
                '«CSV yuklash»ni bosing, faylni va kodi yoʻq qatorlar uchun kodni tanlang. Mavjud yoʻnaltirishlarni yangilash uchun «Mavjud yo‘naltirishlarni almashtirish»ni belgilang.',
                'Hisobotini oʻqish uchun importni oching, soʻng natijani «Yo‘naltirishlar»da tekshiring.',
            ],
            'empty' => 'Siz import qilgan har bir CSV fayl natijasi bilan shu yerda koʻrinadi.',
            'related' => ['seo_redirects'],
        ],
        'seo_pages' => [
            'summary' => 'Bitta manzil uchun sarlavha, tavsif va boshqa meta, masalan bosh sahifa yoki modul roʻyxati uchun.',
            'about' => 'Sahifalar metasi yozuv boʻlmagan manzillar uchun: bosh sahifa, /catalog, /news?page=2. U boshqa hamma narsadan ustun, shuning uchun bitta yozuvning metasini ham oʻzgartira oladi. Modulning barcha yozuvlari metasini birdaniga belgilash uchun «Meta shablonlari»dan foydalaning.',
            'steps' => [
                '«Sahifa qo‘shish»ni bosing va manzilni domensiz kiriting, masalan / yoki /catalog.',
                'Sarlavha va tavsifni toʻldiring.',
                '«Qidiruv tizimlari» va «Kanonik manzil»ni faqat sahifaga kerak boʻlganda tanlang.',
            ],
            'empty' => 'Oʻz metasi bor manzillar shu yerda koʻrinadi. Sarlavhasini belgilash uchun bosh sahifa yoki roʻyxatni qoʻshing.',
            'related' => ['seo_templates', 'seo_issues'],
        ],
        'seo_templates' => [
            'summary' => 'Modulning barcha yozuvlari uchun {name} kabi oʻzgaruvchilar bilan bir marta yozilgan sarlavha va tavsiflar.',
            'about' => 'Shablon SEO yorligʻida hech narsa yoʻq har bir yozuvning metasini toʻldiradi. {name}, {price}, {site} kabi oʻzgaruvchilar yozuv qiymatlarini oladi, [qavslar] ichidagi qism esa uning oʻzgaruvchisi boʻsh boʻlsa tushib qoladi. Har bir modulga bitta shablon; «O‘z shabloni bo‘lmagan barcha modullar» qolganlarini qamraydi.',
            'steps' => [
                '«Shablon qo‘shish»ni bosing va modulni tanlang.',
                'Sarlavhani oʻzgaruvchilar bilan yozing, masalan {name}[ — {price}].',
                'Natijani koʻrish uchun saytda shu modul sahifasini oching.',
            ],
            'empty' => 'Siz qoʻshgan shablonlar shu yerda koʻrinadi. Ular boʻlmaguncha sahifalar oʻz turi uchun oʻrnatilgan standart qiymatlardan foydalanadi.',
            'related' => ['seo_pages', 'seo_issues'],
        ],
    ],
];
