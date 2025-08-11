<?php
declare(strict_types=1);

use Cake\I18n\FrozenTime;
use Migrations\AbstractSeed;

class CmsSeed extends AbstractSeed
{
    public function run(): void
    {
        $authors = [
            ['name' => 'Ava Brooks', 'email' => 'ava@example.com', 'bio' => 'Backend engineer and technical writer.'],
            ['name' => 'Liam Carter', 'email' => 'liam@example.com', 'bio' => 'Loves API design and distributed systems.'],
            ['name' => 'Nora Diaz', 'email' => 'nora@example.com', 'bio' => 'Editor focused on product and growth.'],
        ];

        $categories = [
            ['name' => 'Engineering', 'slug' => 'engineering', 'description' => 'Deep dives into software engineering.'],
            ['name' => 'Product', 'slug' => 'product', 'description' => 'Product strategy and execution.'],
            ['name' => 'Design', 'slug' => 'design', 'description' => 'UX and visual design practices.'],
            ['name' => 'Data', 'slug' => 'data', 'description' => 'Data pipelines, analytics and insights.'],
            ['name' => 'Operations', 'slug' => 'operations', 'description' => 'Team operations and delivery.'],
        ];

        $now = FrozenTime::now()->format('Y-m-d H:i:s');
        foreach ($authors as &$author) {
            $author['created'] = $now;
            $author['modified'] = $now;
        }
        foreach ($categories as &$category) {
            $category['created'] = $now;
            $category['modified'] = $now;
        }

        $this->table('authors')->insert($authors)->save();
        $this->table('categories')->insert($categories)->save();

        $paragraph = 'This article body provides realistic content depth for CMS APIs. It focuses on practical lessons, common trade-offs, and decisions teams make in production systems.';
        $articles = [];
        $tags = [];
        $tagPool = ['api', 'cakephp', 'scaling', 'backend', 'devops', 'mysql', 'testing', 'release', 'ux', 'product'];

        for ($i = 1; $i <= 30; $i++) {
            $status = $i % 3 === 0 ? 'draft' : ($i % 5 === 0 ? 'archived' : 'published');
            $created = FrozenTime::now()->subDays($i * 4);
            $title = sprintf('CMS Article %d on Team Delivery', $i);
            $articles[] = [
                'title' => $title,
                'slug' => sprintf('cms-article-%d-on-team-delivery', $i),
                'body' => str_repeat($paragraph . ' ', 3),
                'status' => $status,
                'author_id' => ($i % 3) + 1,
                'category_id' => ($i % 5) + 1,
                'view_count' => ($i * 37) % 1400,
                'created' => $created->format('Y-m-d H:i:s'),
                'modified' => $created->format('Y-m-d H:i:s'),
            ];
        }

        $this->table('articles')->insert($articles)->save();

        for ($id = 1; $id <= 30; $id++) {
            $tags[] = [
                'article_id' => $id,
                'tag' => $tagPool[$id % count($tagPool)],
                'created' => $now,
                'modified' => $now,
            ];
            $tags[] = [
                'article_id' => $id,
                'tag' => $tagPool[($id + 3) % count($tagPool)],
                'created' => $now,
                'modified' => $now,
            ];
        }

        $this->table('article_tags')->insert($tags)->save();
    }
}
