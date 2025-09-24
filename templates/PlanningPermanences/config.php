<?php
use App\Model\Entity\PlanningPermanence;
use Cake\I18n\FrozenDate;
?>

<div class="main-content container-fluid">
    <?= $this->Flash->render() ?>
    <section id="content-types">
        <div class='row d-flex justify-content-center'>
            <div class="col-md-6 col-sm-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-center align-items-center">
                        <h2>Dates de fermeture</h2>
                    </div>
                    <div class="card-content">
                        <div class="card-body">
                            <h5 class="card-text">
                                Dates enregistrées :
                            </h5>     
                            <div class='table-responsive'>
                                <table class='table mt-3 mb-5 table-striped'>
                                    <?php foreach($conges as $dateDebut => $dateFin): ?>
                                        <?php $dateDebut = new FrozenDate($dateDebut) ?>
                                        <?php $dateFin = new FrozenDate($dateFin) ?>
                                        <tr> 
                                            <td class='px-1 py-1'>
                                                    <?= $dateDebut->format('d-m-Y') ?> => <?= $dateFin->format('d-m-Y') ?>
                                            </td>
                                            <td class='px-3 py-1 text-center'>
                                                    <?= $this->Form->create(null, ['url' => ['controller'=>'PlanningPermanences', 'action'=>"deleteConges"],]) ?>
                                                    <?= $this->Form->hidden('date_debut',['value' => $dateDebut]) ?>
                                                    <?= $this->Form->hidden('date_fin',['value' => $dateFin]) ?>
                                                    <?= $this->Form->button('Supprimer', ['type' => 'submit', 'class' => 'btn btn-danger btn-sm active']);  ?>
                                                    <?= $this->Form->end();  ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?> 
                                </table>
                            </div>  
                            
                            <?= $this->Form->create(null, ['url' => ['controller'=>'PlanningPermanences', 'action'=>"addConges"],]) ?>
                            <h5 class="card-text">
                                Ajouter des dates de fermeture :
                            </h5>   
                            <div class='row'>
                                <div class='col-6'>
                                    <?= $this->Form->control('date_debut',['type' => 'date', 'id' => 'form-dateDebut']) ?>
                                </div>
                                <div class='col-6'>
                                    <?= $this->Form->control('date_fin',['type' => 'date', 'id' => 'form-dateFin']) ?>
                                </div>
                                <script>
                                    document.getElementById('form-dateDebut').addEventListener("change", function() {
                                        document.getElementById('form-dateFin').value = document.getElementById('form-dateDebut').value;
                                    });
                                </script>
                            </div>
                            <?= $this->Form->button('Enregistrer les modifications', ['type' => 'submit', 'class' => 'btn btn-primary  active']);  ?>
                            <?= $this->Form->end();  ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>