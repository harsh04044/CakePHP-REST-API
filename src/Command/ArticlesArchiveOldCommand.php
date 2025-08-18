<?php
declare(strict_types=1);

namespace App\Command;

use Cake\Command\Command;
use Cake\Console\Arguments;
use Cake\Console\ConsoleIo;
use Cake\I18n\FrozenTime;
use Cake\Log\Log;
use Cake\ORM\TableRegistry;

class ArticlesArchiveOldCommand extends Command
{
    public static function defaultName(): string
    {
        return 'articles archive_old';
    }

    public function execute(Arguments $args, ConsoleIo $io): ?int
    {
        $articles = TableRegistry::getTableLocator()->get('Articles');
        $cutoff = FrozenTime::now()->subDays(90);
        $total = 0;

        while (true) {
            $batch = $articles->find()
                ->where([
                    'status' => 'published',
                    'created <' => $cutoff,
                    'view_count <' => 100,
                ])
                ->limit(50)
                ->all();

            if ($batch->isEmpty()) {
                break;
            }

            foreach ($batch as $article) {
                $article->status = 'archived';
                if ($articles->save($article, ['checkRules' => false])) {
                    $total++;
                }
            }
        }

        $message = sprintf('Archived %d old low-engagement articles.', $total);
        $io->out($message);
        Log::info($message);

        return static::CODE_SUCCESS;
    }
}
// configurable age threshold
