<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

class AuthorsFixture extends TestFixture
{
    public $records = [
        ['id' => 1, 'name' => 'Ava Brooks', 'email' => 'ava@example.com', 'bio' => 'Bio', 'created' => '2025-01-01 00:00:00', 'modified' => '2025-01-01 00:00:00'],
        ['id' => 2, 'name' => 'Liam Carter', 'email' => 'liam@example.com', 'bio' => 'Bio', 'created' => '2025-01-01 00:00:00', 'modified' => '2025-01-01 00:00:00'],
        ['id' => 3, 'name' => 'Nora Diaz', 'email' => 'nora@example.com', 'bio' => 'Bio', 'created' => '2025-01-01 00:00:00', 'modified' => '2025-01-01 00:00:00'],
    ];
}
