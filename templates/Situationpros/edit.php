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
            <?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $situationpro->id],
                ['confirm' => __('Are you sure you want to delete # {0}?', $situationpro->id), 'class' => 'side-nav-item']
            ) ?>
            <?= $this->Html->link(__('List Situationpros'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column-responsive column-80">
        <div class="situationpros form content">
            <?= $this->Form->create($situationpro) ?>
            <fieldset>
                <legend><?= __('Edit Situationpro') ?></legend>
                <?php
                    echo $this->Form->control('nom');
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
