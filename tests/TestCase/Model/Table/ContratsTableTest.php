<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\ContratsTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\ContratsTable Test Case
 */
class ContratsTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\ContratsTable
     */
    protected $Contrats;

    /**
     * Fixtures
     *
     * @var array
     */
    protected $fixtures = [
        'app.Contrats',
        'app.Permanences',
        'app.Familles',
        'app.Transactions',
        'app.Horaires',
        'app.EpicerieVisites',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    public function setUp(): void
    {
        parent::setUp();
        $config = $this->getTableLocator()->exists('Contrats') ? [] : ['className' => ContratsTable::class];
        $this->Contrats = $this->getTableLocator()->get('Contrats', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown(): void
    {
        unset($this->Contrats);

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
