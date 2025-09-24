<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Utilisateur $utilisateur
 */

use App\Model\Entity\Utilisateur;

$user = $this->request->getAttribute('identity') ?? null;
$utilisateurEntity = new Utilisateur();

function echoField(array $context, string $label, string $field_name, bool $is_switch=false) {
    $user = $context['user'];
    $form = $context['form'];    
    ?>
    <tr>
        <th><?= __($label) ?></th>
        <th>
            <?php
            if (!$is_switch)
                echo h($user->$field_name);
            # switch
            else {
                echo "<div class='form-check form-switch'>";
                    echo $form->control($field_name, [
                        'label' => false, 
                        'type' => 'checkbox', 
                        'class' => 'form-switch form-check', 
                        'disabled' => 'disabled', 
                        'checked' => $user->$field_name ? 'checked':''
                    ]);
                echo "</div>";
            }
            ?>
        </th>
    </tr>
    <?php
}
function echoFieldSimple(array $context, string $label, string $field_name) {
    echoField($context, $label, $field_name, false);
}
function echoFieldSwitch(array $context, string $label, string $field_name) {
    echoField($context, $label, $field_name, true);
}


$context = [
    'user' => $utilisateur,
    'form' => $this->Form,
];

?>



<div class="main-content container-fluid">

    <h3>Détails Bénévole</h3>

    <div class="card">

        <div class="card-content">

            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="card-title">Bénévole : <?= h($utilisateur->prenom) . ' ' . h($utilisateur->nom) ?></h4>
                <div class="float-right">
                    <?= $this->Html->link(__('Liste des bénévoles'), ['action' => 'index'], ['class' => 'btn btn-secondary active']) ?>
                </div>
            </div>
            
            <div class="card-body">
                <div class="form-body">
                    <div class="row">

                        <div class="column-responsive column-80">

                            <div class="utilisateurs view content">
                                <br>
                                <table class='table table-striped table-borderless' style="margin-bottom: 30px">
                                    <!--
                                    <tr>
                                        <th><?= __('Id') ?></th>
                                        <td><?= $this->Number->format($utilisateur->id) ?></td>
                                    </tr>
                                    -->
                                    
                                    <?php
                                    echoFieldSimple($context, 'Prénom', 'prenom');
                                    /*
                                    <tr>
                                        <th><?= __('Prénom') ?></th>
                                        <td><?= h($utilisateur->prenom) ?></td>
                                    </tr>
                                    */

                                    echoFieldSimple($context, 'Nom', 'nom');

                                    echoFieldSwitch($context, 'Peut se connecter', 'can_connect');

                                    echoFieldSwitch($context, 'Bénévole', 'is_benevole');
                                    echoFieldSwitch($context, 'Membre', 'is_membre');
                                    echoFieldSwitch($context, 'Salarié', 'is_salarie');
                                    echoFieldSwitch($context, 'Service civique', 'is_service_civique');
                                    echoFieldSwitch($context, 'Stagiaire', 'is_stagiaire');

                                    #echoFieldSimple($context, 'Cotisation annuelle payée', 'cotisation_paid_date');
                                    ?>
                                    <tr>
                                        <th><?= __('Cotisation annuelle payée') ?></th>
                                        <th>
                                            <?= isset($utilisateur->cotisation_paid_date) ? h('Oui, le '.$utilisateur->cotisation_paid_date->format('d/m/Y')) : h('Non'); ?>
                                        </th>
                                    </tr>

                                    <?php
                                    echoFieldSimple($context, 'Téléphone', 'telephone');
                                    ?>

                                    <tr>
                                        <th><?= __('Email') ?></th>
                                        <th><?= $this->Html->link($utilisateur->email,"mailto:$utilisateur->email") ?></th>
                                    </tr>

                                    <tr>
                                        <th><?= __('Adresse') ?></th>
                                        <td>
                                            <?= h($utilisateur->adresse) ?><BR>
                                            <?= h($utilisateur->code_postal).' '. h($utilisateur->ville)?>
                                        </td>
                                    </tr>
                                    
                                    <?php
                                    #echoFieldSimple($context, 'Date de naissance', 'date_naissance');
                                    ?>
                                    <tr>
                                        <th>Date de naissance</th>
                                        <td><?= isset($utilisateur->date_naissance) ? h($utilisateur->date_naissance->format('d/m/Y')) : '' ?></td>
                                    </tr>

                                    <tr>
                                        <th><?= __('Rôles') ?></th>
                                        <td>
                                            <?php if(!empty($roles)) : foreach ($roles as $row) : ?>
                                                <?= $this->Html->link($row->role->nom,['controller' => 'Roles','action' => 'view',$row->role->id]); ?>
                                                <?= $utilisateur->role_id == $row->role->id ? "<i data-feather='star'></i> <BR>" : '<BR>' ?>
                                            <?php endforeach; endif; ?>
                                        </td>
                                    </tr>
                                    
                                    <tr>
                                        <th><?= __('Equipe') ?></th>
                                        <td><?= isset($equipe) ? $this->Html->link($equipe->nom, ['controller' => 'Equipes', 'action' => 'view', $equipe->id]) : 'Aucune équipe affectée' ?></td>
                                    </tr>

                                    <tr>
                                        <th><?= __("Date d'entrée") ?></th>
                                        <td>
                                            <?php 
                                            if (isset($utilisateur->date_entree)) echo h($utilisateur->date_entree->format('d/m/Y')); 
                                            ?>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th><?= __('Date de sortie') ?></th>
                                        <td>
                                            <?php 
                                            if (isset($utilisateur->date_sortie)) echo h($utilisateur->date_sortie->format('d/m/Y')); 
                                            ?>
                                        </td>
                                    </tr>

                                    <tr>
                                        <th><?php echo __('Date de création') ?></th>
                                        <td><?= h($utilisateur->created->format('d/m/Y H:i:s')) ?></td>
                                    </tr>
                                    <tr>
                                        <th><?php echo  __('Date de modification') ?></th>
                                        <td><?= h($utilisateur->modified->format('d/m/Y H:i:s')) ?></td>
                                    </tr>

                                    <?php
                                    echoFieldSimple($context, 'Notes', 'observation');
                                    ?>

                                </table>
                            </div>

                            <div class="float-right" style="margin-right : 10px">
                                <?= $user->can('edit', $utilisateurEntity) ? $this->Html->link(__('Modifier'), ['action' => 'edit', $utilisateur->id], ['class' => 'btn btn-primary active']): ($user->can('editSelf',$utilisateur) ? $this->Html->link(__('Modifier'), ['action' => 'editSelf', $utilisateur->id], ['class' => 'btn btn-primary active']) : ''); ?>
                                <?= $user->can('delete', $utilisateurEntity) ? $this->Form->postLink(__('Supprimer'), ['action' => 'delete', $utilisateur->id], ['confirm' => __('Etes-vous sûr de vouloir supprimer le bénévole {0} {1} ?', $utilisateur->nom, $utilisateur->prenom), 'class' => ($this->request->getAttribute('identity')->get('id') != $utilisateur->id) ? 'btn btn-danger active' : 'btn btn-secondary disabled']): '';?>
                            </div>

                        </div>
                    </div>
                </div>
            </div>

        </div>

    </div>
</div>