<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use Cake\Cache\Cache;
use Cake\ORM\TableRegistry;
use Cake\TestSuite\TestCase;

class ArticlesTableTest extends TestCase
{
    protected $fixtures = [
        'app.Authors',
        'app.Categories',
        'app.Articles',
        'app.ArticleTags',
    ];

    protected $Articles;

    public function setUp(): void
    {
        parent::setUp();
        $this->Articles = TableRegistry::getTableLocator()->get('Articles');
        Cache::clear('articles');
    }

    public function tearDown(): void
    {
        unset($this->Articles);
        parent::tearDown();
    }

    public function testSlugGenerationNormalTitle(): void
    {
        $article = $this->Articles->newEntity([
            'title' => 'Hello World Post',
            'body' => str_repeat('This is a long enough body for validation. ', 4),
            'status' => 'draft',
            'author_id' => 1,
            'category_id' => 1,
        ]);
        $this->Articles->saveOrFail($article);

        $this->assertSame('hello-world-post', $article->slug);
    }

    public function testSlugGenerationSpecialCharacters(): void
    {
        $article = $this->Articles->newEntity([
            'title' => 'Hello @@@ CakePHP ### API',
            'body' => str_repeat('This is a long enough body for validation. ', 4),
            'status' => 'draft',
            'author_id' => 1,
            'category_id' => 1,
        ]);
        $this->Articles->saveOrFail($article);

        $this->assertSame('hello-cakephp-api', $article->slug);
    }

    public function testSlugCollisionAppendsNumber(): void
    {
        $article = $this->Articles->newEntity([
            'title' => 'First Draft',
            'body' => str_repeat('This is a long enough body for validation. ', 4),
            'status' => 'draft',
            'author_id' => 1,
            'category_id' => 1,
        ]);
        $this->Articles->saveOrFail($article);

        $this->assertSame('first-draft-2', $article->slug);
    }

    public function testBeforeDeleteAllowsLowViewCount(): void
    {
        $article = $this->Articles->get(1);
        $result = $this->Articles->delete($article);

        $this->assertNotFalse($result);
    }

    public function testBeforeDeleteBlocksHighViewCount(): void
    {
        $article = $this->Articles->get(2);
        $result = $this->Articles->delete($article);

        $this->assertFalse($result);
        $this->assertArrayHasKey('view_count', $article->getErrors());
    }

    public function testAfterSaveCommitInvalidatesCacheKeys(): void
    {
        Cache::write('article_1', ['cached' => true], 'articles');
        Cache::write('articles_list_version', 4, 'articles');

        $article = $this->Articles->get(1);
        $article->title = 'Updated title to trigger save';
        $this->Articles->saveOrFail($article);

        $this->assertNull(Cache::read('article_1', 'articles'));
        $this->assertSame(5, Cache::read('articles_list_version', 'articles'));
    }
}
