<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

class ArticlesFixture extends TestFixture
{
    public $records = [
        [
            'id' => 1,
            'title' => 'First Draft',
            'slug' => 'first-draft',
            'body' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Donec tristique sem non justo cursus, id blandit lorem aliquet. Vivamus posuere felis.',
            'status' => 'draft',
            'author_id' => 1,
            'category_id' => 1,
            'view_count' => 50,
            'created' => '2025-01-01 00:00:00',
            'modified' => '2025-01-01 00:00:00',
        ],
        [
            'id' => 2,
            'title' => 'Published Story',
            'slug' => 'published-story',
            'body' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Donec tristique sem non justo cursus, id blandit lorem aliquet. Vivamus posuere felis.',
            'status' => 'published',
            'author_id' => 2,
            'category_id' => 2,
            'view_count' => 1200,
            'created' => '2024-01-01 00:00:00',
            'modified' => '2025-01-01 00:00:00',
        ],
        [
            'id' => 3,
            'title' => 'Another Published Post',
            'slug' => 'another-published-post',
            'body' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Donec tristique sem non justo cursus, id blandit lorem aliquet. Vivamus posuere felis.',
            'status' => 'published',
            'author_id' => 1,
            'category_id' => 1,
            'view_count' => 10,
            'created' => '2025-01-05 00:00:00',
            'modified' => '2025-01-05 00:00:00',
        ],
    ];
}
