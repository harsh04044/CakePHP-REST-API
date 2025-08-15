<?php
declare(strict_types=1);

namespace App\Controller\Api;

use Cake\Cache\Cache;
use Cake\Http\Exception\NotFoundException;
use Throwable;

class ArticlesController extends AppApiController
{
    public function initialize(): void
    {
        parent::initialize();
        $this->loadModel('Articles');
        $this->loadModel('ArticleTags');
    }

    public function index()
    {
        $params = $this->request->getQueryParams();
        ksort($params);
        $version = (int)(Cache::read('articles_list_version', 'articles') ?? 1);
        $cacheKey = 'articles_list_' . $version . '_' . md5(json_encode($params));
        $cached = Cache::read($cacheKey, 'articles');

        if ($cached !== null) {
            return $this->respond($cached);
        }

        $query = $this->Articles->find()
            ->contain(['Authors' => ['fields' => ['id', 'name']], 'Categories' => ['fields' => ['id', 'name']]]);

        if ($status = $this->request->getQuery('status')) {
            $query->where(['Articles.status' => $status]);
        }
        if ($categoryId = $this->request->getQuery('category_id')) {
            $query->where(['Articles.category_id' => (int)$categoryId]);
        }
        if ($authorId = $this->request->getQuery('author_id')) {
            $query->where(['Articles.author_id' => (int)$authorId]);
        }
        if ($tag = $this->request->getQuery('tag')) {
            $query->matching('ArticleTags', function ($q) use ($tag) {
                return $q->where(['ArticleTags.tag' => $tag]);
            })->distinct(['Articles.id']);
        }
        if ($q = $this->request->getQuery('q')) {
            $query->where(['Articles.title LIKE' => '%' . trim((string)$q) . '%']);
        }

        $this->paginate = ['limit' => 20, 'maxLimit' => 20, 'order' => ['Articles.id' => 'DESC']];
        $articles = $this->paginate($query);
        $result = [
            'data' => $articles,
            'pagination' => [
                'page' => $this->request->getParam('paging')['Articles']['page'] ?? 1,
                'pageCount' => $this->request->getParam('paging')['Articles']['pageCount'] ?? 1,
                'count' => $this->request->getParam('paging')['Articles']['count'] ?? count($articles),
            ],
        ];

        Cache::write($cacheKey, $result, 'articles');

        return $this->respond($result);
    }

    public function view(int $id)
    {
        try {
            $cacheKey = 'article_' . $id;
            $article = Cache::read($cacheKey, 'articles');
            if ($article === null) {
                $article = $this->Articles->find()
                    ->contain(['Authors', 'Categories', 'ArticleTags'])
                    ->where(['Articles.id' => $id])
                    ->firstOrFail();

                Cache::write($cacheKey, $article, 'articles');
            }

            $query = $this->Articles->query();
            $query->update()
                ->set(['view_count' => $query->newExpr('view_count + 1')])
                ->where(['id' => $id])
                ->execute();

            return $this->respond(['data' => $article]);
        } catch (Throwable $e) {
            return $this->handleApiException($e);
        }
    }

    public function add()
    {
        try {
            $article = $this->Articles->newEmptyEntity();
            $article = $this->Articles->patchEntity($article, $this->request->getData(), [
                'associated' => ['ArticleTags'],
            ]);

            if (!$this->Articles->save($article)) {
                return $this->validationError($article->getErrors());
            }

            return $this->respond(['data' => $article], 201);
        } catch (Throwable $e) {
            return $this->handleApiException($e);
        }
    }

    public function edit(int $id)
    {
        try {
            $article = $this->Articles->get($id, ['contain' => ['ArticleTags']]);
            $article = $this->Articles->patchEntity($article, $this->request->getData(), [
                'associated' => ['ArticleTags'],
            ]);

            if (!$this->Articles->save($article)) {
                return $this->validationError($article->getErrors());
            }

            return $this->respond(['data' => $article]);
        } catch (Throwable $e) {
            return $this->handleApiException($e);
        }
    }

    public function delete(int $id)
    {
        try {
            $article = $this->Articles->get($id);
            if (!$this->Articles->delete($article)) {
                return $this->respond([
                    'message' => 'Deletion not allowed',
                    'errors' => $article->getErrors(),
                ], 403);
            }

            return $this->respond(['message' => 'Deleted']);
        } catch (Throwable $e) {
            return $this->handleApiException($e);
        }
    }

    public function publish(int $id)
    {
        try {
            $article = $this->Articles->get($id);
            $article->set('status', 'published');

            if (!$this->Articles->save($article)) {
                return $this->validationError($article->getErrors());
            }

            return $this->respond(['data' => $article]);
        } catch (Throwable $e) {
            return $this->handleApiException($e);
        }
    }
}
// added pagination support
