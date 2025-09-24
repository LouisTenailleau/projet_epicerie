<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Famille $famille
 */
?>
<div class="main-content container-fluid">
    <h3>Ajouter une famille</h3>
    <div class="card">
        <div class="card-content">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="card-title">Ajout du lien principal</h4>
            </div>
            <div class="card-body">
                <?= $this->Form->create($personne,['class' => 'form form-horizontal']) ?>
                <div class="form-body">
                    <fieldset>
                        <div class="row"><?php
                            //Nom
                            echo "<div class='col-md-4'>";                      
                                echo $this->Form->label('Nom') . "<span class='fs-4 text-danger'>*</span>";
                            echo "</div><div class='col-md-8 form-group'>";
                                echo $this->Form->control('personne.nom', ['label' => false]);
                            echo "</div>";

                            //Prenom
                            echo "<div class='col-md-4'>";                      
                                echo $this->Form->label('Prénom')  . "<span class='fs-4 text-danger'>*</span>";
                            echo "</div><div class='col-md-8 form-group'>";
                                echo $this->Form->control('personne.prenom', ['label' => false]);
                            echo "</div>";

                            //Sexe
                            echo "<div class='col-md-4'>";                      
                                echo $this->Form->label('Sexe')  . "<span class='fs-4 text-danger'>*</span>";
                            echo "</div><div class='col-md-8 form-group'>";
                                echo $this->Form->control('personne.sexe', ['label' => false,'class' => 'form-select', 'options' => ['' => '', 'H' => 'Homme', 'F' => 'Femme']]);
                            echo "</div>";

                            //Date de naissance
                            echo "<div class='col-md-4'>";                      
                                echo $this->Form->label('Date de naissance');
                            echo "</div><div class='col-md-8 form-group'>";
                                echo $this->Form->control('personne.date_naissance', ['label' => false]);
                            echo "</div>";

                            //Numéro de téléphone
                            echo "<div class='col-md-4'>";                      
                                echo $this->Form->label('Numéro de téléphone');
                            echo "</div><div class='col-md-8 form-group'>";
                                echo $this->Form->control('personne.num_portable', ['label' => false]);
                            echo "</div>";

                            //Mail
                            echo "<div class='col-md-4'>";                      
                                echo $this->Form->label('Adresse email');
                            echo "</div><div class='col-md-8 form-group'>";
                                echo $this->Form->control('personne.adresse_mail', ['label' => false]);
                            echo "</div>";

                            //Lien
                            echo "<div class='col-md-4'>";                      
                                echo $this->Form->label('Lien')  . "<span class='fs-4 text-danger'>*</span>";
                            echo "</div><div class='col-md-8 form-group'>";
                                echo $this->Form->control('personne.lien_id', ['class' => 'form-select', 'label' => false, 'options' => $liens, 'value' => '1', 'disabled' => 'disabled']);
                            echo "</div>";

                            ?>

                            <div class="divider">
                                <div class="divider-text">Adresse</div> <!----------------- Adresse ------------------>
                            </div>

                            <?php //Adresse
                            echo "<div class='col-md-4'>";                      
                                echo $this->Form->label('Adresse ligne 1')  . "<span class='fs-4 text-danger'>*</span>";
                            echo "</div><div class='col-md-8 form-group'>";
                                echo $this->Form->control('famille.adresse', ['label' => false]);
                            echo "</div>";

                            //Adresse Ligne 2
                            echo "<div class='col-md-4'>";                      
                                echo $this->Form->label('Adresse ligne 2');
                            echo "</div><div class='col-md-8 form-group'>";
                                echo $this->Form->control('famille.complement_adresse', ['label' => false]);
                            echo "</div>";

                            //Quartier
                            echo "<div class='col-md-4'>";                      
                                echo $this->Form->label('Quartier');
                            echo "</div><div class='col-md-8 form-group'>";
                                echo $this->Form->control('famille.quartier', ['label' => false]);
                            echo "</div>";

                            //Politique de la ville
                            echo "<div class='col-md-4'>";                      
                                echo $this->Form->label('Politique de la ville');
                            echo "</div><div class='col-md-8 form-group'>";
                                echo $this->Form->control('famille.politique_ville', ['label' => false]);
                            echo "</div>";

                            //Code Postal
                            echo "<div class='col-md-4'>";                      
                                echo $this->Form->label('Code Postal') . "<span class='fs-4 text-danger'>*</span>";
                            echo "</div><div class='col-md-8 form-group'>";
                                echo $this->Form->control('famille.code_postal', ['label' => false]);
                            echo "</div>";

                            //Ville
                            echo "<div class='col-md-4'>";                      
                                echo $this->Form->label('Ville') . "<span class='fs-4 text-danger'>*</span>";
                            echo "</div><div class='col-md-8 form-group'>";
                                echo $this->Form->control('famille.ville', ['label' => false]);
                            echo "</div>";

                            ?>

                            <div class="divider">
                                <div class="divider-text">Autres Informations</div> <!----------------- Autres Informations ------------------>
                            </div>

                            <?php 
                            # Orienté par
                            echo "<div class='col-md-4'>";                      
                                echo $this->Form->label('Orienté par');
                            echo "</div><div class='col-md-8 form-group'>";
                                echo $this->Form->control('famille.oriente_par', ['label' => false]);
                            echo "</div>";

                            # Nationalité
                            echo "<div class='col-md-4'>";                      
                                echo $this->Form->label('Nationalité');
                            echo "</div><div class='col-md-8 form-group'>";
                                echo $this->Form->control('famille.nationalite', ['label' => false]);
                            echo "</div>";

                            //Vu CISP
                            echo "<div class='col-md-4'>";                      
                                echo $this->Form->label('Vue par la Conseillère en Insertion Professionelle ?');
                            echo "</div><div class='col-md-8 form-group'>";
                                echo $this->Form->control('famille.vu_cisp', ['label' => false]);
                            echo "</div>";

                            //Premier contact
                            echo "<div class='col-md-4'>" ;                      
                                echo $this->Form->label('Date de première prise de contact') . "<span class='fs-4 text-danger'>*</span>";;
                            echo "</div><div class='col-md-8 form-group'>";
                                echo $this->Form->control('famille.contact_date', ['label' => false, 'value' => date('Y-m-d')]);
                            echo "</div>";

                            //Notes
                            echo "<div class='col-md-4'>";                      
                                echo $this->Form->label('Notes');
                            echo "</div><div class='col-md-8 form-group'>";
                                echo $this->Form->control('famille.observation', ['label' => false]);
                            echo "</div>";
                    ?>  </div>
                    </fieldset>
                    <?= $this->Form->button(__('Enregistrer'),['class' => 'btn btn-primary']) ?>
                    <?= $this->Html->link(__('Annuler'), ['action' => 'index'], ['class' => 'btn btn-danger active']) ?>
                </div>
                <?= $this->Form->end() ?>
            </div>
        </div>
    </div>
</div>