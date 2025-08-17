<?php
declare(strict_types=1);

namespace App\Controller\Api;

use Throwable;

class CategoriesController extends AppApiController
{
    public function initialize(): void
    {
        parent::initialize();
        $this->loadModel('Categories');
        $this->loadModel('Articles');
    }

    public function index()
    {
        $categories = $this->Categories->find()
            ->select([
                'Categories.id',
                'Categories.name',
                'Categories.slug',
                'article_count' => $this->Categories->find()->func()->count('Articles.id'),
            ])
            ->leftJoinWith('Articles')
            ->group(['Categories.id'])
            ->orderBy(['Categories.name' => 'ASC'])
            ->all();

        return $this->respond(['data' => $categories]);
    }

    public function articles(int $id)
    {
        try {
            $category = $this->Categories->get($id);
            $query = $this->Articles->find()
                ->where(['Articles.category_id' => $id])
                ->contain(['Authors'])
                ->orderBy(['Articles.id' => 'DESC']);

            $this->paginate = ['limit' => 20, 'maxLimit' => 20];
            $articles = $this->paginate($query);

            return $this->respond([
                'data' => [
                    'category' => $category,
                    'articles' => $articles,
                ],
            ]);
        } catch (Throwable $e) {
            return $this->handleApiException($e);
        }
    }
}
// nested articles route support
