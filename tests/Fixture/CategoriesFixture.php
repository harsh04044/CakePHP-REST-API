<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

class CategoriesFixture extends TestFixture
{
    public $records = [
        ['id' => 1, 'name' => 'Engineering', 'slug' => 'engineering', 'description' => 'Desc', 'created' => '2025-01-01 00:00:00', 'modified' => '2025-01-01 00:00:00'],
        ['id' => 2, 'name' => 'Product', 'slug' => 'product', 'description' => 'Desc', 'created' => '2025-01-01 00:00:00', 'modified' => '2025-01-01 00:00:00'],
        ['id' => 3, 'name' => 'Design', 'slug' => 'design', 'description' => 'Desc', 'created' => '2025-01-01 00:00:00', 'modified' => '2025-01-01 00:00:00'],
        ['id' => 4, 'name' => 'Data', 'slug' => 'data', 'description' => 'Desc', 'created' => '2025-01-01 00:00:00', 'modified' => '2025-01-01 00:00:00'],
        ['id' => 5, 'name' => 'Operations', 'slug' => 'operations', 'description' => 'Desc', 'created' => '2025-01-01 00:00:00', 'modified' => '2025-01-01 00:00:00'],
    ];
}
