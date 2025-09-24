<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Role $role
 */

use App\Model\Entity\Role;
#use App\Model\Entity\Famille;
#use App\Policy\FamillePolicy;

use \BootstrapUI\View\Helper\HtmlHelper;
use \BootstrapUI\View\Helper\FormHelper;

// From Controller
$role = $role;


$roleEntity = new Role();
$user = $this->request->getAttribute('identity') ?? null;


/* *********************
 * SECTIONS (fonctions)
 * *********************
 */

function display_section_form(
    Role $role, 
    HtmlHelper $Html) : void {
    ?>
    <div class="form-body">
        <div class="row">
            <div class="column-responsive column-80">
                <br>
                <table class='table table-striped table-borderless' style="margin-bottom: 30px">

                <tr>
                    <th><?= __('Nom long') ?></th>
                    <td><?= h($role->nom_visible) ?></td>
                </tr>

                <tr>
                    <th><?= __('Equipe') ?></th>
                    <td><?= isset($role->equipe->id) ? $Html->link($role->equipe->nom, ['controller' => 'Equipes', 'action' => 'view', $role->equipe->id]) : 'Aucune équipe associée à ce rôle.'?></td>
                </tr>

                <tr>
                    <th><?= __('Description') ?></th>
                    <td><?= h($role->description) ?></td>
                </tr>
                
                </table>
            </div>
        </div>
    </div>
    <?php
}

function display_section_form_buttons(
    Role $role, 
    App\Model\Entity\Utilisateur $user, 
    #\App\Model\Entity\Role $roleEntity,
    HtmlHelper $Html,
    FormHelper $Form) : void {
    ?>
    <div class="float-right" style="margin-right : 10px">
        <?php 
        #echo $user->can('edit', $roleEntity) ? $Html->link(__('Modifier'), ['action' => 'edit', $role->id], ['class' => 'btn btn-primary active']) : '';
        echo $user->can('edit', $role) ? $Html->link(__('Modifier'), ['action' => 'edit', $role->id], ['class' => 'btn btn-primary active']) : '';
        echo "&nbsp;";
        #echo $user->can('delete', $roleEntity) ? ($Form->postLink(__('Supprimer'), ['action' => 'delete', $role->id], ['confirm' => __('Etes-vous sûr de vouloir supprimer le rôle {0} ?', $role->nom), 'class' => (empty($role->row->utilisateur)) ? 'btn btn-danger active' : 'btn btn-secondary disabled'])):''; 
        echo $user->can('delete', $role) ? ($Form->postLink(__('Supprimer'), ['action' => 'delete', $role->id], ['confirm' => __('Etes-vous sûr de vouloir supprimer le rôle {0} ?', $role->nom), 'class' => (empty($role->row->utilisateur)) ? 'btn btn-danger active' : 'btn btn-secondary disabled'])):''; 
        ?>
    </div>
    <?php
}

function display_section_benevoles_ayant_ce_role(Role $role, HtmlHelper $Html) : void {
    #if (count($role->roles_utilisateurs) == 0) {
    if (empty($role->roles_utilisateurs))
        echo "<h4>".__('Aucun bénévole n\'a ce rôle')."</h4>";
    else {
        echo "<h4>".__('Bénévole(s) ayant ce rôle (').count($role->roles_utilisateurs).')'."</h4>";
        ?>
        <div class="table-responsive">
            <table class='table table-hover'>
                <tr>
                    <th>Prénom Nom</th>
                    <th><?= __('Telephone') ?></th>
                    <th><?= __('Equipe') ?></th>
                    <th><?= __('Date d\'entrée') ?></th>
                </tr>
                <?php foreach ($role->roles_utilisateurs as $row) : ?>
                    <tr>
                        <td><?= $Html->link($row->utilisateur->prenom.' '.$row->utilisateur->nom, ['controller' => 'Utilisateurs', 'action' => 'view', $row->utilisateur->id]) ?></td>
                        <td><?= h($row->utilisateur->telephone) ?></td>
                        <td><?= isset($role->equipe->id) ? $Html->link($role->equipe->nom, ['controller' => 'Equipes', 'action' => 'view', $role->equipe->id]) : ''?></td>
                        <td><?= isset($row->utilisateur->date_entree) ? h($row->utilisateur->date_entree->format('d/m/Y')) : ''?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </div>
    <?php
    }
}

