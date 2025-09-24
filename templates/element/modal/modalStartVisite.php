<?php 
# Variables passed by caller template (templates/element/lignes_famille_table_permanence.php) :
$famille=$famille;
$vendeurs=$vendeurs;
# (EP) ajout pour afficher le vendeur déjà sélectionné le cas échéant
#$visite=$visite;
$vendeur = $vendeur ?? null;
#debug($visite->utilisateur);
#debug($vendeur);
?>

<div id="startVisite<?= $famille->lastContrat->id ?>" class="modal fade" role="dialog" tabindex="-1" aria-labelledby="myModalLabelContrat" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" style="width: 80%">
        <div class="modal-content">

            <!-- Visite de ... -->
            <div class="modal-header">
                <h4 class="modal-title" id="myModalLabelContrat"><?= "Visite de ".$famille->lienPrincipal->nom.' '.$famille->lienPrincipal->prenom?></h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <!-- FORM avec liste Vendeurs et bouton Démarrer -->
            <div class="modal-body text-start">
                <?php #?= $this->Form->create(null,['url' => ['controller' => 'Familles','action' => "/startVisite"]]) ?>
                <?= $this->Form->create(null,['url' => ['controller' => 'EpicerieVisites','action' => "/startVisite"]]) ?>
                    <?= $this->Form->hidden('contratId',['value' => $famille->lastContrat->id]) ?>
                    <?= $this->Form->hidden('date',['value' => $permanencePlanif->date->format('Y-m-d')]) ?>
                    <div class="row"> 
                        <div class='d-flex justify-content-center align-content-center'>
                        <label class='me-1 align-items-center'>Vendeur :</label>
                        <?php #= $this->Form->control('vendeur',['options' => $vendeurs,'empty' => true,'label' => false]) ?>
                        <?php #$value = $vendeur; 'empty' => '(choose one)' ?>
                        <?= $this->Form->control('vendeur',['options' => $vendeurs,'empty'=>'(choisir vendeur)','value' => $vendeur->id??null,'label' => false]) ?>
                        <?= $this->Form->submit("Démarrer",['class' => 'btn btn-primary ms-3']) ?></div>
                    </div>
                <?= $this->Form->end() ?>
            </div>

            <!-- Boutons Annuler et Absent -->
            <div class="modal-footer">
            
                <!-- Annuler -->
                <button type="button"
                    class="btn btn-light-secondary"
                    data-bs-dismiss="modal">
                    <i class="bx bx-x d-block d-sm-none"></i>
                    <span class="d-none d-sm-block">Annuler</span>
                </button>
                
                <!-- Absent -->
                <?= $this->Form->postLink(
                    "Absent",
                    # ['controller' => 'Familles', 'action' => 'absent'],
                    ['controller' => 'EpicerieVisites', 'action' => 'absent'],
                    ['escape' => false,
                        'class' => 'btn btn-danger',
                        'data' => [
                            'date' => $permanencePlanif->date->format('Y-m-d'),
                            'contratId' => $famille->lastContrat->id,
                        ]]
                )
                ?>
                
            </div>

        </div>
    </div>
</div>