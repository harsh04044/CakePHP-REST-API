<?php
declare(strict_types=1);

namespace App\Test\TestCase\Controller\Api;

use Cake\TestSuite\IntegrationTestTrait;
use Cake\TestSuite\TestCase;

class ArticlesControllerTest extends TestCase
{
    use IntegrationTestTrait;

    protected $fixtures = [
        'app.Authors',
        'app.Categories',
        'app.Articles',
        'app.ArticleTags',
    ];

    public function testIndexFiltersByStatusAndTag(): void
    {
        $this->get('/api/articles?status=published&tag=backend');
        $this->assertResponseOk();
        $this->assertContentType('application/json');

        $json = json_decode((string)$this->_response->getBody(), true);
        $this->assertNotEmpty($json['data']);
        $this->assertSame('published', $json['data'][0]['status']);
    }

    public function testPostValidationErrorsReturn422(): void
    {
        $this->post('/api/articles', [
            'title' => '',
            'body' => 'too short',
            'status' => 'invalid-status',
            'author_id' => 999,
            'category_id' => 999,
        ]);

        $this->assertResponseCode(422);
        $this->assertContentType('application/json');

        $json = json_decode((string)$this->_response->getBody(), true);
        $this->assertSame('Validation failed', $json['message']);
        $this->assertArrayHasKey('errors', $json);
        $this->assertArrayHasKey('title', $json['errors']);
        $this->assertArrayHasKey('body', $json['errors']);
        $this->assertArrayHasKey('status', $json['errors']);
    }
}
