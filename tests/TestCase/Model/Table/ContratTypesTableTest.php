<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\ContratTypesTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\ContratTypesTable Test Case
 */
class ContratTypesTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\ContratTypesTable
     */
    protected $ContratTypes;

    /**
     * Fixtures
     *
     * @var array<string>
     */
    protected $fixtures = [
        'app.ContratTypes',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        $config = $this->getTableLocator()->exists('ContratTypes') ? [] : ['className' => ContratTypesTable::class];
        $this->ContratTypes = $this->getTableLocator()->get('ContratTypes', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->ContratTypes);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * @uses \App\Model\Table\ContratTypesTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
