<?php
declare(strict_types=1);

namespace App\Command;

use Cake\Command\Command;
use Cake\Console\Arguments;
use Cake\Console\ConsoleIo;
use Cake\ORM\TableRegistry;

class ArticlesRecountCommand extends Command
{
    public static function defaultName(): string
    {
        return 'articles recount';
    }

    public function execute(Arguments $args, ConsoleIo $io): ?int
    {
        $articles = TableRegistry::getTableLocator()->get('Articles');
        $rows = $articles->find()
            ->select(['id', 'slug'])
            ->orderBy(['id' => 'ASC'])
            ->all();

        $seen = [];
        $fixed = 0;

        foreach ($rows as $row) {
            $slug = (string)$row->slug;
            if (!isset($seen[$slug])) {
                $seen[$slug] = true;
                continue;
            }

            $row->slug = $slug . '-' . $row->id;
            if ($articles->save($row, ['checkRules' => false])) {
                $fixed++;
            }
        }

        $io->out(sprintf('Checked slug uniqueness. Fixed %d duplicate slugs.', $fixed));

        return static::CODE_SUCCESS;
    }
}
// dry-run flag
