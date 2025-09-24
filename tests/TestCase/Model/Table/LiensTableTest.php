<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\LiensTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\LiensTable Test Case
 */
class LiensTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\LiensTable
     */
    protected $Liens;

    /**
     * Fixtures
     *
     * @var array
     */
    protected $fixtures = [
        'app.Liens',
        'app.Personnes',
        'app.Familles',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    public function setUp(): void
    {
        parent::setUp();
        $config = $this->getTableLocator()->exists('Liens') ? [] : ['className' => LiensTable::class];
        $this->Liens = $this->getTableLocator()->get('Liens', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown(): void
    {
        unset($this->Liens);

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
