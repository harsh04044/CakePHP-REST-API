<?php
declare(strict_types=1);

namespace App\Event;

use Cake\Event\EventInterface;
use Cake\Event\EventListenerInterface;
use Cake\Log\Log;
use Cake\ORM\TableRegistry;

class ArticleListener implements EventListenerInterface
{
    public function implementedEvents(): array
    {
        return [
            'Model.Article.published' => 'onPublished',
        ];
    }

    public function onPublished(EventInterface $event): void
    {
        $article = $event->getData('article');
        if (!$article) {
            return;
        }

        $authorName = (string)($article->author->name ?? '');
        if ($authorName === '' && !empty($article->author_id)) {
            $author = TableRegistry::getTableLocator()->get('Authors')->find()
                ->select(['name'])
                ->where(['id' => (int)$article->author_id])
                ->first();
            $authorName = (string)($author->name ?? 'Unknown');
        }
        if ($authorName === '') {
            $authorName = 'Unknown';
        }
        $title = (string)$article->title;

        Log::info(sprintf('Article published: "%s" by %s', $title, $authorName));
        Log::write('info', sprintf('Notify publication: "%s" by %s', $title, $authorName), ['scope' => ['notifications']]);
    }
}
// cache invalidation on save
