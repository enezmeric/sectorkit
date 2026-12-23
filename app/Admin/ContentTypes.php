<?php

namespace App\Admin;

use App\Models\Faq;
use App\Models\Page;
use App\Models\Post;
use App\Models\Service;
use App\Models\TeamMember;

/** Content that the admin panel edits with one shared list and one shared form. */
class ContentTypes
{
    /** @return array<string, array{model: class-string, title: string, slug_from: ?string, fields: list<Field>}> */
    public static function all(): array
    {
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
                    Field::number('duration', 600, 5),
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
                    Field::toggle('takes_appointments'),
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
