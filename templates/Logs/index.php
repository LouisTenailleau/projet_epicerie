<?php
use Cake\I18n\FrozenTime;

/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Utilisateur[]|\Cake\Collection\CollectionInterface $utilisateurs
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
                <h4 class="card-title">Logs (<?= count($logs)?>)</h4>
            </div>
            <div class="card-body">
                <?php if(isset($logs)): ?>
                <table class='table table-striped' id="table2">
                    <thead>
                        <tr>
                            <th data-sortable="true">Date</th>
                            <th data-sortable="true">Bénévole</th>
                            <th data-sortable="true">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($logs as $log): ?>
                        <tr>
                            <td><?= $log->date->format('d/m/Y H:i:s') ?></td>
                            <td><?= $this->Html->link($log->utilisateur->prenom.' '.$log->utilisateur->nom, ['controller' => 'Utilisateurs', 'action' => 'view', $log->utilisateur->id])?></td>
                            <td><?= h($log->description) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <?php else: ?>
                    <h3>Aucun logs</h3>
                <?php endif ?>
            </div>
        </div>
    </div>
</div>

<?php
echo $this->Html->script('/bootstrap_template/vendors/simple-datatables/simple-datatables');
echo $this->Html->script('/bootstrap_template/js/vendors.js');
?>