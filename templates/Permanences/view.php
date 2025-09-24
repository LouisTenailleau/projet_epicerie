<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Permanence $permanence
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Permanence'), ['action' => 'edit', $permanence->id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Permanence'), ['action' => 'delete', $permanence->id], ['confirm' => __('Are you sure you want to delete # {0}?', $permanence->id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Permanences'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Permanence'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column-responsive column-80">
        <div class="permanences view content">
            <h3><?= h($permanence->id) ?></h3>
            <table>
                <tr>
                    <th><?= __('Nom') ?></th>
                    <td><?= h($permanence->nom) ?></td>
                </tr>
                <tr>
                    <th><?= __('Id') ?></th>
                    <td><?= $this->Number->format($permanence->id) ?></td>
                </tr>
            </table>
            <div class="related">
                <h4><?= __('Related Contrats') ?></h4>
                <?php if (!empty($permanence->contrats)) : ?>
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
                        <?php foreach ($permanence->contrats as $contrats) : ?>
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
