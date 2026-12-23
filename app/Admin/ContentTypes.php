<?php

namespace App\Admin;

use App\Models\Faq;
use App\Models\Page;
use App\Models\Post;
use App\Models\QuoteQuestion;
use App\Models\Service;
use App\Models\TeamMember;

/** Content that the admin panel edits with one shared list and one shared form. */
class ContentTypes
{
    /** @return array<string, array{model: class-string, title: string, slug_from: ?string, fields: list<Field>}> */
    public static function all(): array
    {
        $books = sector()->offers('appointments');

        return [
            'services' => [
                'model' => Service::class,
                'title' => 'title',
                'slug_from' => 'title',
                'fields' => [
                    Field::translated('title', required: true),
                    Field::translated('summary', 'textarea', max: 400),
                    Field::translated('body', 'markdown', max: 50000),
                    Field::slug(),
                    Field::image('image'),
                    Field::translated('category', max: 80),
                    Field::translated('price', max: 60),
                    ...($books ? [Field::number('duration', 600, 5)] : []),
                    Field::team('team_ids'),
                    Field::number('position'),
                    Field::toggle('is_published'),
                ],
            ],
            'team' => [
                'model' => TeamMember::class,
                'title' => 'name',
                'slug_from' => 'name',
                'fields' => [
                    Field::text('name', required: true),
                    Field::translated('title', required: true),
                    Field::translated('bio', 'markdown', max: 20000),
                    Field::translated('credentials', 'textarea', max: 3000),
                    Field::slug(),
                    Field::text('room', max: 60),
                    ...(sector()->booksTables() ? [Field::number('seats', 100, 1)] : []),
                    Field::image('photo'),
                    ...($books ? [Field::toggle('takes_appointments')] : []),
                    Field::number('position'),
                    Field::toggle('is_published'),
                ],
            ],
            'posts' => [
                'model' => Post::class,
                'title' => 'title',
                'slug_from' => 'title',
                'fields' => [
                    Field::translated('title', required: true),
                    Field::translated('summary', 'textarea', max: 400),
                    Field::translated('body', 'markdown', max: 100000),
                    Field::slug(),
                    Field::image('image'),
                    Field::datetime('published_at'),
                ],
            ],
            'faqs' => [
                'model' => Faq::class,
                'title' => 'question',
                'slug_from' => null,
                'fields' => [
                    Field::translated('question', required: true),
                    Field::translated('answer', 'markdown', required: true, max: 5000),
                    Field::number('position'),
                    Field::toggle('is_published'),
                ],
            ],
            // What the quote form asks. Shown in the menu of packs that give quotes.
            'questions' => [
                'model' => QuoteQuestion::class,
                'title' => 'question',
                'slug_from' => null,
                'fields' => [
                    Field::translated('question', required: true, max: 160),
                    Field::translated('hint', max: 200),
                    Field::select('kind', array_combine(QuoteQuestion::KINDS, array_map(fn (string $kind) => "admin.kinds.{$kind}", QuoteQuestion::KINDS)), 'text'),
                    Field::translated('choices', 'textarea', max: 2000),
                    Field::toggle('is_required', default: false),
                    Field::number('position'),
                    Field::toggle('is_published'),
                ],
            ],
            'pages' => [
                'model' => Page::class,
                'title' => 'title',
                'slug_from' => 'title',
                'fields' => [
                    Field::translated('title', required: true),
                    Field::translated('body', 'markdown', max: 100000),
                    Field::slug(),
                    Field::toggle('is_published'),
                ],
            ],
        ];
    }
}
