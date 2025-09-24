<?php
/**
 * @var \App\View\AppView $this
 */
?>
<div class="main-content container-fluid">
    <div class="card">
        <div class="card-content">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title"><?= isset($equipe->nom) ? __('Équipe : ') . ' ' . $equipe->nom : 'Ajout d\'une équipe' ?></h3>
                <?= $this->Html->link(__('Liste des équipes'), ['action' => 'index'], ['class' => 'btn btn-secondary active']) ?>
            </div>
            <div class="card-body">
                <?= $this->Form->create($equipe) ?>
                <div class="form-body">
                    <fieldset>
                        <div class="row"><?php
                            //Nom équipe
                            echo "<div class='col-md-4'>";                      
                                echo $this->Form->label('Nom de l\'équipe')  .  "<span class='fs-4'>*</span>";;
                            echo "</div><div class='col-md-8'>";
                                echo $this->Form->control('nom', ['label' => false]);
                            echo "</div>";

                            //Equipe parente
                            echo "<div class='col-md-4'>";                      
                                echo $this->Form->label('Equipe parente');
                            echo "</div><div class='col-md-8'>";
                                echo $this->Form->control('parent_id', ['label' => false,'type' => 'select', 'options' => $equipes,'empty' => true]);
                            echo "</div>";

                            //Description
                            echo "<div class='col-md-4'>";                      
                                echo $this->Form->label('Description');
                            echo "</div><div class='col-md-8'>";
                                echo $this->Form->control('description', ['label' => false]);
                            echo "</div>";
                    
                            ?>
                        </div>
                    </fieldset>
                    <?= $this->Form->button(__('Enregistrer'), ['class' => 'btn btn-primary active']) ?>&nbsp;
                    <?= $this->Html->link(__('Annuler'), ['action' => 'index'], ['class' => 'btn btn-info active']) ?>
                    <?= $this->Form->end() ?>
                </div>
            </div>
        </div>
    </div>
</div> 