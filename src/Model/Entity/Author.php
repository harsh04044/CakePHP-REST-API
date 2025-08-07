<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

class Author extends Entity
{
    protected $_accessible = [
        'name' => true,
        'email' => true,
        'bio' => true,
        'articles' => true,
        'created' => true,
        'modified' => true,
    ];
}
