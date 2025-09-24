<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Contrat $contrat
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Contrat'), ['action' => 'edit', $contrat->id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Contrat'), ['action' => 'delete', $contrat->id], ['confirm' => __('Are you sure you want to delete # {0}?', $contrat->id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Contrats'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Contrat'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column-responsive column-80">
        <div class="contrats view content">
            <h3><?= h($contrat->id) ?></h3>
            <table>
                <tr>
                    <th><?= __('Permanence') ?></th>
                    <td><?= $contrat->has('permanence') ? $this->Html->link($contrat->permanence->id, ['controller' => 'Permanences', 'action' => 'view', $contrat->permanence->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Famille') ?></th>
                    <td><?= $contrat->has('famille') ? $this->Html->link($contrat->famille->id, ['controller' => 'Familles', 'action' => 'view', $contrat->famille->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Transaction') ?></th>
                    <td><?= $contrat->has('transaction') ? $this->Html->link($contrat->transaction->id, ['controller' => 'Transactions', 'action' => 'view', $contrat->transaction->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Horaire') ?></th>
                    <td><?= $contrat->has('horaire') ? $this->Html->link($contrat->horaire->id, ['controller' => 'Horaires', 'action' => 'view', $contrat->horaire->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Id') ?></th>
                    <td><?= $this->Number->format($contrat->id) ?></td>
                </tr>
                <tr>
                    <th><?= __('Duree') ?></th>
                    <td><?= $this->Number->format($contrat->duree) ?></td>
                </tr>
                <tr>
                    <th><?= __('Recurrence') ?></th>
                    <td><?= $this->Number->format($contrat->recurrence) ?></td>
                </tr>
                <tr>
                    <th><?= __('Frais Payé') ?></th>
                    <td><?= $this->Number->format($contrat->frais_paye) ?></td>
                </tr>
                <tr>
                    <th><?= __('Date Debut') ?></th>
                    <td><?= h($contrat->date_debut) ?></td>
                </tr>
                <tr>
                    <th><?= __('Date Fin') ?></th>
                    <td><?= h($contrat->date_fin) ?></td>
                </tr>
            </table>
            <div class="related">
                <h4><?= __('Related Epicerie Visites') ?></h4>
                <?php if (!empty($contrat->epicerie_visites)) : ?>
                <div class="table-responsive">
                    <table>
                        <tr>
                            <th><?= __('Contrat Id') ?></th>
                            <th><?= __('Date') ?></th>
                            <th><?= __('Presence') ?></th>
                            <th><?= __('Poids Sec') ?></th>
                            <th><?= __('Poids Frais') ?></th>
                            <th><?= __('Lait') ?></th>
                            <th><?= __('Total Achats') ?></th>
                            <th><?= __('Prix Total') ?></th>
                            <th><?= __('Paiement') ?></th>
                            <th><?= __('Dette') ?></th>
                            <th><?= __('Observation') ?></th>
                            <th><?= __('Rectification Achats') ?></th>
                            <th class="actions"><?= __('Actions') ?></th>
                        </tr>
                        <?php foreach ($contrat->epicerie_visites as $epicerieVisites) : ?>
                        <tr>
                            <td><?= h($epicerieVisites->contrat_id) ?></td>
                            <td><?= h($epicerieVisites->date) ?></td>
                            <td><?= h($epicerieVisites->presence) ?></td>
                            <td><?= h($epicerieVisites->poids_sec) ?></td>
                            <td><?= h($epicerieVisites->poids_frais) ?></td>
                            <td><?= h($epicerieVisites->lait) ?></td>
                            <td><?= h($epicerieVisites->total_achats) ?></td>
                            <td><?= h($epicerieVisites->prix_total) ?></td>
                            <td><?= h($epicerieVisites->paiement) ?></td>
                            <td><?= h($epicerieVisites->dette) ?></td>
                            <td><?= h($epicerieVisites->observation) ?></td>
                            <td><?= h($epicerieVisites->rectification_achats) ?></td>
                            <td class="actions">
                                <?= $this->Html->link(__('View'), ['controller' => 'EpicerieVisites', 'action' => 'view', $epicerieVisites->contrat_id]) ?>
                                <?= $this->Html->link(__('Edit'), ['controller' => 'EpicerieVisites', 'action' => 'edit', $epicerieVisites->contrat_id]) ?>
                                <?= $this->Form->postLink(__('Delete'), ['controller' => 'EpicerieVisites', 'action' => 'delete', $epicerieVisites->contrat_id], ['confirm' => __('Are you sure you want to delete # {0}?', $epicerieVisites->contrat_id)]) ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </table>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
