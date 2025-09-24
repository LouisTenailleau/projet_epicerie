<?php

/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\RendezvousFoyer $rendezvous_foyers
 */

use App\Model\Entity\RendezvousFoyer;
use Cake\I18n\FrozenTime;

$titre = "";

switch ($filtre_actif) {
    case 'Tout':
        $titre = 'Tous les rendez-vous';
        break;
    case 'rendezvous_passes':
        $titre = 'Rendez-vous passés';
        break;
    case 'prochains_rendezvous':
        $titre = 'Prochains rendez-vous';
        break;
    case 'rendezvous_annules':
        $titre = 'Rendez-vous annulés non repris';
        break;
    case 'CONFIRMED':
        $titre = 'Rendez-vous avec le statut "Confirmé"';
        break;
    case 'REFUSED':
        $titre = 'Rendez-vous avec le statut "Refusé"';
        break;
    case 'CANCELLED':
        $titre = 'Rendez-vous avec le statut "Annulé"';
        break;
    case 'ABSENT':
        $titre = 'Rendez-vous avec le statut "non honoré"';
        break;
    case 'DONE':
        $titre = 'Rendez-vous avec le statut "honoré"';
        break;
    case 'LISTE_NOIRE_RDV':
        $titre = 'Personnes sur liste noire';
        break;
    case 'LISTE_NOIRE':
        $titre = 'Personnes sur liste noire';
        break;
    default:
        $titre = "Filtre non valide";
        break;
}

function get_style_by_status($status, bool $is_class)
{
    switch ($status) {
        case 'CONFIRMED':
            echo $is_class ? 'table-info' : 'Confirmé <i class="fas fa-check" style="color: green;"></i>';;
            break;
        case 'REFUSED':
            echo $is_class ? 'table-danger' : 'Refusé <i class="fas fa-times" style="color: red;"></i>';;
            break;
        case 'CANCELLED':
            echo $is_class ? 'table-danger' : 'Annulé <i class="fas fa-times" style="color: red;"></i>';;
            break;
        case 'ABSENT':
            echo $is_class ? 'table-warning' : 'Non honoré <i class="fas fa-exclamation-triangle" style="color: orange;"></i>';;
            break;
        case 'DONE':
            echo $is_class ? 'table-success' : 'Honoré <i class="fas fa-check-circle" style="color: blue;"></i>';;
            break;
        default:
            break;
    }
}

$rendezvous_foyers_entity = new RendezvousFoyer();
?>
<div class="main-content container-fluid">
    <div class="float-right">
        <?= $this->Form->button(__('Liste des rendez-vous'), [
            'type' => 'button',
            'class' => 'btn btn-primary',
            'disabled' => 'disabled'
        ]);
        ?>
        <?= $this->Html->link(__('Gestion des créneaux'), ['controller' => 'RendezvousCreneaux', 'action' => 'index'], ['class' => 'btn btn-secondary']) ?>
        <?= $this->Html->link(__('Prendre un rendez-vous'), ['action' => 'add'], ['class' => 'btn btn-secondary']) ?>
    </div>
    <br>
    <div class="card">
        <div class="card-content">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="card-title">Liste des rendez-vous</h4>
            </div>
            <div class="card-body">
                <!-- FILTRES -->
                <form method="get" accept-charset="utf-8" action="/RendezvousFoyers" role="form" id='FormFilters'>
                    <div class="d-flex justify-content-center align-items-center">
                        <label class='text-nowrap mx-2'>Filtres :</label>
                        <div class="d-flex justify-content-center">
                            <?= $this->Form->select(
                                'filters',
                                [
                                    'Tout' => 'Tous les rendez-vous',
                                    'prochains_rendezvous' => 'Prochains rendez-vous',
                                    'rendezvous_passes' => 'Rendez-vous passés',
                                    'rendezvous_annules' => 'Rendez-vous annulés non repris',
                                    'DONE' => 'Rendez-vous honorés',
                                    'ABSENT' => 'Rendez-vous non honorés',
                                    'LISTE_NOIRE_RDV' => 'Rendez-vous blacklistés',
                                    'LISTE_NOIRE' => 'Personnes sur liste noire'
                                ],
                                [
                                    'class' => 'form-select',
                                    'value' => $filtre_actif,
                                    'onchange' => 'this.form.submit();'
                                ]
                            ); ?>
                        </div>
                    </div>
                </form>

                <h4 class="card-title"><?= $titre ?></h4>

                <!-- Tableau des rendez-vous -->
                <table class='table' id="table2">
                    <thead>
                        <tr>
                            <?php if ($filtre_actif != 'LISTE_NOIRE') : ?>
                                <th data-sortable="true">Créneau</th>
                            <?php endif; ?>
                            <th data-sortable="true">Nom</th>
                            <th data-sortable="true">Prénom</th>
                            <?php if ($filtre_actif != 'LISTE_NOIRE') : ?>
                                <th data-sortable="true">Mail</th>
                            <?php endif; ?>
                            <?php if ($filtre_actif != 'LISTE_NOIRE') : ?>
                                <th data-sortable="true">Téléphone</th>
                            <?php endif; ?>
                            <?php if ($filtre_actif === 'LISTE_NOIRE') : ?>
                                <th data-sortable="true">Motif</th>
                            <?php endif; ?>
                            <!-- <th data-sortable="true">Statut</th> -->
                        </tr>
                    </thead>

                    <tbody>
                        <?php
                        foreach ($rendezvous as $rdv) :
                            $nom = $rdv->nom;
                            $prenom = $rdv->prenom;
                            $nom = $this->Html->link($nom, ['action' => 'view', $rdv->id]);
                            $prenom = $this->Html->link($prenom, ['action' => 'view', $rdv->id]);
                        ?>
                            <tr class="<?= get_style_by_status($rdv->status, true) ?>">
                                <?php if ($filtre_actif != 'LISTE_NOIRE') : ?>
                                    <td>
                                        <?= $this->Html->link(
                                            $rendezvous_foyers_entity->format_date_to_fr($rdv->date_heure),
                                            ['controller' => 'RendezvousFoyers', 'action' => 'view', $rdv->id]
                                        ) ?>

                                    </td>
                                <?php endif; ?>
                                <td><?= $nom ?></td>
                                <td><?= $prenom ?></td>
                                <?php if ($filtre_actif != 'LISTE_NOIRE') : ?>
                                    <td><?= $this->Html->link($rdv->email, 'mailto:' . $rdv->email) ?></td>
                                <?php endif; ?>
                                <?php if ($filtre_actif != 'LISTE_NOIRE') {
                                    $tel_formatee = rtrim(chunk_split($rdv->tel, 2, '.'), '.');
                                    echo '<td>' . $tel_formatee . '</td>';
                                }
                                ?>
                                <?php if ($filtre_actif === 'LISTE_NOIRE') : ?>
                                    <th><?= $rdv->liste_noire_motif ?></th>
                                <?php endif; ?>
                                <!-- <td>
                                <?php
                                // get_style_by_status($rdv->status, false) 
                                ?>
                            </td> -->
                            </tr>
                        <?php
                        endforeach;
                        ?>
                    </tbody>

                </table>
            </div>
        </div>
    </div>
</div>

<?php
echo $this->Html->script('/bootstrap_template/vendors/simple-datatables/simple-datatables');
echo $this->Html->script('/bootstrap_template/js/vendors.js');
?>