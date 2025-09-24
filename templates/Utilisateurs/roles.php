<?php
use Cake\I18n\FrozenDate;

/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Utilisateur[]|\Cake\Collection\CollectionInterface $response
 * 
 */

use App\Model\Entity\Utilisateur;

$user = $this->request->getAttribute('identity') ?? null;
$utilisateur = new Utilisateur();
?>
<div class="main-content container-fluid">
    <div class="card">
        <div class="card-content">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="card-title">Role(s) des Bénévoles (<?= count($response) ?>)</h4>
            </div>
            <div class="card-body">
                <table class='table table-striped' id="table2">
                    <thead>
                        <tr>
                            <th>Bénévole</th>
                            <th>Rôles</th>
                            <th sortable=false>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($response as $rowResponse){ ?>
                            <tr>
                                <td><?= $this->Html->link($rowResponse[0]->utilisateur->prenom.' '.$rowResponse[0]->utilisateur->nom, ['action' => 'view', $rowResponse[0]->utilisateur->id]) ?></td>
                                <td>
                                    <?php foreach($rowResponse as $row){ ?>
                                        <?= $this->Html->link($row->role->nom, ['controller' => 'Roles','action' => 'view', $row->role->id]) ?><BR>
                                    <?php } ?>
                                </td>
                                <td>
                                    <?= $this->Html->link("<i data-feather='edit'></i> Modifier", ['action' => 'roles_edit', $rowResponse[0]->utilisateur->id],['escape' => false]) ?>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php
echo $this->Html->script('/bootstrap_template/vendors/simple-datatables/simple-datatables');
echo $this->Html->script('/bootstrap_template/js/vendors.js');
?>