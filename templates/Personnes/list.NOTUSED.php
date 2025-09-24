<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Personne[]|\Cake\Collection\CollectionInterface $personnes
 */
?>
<div class="personnes index content">
    <?= $this->Html->link(__('Nouveau bénéficiaire'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <h3><?= __('Personnes') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('id') ?></th>
                    <th><?= $this->Paginator->sort('nom') ?></th>
                    <th><?= $this->Paginator->sort('prenom') ?></th>
                    <th><?= $this->Paginator->sort('sexe') ?></th>
                    <th><?= $this->Paginator->sort('date_naissance') ?></th>
                    <th><?= $this->Paginator->sort('famille_id') ?></th>
                    <th><?= $this->Paginator->sort('lien_id') ?></th>
                    <th><?= $this->Paginator->sort('statut') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($personnes as $personne): ?>
                <tr>
                    <td><?= $this->Number->format($personne->id) ?></td>
                    <td><?= h($personne->nom) ?></td>
                    <td><?= h($personne->prenom) ?></td>
                    <td><?= h($personne->sexe) ?></td>
                    <td><?= h($personne->date_naissance) ?></td>
                    <td><?= $personne->has('famille') ? $this->Html->link($personne->famille->id, ['controller' => 'Familles', 'action' => 'view', $personne->famille->id]) : '' ?></td>
                    <td><?= $personne->has('lien') ? $this->Html->link($personne->lien->id, ['controller' => 'Liens', 'action' => 'view', $personne->lien->id]) : '' ?></td>
                    <td><?= h($personne->statut) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $personne->id]) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $personne->id]) ?>
                        <?= $this->Form->postLink(__('Delete'), ['action' => 'delete', $personne->id], ['confirm' => __('Are you sure you want to delete # {0}?', $personne->id)]) ?>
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
