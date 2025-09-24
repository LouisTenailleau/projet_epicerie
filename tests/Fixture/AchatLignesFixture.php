<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * AchatLignesFixture
 */
class AchatLignesFixture extends TestFixture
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
                'id' => 1,
                'date' => '2022-06-07',
                'contrat_id' => 1,
                'article_id' => 1,
                'q50' => 1,
                'q100' => 1,
                'q150' => 1,
                'q200' => 1,
                'q250' => 1,
                'q300' => 1,
                'q350' => 1,
                'q400' => 1,
                'autre_montant' => 1,
            ],
        ];
        parent::init();
    }
}
