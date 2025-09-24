<?php

/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\RendezvousFoyer $rendezvous_foyer
 */

use App\Model\Entity\RendezvousFoyer;

$rendezvous_foyers_entity = new RendezvousFoyer();
?>

<div class="main-content container-fluid" style="text-align: center; font-size: 20px;">
    <h2>Annulation de rendez-vous</h2>
    <div class="card">
        <?= $this->Html->link(__('Revenir sur le site'), 'http://www2.maintendue31.org/', ['class' => 'btn btn-primary', 'style' => 'font-size: 20px;']) ?>
        <div class="card-content">
            <div class="card-body">
                <p>Date et heure : le <?= $rendezvous_foyers_entity->format_date_to_fr($rendezvous->date_heure) ?></p>
                <?= $this->Form->postButton(__('Annuler le rendez-vous'), ['action' => 'annulation', $rendezvous->annulation_token], ['confirm' => __('Voulez-vous vraiment annuler ce rendez-vous ?'), 'class' => 'btn btn-danger', 'style' => 'font-size: 20px;']) ?>
            </div>
        </div>
    </div>
</div>