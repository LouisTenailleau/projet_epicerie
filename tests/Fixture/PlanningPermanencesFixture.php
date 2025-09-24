<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * PlanningPermanencesFixture
 */
class PlanningPermanencesFixture extends TestFixture
{
    /**
     * Init method
     *
     * @return void
     */
    public function init(): void
    {
        $this->records = [
            [
                'date' => '2022-05-11',
                'permanence_id' => 1,
            ],
        ];
        parent::init();
    }
}
