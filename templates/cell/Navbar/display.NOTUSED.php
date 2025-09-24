<?php

use App\Model\Entity\Equipe;
use App\Model\Entity\Famille;
use App\Model\Entity\Role;
use App\Model\Entity\Utilisateur;
use App\Test\TestCase\Model\Table\UtilisateursTableTest;

$user = $this->request->getAttribute('identity') ?? null;
$utilisateur = new Utilisateur();
$role = new Role();
$equipe = new Equipe();
$famille = new Famille();
$userID = $this->request->getAttribute('identity') ? $this->request->getAttribute('identity')->get('id') : false;
?>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <a class="navbar-brand" href="/Home"><img src="/img/mt31-epicerie_logo.png" style="width: 120px; background-color: white" alt="La main tendue"></a>
    <button class="navbar-toggler" type="button" data-toggle="collapse" 
        data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" 
        aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <ul class="sm-9 navbar-nav mr-auto">
            <li class="nav-item active">
                <a class="nav-link" href="/Home">Accueil<span class="sr-only">(current)</span></a>
            </li>
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    Equipiers
                </a>
                <div class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink">
                    <?php echo  $user->can('edit', $utilisateur) ? $this->Html->link('Nouveau','/Utilisateurs/creation',['class' => 'dropdown-item'] ) : '' ; ?>
                    <?php echo  $user->can('index', $utilisateur) ? $this->Html->link('Liste','/Utilisateurs', ['class' => 'dropdown-item'] ) : '' ; ?>
                    <?php echo  $user->can('index', $role) ? $this->Html->link('Rôles','/Roles', ['class' => 'dropdown-item'] ) : '' ; ?>
                    <?php echo  $user->can('index', $equipe) ? $this->Html->link('Équipes','/Equipes', ['class' => 'dropdown-item'] ) : '' ; ?>
                </div>
            </li>
            <?php //endif; ?>
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    Bénéficiaires
                </a>
                <div class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink">
                    <?php echo  $user->can('edit', $famille) ? $this->Html->link('Nouvelle famille','/Beneficiaires/creation',['class' => 'dropdown-item'] ) : '' ; ?>
                    <?php echo  $user->can('index', $famille) ? $this->Html->link('Liste générale','/Beneficiaires', ['class' => 'dropdown-item'] ) : '' ; ?>
                    <?php echo  $user->can('index', $famille) ? $this->Html->link('Listes par critères','/Beneficiaires', ['class' => 'dropdown-item'] ) : '' ; ?>
                    <?php echo  $user->can('index', $famille) ? $this->Html->link('Rechercher','#list', ['class' => 'dropdown-item', 'data-toggle' => 'modal'] ) : '' ; ?>
                </div>
            </li>
            <?php if($user->can('seeAchat', $utilisateur) ): ?>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        Achats épicerie
                    </a>
                    <div class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink">
                    <?php echo  $user->can('configurationPlanning', $utilisateur) ? $this->Html->link('Configuration du planning','#',['class' => 'dropdown-item'] ) : '' ; ?>
                    <?php echo  $user->can('planningAnnuel', $utilisateur) ? $this->Html->link('Planning annuel des permanences','#',['class' => 'dropdown-item'] ) : '' ; ?>
                    <?php echo  $user->can('totalCaisse', $utilisateur) ? $this->Html->link('Total caisse (par jour ou mois)','#',['class' => 'dropdown-item'] ) : '' ; ?>
                    <?php echo  $user->can('statistiques', $utilisateur) ? $this->Html->link('Statistiques','#',['class' => 'dropdown-item'] ) : '' ; ?>
                    </div>
                </li>
            <?php endif;?>
            <?php if($user->can('seeRepport', $utilisateur) ): ?>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        Rapports
                    </a>
                    <div class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink">
                        <a class="dropdown-item" href="#">Rapport trimestriel (Banque alimentaire)</a>
                        <a class="dropdown-item" href="#">Rapport annuel (banque alimentaire et FEP)</a>
                    </div>
                </li>
            <?php endif;?>
        </ul>
        <div class="navbar-nav my-2 mr-5 my-lg-0">
            <ul class="navbar-nav">
                <li class="nav-item dropdown">
                    
                    <?php if($userID): ?>
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <?php echo $this->request->getAttribute('identity')->get('prenom') . ' ' . $this->request->getAttribute('identity')->get('nom') ?>
                        </a>
                        <div class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink">
                            <a class="dropdown-item" href="/Utilisateurs/view/<?= $userID ?>">Profil</a>
                            <a class="dropdown-item" href="/Logout">Se deconnecter</a>
                        </div>
                    <?php else : ?>
                        <a class="dropdown-item" href="/Login">Se Connecter</a>
                    <?php endif; ?>
                </li>
            </ul>
        </div>
    </div>
</nav>


<div class="modal fade" id="list" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog" style="width: 80%">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="myModalLabel">Recherche de bénéficiaires</h4>
                <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Fermer</span></button>
            </div>
            <div class="modal-body">
                <?= $this->Form->create(null, array('url' => '/Familles/search'));  ?>
                <?= $this->Form->control('famille', ['label' => 'Famille']); ?>
                <?= $this->Form->control('nom', array('label' => 'Nom')); ?>
                <?= $this->Form->control('prenom', array('label' => 'Prénom')); ?>
                <?= $this->Form->control('contrat', array('label' => 'Identifiant contrat')); ?>
                <?= $this->Form->button('Lancer la recherche', ['controller'=>'Familles', 'action'=>'search']);  ?>
                <?= $this->Form->end();  ?>
            </div>
        </div>
    </div>
</div>