<?php

?>
<div class='main-content container-fluid'>
    <?= $this->Flash->render() ?>

    <h3>Configuration des liens vendeurs - permanence(s)</h3>

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="card-title">Vendeurs (<?= count($vendeurs) ?>)</h4>
        </div>
        <div class="card-body">
            <?= $this->Form->create(null, ['url' => ['controller'=>'Configuration', 'action'=> "validerVendeurs"]]) ?>
            <div class='table-responsive'>
                <table class='table table-striped table-bordered'>
                    <thead>
                        <tr>
                            <th rowspan="2">NOM Prénom</th>
                            <th colspan="2" class='text-center'>Mardi</th>
                            <th colspan="2" class='text-center'>Vendredi</th>
                            <th colspan="2" class='text-center'>Samedi</th>
                        </tr>
                        <tr>
                            <th class='text-center'>Jaune</th>
                            <th class='text-center'>Vert</th>
                            <th class='text-center'>Bleu</th>
                            <th class='text-center'>Rose</th>
                            <th class='text-center'>Violet</th>
                            <th class='text-center'>Orange</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($vendeurs as $vendeur) : ?>
                            <tr>
                                <td class='py-1 text-nowrap'>
                                    <?= strtoupper($vendeur->nom).' '. $vendeur->prenom ?>
                                </td>
                                <td class='py-1 text-nowrap text-center'>
                                    <?= $this->Form->checkbox('MJ-'.$vendeur->id, ['checked' => in_array($permanences['mardi jaune'], $vendeur->permanences ) ? true : false]) ?>
                                </td>
                                <td class='py-1 text-nowrap text-center'>
                                    <?= $this->Form->checkbox('MV-'.$vendeur->id, ['checked' => in_array($permanences['mardi vert'], $vendeur->permanences ) ? true : false]) ?>
                                </td>
                                <td class='py-1 text-nowrap text-center'>
                                    <?= $this->Form->checkbox('VB-'.$vendeur->id, ['checked' => in_array($permanences['vendredi bleu'], $vendeur->permanences ) ? true : false]) ?>
                                </td>
                                <td class='py-1 text-nowrap text-center'>
                                    <?= $this->Form->checkbox('VR-'.$vendeur->id, ['checked' => in_array($permanences['vendredi rose'], $vendeur->permanences ) ? true : false]) ?>
                                </td>
                                <td class='py-1 text-nowrap text-center'>
                                    <?= $this->Form->checkbox('SV-'.$vendeur->id, ['checked' => in_array($permanences['samedi violet'], $vendeur->permanences ) ? true : false]) ?>
                                </td>
                                <td class='py-1 text-nowrap text-center'>
                                    <?= $this->Form->checkbox('SO-'.$vendeur->id, ['checked' => in_array($permanences['samedi orange'], $vendeur->permanences ) ? true : false]) ?>
                                </td>
                            </tr>
                        <?php endforeach ?>
                    </tbody>
                </table>
            </div>
            <div class='d-flex justify-content-center'>
                <?= $this->HTML->link(
                    "<i data-feather='check-square'></i>",
                    ['controller' => 'Configuration', 'action' => 'checkAllVendeurs'],
                    ['escape' => false,
                    'class' => 'btn btn-sm btn-light mx-4',
                    'data-bs-toggle' => 'tooltip', 
                    'data-bs-placement' => 'top',
                    'title' => 'Tout séléctionner']); ?>
                <?= $this->Form->submit('Sauvegarder les modifications') ?>
                <?= $this->Html->link(
                    "<i data-feather='square'></i>",
                    ['controller' => 'Configuration', 'action' => 'removeAllVendeurs'],
                    ['escape' => false,
                    'class' => 'btn btn-sm btn-light mx-4',
                    'data-bs-toggle' => 'tooltip', 
                    'data-bs-placement' => 'top',
                    'title' => 'Tout déséléctionner']); ?>
            </div>
            <?= $this->Form->end() ?>
        </div>
    </div>

</div>
<!-- JAVASCRIPT used for tooltips -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.10.2/dist/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script>
        $(document).ready(function(){
            $('[data-bs-toggle="tooltip"]').tooltip();   
        });
</script>