<?php

# From controller
$contrat = $contrat;

# Affiché dans la vue Famille !!!
#debug($contrat);

?>

<?php 
#EDIT
if(isset($contrat->id))
    echo $this->Form->create($contrat, array('url'=>array('controller'=>'Contrats', 'action'=>'editInPopup', $contrat->id)));
# ADD
else{
    $contrat->recurrence = $newRecurrence;
    echo $this->Form->create($contrat, array('url'=>array('controller'=>'Contrats', 'action'=>"addInPopup/$famille->id")));
}

#debug($contrat);
?>

<div id="addEditContrat<?= $modalId ?>" class="modal fade" role="dialog" tabindex="-1" aria-labelledby="myModalLabelContrat" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable" style="width: 80%">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="myModalLabelContrat"><?= isset($contrat->id) ? "Edition du contrat n° $contrat->recurrence" : "Ajout du contrat n° $newRecurrence"?></h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                
                <label class='form-label'>RECURRENCE</label>
                <?= $this->Form->control('recurrence',[
                    'disabled' => true,
                    'label' => false]); ?>
                <?= (!isset($contrat->id)) ? $this->Form->control('recurrence', ['value' => $newRecurrence,'type' => 'hidden','label' => false]) : ''; ?>

                <label class='form-label'>TYPE DE CONTRAT</label>
                <?= $this->Form->control('contrat_type_id',['options' => $contrat_types, 'label' => false]) ?>
                
                <label class='form-label'>DATE DEBUT</label><span class='fs-4 text-danger form-label'>*</span>
                <?= $this->Form->control('date_debut', [
                    'label' => false,
                    'id' => 'EditDateDebut'.$contrat->recurrence,
                    'value' => (isset($contrat->date_debut) ? $contrat->date_debut : date('Y-m-d'))]); ?>

                <label class='form-label'>NOMBRE DE VISITES PREVUES</label><span class='fs-4 text-danger form-label'>*</span>
                <?= $this->Form->control('duree',[
                    'label' => false,
                    'id' => 'EditNbVisite'.$contrat->recurrence,
                    'min' => 0,'max' => 50
                    ]
                ); ?>

                <label class='form-label'>PERMANENCE</label><span class='fs-4 text-danger form-label'>*</span>
                <?= $this->Form->control('permanence_id', ['options' => $permanences,'label' => false, 'id' => 'EditPermanence'.$contrat->recurrence]); ?>

                <label class='form-label'>DATE DE FIN</label>
                <div class="progress progress-primary mb-4 progress<?= $contrat->recurrence ?>">
                    <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" style="width: 100%" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
                <div class='date_fin<?= $contrat->recurrence ?>'>
                    <?= $this->Form->control('date_fin', ['label'  => false, 'id' => 'EditDateFin'.$contrat->recurrence]); ?>
                </div>

                <label class='form-label'>TYPE D'ACHATS</label><span class='fs-4 text-danger form-label'>*</span>
                <?= $this->Form->control('transaction_id', ['options' => $transactions,'label' => false]); ?>

                <label class='form-label'>HORAIRE</label><span class='fs-4 text-danger form-label'>*</span>
                <?= $this->Form->control('horaire_id', ['options' => $horaires,'label' => false]); ?>

                <label class='form-label'>MONTANT DES FRAIS</label>
                <?= $this->Form->control('frais',['label' => false]) ?>

                <label class='form-label'>FRAIS PAYE ?</label>
                <?= $this->Form->control('frais_paid',['label' => false]) ?>

                <!--
                <label class='form-label'>CONTRAT TEMPORAIRE ?</label>
                <= $this->Form->control('temporaire',['label' => false]) ?>
                -->

                <label class='form-label'>NOTES</label>
                <?= $this->Form->control('observation',['label' => false]) ?>


                <?= $this->Form->button('Enregistrer les modifications', ['type' => 'submit', 'class' => 'btn btn-primary  active']);  ?>
                <?= $this->Form->end();  ?>
                <?php
                if(empty($contrat->epicerie_visites) && $contrat->recurrence != $newRecurrence){
                    echo $this->Form->postLink('Supprimer', array('controller' => 'Contrats', 'action' => 'deleteContract', $contrat->id
                    ), array(
                        'inline' => 'false',
                        'confirm' => __('Etes-vous sûr de vouloir supprimer le contrat {0} ?', $contrat->recurrence),
                        'class' => 'btn btn-danger  active'
                    ));
                }
                else
                    echo $this->Form->button('Supprimer', ['type' => 'submit', 'class' => 'btn  disabled']);  
                ?>


                <!-- JS -->
                <script>
                    document.getElementById('EditNbVisite<?= $contrat->recurrence ?>').addEventListener("change", function() {
                        getDateFin<?= $contrat->recurrence ?>();
                    });
                    document.getElementById('EditDateDebut<?= $contrat->recurrence ?>').addEventListener("change", function() {
                        getDateFin<?= $contrat->recurrence ?>();
                    });
                    document.getElementById('EditPermanence<?= $contrat->recurrence ?>').addEventListener("change", function() {
                        getDateFin<?= $contrat->recurrence ?>();
                    });

                    $(".progress<?= $contrat->recurrence ?>").hide();

                    function getDateFin<?= $contrat->recurrence ?>() {
                        //Requête AJAX pour la date de fin du contrat
                        $(".date_fin<?= $contrat->recurrence ?>").hide();
                        $(".progress<?= $contrat->recurrence ?>").show();
                        var dateDebut = $("#EditDateDebut<?= $contrat->recurrence ?>").val();
                        var duree = $("#EditNbVisite<?= $contrat->recurrence ?>").val();
                        var permanenceId = $("#EditPermanence<?= $contrat->recurrence ?>").val();
                        var DATA = 'dateDebut=' + dateDebut + "&permanenceId=" + permanenceId + "&duree=" + duree;
                        $.ajax({
                            type: "GET",
                            url: "/Contrats/getDateFin",
                            data: DATA,
                            success: function (data) {
                                $("#EditDateFin<?= $contrat->recurrence ?>").val(data);
                                $(".progress<?= $contrat->recurrence ?>").hide();
                                $(".date_fin<?= $contrat->recurrence ?>").show();
                            },
                            error: function(data) {
                                console.log('Une erreur est survenue !');
                            }
                        });
                        return false;
                    };
                </script>
            </div>
        </div>

<?= $this->Form->end();  ?>