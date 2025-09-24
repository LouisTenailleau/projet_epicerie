<?php
declare(strict_types=1);

namespace App\Test\TestCase\Controller;

use App\Controller\UtilisateursController;
use Cake\TestSuite\IntegrationTestTrait;
use Cake\TestSuite\TestCase;
use Authorization\Exception\ForbiddenException;
use Cake\Datasource\Exception\RecordNotFoundException;
use Cake\I18n\FrozenDate;
use Cake\ORM\TableRegistry;

/**
 * App\Controller\UtilisateursController Test Case
 *
 * @uses \App\Controller\UtilisateursController
 */
class UtilisateursControllerTest extends TestCase
{
    use IntegrationTestTrait;

    /**
     * Fixtures
     *
     * @var array<string>
     */
    protected $fixtures = [
        'app.Equipes',
        'app.Roles',
        'app.Utilisateurs',
    ];


    public static function setUpBeforeClass(): void {

    }

    /*
    public function setUp(): void
    {
        parent::setUp();
        //TableRegistry::clear();
        $this->getTableLocator()->clear();
        //$this->Utilisateurs = $this->getTableLocator()->get('Utilisateurs');
        $this->Utilisateurs = TableRegistry::getTableLocator()->get('Utilisateurs');
        //$this->Utilisateurs = ClassRegistry::init('Utilisateurs');
        //$this->Utilisateurs->setDataSource('test');
        $this->Utilisateurs->cacheSources = false;
    }

    public function tearDown(): void {
        parent::tearDown();
        unset($this->Utilisateurs);
    }
    */


    /**
     * Test index method
     *
     * @return void
     * @uses \App\Controller\UtilisateursController::index()
     * @test
     */
    public function testIndexNoLogged(): void {
        $this->getTableLocator()->clear();

        $this->get('/Utilisateurs/index');
        $this->assertRedirectContains('/Login');
        $this->assertRedirect();
    }

    /**
     * Test index method
     *
     * @return void
     * @uses \App\Controller\UtilisateursController::index()
     */
    public function testIndex(): void
    {
        // -------- SET-UP -------- 
        //Si un utilisateur est connecté:
        $userId = 1; //Président
        $users = $this->getTableLocator()->get('Utilisateurs');
        $user = $users->get($userId);
        $this->session(['Auth' => $user]);

        //-------- EXECUTE -------- 
        $this->get('/Utilisateurs');

        //-------- ASSERTS -------- 
        //Test de la présence de 3 utilisateurs Actifs
        $user1 = $users->get(2);
        $user2 = $users->get(5);
        $user3 = $users->get(7);
        $this->assertResponseContains($user1->nom);
        $this->assertResponseContains($user2->nom);
        $this->assertResponseContains($user3->prenom);

        //Test de la non-présence d'un utilisateur Inactif
        $userInact = $users->get(12);
        $this->assertResponseNotContains($userInact->nom);
    }

    /**
     * Test index method
     *
     * @return void
     * @uses \App\Controller\UtilisateursController::index()
     */
    public function testIndexLogged(): void
    {
        // -------- SET-UP -------- 
        //Si un utilisateur est connecté:
        $userId = 1; //Président
        $users = $this->getTableLocator()->get('Utilisateurs');
        $user = $users->get($userId);
        $this->session(['Auth' => $user]);

        $this->get('/Utilisateurs/');

        $this->assertResponseOk();
    }

    /**
     * Test view method
     *
     * @return void
     * @uses \App\Controller\UtilisateursController::view()
     */
    public function testView(): void
    {
        // -------- SET-UP -------- 
        //Si un utilisateur est connecté:
        $userId = 1; //Président
        $users = $this->getTableLocator()->get('Utilisateurs');
        $user = $users->get($userId);
        $this->session(['Auth' => $user]);
        
        $expected = $users->get(4);


        //-------- EXECUTE -------- 
        $this->get('/Utilisateurs/view/4');
        
        //-------- ASSERTS -------- 
        $this->assertResponseContains($expected->nom);
        $this->assertResponseContains($expected->email);
        $this->assertResponseContains($expected->prenom);
    }

