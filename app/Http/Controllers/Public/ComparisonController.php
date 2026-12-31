<?php

declare(strict_types=1);

namespace App\Http\Controllers\Public;

use App\Domain\Grammar\Queries\PublishedComparisons;
use App\Domain\Shared\Seo\SeoData;
use App\Http\Controllers\Controller;
use Inertia\Inertia;
use Inertia\Response;

final class ComparisonController extends Controller
{
    public function show(string $slug, PublishedComparisons $comparisons): Response
    {
        $data = $comparisons->show($slug) ?? abort(404);
        $comparison = $data['comparison'];

        $seo = SeoData::make(
            title: $data['seo_title'] ?? "{$comparison['title_vi']} – so sánh ngữ pháp",
            description: $data['seo_description'] ?? $comparison['summary_vi'],
            canonical: $comparison['url'],
        )
            ->breadcrumb('Ngữ pháp', route('grammar.index'))
            ->breadcrumb($comparison['title_vi'], $comparison['url'])
            ->withJsonLd([
                '@type' => 'LearningResource',
                'name' => $comparison['title_vi'],
                'description' => $comparison['summary_vi'],
                'url' => $comparison['url'],
                'inLanguage' => 'vi',
                'learningResourceType' => 'Grammar comparison',
                'educationalLevel' => "JLPT {$comparison['level']['code']}",
                'dateModified' => $comparison['updated_at'],
            ]);

        return Inertia::render('public/comparison/Show', [
            'comparison' => $comparison,
            'seo' => $seo->toArray(),
        ]);
    }
}
