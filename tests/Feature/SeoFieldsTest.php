<?php

namespace Tests\Feature;

use PHPUnit\Framework\Attributes\DataProvider;
use Statamic\Facades\Blueprint;
use Tests\TestCase;

class SeoFieldsTest extends TestCase
{
    #[DataProvider('blueprints')]
    public function test_blueprint_has_seo_tab(string $handle, array $mainFields): void
    {
        $tabs = Blueprint::find($handle)->tabs();

        $this->assertSame(
            ['meta_title', 'meta_description', 'seo_noindex'],
            $tabs->get('seo')->fields()->all()->keys()->all()
        );

        $main = $tabs->get('main')->fields()->all()->keys()->all();
        $this->assertSame([], array_diff($mainFields, $main));
        $this->assertNotContains('seo_noindex', $main);
    }

    public static function blueprints(): array
    {
        $article = ['title', 'content', 'author', 'featured_image'];

        return [
            'page' => ['collections.pages.page', ['sections', 'template']],
            'feature page' => ['collections.pages.feature_page', ['sections', 'template']],
            'pages' => ['collections.pages.pages', ['content']],
            'blog' => ['collections.blog.blog', [...$article, 'excerpt']],
            'use case' => ['collections.use_cases.use_cases', [...$article, 'summary']],
        ];
    }
}