function addCellForAction(string $action, array $aroles) : void
{
    $tooltip = $aroles[0];
    $action_name = substr($action,3);
    $action_name = substr($action_name,0,strpos($action_name,'_'));
    #debug($action_name);
    echo "<th>";
        # - (EP) Solution based on "LABEL with tooltip" - cf https://getbootstrap.com/docs/5.1/components/tooltips
        echo "<label class='btn btn-secondary' data-bs-toggle='tooltip' data-bs-placement='top' title='$tooltip'>$action_name</label>";
        #echo "<label type='label' class='btn btn-secondary' data-bs-toggle='tooltip' data-bs-placement='top' title='Tooltip on top'>Tooltip on top</label>";
        # - (EP) Solution based on "BUTTON with tooltip" - cf https://getbootstrap.com/docs/5.1/components/tooltips
        ###echo "<a href='#' class='btn btn-primary' data-bs-toggle='tooltip' title='$tooltip'>$action_name</a>";
        #echo "<a href='#' class='btn btn-secondary' data-bs-toggle='tooltip' title='$tooltip'>$action_name</a>";
        # - (EP) Solution based on "BUTTON with alert"
        /*
        echo '<button type="button" class="btn btn-secondary" data-toggle="tooltip" data-placement="top" title="Tooltip on top">';
        echo 'Tooltip on top';
        echo '</button>';                                        
        */
        #echo "<button onclick='displayTooltip(".'"message"'.")'>$action_name</button>";
        #echo "<button onclick='displayTooltip(".'"'.$tooltip.'"'.")'>$action_name</button>";
    echo "</th>";
}



