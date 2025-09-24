<?php
declare(strict_types=1);

namespace App\Test\TestCase\Controller;

use App\Controller\PersonnesController;
use Cake\TestSuite\IntegrationTestTrait;
use Cake\TestSuite\TestCase;

/**
 * App\Controller\PersonnesController Test Case
 *
 * @uses \App\Controller\PersonnesController
 */
class PersonnesControllerTest extends TestCase
{
    use IntegrationTestTrait;

    /**
     * Fixtures
     *
     * @var array<string>
     */
    protected $fixtures = [
        'app.Personnes',
        'app.Familles',
        'app.Liens',
        'app.Transactions',
        'app.Horaires',
        'app.Permanences',
        'app.PlanningPermanences',
        'app.Contrats',
    ];

    /**
     * Test isAuthorized method
     *
     * @return void
     * @uses \App\Controller\PersonnesController::isAuthorized()
     */
    public function testIsAuthorized(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }

    /**
     * Test list method
     *
     * @return void
     * @uses \App\Controller\PersonnesController::list()
     */
    public function testList(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }

    /**
     * Test index method
     *
     * @return void
     * @uses \App\Controller\PersonnesController::index()
     */
    public function testIndex(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }

    /**
     * Test view method
     *
     * @return void
     * @uses \App\Controller\PersonnesController::view()
     */
    public function testView(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }

    /**
     * Test add method
     *
     * @return void
     * @uses \App\Controller\PersonnesController::add()
     */
    public function testAdd(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }

    /**
     * Test edit method
     *
     * @return void
     * @uses \App\Controller\PersonnesController::edit()
     */
    public function testEdit(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }

    /**
     * Test addInPopup method
     *
     * @return void
     * @uses \App\Controller\PersonnesController::addInPopup()
     */
    public function testAddInPopup(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }

    /**
     * Test editInPopup method
     *
     * @return void
     * @uses \App\Controller\PersonnesController::editInPopup()
     */
    public function testEditInPopup(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }

    /**
     * Test delete method
     *
     * @return void
     * @uses \App\Controller\PersonnesController::delete()
     */
    public function testDelete(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }

    /**
     * Test deleteMember method
     *
     * @return void
     * @uses \App\Controller\PersonnesController::deleteMember()
     */
    public function testDeleteMember(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
