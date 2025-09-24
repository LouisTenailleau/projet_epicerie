<?php

/**
 * @var \App\View\AppView $this
 */

use App\Model\Entity\EpicerieVisite;
use App\Model\Entity\Equipe;
use App\Model\Entity\Famille;
use App\Model\Entity\RendezvousFoyer;
use App\Model\Entity\Role;
use App\Model\Entity\Log;
use App\Model\Entity\PlanningPermanence;
use App\Model\Entity\Utilisateur;
use App\Model\Entity\Message;
use App\Test\TestCase\Model\Table\UtilisateursTableTest;
use Cake\I18n\FrozenDate;

$user = $this->request->getAttribute('identity') ?? null;
$utilisateur = new Utilisateur();
$planning = new PlanningPermanence();
$role = new Role();
$equipe = new Equipe();
$famille = new Famille();
$rendezvous_foyer = new RendezvousFoyer();
$message = new Message();
$visite = new EpicerieVisite();
$log = new Log();
$userID = $this->request->getAttribute('identity') ? $this->request->getAttribute('identity')->get('id') : false;

if (isset($blockTitle)) {
    $this->assign('title', $blockTitle);
}
if (isset($pageTitle)) {
    $this->assign('title', $pageTitle);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        <?php
        $pageName = $this->fetch('title');
        echo $pageName;
        ?>
    </title>

    <?php
    echo $this->Html->css('/bootstrap_template/css/bootstrap.css');
    echo $this->Html->css('/bootstrap_template/vendors/choices.js/choices.min.css');
    echo $this->Html->css('/bootstrap_template/vendors/chartjs/Chart.min');
    echo $this->Html->css('/bootstrap_template/vendors/perfect-scrollbar/perfect-scrollbar');
    echo $this->Html->css('/bootstrap_template/vendors/simple-datatables/style');
    echo $this->Html->css('/bootstrap_template/css/app.css');
    echo $this->Html->meta([
        'rel' => 'shortcut icon',
        'link' => '/img/mt31-epicerie_logo.png',
    ]);

    ?>
    <?= $this->Html->css('https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css') ?>
</head>

<body>

    <div id="app">

        <div id="sidebar" class='<?php if (isset($_COOKIE['isNavBarActive'])) {
                                        echo $_COOKIE['isNavBarActive'];
                                    } else {
                                        echo '';
                                    } ?>'>
            <div class="sidebar-wrapper active">
                <div class="sidebar-header">
                    <?php echo $this->Html->image('/bootstrap_template/images/logoMainTendue.png'); ?>
                </div>
                <div class="sidebar-menu">
                    <ul class="menu">
                        <li class="sidebar-title">Menu Principal</li>
                        <li class="sidebar-item <?= $pageName == 'Pages' ? 'active' : '' ?>">
                            <a href="/" class='sidebar-link'>
                                <i data-feather="home" width="20"></i>
                                <span>Accueil</span>
                            </a>
                        </li>
                        <?php if ($user->can('index', $utilisateur)) : ?>
                            <li class="sidebar-item <?= $pageName == 'Utilisateurs' ? 'active' : '' ?>">
                                <a href="/Utilisateurs" class='sidebar-link'>
                                    <i data-feather="user" width="20"></i>
                                    <span>Membres/Bénévoles</span>
                                </a>
                            </li>
                        <?php endif; ?>
                        <?php if ($user->can('index', $famille)) : ?>
                            <li class="sidebar-item <?= $pageName == 'Familles' ? 'active' : '' ?>">
                                <a href="/Beneficiaires" class='sidebar-link'>
                                    <i data-feather="users" width="20"></i>
                                    <span>Bénéficiaires</span>
                                </a>
                            </li>
                        <?php endif; ?>
                        <?php if ($user->can('index', $rendezvous_foyer)) : ?>
                            <li class="sidebar-item <?= $pageName === 'RendezvousFoyers' || $pageName === 'RendezvousCreneaux' ? 'active' : '' ?>">
                                <a href="/RendezvousFoyers" class='sidebar-link'>
                                    <i data-feather="calendar" width="20"></i>
                                    <span>Rendez-vous</span>
                                </a>
                            </li>
                        <?php endif; ?>
                        <?php if ($user->can('viewDailyList', $famille)) : ?>
                            <li class="sidebar-item <?= $pageName == 'Epicerie' ? 'active' : '' ?>">
                                <?= $this->Html->link('<i data-feather="shopping-bag" width="20"></i><span>Epicerie</span>', 'Beneficiaires/Daily', ['escape' => false, 'class' => 'sidebar-link']) ?>
                            </li>
                        <?php endif; ?>

                        <!-- RAPPORTS -->
                        <?php if ($user->can('seeRapports', $utilisateur)) : ?>
                            <li class="sidebar-item <?= $pageName == 'Rapports' ? 'active' : '' ?>">
                                <?= $this->Html->link(
                                    '<i data-feather="archive" width="20"></i><span>Rapports</span>',
                                    'Rapports',
                                    ['escape' => false, 'class' => 'sidebar-link']
                                )
                                ?>
                            </li>
                        <?php endif ?>

                        <!-- CONFIG -->
                        <?php if ($user->can('seeConfig', $utilisateur)) : ?>
                            <li class="sidebar-item  has-sub <?= preg_match('#^Configuration#', $pageName) ? 'active' : '' ?>"">
                                <a href=" #" class='sidebar-link'>
                                <i data-feather="tool" width="20"></i>
                                <span>Configurations</span>
                                </a>
                                <ul class="submenu page-header-content <?= preg_match('#^Configuration#', $pageName) ? 'active' : '' ?>">
                                    <li>
                                        <?php
                                        # Voir src/Policy/UtilisateurPolicy.php editPermanencesVendeursConfig()
                                        echo  $user->can('editPermanencesVendeursConfig', $utilisateur) ? $this->Html->link('Vendeurs - Permanences', 'Configuration/vendeurs',) : '';
                                        ?>
                                    </li>
                                    <li>
                                        <?php
                                        # Voir src/Policy/UtilisateurPolicy.php canRoles()
                                        echo  $user->can('roles', $utilisateur) ? $this->Html->link('Rôle(s) des Bénévoles', 'Utilisateurs/roles',) : '';
                                        ?>
                                    </li>
                                    <li>
                                        <?php
                                        # Voir src/Policy/RolePolicy.php canIndex()
                                        echo  $user->can('index', $role) ? $this->Html->link('Rôles', '/Roles',) : '';
                                        ?>
                                    </li>
                                    <li>
                                        <?php
                                        # Voir src/Policy/EquipePolicy.php canIndex()
                                        echo  $user->can('index', $equipe) ? $this->Html->link('Équipes', '/Equipes',) : '';
                                        ?>
                                    </li>
                                    <li>
                                        <?php
                                        # Voir src/Policy/MessagePolicy.php canIndex()
                                        echo  $user->can('index', $message) ? $this->Html->link('Annonces', '/Messages') : '';
                                        ?>
                                    </li>
                                    <li>
                                        <?php
                                        # Voir src/Policy/LogPolicy.php canIndex()
                                        echo  $user->can('index', $log) ? $this->Html->link('Logs', '/Logs') : '';
                                        ?>
                                    </li>
                                    <li>
                                        <?php
                                        # Voir src/Policy/LogPolicy.php canIndex()
                                        echo  $user->can('changelog', $log) ? $this->Html->link('Changements', '/Logs/changelog') : '';
                                        ?>
                                    </li>
                                </ul>
                            </li>
                        <?php endif; ?>
                        <!-- END CONFIG -->

                        <li class="sidebar-item mt-5">
                            <a href="http://www.maintendue31.org/" class='sidebar-link'>
                                <i data-feather="log-out" width="20"></i>
                                <span>Site web public</span>
                            </a>
                        </li>

                        <li>
                            <!--
                            <center>
                                <b>
                                    ***************************************************<br>
                                    Le logiciel MT31-EPICERIE<br>
                                    a fêté son 1er anniversaire<br>
                                    le 17 juin 2023<br>
                                    ***************************************************
                                </b>
                                <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSmI5QhGachdnb_hDXaLPCVhLS7i7aM2d0EqA&usqp=CAU">
                            </center>
                            <img src="/img/annonces/anniv2.jpeg">
                            -->
                        </li>

                    </ul>
                </div>
                <button class="sidebar-toggler btn x" onClick='updateSession()'><i data-feather="x"></i></button>
            </div>
        </div>

        <div id="main">
            
            <nav class="navbar navbar-header navbar-expand navbar-light">
                <a class="sidebar-toggler" href="#" onClick='updateSession()'><span class="navbar-toggler-icon"></span></a>
                <button class="btn navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav d-flex align-items-center navbar-light ms-auto">
                        <li class="dropdown">
                            <a href="#" data-bs-toggle="dropdown" class="nav-link dropdown-toggle nav-link-lg nav-link-user">
                                <div>
                                    <div class="avatar me-1">
                                        <i data-feather="user"></i>
                                    </div>
                                    <?php if ($userID) : ?>
                                        <?= $userID ? $this->request->getAttribute('identity')->get('prenom') . ' ' . $this->request->getAttribute('identity')->get('nom') . ' (' . $_SESSION['listeRoles'][$this->request->getAttribute('identity')->get('role_id')] . ')' : '' ?>
                                    <?php endif; ?>
                                </div>

                            </a>
                            <div class="dropdown-menu dropdown-menu-end">
                                <?php if ($userID) : ?>
                                    <a class="dropdown-item" href="/Utilisateurs/view/<?= $userID ?>"><i data-feather="user"></i> Profil</a>
                                    <?php if (count($_SESSION['listeRoles']) > 1) : ?>
                                        <div class="dropdown-divider"></div>
                                        <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#modalChangerRole"><i data-feather="refresh-cw"></i> Changer de rôle</a>
                                        <div class="dropdown-divider"></div>
                                    <?php endif; ?>
                                    <a class="dropdown-item" href="/Logout"><i data-feather="log-out"></i>Déconnexion</a>
                                <?php else : ?>
                                    <a class="dropdown-item" href="/Login"><i data-feather="log-in"></i>Se Connecter</a>
                                <?php endif; ?>

                            </div>
                        </li>
                    </ul>
                </div>
            </nav>
            <?= $this->Flash->render() ?>
            <?= $this->fetch('content') ?>
            
            <footer>
                <div class="footer clearfix mb-0 text-muted">
                    <div class="float-start">

                        <!-- VERSION -->
                        <p>
                            Application web MT31-Epicerie :
                            <?php
                            $version = "Version 1.1.3 (10/04/2024)";
                            echo $user->can('changelog', $log) ? $this->Html->link($version, '/Logs/changelog') : '';
                            /*
                            echo $this->Html->meta([
                                'rel' => 'shortcut icon',
                                'link' => '/img/annonces/anniv2.jpeg',
                            ]);
                            */
                            ?>
                    
                        <!-- MESSAGE -->
                        <div>
                            *** Le logiciel MT31-EPICERIE a fêté son 1er anniversaire le 17 juin 2023 ***
                            <!--
                                <img src="data:image/jpeg;base64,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">
                            -->
                        </div>

                            <!--
                            <img src="/img/annonces/anniv2.jpeg">
                            -->

                        </p>
                    </div>
                    <div class="float-end">
                        <p> Développé avec <span class='text-danger'><i data-feather="heart"></i></span> pour l'association Main Tendue 31</p>
                    </div>
                </div>
            </footer>

        </div>

    </div>

    <!--Modal Changement de rôle -->
    <div class="modal fade text-left" id="modalChangerRole" tabindex="-1" role="dialog" aria-labelledby="myModalLabel130" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" role="document">
            <div class="modal-content">
                <div class="modal-header bg-success">
                    <h5 class="modal-title white" id="myModalLabel130">Choisir votre rôle</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <?= $this->Form->create(null, ['url' => ['controller' => 'Utilisateurs', 'action' => "/changeRole"]]) ?>
                <div class="modal-body">
                    <div class="d-flex justify-content-center align-items-center">
                        <?= $this->Form->control('URL', ['value' => $this->getRequest()->getRequestTarget(), 'type' => 'hidden', 'label' => false]) ?>
                        <?= $this->Form->control('roleAChanger', ['options' => $_SESSION['listeRoles'], 'label' => false, 'value' => $_SESSION['Auth']->role_id]) ?>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light-secondary" data-bs-dismiss="modal">
                        <i class="bx bx-x d-block d-sm-none"></i>
                        <span class="d-none d-sm-block">Annuler</span>
                    </button>
                    <?= $this->Form->submit('Valider', ['class' => 'btn btn-success']) ?>
                </div>
                <?= $this->Form->end() ?>
            </div>
        </div>
    </div>


    <?php
        echo $this->Html->script('/bootstrap_template/js/feather-icons/feather.min');
        echo $this->Html->script('/bootstrap_template/vendors/perfect-scrollbar/perfect-scrollbar.min');
        echo $this->Html->script('/bootstrap_template/js/app');

        echo $this->Html->script('/bootstrap_template/vendors/chartjs/Chart.min');
        echo $this->Html->script('/bootstrap_template/vendors/apexcharts/apexcharts.min');
        echo $this->Html->script('/bootstrap_template/js/pages/dashboard');

        echo $this->Html->script('/bootstrap_template/js/main');
    ?>

    <script>
        console.log(getCookie("isNavBarActive"));

        if (getCookie("isNavBarActive") == 'null') {
            setCookie("isNavBarActive", 'active');
        }

        function updateSession() {
            let isActive = document.getElementById("sidebar").classList.contains('active');
            if (isActive) {
                setCookie("isNavBarActive", '0');
                console.log('NavBar Active  : 0');
            } else {
                setCookie("isNavBarActive", 'active');
                console.log('NavBar Inactive : active');
            }
        }

        function setCookie(cname, cvalue, exdays) {
            const d = new Date();
            d.setTime(d.getTime() + (exdays * 24 * 60 * 60 * 1000));
            let expires = "expires=" + d.toUTCString();
            document.cookie = cname + "=" + cvalue + ";" + expires + ";path=/";
        }

        function getCookie(cname) {
            let name = cname + "=";
            let ca = document.cookie.split(';');
            for (let i = 0; i < ca.length; i++) {
                let c = ca[i];
                while (c.charAt(0) == ' ') {
                    c = c.substring(1);
                }
                if (c.indexOf(name) == 0) {
                    return c.substring(name.length, c.length);
                }
            }
            return "";
        }
    </script>

</body>

</html>