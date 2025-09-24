<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\PlanningPermanencesTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\PlanningPermanencesTable Test Case
 */
class PlanningPermanencesTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\PlanningPermanencesTable
     */
    protected $PlanningPermanences;

    /**
     * Fixtures
     *
     * @var array<string>
     */
    protected $fixtures = [
        'app.PlanningPermanences',
        'app.Permanences',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        $config = $this->getTableLocator()->exists('PlanningPermanences') ? [] : ['className' => PlanningPermanencesTable::class];
        $this->PlanningPermanences = $this->getTableLocator()->get('PlanningPermanences', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->PlanningPermanences);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * @uses \App\Model\Table\PlanningPermanencesTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }

    /**
     * Test buildRules method
     *
     * @return void
     * @uses \App\Model\Table\PlanningPermanencesTable::buildRules()
     */
    public function testBuildRules(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
