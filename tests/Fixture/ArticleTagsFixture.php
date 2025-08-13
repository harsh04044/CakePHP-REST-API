<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

class ArticleTagsFixture extends TestFixture
{
    public $records = [
        ['id' => 1, 'article_id' => 1, 'tag' => 'cakephp', 'created' => '2025-01-01 00:00:00', 'modified' => '2025-01-01 00:00:00'],
        ['id' => 2, 'article_id' => 2, 'tag' => 'backend', 'created' => '2025-01-01 00:00:00', 'modified' => '2025-01-01 00:00:00'],
        ['id' => 3, 'article_id' => 3, 'tag' => 'cakephp', 'created' => '2025-01-01 00:00:00', 'modified' => '2025-01-01 00:00:00'],
    ];
}
