<?php
declare(strict_types=1);

namespace App\Controller\Api;

use App\Controller\AppController;
use Cake\Http\Exception\NotFoundException;
use Cake\Http\Response;
use Throwable;

class AppApiController extends AppController
{
    public function initialize(): void
    {
        parent::initialize();
        $this->request = $this->request->withParam('_ext', 'json');
    }

    protected function respond(array $payload, int $status = 200): Response
    {
        $this->set($payload);
        $this->viewBuilder()->setOption('serialize', array_keys($payload));

        return $this->response->withStatus($status);
    }

    protected function validationError(array $errors)
    {
        return $this->respond([
            'message' => 'Validation failed',
            'errors' => $errors,
        ], 422);
    }

    protected function handleApiException(Throwable $e)
    {
        if ($e instanceof NotFoundException) {
            return $this->respond(['message' => 'Resource not found'], 404);
        }

        return $this->respond(['message' => 'Unexpected server error'], 500);
    }
}
