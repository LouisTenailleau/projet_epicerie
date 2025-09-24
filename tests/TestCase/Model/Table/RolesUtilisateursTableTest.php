<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\RolesUtilisateursTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\RolesUtilisateursTable Test Case
 */
class RolesUtilisateursTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\RolesUtilisateursTable
     */
    protected $RolesUtilisateurs;

    /**
     * Fixtures
     *
     * @var array<string>
     */
    protected $fixtures = [
        'app.RolesUtilisateurs',
        'app.Utilisateurs',
        'app.Roles',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        $config = $this->getTableLocator()->exists('RolesUtilisateurs') ? [] : ['className' => RolesUtilisateursTable::class];
        $this->RolesUtilisateurs = $this->getTableLocator()->get('RolesUtilisateurs', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->RolesUtilisateurs);

        parent::tearDown();
    }

    /**
     * Test buildRules method
     *
     * @return void
     * @uses \App\Model\Table\RolesUtilisateursTable::buildRules()
     */
    public function testBuildRules(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
