<div id="validerEncaissement" class="modal fade" role="dialog" tabindex="-1" aria-labelledby="myModalLabelContrat" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" style="width: 80%">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h4 class="modal-title" id="myModalLabelContrat">
                    <div class='d-flex'>
                        <div class='me-2' style="width: 25px; height:25px;">
                            <i data-feather='alert-triangle' style="width: 25px; height:25px;"></i>
                        </div>
                        Confirmez la validation du paiement
                    </div>
                </h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
                <div class="modal-body">
                    <div class="d-flex justify-content-center align-items-center text-center"> 
                        <span>
                            <strong>ATTENTION !</strong> Vous êtes sur le point de valider le paiement de la visite.<BR><BR>
                        </span>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button"
                        class="btn btn-light-secondary"
                        data-bs-dismiss="modal">
                        <i class="bx bx-x d-block d-sm-none"></i>
                        <span class="d-none d-sm-block">Annuler</span>
                    </button>
                    <?= $this->Form->postLink(
                        "Valider le paiement",
                        ['controller' => 'EpicerieVisites', 'action' => 'validerPaiement'],
                        ['escape' => false,
                        'class' => 'btn btn-warning',
                        'data' => [
                            'date' => $permanence->date->format('Y-m-d'),
                            'contratId' => $contrat->id,
                        ]]); ?>
                </div>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>