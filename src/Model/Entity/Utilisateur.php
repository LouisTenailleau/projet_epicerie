<?php

declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;
use Authentication\PasswordHasher\DefaultPasswordHasher;
use App\Model\Entity\Role;
use Cake\ORM\TableRegistry;

use Authorization\IdentityInterface as AuthorizationIdentity;
use Authentication\IdentityInterface as AuthenticationIdentity;

use Authorization\AuthorizationServiceInterface;
use Authorization\Policy\ResultInterface;
use Cake\ORM\Locator\LocatorAwareTrait;


/**
 * Utilisateur Entity
 *
 * @property int $id
 * @property string $email
 * @property string|null $nom
 * @property string|null $prenom
 * @property string $password
 * @property int|null $role_id
 * @property string|null $telephone
 * @property \Cake\I18n\FrozenDate|null $date_naissance
 * @property string|null $adresse
 * @property string|null $code_postal
 * @property string|null $ville
 * @property \Cake\I18n\FrozenTime|null $created
 * @property \Cake\I18n\FrozenTime|null $modified
 * @property \Cake\I18n\FrozenDate|null $date_entree
 * @property \Cake\I18n\FrozenDate|null $date_sortie
 * @property string|null $observation
 * @property bool $can_connect
 *
 * @property \App\Model\Entity\Role $role
 * @property \App\Model\Entity\EpicerieVisite[] $epicerie_visites
 */
class Utilisateur extends Entity implements AuthenticationIdentity, AuthorizationIdentity
{
    /**
     * Fields that can be mass assigned using newEntity() or patchEntity().
     *
     * Note that when '*' is set to true, this allows all unspecified fields to
     * be mass assigned. For security purposes, it is advised to set '*' to false
     * (or remove it), and explicitly make individual fields accessible as needed.
     *
     * @var array<string, bool>
     */
    protected $_accessible = [
        '*' => true,
        'id' => false,
    ];
    /*
    protected $_accessible = [
        'email' => true,
        'nom' => true,
        'prenom' => true,
        'password' => true,
        'role_id' => true,
        'telephone' => true,
        'date_naissance' => true,
        'adresse' => true,
        'code_postal' => true,
        'ville' => true,
        'created' => true,
        'modified' => true,
        'date_entree' => true,
        'date_sortie' => true,
        'observation' => true,
        'can_connect' => true,
        'role' => true,
        'epicerie_visites' => true,
    ];
    */

    /**
     * Fields that are excluded from JSON versions of the entity.
     *
     * @var array<string>
     */
    protected $_hidden = [
        'password',
    ];

    /**
     * Password setter
     * Hashes the passwords automatically
     */
    protected function _setPassword(string $password)
    {
        $hasher = new DefaultPasswordHasher();
        return $hasher->hash($password);
    }

    /**
     * Authentication\IdentityInterface method
     */
    public function getIdentifier()
    {
        return $this->id;
    }

    // /**
    //  * Authentication\IdentityInterface method
    //  */
    // public function getOriginalData()
    // {
    //     return $this;
    // }

    /**
     * Random password generator
     * Generates a new password
     */
    public function set_random_password($show_generated_password = false)
    {
        $chars = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $password = '';
        for ($i=0 ; $i < 5 ; $i++ ) {
            $index = rand(0, strlen($chars) - 1);
            $password .= $chars[$index];
        }
        $this->password = $password;
        if ($show_generated_password == true) {
            return $password;
        }
    }

    public function get_pnom_nom() {
        return $this->prenom . ' ' . $this->nom;
    }

    public function get_role() {
        //return TableRegistry::get('Roles')->get($this->role_id);
        return TableRegistry::getTableLocator()->get('Roles')->get($this->role_id);
        
        // A partir de 4.3 on va pouvoir utiliser plutot :
        //return $this->getTableLocator()->get('Roles')->get($this->role_id);
        //return $this->fetchTable('Roles')->get($this->role_id);
        // Depuis un controleur :
        //return $this->fetchTable('Roles')->get($this->role_id);
    }
    public function get_equipe() { return $this->get_role()->get_equipe(); }
    public function get_equipe_nom() { return $this->get_role()->get_equipe_nom(); }

    /**
     * Authorization\IdentityInterface method
     */
    public function can($action, $resource): bool
    {
        return $this->authorization->can($this, $action, $resource);
    }

    /**
     * Authorization\IdentityInterface method
     */
    public function canResult($action, $resource): ResultInterface
    {
        return $this->authorization->canResult($this, $action, $resource);
    }

    /**
     * Authorization\IdentityInterface method
     */
    public function applyScope($action, $resource)
    {
        return true;
        return $this->authorization->applyScope($this, $action, $resource);
    }

    /**
     * Authorization\IdentityInterface method
     */
    public function getOriginalData()
    {
        return $this;
    }

    /**
     * Setter to be used by the middleware.
     */
    public function setAuthorization(AuthorizationServiceInterface $service)
    {
        $this->authorization = $service;
        //debug($this->authorization);

        return $this;
    }
}

