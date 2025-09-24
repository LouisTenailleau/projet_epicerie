<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\PermanencesTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\PermanencesTable Test Case
 */
class PermanencesTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\PermanencesTable
     */
    protected $Permanences;

    /**
     * Fixtures
     *
     * @var array
     */
    protected $fixtures = [
        'app.Permanences',
        'app.Transactions',
        'app.Horaires',
        'app.Familles',
        'app.PlanningPermanences',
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
        $config = $this->getTableLocator()->exists('Permanences') ? [] : ['className' => PermanencesTable::class];
        $this->Permanences = $this->getTableLocator()->get('Permanences', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown(): void
    {
        unset($this->Permanences);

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

    /**
     * Test buildRules method
     *
     * @return void
     */
    public function testBuildRules(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