    /**
     * Test view method
     *
     * @return void
     * @uses \App\Controller\UtilisateursController::view()
     */
    public function testViewNoLogged(): void
    {
        $this->get('/Utilisateurs/view/1');

        $this->assertRedirectContains('/Login');
        $this->assertRedirect();
    }

    /**
     * Test view method
     *
     * @return void
     * @uses \App\Controller\UtilisateursController::index()
     */
    public function testViewLogged(): void
    {
        // -------- SET-UP -------- 
        //Si un utilisateur est connecté:
        $userId = 1; //Président
        $users = $this->getTableLocator()->get('Utilisateurs');
        $user = $users->get($userId);
        $this->session(['Auth' => $user]);

        $this->get('/Utilisateurs/view/1');

        $this->assertResponseOk();
    }

    public function testAddWithFormPosted(): void{
        
        // -------- SET-UP -------- 
        //Si un utilisateur est connecté:
        $userId = 1; //Président
        $users = $this->getTableLocator()->get('Utilisateurs');
        $user = $users->get($userId);
        $this->session(['Auth' => $user]);
        $this->enableSecurityToken(); //Activation du token de sécurité
        $form = [
            'email' => 'new.email@mail.com',
            'nom' => 'newName',
            'prenom' => 'NewFirstName',
            'password' => 'MainTendue31',
            'role_id' => 3,
            'telephone' => '0202020202',
            'date_naissance' => '2022-02-03',
            'adresse' => 'New Adresse',
            'code_postal' => 12345,
            'ville' => 'New Ville',
            'date_entree' => '2022-04-26',
            'date_sortie' => null,
            'observation' => null,
            'can_connect' => true,
        ];

        // -------- EXECUTION -------- 
        $this->post('/Utilisateurs/creation',$form);
        $returnUser = $users->get(13);

        // -------- ASSERTS -------- 
        $roles = $this->getTableLocator()->get('Roles');
        $role = $roles->get(3);

        $this->assertRedirectContains('/Utilisateurs/view/');

        $this->assertSame('new.email@mail.com',$returnUser->email);
        $this->assertSame('newName',$returnUser->nom);
        $this->assertSame('NewFirstName',$returnUser->prenom);
        $this->assertSame($role->id,$returnUser->role_id);
        $this->assertSame('0202020202',$returnUser->telephone);
        $this->assertEquals(new FrozenDate('2022-02-03'),$returnUser->date_naissance);
        $this->assertSame('New Adresse',$returnUser->adresse);
        $this->assertSame('12345',$returnUser->code_postal);
        $this->assertSame('New Ville',$returnUser->ville);
        $this->assertEquals(new FrozenDate('2022-04-26'),$returnUser->date_entree);
        $this->assertEquals(null,$returnUser->date_sortie);
        $this->assertEquals(null,$returnUser->observation);
        $this->assertEquals(true,$returnUser->can_connect);
    }

    /**
     * Test add method (formulaire affiché)
     *
     * @return void
     * @uses \App\Controller\UtilisateursController::add()
     */
    public function testAdd(): void
    {
        //Si un utilisateur est connecté:
        $userId = 1; //Président
        $users = $this->getTableLocator()->get('Utilisateurs');
        $user = $users->get($userId);
        $this->enableSecurityToken(); //Activation du token de sécurité
        $this->session(['Auth' => $user]);

        $this->get('/Utilisateurs/add');

        $this->assertResponseOk();
    }

