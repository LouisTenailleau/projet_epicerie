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
            <?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $horaire->id],
                ['confirm' => __('Are you sure you want to delete # {0}?', $horaire->id), 'class' => 'side-nav-item']
            ) ?>
            <?= $this->Html->link(__('List Horaires'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column-responsive column-80">
        <div class="horaires form content">
            <?= $this->Form->create($horaire) ?>
            <fieldset>
                <legend><?= __('Edit Horaire') ?></legend>
                <?php
                    echo $this->Form->control('heure_debut');
                    echo $this->Form->control('heure_fin');
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
