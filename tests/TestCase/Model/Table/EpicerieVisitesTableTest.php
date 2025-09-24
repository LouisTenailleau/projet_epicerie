<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\EpicerieVisitesTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\EpicerieVisitesTable Test Case
 */
class EpicerieVisitesTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\EpicerieVisitesTable
     */
    protected $EpicerieVisites;

    /**
     * Fixtures
     *
     * @var array
     */
    protected $fixtures = [
        'app.EpicerieVisites',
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
        $config = $this->getTableLocator()->exists('EpicerieVisites') ? [] : ['className' => EpicerieVisitesTable::class];
        $this->EpicerieVisites = $this->getTableLocator()->get('EpicerieVisites', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown(): void
    {
        unset($this->EpicerieVisites);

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
