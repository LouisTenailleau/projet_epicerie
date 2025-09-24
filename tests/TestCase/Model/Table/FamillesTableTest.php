<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\FamillesTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\FamillesTable Test Case
 */
class FamillesTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\FamillesTable
     */
    protected $Familles;

    /**
     * Fixtures
     *
     * @var array
     */
    protected $fixtures = [
        'app.Familles',
        'app.Personnes',
        'app.Transactions',
        'app.Liens',
        'app.Horaires',
        'app.Permanences',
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
        $config = $this->getTableLocator()->exists('Familles') ? [] : ['className' => FamillesTable::class];
        $this->Familles = $this->getTableLocator()->get('Familles', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown(): void
    {
        unset($this->Familles);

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