function display_section_roles_et_droits(Role $role) : void {

    /*
    $end = '_allowed_roles';
    $CRUD_ACTIONS = [
        # C
        'canAdd'.$end=>'', 
        # R
        'canIndex'.$end=>'', 'canView'.$end=>'', 
        # U
        'canEdit'.$end=>'',
        # D
        'canDelete'.$end=>'',
    ];
    */

    ?>
    <!-- pour les tables des droits accordés au rôle (par action) -->
    <style rel='stylesheet' type="text/css">
        table.table_droits, table.table_droits th, table.table_droits td {
            border: 1px solid black;
            border-collapse: collapse;
            padding: 5px;
            margin-bottom: 5px;
        }
    </style>

    <!-- JAVASCRIPT used for tooltips -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.10.2/dist/umd/popper.min.js"></script>
        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
        <script>
            $(document).ready(function(){
                $('[data-bs-toggle="tooltip"]').tooltip();   
            });
    </script>

    <!-- For the "BUTTON with alert" solution
    <script>
    function displayTooltip(msg) {
    alert(msg);
    }
    </script>
    -->


    <?php
    echo "<h4><u>".__('Droits attribués à ce rôle sur chaque entité (action autorisée = X)')."</u></h4>";
    
    $entities = [

        "_Général",
        'Global',
        
        "_Membres & Bénévoles",
        'Equipe',
        'Utilisateur',
        'Role',
        
        "_Bénéficiaires",
        'Famille',
        'Personne',
        'Contrat',
        'EpicerieVisite',
        'PlanningPermanence',

        "_Autre",
        #'Horaire',
        #'Identity',
        #'Lien',
        //'PagesTable',
        //'Request',
        'Log',
        'Message',
    ];

    #
    # Recup des actions de GlobalPolicy
    #
    # (afin de les mettre en premier pour chaque entité, vu qu'elles sont héritées par chaque entité)
    #
    $e = 'Global';
    $p_name = "App\Policy\\".$e."Policy";
    $COMMON_ACTIONS = get_class_vars($p_name);
    #debug($COMMON_ACTIONS);    


    // Un TABLEAU pour chaque ENTITY
    // avec 1 seule ligne
    // contenant une colonne par ACTION (autorisée ou pas)
    // Chaque cellule contient X si action autorisée pour le role

    echo "<ul>";
    # FOR EACH ENTITY => 1 tableau
    foreach ($entities as $e) {

        #debug($e);

        # Nouvelle section
        if ( substr($e,0,1) == '_' )  {
            echo "<br><br>";
            $title = substr($e,1);
            echo "<hr>";
            echo "<h5><u><b>$title</b></u></h5>";
            echo "<hr>";
            continue;
        }

        echo "<li>";

            // Titre : Entité
            echo "<h5>";
                echo $e;
                if ($e == "Global") echo " (actions générales, droits par défaut)";
            echo "</h5>";

            $p_name = "App\Policy\\".$e."Policy";

            #$e = new Famille();
            #if ($user->can('edit', $e)) echo "can edit Famille";
            #$p = new FamillePolicy();
            #debug($p);
            
            #$actions = get_class_vars("App\Policy\FamillePolicy");
            $actions = get_class_vars($p_name);
            #debug($actions);
            $p = new $p_name();
            //debug(get_class_methods($p));

            /*
            $p_refl = new ReflectionClass("App\Policy\FamillePolicy");
            $methods = $p_refl->getMethods();
            debug($methods);
            */

            # Tableau de 2 lignes pour l'entité :
            # - 1 ligne pour le nom des actions
            # - 1 ligne pour les croix
            echo "<table class='table_droits'>";

                // Ligne des ACTIONS
                echo "<thead>";
                    echo "<tr>";
                        $common_actions_authorizations = array_intersect_key($actions, $COMMON_ACTIONS);
                        #debug($common_actions_authorizations);
                        #echo "<pre>";
                        #var_dump($common_actions_authorizations);
                        $other_actions_authorizations = array_diff_key($actions, $COMMON_ACTIONS);
                        #debug($other_actions_authorizations);
                        $actions = array_merge($common_actions_authorizations, $other_actions_authorizations);
                        #debug($actions, true);
                        #echo "</pre>";
                    
                        /*
                        # 1) CRUD actions
                        foreach ($CRUD_ACTIONS as $CRUD_ACTION) {
                            $CRUD_ACTION = $CRUD_ACTION.'_allowed_roles';
                            if ( in_array($CRUD_ACTION, array_keys($actions)) ) {
                                $aroles = $actions[$CRUD_ACTION];
                                addCellForAction($CRUD_ACTION, $aroles);
                            }
                        }
                        # 2) All other actions
                        */
                        // FOR EACH ACTION => 1 colonne
                        foreach ($actions as $action => $aroles) {
                            #if ( strpos($action,'can')===0 && !in_array(explode('_',$action)[0], $CRUD_ACTIONS) ) {
                            #if ( strpos($action,'can')===0 ) {
                            if (str_starts_with($action,'can')) {
                                #debug($action);
                                #debug($aroles);
                                addCellForAction($action, $aroles);
                            }
                        }
                            /*
                            {
                                $tooltip = $aroles[0];
                                $action_name = substr($action,3);
                                $action_name = substr($action_name,0,strpos($action_name,'_'));
                                echo "<th>";
                                    # - (EP) Solution based on "LABEL with tooltip" - cf https://getbootstrap.com/docs/5.1/components/tooltips
                                    echo "<label class='btn btn-secondary' data-bs-toggle='tooltip' data-bs-placement='top' title='$tooltip'>$action_name</label>";
                                    #echo "<label type='label' class='btn btn-secondary' data-bs-toggle='tooltip' data-bs-placement='top' title='Tooltip on top'>Tooltip on top</label>";
                                    # - (EP) Solution based on "BUTTON with tooltip" - cf https://getbootstrap.com/docs/5.1/components/tooltips
                                    ###echo "<a href='#' class='btn btn-primary' data-bs-toggle='tooltip' title='$tooltip'>$action_name</a>";
                                    #echo "<a href='#' class='btn btn-secondary' data-bs-toggle='tooltip' title='$tooltip'>$action_name</a>";
                                    # - (EP) Solution based on "BUTTON with alert"
                                    /S
                                    echo '<button type="button" class="btn btn-secondary" data-toggle="tooltip" data-placement="top" title="Tooltip on top">';
                                    echo 'Tooltip on top';
                                    echo '</button>';                                        
                                    S/
                                    #echo "<button onclick='displayTooltip(".'"message"'.")'>$action_name</button>";
                                    #echo "<button onclick='displayTooltip(".'"'.$tooltip.'"'.")'>$action_name</button>";
                                echo "</th>";
                            }
                            */
                    echo "</tr>";
                echo "</thead>";
        
                // Ligne des X = droit accordé (rien sinon)
                echo "<tbody>";
                    echo "<tr>";
                        foreach ($actions as $action => $aroles) {
                            // Si la variable commence par "can"
                            #if (strpos($action,'can')===0) {
                            if (str_starts_with($action,'can')) {
                                echo '<td align=center>';
                                    #debug($role->nom);
                                    #debug($action);
                                    #debug($aroles);
                                    echo ( in_array($role->nom,$aroles) || in_array('*',$aroles) ) ? 'X' : '&nbsp;';
                                echo '</td>';
                            }
                        }
                    echo "</tr>";
                echo "</tbody>";
            
            echo "</table>";

        echo "</li>";

    } // foreach ENTITY
    echo "</ul>";
    echo "<br>";

}

?>


<!-- 
/* ***********
 * MAIN (HTML)
 * ***********
 */
-->

<div class="main-content container-fluid">
    
    <h3>Détails Rôle</h3>
    
    <div class="card">
        
        <div class="card-content">
            
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title">Rôle : <?= h($role->nom) ?></h3>
                <div class="float-right">
                <?= $this->Html->link(__('Liste des rôles'), ['action' => 'index'], ['class' => 'btn btn-secondary active']) ?>
                </div>
            </div>
            
            <div class="card-body">
                
                <!-- FORM -->
                <?php
                display_section_form($role, $this->Html);
                #display_section_form_buttons($role, $user, $roleEntity, $this->Html, $this->Form);
                display_section_form_buttons($role, $user, $this->Html, $this->Form);
                ?>

                <!-- Liste Bénévoles ayant ce role -->
                <br><br><br>
                <?php
                display_section_benevoles_ayant_ce_role($role, $this->Html);
                ?>

                <!-- ROLES ET DROITS ASSOCIÉS-->
                <br><br>
                <?php
                display_section_roles_et_droits($role);
                ?>

            </div> <!-- card-body -->

        </div> <!-- card-content -->
    </div> <!-- card -->
</div> <!-- main-content -->
