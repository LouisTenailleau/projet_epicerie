<?php
declare(strict_types=1);

namespace App\View\Cell;

use Cake\View\Cell;

use App\Model\Entity\ContactDonnee;
use App\Model\Entity\Contrat;
use App\Model\Entity\EpicerieVisite;
use App\Model\Entity\Famille;
use App\Model\Entity\Horaire;
use App\Model\Entity\Lien;
use App\Model\Entity\Permanence;
use App\Model\Entity\Personne;
use App\Model\Entity\Role;
use App\Model\Entity\Transaction;
use App\Model\Entity\Utilisateur;

/**
 * Navbar cell
 */
class NavbarCell extends Cell
{
    /**
     * List of valid options that can be passed into this
     * cell's constructor.
     *
     * @var array
     */
    protected $_validCellOptions = [];

    /**
     * Initialization logic run at the end of object construction.
     *
     * @return void
     */
    public function initialize(): void
    {
    }

    /**
     * Default display method.
     *
     * @return void
     */
    public function display()
    {
        $user = $this->request->getAttribute("identity") ? $this->request->getAttribute("identity")->getOriginalData() : false;
        $user_role = $user ? $user->get_role() : '';
        
        # Ici trouver tous les liens vers toutes les actions accessibles par le r�le de l'utilisateur
        # pour savoir quels liens afficher dans la navbar
        #$this->set('role', $user_role->nom);
    }
}
