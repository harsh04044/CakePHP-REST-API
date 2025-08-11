<?php
declare(strict_types=1);

use Migrations\AbstractMigration;

class CreateCmsTables extends AbstractMigration
{
    public function change(): void
    {
        $this->table('authors')
            ->addColumn('name', 'string', ['limit' => 120])
            ->addColumn('email', 'string', ['limit' => 180])
            ->addColumn('bio', 'text', ['null' => true])
            ->addTimestamps()
            ->addIndex(['email'], ['unique' => true])
            ->create();

        $this->table('categories')
            ->addColumn('name', 'string', ['limit' => 120])
            ->addColumn('slug', 'string', ['limit' => 160])
            ->addColumn('description', 'text', ['null' => true])
            ->addTimestamps()
            ->addIndex(['slug'], ['unique' => true])
            ->create();

        $this->table('articles')
            ->addColumn('title', 'string', ['limit' => 255])
            ->addColumn('slug', 'string', ['limit' => 180])
            ->addColumn('body', 'text')
            ->addColumn('status', 'enum', ['values' => ['draft', 'published', 'archived'], 'default' => 'draft'])
            ->addColumn('author_id', 'integer')
            ->addColumn('category_id', 'integer')
            ->addColumn('view_count', 'integer', ['default' => 0])
            ->addTimestamps()
            ->addIndex(['slug'], ['unique' => true])
            ->addIndex(['status'])
            ->addForeignKey('author_id', 'authors', 'id', ['delete' => 'RESTRICT', 'update' => 'CASCADE'])
            ->addForeignKey('category_id', 'categories', 'id', ['delete' => 'RESTRICT', 'update' => 'CASCADE'])
            ->create();

        $this->table('article_tags')
            ->addColumn('article_id', 'integer')
            ->addColumn('tag', 'string', ['limit' => 80])
            ->addTimestamps()
            ->addIndex(['article_id'])
            ->addIndex(['tag'])
            ->addForeignKey('article_id', 'articles', 'id', ['delete' => 'CASCADE', 'update' => 'CASCADE'])
            ->create();
    }
}
