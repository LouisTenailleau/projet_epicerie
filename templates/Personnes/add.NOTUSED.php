<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Personne $personne
 */
?>
<div class="row">
    <div class="column-responsive column-80">
        <div class="personnes form form-group content">
            <?= $this->Form->create($personne) ?>
            <fieldset>
                <legend><?= __('Ajout d\'un bénéficiaire') ?></legend>
                <?php
                echo $this->Form->control('personne.nom', ['label' => 'Nom']);
                echo $this->Form->control('personne.prenom', ['label' => 'Prénom']);
                echo $this->Form->control('personne.sexe', ['label' => 'Sexe', 'options' => ['' => '', 'M' => 'Homme', 'F' => 'Femme']]);
                echo $this->Form->control('personne.date_naissance', ['label' => 'Date de naissance']);
                echo $this->Form->control('personne.num_portable', ['label' => 'Numéro de téléphone']);
                echo $this->Form->control('personne.adresse_mail', ['label' => 'Adresse email']);
                echo $this->Form->control('personne.lien_id', ['label' => 'Lien', 'options' => $liens]);
                echo $this->Form->control('personne.statut', ['label' => 'Statut']);
                ?>
                <!--<div class='sub-form'>-->
                    <?php
                    echo $this->Form->control('famille.adresse', ['label' => 'Adresse']);
                    echo $this->Form->control('famille.complement_adresse', ['label' => 'Complément d\'adresse']);
                    echo $this->Form->control('famille.quartier', ['label' => 'Quartier']);
                    echo $this->Form->control('famille.politique_ville', ['label' => 'Politique de la ville']);
                    echo $this->Form->control('famille.code_postal', ['label' => 'Code postal']);
                    echo $this->Form->control('famille.ville', ['label' => 'Ville']);
                    echo $this->Form->control('famille.oriente_par', ['label' => 'Orienté par']);
                    ?>
                <!--</div>-->
            </fieldset>
            <?= $this->Form->button(__('Enregistrer'), ['class' => 'btn btn-primary btn-lg active']) ?>&nbsp;
            <?= $this->Html->link(__('Annuler'), ['action' => 'index'], ['class' => 'btn btn-info btn-lg active']) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
