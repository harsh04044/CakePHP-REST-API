<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

class Article extends Entity
{
    protected $_accessible = [
        'title' => true,
        'slug' => true,
        'body' => true,
        'status' => true,
        'author_id' => true,
        'category_id' => true,
        'view_count' => true,
        'author' => true,
        'category' => true,
        'article_tags' => true,
        'created' => true,
        'modified' => true,
    ];
}
// added _links virtual field
