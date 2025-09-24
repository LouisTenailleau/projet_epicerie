<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Situationpro $situationpro
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Situationpro'), ['action' => 'edit', $situationpro->id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Situationpro'), ['action' => 'delete', $situationpro->id], ['confirm' => __('Are you sure you want to delete # {0}?', $situationpro->id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Situationpros'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Situationpro'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column-responsive column-80">
        <div class="situationpros view content">
            <h3><?= h($situationpro->id) ?></h3>
            <table>
                <tr>
                    <th><?= __('Nom') ?></th>
                    <td><?= h($situationpro->nom) ?></td>
                </tr>
                <tr>
                    <th><?= __('Id') ?></th>
                    <td><?= $this->Number->format($situationpro->id) ?></td>
                </tr>
            </table>
            <div class="related">
                <h4><?= __('Related Personnes') ?></h4>
                <?php if (!empty($situationpro->personnes)) : ?>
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
                            <th><?= __('Situationfam Id') ?></th>
                            <th><?= __('Situationpro Id') ?></th>
                            <th><?= __('Num Portable') ?></th>
                            <th><?= __('Adresse Mail') ?></th>
                            <th class="actions"><?= __('Actions') ?></th>
                        </tr>
                        <?php foreach ($situationpro->personnes as $personnes) : ?>
                        <tr>
                            <td><?= h($personnes->id) ?></td>
                            <td><?= h($personnes->nom) ?></td>
                            <td><?= h($personnes->prenom) ?></td>
                            <td><?= h($personnes->sexe) ?></td>
                            <td><?= h($personnes->date_naissance) ?></td>
                            <td><?= h($personnes->famille_id) ?></td>
                            <td><?= h($personnes->lien_id) ?></td>
                            <td><?= h($personnes->situationfam_id) ?></td>
                            <td><?= h($personnes->situationpro_id) ?></td>
                            <td><?= h($personnes->num_portable) ?></td>
                            <td><?= h($personnes->adresse_mail) ?></td>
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
