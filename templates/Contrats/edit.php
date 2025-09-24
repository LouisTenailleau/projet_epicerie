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
            <?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $contrat->id],
                ['confirm' => __('Are you sure you want to delete # {0}?', $contrat->id), 'class' => 'side-nav-item']
            ) ?>
            <?= $this->Html->link(__('List Contrats'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column-responsive column-80">
        <div class="contrats form content">
            <?= $this->Form->create($contrat) ?>
            <fieldset>
                <legend><?= __('Edit Contrat') ?></legend>
                <?php
                    echo $this->Form->control('date_debut', ['empty' => true]);
                    echo $this->Form->control('duree');
                    echo $this->Form->control('date_fin', ['empty' => true]);
                    echo $this->Form->control('permanence_id', ['options' => $permanences, 'empty' => true]);
                    echo $this->Form->control('famille_id', ['options' => $familles]);
                    echo $this->Form->control('recurrence');
                    echo $this->Form->control('transaction_id', ['options' => $transactions, 'empty' => true]);
                    echo $this->Form->control('horaire_id', ['options' => $horaires, 'empty' => true]);
                    echo $this->Form->control('frais_paye');
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