    /**
     * Test edit method
     *
     * @return void
     * @uses \App\Controller\UtilisateursController::edit()
     */
    public function testEditWithFormPosted(): void
    {
        // Scenario : Le President peut modifier les données du Trésorier

        // - Connexion du user President (id 1)
        $userId = 1; //Président
        $users = $this->getTableLocator()->get('Utilisateurs');
        $user = $users->get($userId);
        $this->enableSecurityToken(); //Activation du token de sécurité
        $this->session(['Auth' => $user]);

        
        // - Modification du user Tresorier (id 2)
        $userOrig = $users->get(2);
        $form = [
            'email' => 'new.email@mail.com',
            'nom' => 'newName',
            'prenom' => 'NewFirstName',
            'password' => $userOrig->password,
            'role_id' => $userOrig->role_id,
            'telephone' => '0202020202',
            'date_naissance' => '2022-02-03',
            'adresse' => 'New Adresse',
            'code_postal' => 12345,
            'ville' => 'New Ville',
            'date_entree' => '2022-04-26',
            'date_sortie' => null,
            'observation' => null,
            'can_connect' => true,
        ];
        $this->post('/Utilisateurs/edit/2',$form);
        
        // - Check que les données du Tresorier en BD ont bien été mises à jour
        $userUpdated = $users->get(2);
        $this->assertSame('new.email@mail.com', $userUpdated->email);
        $this->assertSame('newName', $userUpdated->nom);
        $this->assertSame('NewFirstName', $userUpdated->prenom);
        $this->assertSame($userOrig->password, $userUpdated->password);
        $this->assertSame($userOrig->role_id, $userUpdated->role_id);
        $this->assertSame('0202020202', $userUpdated->telephone);
        $this->assertEquals(new FrozenDate('2022-02-03'), $userUpdated->date_naissance);
        $this->assertSame('New Adresse', $userUpdated->adresse);
        $this->assertSame('12345', $userUpdated->code_postal);
        $this->assertSame('New Ville', $userUpdated->ville);
        $this->assertEquals(new FrozenDate('2022-04-26'), $userUpdated->date_entree);
        $this->assertEquals(null, $userUpdated->date_sortie);
        $this->assertEquals(null, $userUpdated->observation);
        $this->assertEquals(true, $userUpdated->can_connect);

        //$this->assertRedirect('/Utilisateurs/view/2');

    }

    /**
     * Test edit method (formulaire affiché)
     *
     * @return void
     * @uses \App\Controller\UtilisateursController::edit()
     */
    public function testEdit(): void
    {
        //Si un utilisateur est connecté:
        $userId = 1; //Président
        $users = $this->getTableLocator()->get('Utilisateurs');
        $user = $users->get($userId);
        $this->enableSecurityToken(); //Activation du token de sécurité
        $this->session(['Auth' => $user]);

        $this->get('/Utilisateurs/edit/2');

        $this->assertResponseOk();
    }

    /**
     * Test delete method with user not Authenticated
     *
     * @return void
     * @uses \App\Controller\UtilisateursController::delete()
     */
    public function testDeleteNotAuthenticated(): void
    {
        $this->get('/Utilisateurs/delete');
        $this->assertRedirectContains('/Login');
    }

    /**
     * Teste si on peut faire un GET sur delete
     */
    public function testDeleteMethodNotAllowed(): void{
        
        // Scenario : Test qu'un user (President) ne peut pas se supprimer lui-même
        
        $userId = 1; //Président
        $users = $this->getTableLocator()->get('Utilisateurs');
        $user = $users->get($userId);
        $this->session(['Auth' => $user]);

        $this->get('/Utilisateurs/delete');

        $this->assertResponseCode(405); //Code d'erreur si méthode non autorisée
    }

    /**
     * Test la suppression d'un bénévole via formulaire soumis
     */
    public function testDelete():void{
        //Si un utilisateur est connecté:
        $userId = 1; //Président
        $users = $this->getTableLocator()->get('Utilisateurs');
        $user = $users->get($userId);
        $this->enableSecurityToken(); //Activation du token de sécurité
        $this->session(['Auth' => $user]);

        $this->post('/Utilisateurs/delete/2');

        $this->assertRedirectContains('/Utilisateurs');

        $users = $this->getTableLocator()->get('Utilisateurs');
        $this->expectException(RecordNotFoundException::class);
        $userDeleted = $users->get(2); //Teste si l'exception est levée
    }

