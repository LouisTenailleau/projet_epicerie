<?php

/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\RendezvousFoyer $rendezvous
 * @var string[]|\Cake\Collection\CollectionInterface $rendezvous_creneaux
 */

use App\Model\Entity\RendezvousFoyer;
use Cake\I18n\FrozenTime;

$user = $this->request->getAttribute('identity');

$rendezvous_foyers_entity = new RendezvousFoyer();
?>
<div class="main-content container-fluid">
    <?php if ($user) {
        echo $this->Html->link(__('Revenir sur le rendez-vous'), ['action' => 'view', $rendezvous->id], ['class' => 'btn btn-secondary']) . '<br><br>';
    } ?>
    <h4 class="card-title">Changer le créneau d'un rendez-vous</h4>

    <div class="card">
        <div class="card-content">
            <div class="card-body">
                <div class="row">
                    <div class="column-responsive column-80">
                        <div class="rendezvous form content">
                            <?= $this->Form->create($rendezvous) ?>
                            <fieldset>
                                <legend>Liste des créneaux disponibles :</legend>
                                <?php
                                if (count($rendezvous_creneaux) === 0) {
                                    echo '<h5>Aucun créneau disponible <i class="fas fa-times" style="color: red;"></i></h5>';
                                } else {
                                    echo $this->Form->select(
                                        'date_choisi',
                                        array_map(function ($creneau) {
                                            $date_heure = $creneau['date'] . ' ' . $creneau['heure'];
                                            $date = new FrozenTime($date_heure); 
                                            return $date->i18nFormat('EEEE d MMMM YYYY HH:mm', null, 'fr_FR'); 
                                        }, $rendezvous_creneaux),
                                        [
                                            'empty' => false,
                                            'label' => 'Créneaux disponibles',
                                            'class' => 'form-select'
                                        ]
                                    );
                                }
                                ?>
                            </fieldset><br>
                            <?= $this->Form->button(__('Valider'), ['class' => 'btn btn-primary']) ?>
                            <?= $this->Form->end() ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>