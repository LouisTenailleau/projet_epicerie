<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\SituationfamsTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\SituationfamsTable Test Case
 */
class SituationfamsTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\SituationfamsTable
     */
    protected $Situationfams;

    /**
     * Fixtures
     *
     * @var array<string>
     */
    protected $fixtures = [
        'app.Situationfams',
        'app.Personnes',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        $config = $this->getTableLocator()->exists('Situationfams') ? [] : ['className' => SituationfamsTable::class];
        $this->Situationfams = $this->getTableLocator()->get('Situationfams', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->Situationfams);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * @uses \App\Model\Table\SituationfamsTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }

    /**
     * Test buildRules method
     *
     * @return void
     * @uses \App\Model\Table\SituationfamsTable::buildRules()
     */
    public function testBuildRules(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
