<?php
declare(strict_types=1);

namespace App\Controller\Api;

use Cake\Http\Exception\NotFoundException;
use Throwable;

class AuthorsController extends AppApiController
{
    public function initialize(): void
    {
        parent::initialize();
        $this->loadModel('Authors');
        $this->loadModel('Articles');
    }

    public function index()
    {
        $authors = $this->Authors->find()
            ->select([
                'Authors.id',
                'Authors.name',
                'Authors.email',
                'article_count' => $this->Authors->find()->func()->count('Articles.id'),
            ])
            ->leftJoinWith('Articles')
            ->group(['Authors.id'])
            ->orderBy(['Authors.name' => 'ASC'])
            ->all();

        return $this->respond(['data' => $authors]);
    }

    public function view(int $id)
    {
        try {
            $author = $this->Authors->get($id);
            $query = $this->Articles->find()
                ->where(['author_id' => $id])
                ->contain(['Categories'])
                ->orderBy(['Articles.id' => 'DESC']);

            $this->paginate = ['limit' => 20, 'maxLimit' => 20];
            $articles = $this->paginate($query);

            return $this->respond([
                'data' => [
                    'author' => $author,
                    'articles' => $articles,
                ],
            ]);
        } catch (Throwable $e) {
            return $this->handleApiException($e);
        }
    }
}
// set explicit JSON response headers
