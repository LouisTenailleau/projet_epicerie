<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Horaire $horaire
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Horaire'), ['action' => 'edit', $horaire->id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Horaire'), ['action' => 'delete', $horaire->id], ['confirm' => __('Are you sure you want to delete # {0}?', $horaire->id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Horaires'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Horaire'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column-responsive column-80">
        <div class="horaires view content">
            <h3><?= h($horaire->id) ?></h3>
            <table>
                <tr>
                    <th><?= __('Id') ?></th>
                    <td><?= $this->Number->format($horaire->id) ?></td>
                </tr>
                <tr>
                    <th><?= __('Heure Debut') ?></th>
                    <td><?= h($horaire->heure_debut) ?></td>
                </tr>
                <tr>
                    <th><?= __('Heure Fin') ?></th>
                    <td><?= h($horaire->heure_fin) ?></td>
                </tr>
            </table>
            <div class="related">
                <h4><?= __('Related Contrats') ?></h4>
                <?php if (!empty($horaire->contrats)) : ?>
                <div class="table-responsive">
                    <table>
                        <tr>
                            <th><?= __('Id') ?></th>
                            <th><?= __('Date Debut') ?></th>
                            <th><?= __('Duree') ?></th>
                            <th><?= __('Date Fin') ?></th>
                            <th><?= __('Permanence Id') ?></th>
                            <th><?= __('Famille Id') ?></th>
                            <th><?= __('Recurrence') ?></th>
                            <th><?= __('Transaction Id') ?></th>
                            <th><?= __('Horaire Id') ?></th>
                            <th><?= __('Frais Payé') ?></th>
                            <th class="actions"><?= __('Actions') ?></th>
                        </tr>
                        <?php foreach ($horaire->contrats as $contrats) : ?>
                        <tr>
                            <td><?= h($contrats->id) ?></td>
                            <td><?= h($contrats->date_debut) ?></td>
                            <td><?= h($contrats->duree) ?></td>
                            <td><?= h($contrats->date_fin) ?></td>
                            <td><?= h($contrats->permanence_id) ?></td>
                            <td><?= h($contrats->famille_id) ?></td>
                            <td><?= h($contrats->recurrence) ?></td>
                            <td><?= h($contrats->transaction_id) ?></td>
                            <td><?= h($contrats->horaire_id) ?></td>
                            <td><?= h($contrats->frais_paye) ?></td>
                            <td class="actions">
                                <?= $this->Html->link(__('View'), ['controller' => 'Contrats', 'action' => 'view', $contrats->id]) ?>
                                <?= $this->Html->link(__('Edit'), ['controller' => 'Contrats', 'action' => 'edit', $contrats->id]) ?>
                                <?= $this->Form->postLink(__('Delete'), ['controller' => 'Contrats', 'action' => 'delete', $contrats->id], ['confirm' => __('Are you sure you want to delete # {0}?', $contrats->id)]) ?>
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
