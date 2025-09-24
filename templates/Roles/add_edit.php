<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Role $role
 */
?>
<div class="main-content container-fluid">
    <h3>Ajout/Modification d'un rôle</h3>
    <div class="card">
        <div class="card-content">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="card-title"><?= (isset($role->nom)) ? __('Rôle : ') . ' ' . $role->nom : 'Ajout d\'un rôle'?></h4>
                <?= $this->Html->link(__('Liste des rôles'), ['action' => 'index'], ['class' => 'btn btn-secondary active']) ?>
            </div>
            <div class="card-body">
                <?= $this->Form->create($role) ?>
                <div class="form-body">
                    <fieldset>
                        <div class="row">
                            <?php

                            // Nom court
                            echo "<div class='col-md-4'>";                      
                                echo $this->Form->label('Nom court') . "<span class='fs-4'>*</span>";
                            echo "</div><div class='col-md-8'>";
                                echo $this->Form->control('nom', ['label' => false]);
                            echo "</div>";

                            // Nom long
                            echo "<div class='col-md-4'>";                      
                                echo $this->Form->label('Nom long') . "<span class='fs-4'>*</span>";
                            echo "</div>";
                            echo "<div class='col-md-8'>";
                                echo $this->Form->control('nom_visible', ['label' => false]);
                            echo "</div>";

                            // Equipe
                            echo "<div class='col-md-4'>";                      
                                echo $this->Form->label('Equipe') . "<span class='fs-4'>*</span>";
                            echo "</div><div class='col-md-8'>";
                                echo $this->Form->control('equipe_id', ['label' => false, 
                                    'options' => $equipes, 'type' => 'select', 
                                    'selected' => (isset($role->equipe) ? $role->equipe->nom : '')
                                ]);
                            echo "</div>";

                            // Description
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