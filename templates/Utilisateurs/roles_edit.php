<?php
use Cake\I18n\FrozenDate;

/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Utilisateur[] $utilisateur
 * 
 */

use App\Model\Entity\Utilisateur;

$user = $this->request->getAttribute('identity') ?? null;
?>
<div class="main-content container-fluid">
    <div class="card">
        <div class="card-content">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="card-title">Rôles de <?= $utilisateur->prenom.' '.$utilisateur->nom.' ('.count($autreRoles).')' ?></h4>
                <div class="float-right">
                    <!-- Trigger Modal Ajout rôle -->
                    <button type="button" class="btn btn-primary"
                        data-bs-toggle="modal" data-bs-target="#ajoutRole">
                        Ajouter un rôle
                    </button>
                </div>
            </div>
            <div class="card-body">
                <table class='table table-striped table-borderless' style="margin-bottom: 30px">
                    <tr>
                        <th>Rôle Principal</th>
                        <td><?= $this->Html->link($utilisateur->role->nom, ['controller' => 'Roles','action' => 'view', $utilisateur->role->id]) ?></td>
                    </tr>
                <table class='table table-striped'>
                    <thead>
                        <tr>
                            <th>Rôles</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($autreRoles as $row){ ?>
                            <tr>
                                <td>
                                    <?= $this->Html->link($row->role->nom, ['controller' => 'Roles','action' => 'view', $row->role->id]) ?>
                                </td>
                                <td>
                                    <?= $this->Html->link("<span class='text-danger'><i data-feather='trash-2'></i></span>", ['action' => 'roles_delete', $autreRoles[0]->utilisateur->id,$row->role_id],['escape' => false]) ?>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!--Ajout Role -->
<div class="modal fade text-left" id="ajoutRole" tabindex="-1"
    role="dialog" aria-labelledby="myModalLabel130"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable"
        role="document">
        <div class="modal-content">
            <div class="modal-header bg-info">
                <h5 class="modal-title white" id="myModalLabel130">Rôle à ajouter</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <?= $this->Form->create(null,['url' => ['action' => "/roles_add/$utilisateur->id"]]) ?>
            <div class="modal-body">
                <div class="d-flex justify-content-center align-items-center"> 
                    <?= $this->Form->control('role',['options' => $roles,'label' => false]) ?>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button"
                    class="btn btn-light-secondary"
                    data-bs-dismiss="modal">
                    <i class="bx bx-x d-block d-sm-none"></i>
                    <span class="d-none d-sm-block">Annuler</span>
                </button>
                <?= $this->Form->submit('Ajouter') ?>
            </div>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>

<?php
echo $this->Html->script('/bootstrap_template/vendors/simple-datatables/simple-datatables');
echo $this->Html->script('/bootstrap_template/js/vendors.js');
?>