<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * LogsFixture
 */
class LogsFixture extends TestFixture
{
    //public $import = ['table' => 'Logs'];
    public $records = [
        [
            'id' => 1,
            'utilisateur_id' => 1,
            'date' => '2022-04-26 07:52:44',
            'description' => 'Lorem ipsum dolor sit amet',
        ],
    ];
}
