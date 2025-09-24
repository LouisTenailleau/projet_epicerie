<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Equipe $equipe
 */

use App\Model\Entity\Equipe;
use Cake\I18n\FrozenTime;

$equipeEntity = new Equipe();
$user = $this->request->getAttribute('identity') ?? null;
?>

<div class="main-content container-fluid">
    <h3>Détails Equipe</h3>
    <div class="card">
        <div class="card-content">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title">Équipe : <?= h($equipe->nom) ?></h3>
                <div class="float-right">
                <?= $this->Html->link(__('Liste des équipes'), ['action' => 'index'], ['class' => 'btn btn-secondary active']) ?>
                </div>
            </div>
            <div class="card-body">
                <div class="form-body">
                    <div class="row">
                        <div class="column-responsive column-80">
                            <br>
                            <table class='table table-striped table-borderless' style="margin-bottom: 30px">
                                <tr>
                                    <th><?= __('Description') ?></th>
                                    <td><?= h($equipe->description) ?></td>
                                </tr>
                                <?php if (isset($equipe->parent_id)) : ?>
                                    <tr>
                                        <th><?= __('Equipe parente') ?></th>
                                        <td><?= isset($equipe->parent_id) ? $this->Html->link(h($equipe->parent_equipe->nom),['controller' => 'Equipes', 'action' => 'view', $equipe->parent_id]) : ''?></td>
                                    </tr>
                                <?php endif; ?>
                                <?php if (isset($equipe->child_equipes) && !empty($equipe->child_equipes)) : ?>
                                    <tr>
                                        <th><?= __('Equipe(s) enfant') ?></th>
                                        <td>
                                            <?php if(isset($equipe->child_equipes)): ?>
                                                <?php foreach($equipe->child_equipes as $equipe_enfant): ?>
                                                    <?= $this->Html->link(h($equipe_enfant->nom),['controller' => 'Equipes', 'action' => 'view', $equipe_enfant->id]) ?><BR>
                                                <?php endforeach; ?>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Roles associés -->
                <br>
                <h5><?= __('Rôles associés à l\'équipe') ?></h5><br>
                <div class="table-responsive">
                    <table class='table table-striped table-borderless' style="margin-bottom: 30px">
                        <tbody>
                            <?php 
                            if(count($equipe->roles) > 0){
                                foreach ($equipe->roles as $role) :
                                    echo "<tr><td>".$this->Html->link(h($role->nom), ['controller' => 'Roles', 'action' => 'view', $role->id])."</td></tr>";
                                endforeach;
                            }else{
                                echo "<tr><td>Aucun rôle associé</td></tr>" ;
                            }
                            ?>
                        </tbody>
                    </table>

                <!-- Bénévoles appartenant à l'équipe -->
                <br>
                <?php  // Compte le nombre de bénévoles
                if(isset($equipe->roles)){
                    $cpt = 0;
                    $arrayUtils = [];
                    foreach($equipe->roles as $role){
                        foreach($role->roles_utilisateurs as $rolesutils){
                            $utils = $rolesutils->utilisateur;
                            if(!in_array($utils->prenom.' '.$utils->nom, $arrayUtils)){
                                $cpt++;
                                $arrayUtils[] = $utils->prenom.' '.$utils->nom;
                            }
                        }
                    }
                }?>
                <?php if($cpt> 0) : ?>
                <h5><?= __('Bénévole(s) appartenant à cette équipe ('.strval($cpt).')') ?></h5><br>
                <div class="table-responsive">
                    <table class='table table-hover'>
                        <tr>
                            <th>Prénom Nom</th>
                            <th>Téléphone</th>
                            <th>Rôle</th>
                            <th>Date de création</th>
                            <th>Date de modification</th>
                        </tr>
                        <?php foreach ($equipe->roles as $role) : ?>
                            <?php if(isset($role->roles_utilisateurs)): ?>
                                <?php foreach ($role->roles_utilisateurs as $roleUtilisateur): ?>
                                    <tr>
                                        <td><?= $this->Html->link($roleUtilisateur->utilisateur->prenom.' '.$roleUtilisateur->utilisateur->nom, ['controller' => 'Utilisateurs', 'action' => 'view', $roleUtilisateur->utilisateur->id]) ?></td>
                                        <td><?= h($roleUtilisateur->utilisateur->telephone) ?></td>
                                        <td><?= $this->Html->link($role->nom, ['controller' => 'Roles', 'action' => 'view', $role->id])?></td>
                                        <td><?php $create = new FrozenTime(h($roleUtilisateur->utilisateur->created));
                                            echo $create->format('d/m/Y H:i:s'); ?>
                                        </td>
                                        <td><?php $modified = new FrozenTime(h($roleUtilisateur->utilisateur->modified));
                                            echo $modified->format('d/m/Y H:i:s'); ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </table>
                </div>
                <?php //endif;
                else :?>
                    <h5><?= __('Aucun bénévole n\'appartient à cette équipe') ?></h5>
                <?php endif; ?>
                <div class="float-right" style="margin-right : 10px">
                    <?php echo $user->can('edit', $equipeEntity) ? $this->Html->link(__('Modifier'), ['action' => 'edit', $equipe->id], ['class' => 'btn btn-primary active']):''; ?>&nbsp;
                    <?php echo $user->can('delete', $equipeEntity) ? $this->Form->postLink(__('Supprimer'), ['action' => 'delete', $equipe->id], ['confirm' => __('Etes-vous sûr de vouloir supprimer l\'équipe {0} ?', $equipe->nom), 'class' => (empty($equipe->utilisateurs)) ? 'btn btn-danger active' : 'btn btn-secondary disabled']):''; ?>
                </div>
            </div>
        </div>
    </div>
</div>