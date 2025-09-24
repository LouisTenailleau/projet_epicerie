<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\HorairesTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\HorairesTable Test Case
 */
class HorairesTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\HorairesTable
     */
    protected $Horaires;

    /**
     * Fixtures
     *
     * @var array
     */
    protected $fixtures = [
        'app.Horaires',
        'app.Transactions',
        'app.Permanences',
        'app.PlanningPermanences',
        'app.Familles',
        'app.Contrats',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    public function setUp(): void
    {
        parent::setUp();
        $config = $this->getTableLocator()->exists('Horaires') ? [] : ['className' => HorairesTable::class];
        $this->Horaires = $this->getTableLocator()->get('Horaires', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown(): void
    {
        unset($this->Horaires);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
