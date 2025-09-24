<?php
#dump($famille->lienPrincipal);
?>
<div id="modalAbsenceExcuse<?= $famille->id ?>" class="modal fade" role="dialog" tabindex="-1" aria-labelledby="myModalLabelContrat" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" style="width: 80%">
        <div class="modal-content">
            
            <div class="modal-header bg-yellow">
                <h4 class="modal-title" id="myModalLabelContrat"><?= "Visite de ".$famille->lienPrincipal->nom.' '.$famille->lienPrincipal->prenom?></h4>
                <!-- bouton X de fermeture -->
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <?php #?= $this->Form->create(null,['url' => ['controller' => 'Familles','action' => "/absenceExcuse"]]) ?>
            <?= $this->Form->create(null,['url' => ['controller' => 'EpicerieVisites','action' => "/absenceExcuse"]]) ?>
                <?= $this->Form->hidden('contratId',['value' => $famille->lastContrat->id]) ?>
                <?= $this->Form->hidden('date',['value' => $permanencePlanif->date->format('Y-m-d')]) ?>
                <div class="modal-body text-start">
                    <div class="row"> 
                        <div class='d-flex justify-content-center align-content-center'>
                        <label class='me-1 align-items-center'>Permanence report :</label>
                        <?= $this->Form->control('permanence',['options' => $permanences,'empty' => true,'label' => false]) ?>
                        
                </div>
                <div class='modal-footer p-2'>
                    <div class='d-flex justify-content-center align-content-center'>
                        <?= $this->Form->submit("Déclarer une absence excusée",['class' => 'btn btn-warning ms-3']) ?></div>
                    </div>
                </div>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>