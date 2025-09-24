<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Contrat[]|\Cake\Collection\CollectionInterface $contrats
 */
?>
<div class="contrats index content">
    <?= $this->Html->link(__('New Contrat'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <h3><?= __('Contrats') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('id') ?></th>
                    <th><?= $this->Paginator->sort('date_debut') ?></th>
                    <th><?= $this->Paginator->sort('duree') ?></th>
                    <th><?= $this->Paginator->sort('date_fin') ?></th>
                    <th><?= $this->Paginator->sort('permanence_id') ?></th>
                    <th><?= $this->Paginator->sort('famille_id') ?></th>
                    <th><?= $this->Paginator->sort('recurrence') ?></th>
                    <th><?= $this->Paginator->sort('transaction_id') ?></th>
                    <th><?= $this->Paginator->sort('horaire_id') ?></th>
                    <th><?= $this->Paginator->sort('frais_paye') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($contrats as $contrat): ?>
                <tr>
                    <td><?= $this->Number->format($contrat->id) ?></td>
                    <td><?= h($contrat->date_debut) ?></td>
                    <td><?= $this->Number->format($contrat->duree) ?></td>
                    <td><?= h($contrat->date_fin) ?></td>
                    <td><?= $contrat->has('permanence') ? $this->Html->link($contrat->permanence->id, ['controller' => 'Permanences', 'action' => 'view', $contrat->permanence->id]) : '' ?></td>
                    <td><?= $contrat->has('famille') ? $this->Html->link($contrat->famille->id, ['controller' => 'Familles', 'action' => 'view', $contrat->famille->id]) : '' ?></td>
                    <td><?= $this->Number->format($contrat->recurrence) ?></td>
                    <td><?= $contrat->has('transaction') ? $this->Html->link($contrat->transaction->id, ['controller' => 'Transactions', 'action' => 'view', $contrat->transaction->id]) : '' ?></td>
                    <td><?= $contrat->has('horaire') ? $this->Html->link($contrat->horaire->id, ['controller' => 'Horaires', 'action' => 'view', $contrat->horaire->id]) : '' ?></td>
                    <td><?= $this->Number->format($contrat->frais_paye) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $contrat->id]) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $contrat->id]) ?>
                        <?= $this->Form->postLink(__('Delete'), ['action' => 'delete', $contrat->id], ['confirm' => __('Are you sure you want to delete # {0}?', $contrat->id)]) ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="paginator">
        <ul class="pagination">
            <?= $this->Paginator->first('<< ' . __('first')) ?>
            <?= $this->Paginator->prev('< ' . __('previous')) ?>
            <?= $this->Paginator->numbers() ?>
            <?= $this->Paginator->next(__('next') . ' >') ?>
            <?= $this->Paginator->last(__('last') . ' >>') ?>
        </ul>
        <p><?= $this->Paginator->counter(__('Page {{page}} of {{pages}}, showing {{current}} record(s) out of {{count}} total')) ?></p>
    </div>
</div>
