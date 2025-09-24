<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Role[]|\Cake\Collection\CollectionInterface $roles
 */

use App\Model\Entity\Role;

use App\Policy\FamillePolicy;

// From Controller
$roles = $roles;
#debug($roles);


$role = new Role();
$user = $this->request->getAttribute('identity') ?? null;

const DISPLAY_DROITS = false;

?>


<div class="main-content container-fluid">
    
    <section class="section">
        
        <div class="card">
            
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="card-title">Liste des rôles (<?= count($roles) ?>)</h4>
            </div>

            <div class="card-body">
                
                <?php if (DISPLAY_DROITS): ?>

                <br>
                <h4><?= __('Droits attribués à ce rôle') ?></h4>
                <?php
                
                $entities = [
                    'Contrat',
                    'Famille',
                ];

                // une TABLE pour chaque ENTITY
                // organisé en ligne par ROLE, et en colonne par ACTION (autorisée ou pas)
                // Chaque cellule contient X si action autorisée pour le role

                // FOR EACH ENTITY => 1 table
                foreach ($entities as $e) {

                    // Titre : Entité
                    echo "<h2>$e</h2>";

                    $p_name = "App\Policy\\".$e."Policy";

                    #$e = new Famille();
                    #if ($user->can('edit', $e)) echo "can edit Famille";
                    #$p = new FamillePolicy();
                    #debug($p);
                    
                    //debug(get_class_methods($p));
                    #$actions = get_class_vars("App\Policy\FamillePolicy");
                    $actions = get_class_vars($p_name);
                    #debug($actions);
                    $p = new $p_name();

                    /*
                    $p_refl = new ReflectionClass("App\Policy\FamillePolicy");
                    $methods = $p_refl->getMethods();
                    debug($methods);
                    */

                    echo "<table border=2>";

                        echo "<thead>";
                            echo "<tr>";
                                echo "<th>ROLE</th>";
                                // FOR EACH ACTION => 1 colonne
                                #PHP8
                                foreach ($actions as $action => $aroles) if (str_contains($action,'can')) echo "<th>$aroles[0]</th>";
                                #PHP7
                                #foreach ($actions as $action => $aroles) if (strpos($action,'can')===0) echo "<th>$aroles[0]</th>";
                            echo "</tr>";
                        echo "</thead>";
                
                        echo "<tbody>";
                        
                            // FOR EACH ROLE
                            #debug(get_class($p));
                            foreach ($roles as $r) {

                                echo "<tr>";
                                    
                                    // Colonne Role
                                    echo "<td>$r->nom</td>";

                                    foreach ($actions as $action => $aroles) {
                                        // Si la variable commence par "can"
                                        #if (strpos($action,'can')===0) {
                                        if (str_contains($action,'can')) {
                                            echo '<td>';
                                                #debug($action);
                                                #debug("Action : ". $aroles[0]);
                                                if (in_array($r->nom,$aroles)) echo("X");
                                            echo '</td>';
                                        }
                                    }

                                echo "</tr>";

                            } // Ligne ROLE
                
                        echo "</tbody>";
                    
                    echo "</table>";

                } // ENTITY
                endif;
                ?>
                <br>
                <br>
                

                <?php echo  $user->can('add', $role) ? $this->Html->link(__('Nouveau rôle'), ['action' => 'add'], ['class' => 'btn btn-primary active float-right']):''; ?>
                <br><br>
                
                <table class='table table-striped' id="table2">

                    <thead>
                        <tr>
                            <th>Nom</th>
                            <th>Equipe</th>
                            <th>Nombre d'affectations</th>
                        </tr>
                    </thead>

                    <tbody>
                    <?php foreach ($roles as $role): ?>
                        <tr>
                            <td><?= $this->Html->link(h($role->nom), ['action' => 'view', $role->id]) ?></td>
                            <td><?= $role->has('equipe') ? $this->Html->link($role->equipe->nom, ['controller' => 'Equipes', 'action' => 'view', $role->equipe->id]) : '' ?></td>
                            <td><?= count($role->roles_utilisateurs) > 0 ? count($role->roles_utilisateurs) . ' bénévole(s)' : 'Aucun' ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>

                </table>

            </div>

        </div>
    </section>
</div>

<?php
echo $this->Html->script('/bootstrap_template/vendors/simple-datatables/simple-datatables');
echo $this->Html->script('/bootstrap_template/js/vendors.js');
?>