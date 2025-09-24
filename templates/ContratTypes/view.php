<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\ContratType $contratType
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Contrat Type'), ['action' => 'edit', $contratType->id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Contrat Type'), ['action' => 'delete', $contratType->id], ['confirm' => __('Are you sure you want to delete # {0}?', $contratType->id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Contrat Types'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Contrat Type'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column-responsive column-80">
        <div class="contratTypes view content">
            <h3><?= h($contratType->name) ?></h3>
            <table>
                <tr>
                    <th><?= __('Name') ?></th>
                    <td><?= h($contratType->name) ?></td>
                </tr>
                <tr>
                    <th><?= __('Id') ?></th>
                    <td><?= $this->Number->format($contratType->id) ?></td>
                </tr>
            </table>
        </div>
    </div>
</div>
