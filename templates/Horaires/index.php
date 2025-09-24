<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Horaire[]|\Cake\Collection\CollectionInterface $horaires
 */
?>
<div class="horaires index content">
    <?= $this->Html->link(__('New Horaire'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <h3><?= __('Horaires') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('id') ?></th>
                    <th><?= $this->Paginator->sort('heure_debut') ?></th>
                    <th><?= $this->Paginator->sort('heure_fin') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($horaires as $horaire): ?>
                <tr>
                    <td><?= $this->Number->format($horaire->id) ?></td>
                    <td><?= h($horaire->heure_debut) ?></td>
                    <td><?= h($horaire->heure_fin) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $horaire->id]) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $horaire->id]) ?>
                        <?= $this->Form->postLink(__('Delete'), ['action' => 'delete', $horaire->id], ['confirm' => __('Are you sure you want to delete # {0}?', $horaire->id)]) ?>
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
