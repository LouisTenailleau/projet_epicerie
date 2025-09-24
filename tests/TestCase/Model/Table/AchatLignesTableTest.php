<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\AchatLignesTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\AchatLignesTable Test Case
 */
class AchatLignesTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\AchatLignesTable
     */
    protected $AchatLignes;

    /**
     * Fixtures
     *
     * @var array<string>
     */
    protected $fixtures = [
        'app.AchatLignes',
        'app.Contrats',
        'app.Articles',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        $config = $this->getTableLocator()->exists('AchatLignes') ? [] : ['className' => AchatLignesTable::class];
        $this->AchatLignes = $this->getTableLocator()->get('AchatLignes', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->AchatLignes);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * @uses \App\Model\Table\AchatLignesTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }

    /**
     * Test buildRules method
     *
     * @return void
     * @uses \App\Model\Table\AchatLignesTable::buildRules()
     */
    public function testBuildRules(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
