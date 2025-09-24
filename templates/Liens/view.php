<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Lien $lien
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Lien'), ['action' => 'edit', $lien->id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Lien'), ['action' => 'delete', $lien->id], ['confirm' => __('Are you sure you want to delete # {0}?', $lien->id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Liens'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Lien'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column-responsive column-80">
        <div class="liens view content">
            <h3><?= h($lien->id) ?></h3>
            <table>
                <tr>
                    <th><?= __('Nom') ?></th>
                    <td><?= h($lien->nom) ?></td>
                </tr>
                <tr>
                    <th><?= __('Id') ?></th>
                    <td><?= $this->Number->format($lien->id) ?></td>
                </tr>
            </table>
            <div class="related">
                <h4><?= __('Related Personnes') ?></h4>
                <?php if (!empty($lien->personnes)) : ?>
                <div class="table-responsive">
                    <table>
                        <tr>
                            <th><?= __('Id') ?></th>
                            <th><?= __('Nom') ?></th>
                            <th><?= __('Prenom') ?></th>
                            <th><?= __('Sexe') ?></th>
                            <th><?= __('Date Naissance') ?></th>
                            <th><?= __('Famille Id') ?></th>
                            <th><?= __('Lien Id') ?></th>
                            <th><?= __('Statut') ?></th>
                            <th class="actions"><?= __('Actions') ?></th>
                        </tr>
                        <?php foreach ($lien->personnes as $personnes) : ?>
                        <tr>
                            <td><?= h($personnes->id) ?></td>
                            <td><?= h($personnes->nom) ?></td>
                            <td><?= h($personnes->prenom) ?></td>
                            <td><?= h($personnes->sexe) ?></td>
                            <td><?= h($personnes->date_naissance) ?></td>
                            <td><?= h($personnes->famille_id) ?></td>
                            <td><?= h($personnes->lien_id) ?></td>
                            <td><?= h($personnes->statut) ?></td>
                            <td class="actions">
                                <?= $this->Html->link(__('View'), ['controller' => 'Personnes', 'action' => 'view', $personnes->id]) ?>
                                <?= $this->Html->link(__('Edit'), ['controller' => 'Personnes', 'action' => 'edit', $personnes->id]) ?>
                                <?= $this->Form->postLink(__('Delete'), ['controller' => 'Personnes', 'action' => 'delete', $personnes->id], ['confirm' => __('Are you sure you want to delete # {0}?', $personnes->id)]) ?>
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
