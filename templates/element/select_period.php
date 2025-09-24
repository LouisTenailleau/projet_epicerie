<?php

# Selection de la Période (date début, date fin) (avec boutons prev/next)
#function displayRowSelectPeriod($form, $dateDebut, $dateFin, $action) {

use Cake\I18n\FrozenDate;

function displayRowSelectPeriod(Cake\View\Helper\FormHelper $form, FrozenDate $dateDebut, FrozenDate $dateFin) {?>
    <div class="d-flex align-items-center justify-content-center"> 
        <ul class="pagination pagination-primary">
        </ul>
    </div>

    <div class='card'>
        <div class='card-content'>
            <div class='card-body'>


                <?= $form->create(null, [
                        'id' => 'Dates',
                        /* 
                        La page doit se rappeler elle-même (recall itself)
                        C'est le comportement par défaut, donc rien à faire
                        (pas besoin de passer une 'url')
                        */
                        /*
                        'url' => [
                            # Ces 2 paramètres sont sous-entendus, inutile de les passer
                            #'controller'=>'Rapports', 
                            #'action'=> $action
                        ],
                        #'url' => ['controller'=>'Rapports', 'action'=> "epicerie"],
                        */
                    ]) ?>
                    
                    <div class='d-flex justify-content-center'>          

                        <?= $form->control('prev-next',[
                            #'id' => 'prev',
                            'hidden' => true,
                            'label' => false,
                            'class' => 'm-0',
                            'value' => '',
                            #'onChange' => 'submitForm()'
                        ]) ?>

                        <!-- PREV -->
                        <!--
                        <div class="page-item">
                            <a class="page-link" href="<?= "/Rapports/epicerie/" ?>">
                                <span aria-hidden="true"><i data-feather="chevron-left"></i></span>
                            </a>
                        </div>
                        -->
                        <div class='d-flex me-1'>
                            <?= $form->control('<',[
                                'type' => 'button',
                                'label' => false,
                                'class' => 'm-0',
                                #'value' => $dateDebut,
                                'onClick' => "document.getElementById('prev-next').value='PREV'; submitForm()",
                            ]) ?>
                        </div>


                        <!-- Jours Début et Fin -->

                        <div class='d-flex me-5'>
                            <?= $form->control('date_debut',[
                                'type' => 'date',
                                'label' => false,
                                'class' => 'm-0',
                                'value' => $dateDebut,
                                'onChange' => 'submitForm()'
                            ]) ?>
                        </div>

                        <div class='pt-2'>à</div>
                        
                        <div class='d-flex ms-5'>
                            <?= $form->control('date_fin',[
                                'type' => 'date',
                                'label' => false,
                                'value' => $dateFin,
                                'onChange' => 'submitForm()'
                            ]) ?>
                        </div>
                        
                        <!-- NEXT -->
                        <!--
                        <div class="page-item">
                            <a class="page-link" href="<= isset($permanenceSuivante) ? "/Rapports/epicerie/".$permanenceSuivante->date->format('dmy') : '#' ?>">
                                <span aria-hidden="true"><i data-feather="chevron-right"></i></span>
                            </a>
                        </div>
                        -->
                        <div class='d-flex me-1'>
                            <?= $form->control('>',[
                                'type' => 'button',
                                'label' => false,
                                'class' => 'm-0',
                                #'value' => 'month_next',
                                'onClick' => "document.getElementById('prev-next').value='NEXT'; submitForm()",
                            ]) ?>
                        </div>
                        
                    </div>

                <?= $form->end() ?>
                

            </div>
        </div>
    </div><?php
}