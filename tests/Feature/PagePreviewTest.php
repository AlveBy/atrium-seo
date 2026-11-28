<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Seo\Tests\Feature;

use Atrium\Admin\Facades\Setting;
use Atrium\Admin\Fields\SeoPreviewField;
use Atrium\Admin\Models\Language;
use Atrium\Admin\Models\SeoMeta;
use Atrium\Catalog\Models\Product;
use Atrium\News\Models\News;
use Atrium\Seo\Meta\Templates;
use Atrium\Seo\Models\Template;
use Atrium\Seo\Tests\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;

/**
 * What the module adds to a record's form besides the robots select: the
 * canonical address, and the wording of the search preview.
 */
final class PagePreviewTest extends TestCase
{
    /**
     * @return array<string,array{0:string}>
     */
    public static function canonicalAddresses(): array
    {
        return [
            'a full address' => ['https://example.com/catalog/mouse'],
            'without encryption' => ['http://example.com'],
            'a scheme in capitals' => ['HTTPS://example.com/a'],
            'a path of the site' => ['/catalog/mouse'],
            'the home page' => ['/'],
            'as long as the column' => ['/'.str_repeat('a', 254)],
        ];
    }

    #[DataProvider('canonicalAddresses')]
    public function test_the_canonical_address_of_a_record_is_saved_and_printed(string $address): void
    {
        $this->actingAs($this->admin(), 'admin')
            ->post('/admin/catalog_products', ['name' => 'Copy', 'code' => 'copy', 'active' => true, 'seo_canonical_url' => $address])
            ->assertSessionHasNoErrors();

        $this->assertSame($address, SeoMeta::query()->sole()->canonical_url);
        $this->get('/catalog/copy')->assertOk()->assertSee('<link rel="canonical" href="'.url($address).'">', false);
    }

    /**
     * @return array<string,array{0:string}>
     */
    public static function brokenCanonicalAddresses(): array
    {
        return [
            'a relative path' => ['catalog/mouse'],
            'another scheme' => ['ftp://example.com/a'],
            'a script' => ['javascript:alert(1)'],
            'a space inside' => ['https://example.com/a b'],
            'words before the address' => ['see https://example.com'],
            'one character too long' => ['/'.str_repeat('a', 255)],
        ];
    }

    #[DataProvider('brokenCanonicalAddresses')]
    public function test_a_canonical_address_that_leads_nowhere_is_refused(string $address): void
    {
        $this->actingAs($this->admin(), 'admin')
            ->post('/admin/catalog_products', ['name' => 'Copy', 'code' => 'copy', 'active' => true, 'seo_canonical_url' => $address])
            ->assertSessionHasErrors('seo_canonical_url');

        $this->assertSame(0, Product::query()->count());
        $this->assertSame(0, SeoMeta::query()->count());
    }

    public function test_the_preview_is_worded_by_the_templates_of_every_content_language(): void
    {
        Language::query()->create(['code' => 'de', 'name' => 'Deutsch']);
        Template::query()->create(['model' => Product::class, 'title' => ['en' => 'Buy {name}', 'de' => '{name} kaufen'], 'description' => ['de' => '{name} bestellen']]);
        $templates = app(Templates::class);

        $preview = $this->preview(Product::class);

        $this->assertSame([
            'en' => ['title' => 'Buy {name}', 'description' => $templates->default('product', 'description', 'en')],
            'de' => ['title' => '{name} kaufen', 'description' => '{name} bestellen'],
        ], $preview['patterns']);
        $this->assertSame('', $preview['titleSuffix']);
        $this->assertTrue($preview['ownTextsInDefaultLanguageOnly']);
        $this->assertSame(60, $preview['titleLimit']);
        // What the module has no say in stays as the field made it.
        $this->assertSame(160, $preview['descriptionLimit']);
        $this->assertSame('Demo shop', $preview['siteName']);
    }

    public function test_the_preview_of_another_module_reads_that_modules_templates(): void
    {
        Template::query()->create(['model' => News::class, 'title' => ['en' => 'News: {name}']]);

        $this->assertSame('News: {name}', $this->preview(News::class)['patterns']['en']['title']);
        $this->assertNotSame('News: {name}', $this->preview(Product::class)['patterns']['en']['title']);
    }

    public function test_the_preview_shows_the_sites_picture_for_sharing_once_there_is_one(): void
    {
        $this->assertNull($this->preview(Product::class)['image']);

        Setting::save('seo', ['og_image' => 'brand/share.png']);

        $this->assertSame(url('/storage/brand/share.png'), $this->preview(Product::class)['image']);
    }

    public function test_the_title_limit_of_the_preview_is_the_one_the_check_uses(): void
    {
        config()->set('atrium-seo.check.title_max', 48);

        $this->assertSame(48, $this->preview(Product::class)['titleLimit']);
    }

    /**
     * @param  class-string<Product|News>  $model
     * @return array<string,mixed>
     */
    private function preview(string $model): array
    {
        return SeoPreviewField::make('seo_preview')->model($model)->toArray()['preview'];
    }
}
