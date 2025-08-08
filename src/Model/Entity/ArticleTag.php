<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

class ArticleTag extends Entity
{
    protected $_accessible = [
        'article_id' => true,
        'tag' => true,
        'article' => true,
        'created' => true,
        'modified' => true,
    ];
}
