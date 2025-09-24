<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Personne $personne
 */
?>
<div class="row">
    <div class="column-responsive column-80">
        <div class="personnes form content">
            <?= $this->Form->create($personne) ?>
            <fieldset>
                <legend><?= __('Edit Personne') ?></legend>
                <?php
                    echo $this->Form->control('nom');
                    echo $this->Form->control('prenom');
                    echo $this->Form->control('sexe');
                    echo $this->Form->control('date_naissance', ['empty' => true]);
                    echo $this->Form->control('famille_id', ['options' => $familles]);
                    echo $this->Form->control('lien_id', ['options' => $liens]);
                    echo $this->Form->control('statut');
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
