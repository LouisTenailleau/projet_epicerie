<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Equipe[]|\Cake\Collection\CollectionInterface $equipes
 */
?>
<div class="main-content container-fluid">
    <section class="section">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="card-title">Liste des équipes (<?= count($equipes) ?>)</h4>
            </div>
            <div class="card-body">
            <?= $this->Html->link(__('Nouvelle équipe'), ['action' => 'add'], ['class' => 'btn btn-primary active float-right']) ?><br>
                <table class='table table-striped' id="table2">
                    <thead>
                        <tr>
                            <th>Nom</th>
                            <th>Equipe Parente</th>
                            <th>Description</th>
                            <th>Nombre de membres</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($equipes as $equipe): ?>
                        <tr>
                            <td><?= $this->Html->link(h($equipe->nom), ['action' => 'view', $equipe->id]) ?></td>
                            <td><?= isset($equipe->parent_equipe) ? 
                                $this->Html->link(h($equipe->parent_equipe->nom), ['action' => 'view', $equipe->parent_equipe->id]) 
                                : ''?></td>
                            <td><?= h($equipe->description) ?></td>
                                <?php  // Compte le nombre de bénévoles
                                if(isset($equipe->roles)){
                                    $cpt = 0;
                                    $arrayUtils = [];
                                    foreach($equipe->roles as $role){
                                        foreach($role->roles_utilisateurs as $roleUtils){
                                            $utils = $roleUtils->utilisateur;
                                            if(!in_array($utils->prenom.' '.$utils->nom,$arrayUtils)){
                                                $cpt++;
                                                $arrayUtils[] = $utils->prenom.' '.$utils->nom;
                                            }
                                        }
                                    }
                                }?>
                            <td><?= $cpt > 0 ? $cpt . ' bénévole(s)' : 'Aucun' ?></td>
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