    /**
     * Test si le formulaire Login s'affiche
     *
     * @return void
     * @uses \App\Controller\UtilisateursController::login()
     */
    public function testLogin(): void
    {
        $this->get('/Login');

        $this->assertResponseOk();
    }

    /**
     * Teste si le formulaire (avec de bons id + can_connect) redirige vers la 
     * page d'accueil
     */
    public function testLoginWithIds(): void{
        $this->enableSecurityToken(); //Activation du token de sécurité
        //President Connect
        $form = [
            'email' => 'pres@role.fr',
            'password' => 'MainTendue31'
        ];
        $this->post('/Login',$form);

        $this->assertRedirect('/Home');
    }

    /**
     * Test logout method
     *
     * @return void
     * @uses \App\Controller\UtilisateursController::logout()
     */
    public function testDeconnexion(): void
    {
        //Si un utilisateur est connecté:
        $userId = 1; //Président
        $users = $this->getTableLocator()->get('Utilisateurs');
        $user = $users->get($userId);
        $this->session(['Auth' => $user]);
        
        $this->get('/Utilisateurs/logout');
        $this->assertRedirect('/Login');
        // TODO: tester que l'utilisateur id 1 n'est plus dans la session
    }

    /**
     * Teste si un Utilisateur non autorisé à ajouter des bénévoles peut le faire
     */
    public function testPreparateurCannotAddUser() :void{

        $userId = 8; //Préparateur

        $users = $this->getTableLocator()->get('Utilisateurs');
        $user = $users->get($userId);
        $this->session(['Auth' => $user]);
        
        $this->get('/Utilisateurs/add');

        $this->assertResponseCode(403); //Non autorisé
    }

    /**
     * Teste si le formulaire d'ajout s'affiche
     */
    public function testPresidentCanAddUser() :void{

        $userId = 1; //Président

        $users = $this->getTableLocator()->get('Utilisateurs');
        $user = $users->get($userId);
        $this->session(['Auth' => $user]);
        
        $this->get('/Utilisateurs/add');

        $this->assertResponseOk();
    }

    /**
     * Teste si le filtre d'activité fonctionne
     */
    public function testFilters() :void{
        //Connexion avec le président
        $userId = 1; //Président
        $users = $this->getTableLocator()->get('Utilisateurs');
        $user = $users->get($userId);
        $this->session(['Auth' => $user]);

        //Execution
        $this->get('/Utilisateurs');
        $this->assertResponseContains('Liste des bénévoles (9)'); //Nombre de bénévoles actifs = 9 dans les Fixtures
        $this->assertResponseContains('pres@role.fr');
        $this->assertResponseContains('caiss@role.fr');
        $this->assertResponseContains('prep@role.fr');
        $this->assertResponseNotContains('louis.tnlsvt@gmail.com');
        $this->assertResponseNotContains('cisp@role.fr');

        $this->get('/Utilisateurs?filters=Inactifs');
        $this->assertResponseContains('Liste des bénévoles (2)'); //Nombre de bénévoles inactifs = 2 dans les Fixtures
        $this->assertResponseNotContains('pres@role.fr');
        $this->assertResponseNotContains('caiss@role.fr');
        $this->assertResponseNotContains('prep@role.fr');
        $this->assertResponseContains('louis.tnlsvt@gmail.com');
        $this->assertResponseContains('cisp@role.fr');

        $this->get('/Utilisateurs?filters=All');
        $this->assertResponseContains('Liste des bénévoles (11)'); //Nombre de bénévoles 11
        $this->assertResponseContains('pres@role.fr');
        $this->assertResponseContains('caiss@role.fr');
        $this->assertResponseContains('prep@role.fr');
        $this->assertResponseContains('louis.tnlsvt@gmail.com');
        $this->assertResponseContains('cisp@role.fr');
    }
}
