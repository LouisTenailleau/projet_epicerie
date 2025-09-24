<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Lien[]|\Cake\Collection\CollectionInterface $liens
 */
?>
<div class="liens index content">
    <?= $this->Html->link(__('New Lien'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <h3><?= __('Liens') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('id') ?></th>
                    <th><?= $this->Paginator->sort('nom') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($liens as $lien): ?>
                <tr>
                    <td><?= $this->Number->format($lien->id) ?></td>
                    <td><?= h($lien->nom) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $lien->id]) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $lien->id]) ?>
                        <?= $this->Form->postLink(__('Delete'), ['action' => 'delete', $lien->id], ['confirm' => __('Are you sure you want to delete # {0}?', $lien->id)]) ?>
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
