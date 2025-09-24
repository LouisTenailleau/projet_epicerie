<?php

/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\RendezvousFoyer $rendezvous
 */
use App\Model\Entity\RendezvousFoyer;

$user = $this->request->getAttribute('identity');
$rendezvous_foyers_entity = new RendezvousFoyer();

?>

<div class="main-content container-fluid" style="text-align: center; font-size: 20px;">
    <h2>Votre rendez-vous a bien été pris</h2>
    <div class="card">
        <div class="card-content">
            <div class="card-body row">

                <div class="col-md-6" style="text-align: center;">
                    <?php if ($user) {
                        echo $this->Html->link(__('Revenir sur la liste des rendez-vous'), ['action' => 'index'], ['class' => 'btn btn-secondary']) . '<br><br>';
                    } ?>
                    <h3 style="color: red;"><b>Merci d'apporter les justificatifs suivants lors du rendez-vous :</b></h3>
                    <b>
                        <p>- Pièce d’identité de tous les membres du foyer</p>
                        <p>- Avis d’imposition</p>
                        <p>- Justificatifs de ressources (salaire, retraite, caf, france travail, bourses, pension alimentaire, OFII, etc)</p>
                        <p>- Justificatifs de charges fixes (loyer, électricité, gaz, eau, téléphone, mutuelle, assurance etc)</p>
                        <p>- Crédits si concerné</p>
                        <?php if ($rendezvous->situation === 'ETUDIANTS') : ?>
                            <p>- Certificat de scolarité</p>
                            <p>- Justificatif de bourse</p>
                        <?php endif; ?>
                    </b>
                </div>
                <div class="col-md-6" style="text-align: center;">
                    <p><b>Date et heure :</b> le <?= $rendezvous_foyers_entity->format_date_to_fr($rendezvous->date_heure) ?></p>
                    <p><b>Lieu du rendez-vous :</b></p>
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d180.50230687070385!2d1.4313376317071145!3d43.62659071614134!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x12aebb4cf12fb845%3A0x115f4e462c8a332d!2sASSOCIATION%20MAIN%20TENDUE%2031!5e0!3m2!1sfr!2sfr!4v1711109404370!5m2!1sfr!2sfr" width="400" height="300" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    <br><br>
                    <?php if (!$user) : ?>
                        <?= $this->Html->link(__('Revenir sur le site'), 'http://www.maintendue31.org/', ['class' => 'btn btn-primary', 'style' => 'font-size: 20px;']) ?>
                        <br><br>
                    <?php endif; ?>
                    <?= $this->Form->postButton(__('Annuler le rendez-vous'), ['action' => 'annulation', $rendezvous->annulation_token], ['confirm' => __('Voulez-vous vraiment annuler ce rendez-vous ?'), 'class' => 'btn btn-danger', 'style' => 'font-size: 20px;']) ?>
                </div>
            </div>
        </div>
    </div>
</div>