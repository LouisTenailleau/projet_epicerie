<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>

<?php

use App\Model\Entity\RendezvousFoyer;

/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\RendezvousFoyer $rendezvous
 */

function echoField(array $context, string $label, string $field_name, bool $is_switch = false)
{
    $rendezvous = $context['rendezvous'];
    $form = $context['form'];
?>
    <tr>
        <th><?= __($label) ?></th>
        <th>
            <?php
            if (!$is_switch)
                echo h($rendezvous->$field_name);
            # switch
            else {
                echo "<div class='form-check form-switch'>";
                echo $form->control($field_name, [
                    'label' => false,
                    'type' => 'checkbox',
                    'class' => 'form-switch form-check',
                    'disabled' => 'disabled',
                    'checked' => $rendezvous->$field_name ? 'checked' : ''
                ]);
                echo "</div>";
            }
            ?>
        </th>
    </tr>
<?php
}
function echoFieldSimple(array $context, string $label, string $field_name)
{
    echoField($context, $label, $field_name, false);
}

function get_style_by_status(string $status, bool $is_class)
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

$context = [
    'rendezvous' => $rendezvous,
    'form' => $this->Form,
];

$rendezvous_foyers_entity = new RendezvousFoyer();
?>

<div class="main-content container-fluid">

    <div class="float-right">
        <?= $this->Html->link(__('Revenir sur la liste des rendez-vous'), ['action' => 'index'], ['class' => 'btn btn-secondary']) ?>
    </div><br>
    <h3>Détails du rendez-vous</h3>

    <!-- Formulaire de refus -->
    <div class="modal fade" id="refuser_rendez_vous_form" tabindex="-1" role="dialog" aria-labelledby="refuser_rendez_vous_form_label" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="refuser_rendez_vous_form_label">Refuser le rendez-vous</h5>
                    <button type="button" class="btn btn-secondary" id="fermer_formulaire_refus">
                        <i class="fas fa-times" style="color: white; font-size: 18px;"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <?= $this->Form->create(null, ['url' => ['action' => 'update_status', $rendezvous->id, 'REFUSED'], 'method' => 'post', 'id' => 'refuser_rendez_vous_form_tag']) ?>
                    <?= $this->Form->control('motif_annulation', ['label' => 'Motif d\'annulation*', 'id' => 'motif_annulation']) ?>
                    <div class="text-center">
                        <?= $this->Form->button(__('Refuser le rendez-vous'), ['class' => 'btn btn-danger', 'id' => 'refuser_rendez_vous_submit']) ?>
                    </div>
                    <?= $this->Form->end() ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Formulaire de passage sur liste noire -->
    <div class="modal fade" id="ajout_liste_noire_form" tabindex="-1" role="dialog" aria-labelledby="ajout_liste_noire_form" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="ajout_liste_noire_form">Mise sur liste noire</h5>
                    <button type="button" class="btn btn-secondary" id="fermer_formulaire_ajout_liste_noire">
                        <i class="fas fa-times" style="color: white; font-size: 18px;"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <?= $this->Form->create(null, ['url' => ['action' => 'liste_noire_add', $rendezvous->id], 'method' => 'post', 'id' => 'ajout_liste_noire_form_tag']) ?>
                    <?= $this->Form->control('liste_noire_motif', ['label' => 'Motif de la liste noire*', 'id' => 'liste_noire_motif']) ?>
                    <div class="text-center">
                        <?= $this->Form->button(__('Placer sur liste noire'), ['class' => 'btn btn-danger', 'id' => 'ajout_liste_noire_submit']) ?>
                    </div>
                    <?= $this->Form->end() ?>
                </div>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            // Formulaire de refus
            $('#refuser_rendez_vous_btn').click(function() {
                $('#refuser_rendez_vous_form').modal('show');
            });
            $('#refuser_rendez_vous_submit').click(function(event) {
                event.preventDefault();
                var motif_annulation_value = document.getElementById('motif_annulation').value.trim();
                if (motif_annulation_value == '') {
                    alert("Rentrer le motif du refus.");
                    event.preventDefault();
                } else {
                    if (confirm("Refuser ce rendez-vous ?")) {
                        $('#refuser_rendez_vous_form_tag').submit();
                    }
                }
            });
            $('#fermer_formulaire_refus').click(function() {
                $('#refuser_rendez_vous_form').modal('hide');
            });

            // Formulaire d'ajout sur liste noire
            $('#ajout_liste_noire_btn').click(function() {
                $('#ajout_liste_noire_form').modal('show');
            });
            $('#ajout_liste_noire_submit').click(function(event) {
                event.preventDefault();
                var motif_annulation_value = document.getElementById('liste_noire_motif').value.trim();
                if (motif_annulation_value == '') {
                    alert("Rentrer le motif de la mise sur liste noire.");
                    event.preventDefault();
                } else {
                    if (confirm("Passer cette personne sur liste noire ?")) {
                        $('#ajout_liste_noire_form_tag').submit();
                    }
                }
            });
            $('#fermer_formulaire_ajout_liste_noire').click(function() {
                $('#ajout_liste_noire_form').modal('hide');
            });
        });
    </script>

    <div class="card">
        <div class="card-content">

            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="card-title">Rendez-vous du <?= $rendezvous_foyers_entity->format_date_to_fr($rendezvous->date_heure) ?>
                    <br>Statut : <?= get_style_by_status($rendezvous->status, false) ?>
                </h4>

                <?php if ($rendezvous->liste_noire) : ?>
                    <span class="badge bg-secondary" style="font-size: 18px;">LISTE NOIRE</span>
                <?php endif; ?>

                <div class="float-right">
                    <?php
                    $date_actuelle = new DateTime();
                    if ($rendezvous->date_heure <= $date_actuelle) {
                        if ($rendezvous->status === 'CONFIRMED') {
                            echo $this->Form->postLink(__('Marquer comme honoré'), ['action' => 'update_status', $rendezvous->id, 'DONE'], ['class' => 'btn btn-info', 'confirm' => __('Marquer ce rendez-vous comme honoré ?')]) . '   ';
                            echo $this->Form->postLink(__('Marquer comme non honoré'), ['action' => 'update_status', $rendezvous->id, 'ABSENT'], ['class' => 'btn btn-warning', 'confirm' => __('Marquer ce rendez-vous comme non honoré ?')]);
                        } else if ($rendezvous->status === 'DONE') {
                            echo $this->Form->postLink(__('Marquer comme non honoré'), ['action' => 'update_status', $rendezvous->id, 'ABSENT'], ['class' => 'btn btn-warning', 'confirm' => __('Marquer ce rendez-vous comme non honoré ?')]);
                        } else if ($rendezvous->status === 'ABSENT') {
                            echo $this->Form->postLink(__('Marquer comme honoré'), ['action' => 'update_status', $rendezvous->id, 'DONE'], ['class' => 'btn btn-info', 'confirm' => __('Marquer ce rendez-vous comme honoré ?')]);
                        }
                        echo $this->Form->postLink(__('Supprimer le rendez-vous'), ['action' => 'delete', $rendezvous->id], ['class' => 'btn btn-danger', 'confirm' => __('Supprimer totalement le rendez-vous ? Il n\'y aura plus aucune trace de celui-ci.'), 'style' => 'margin-left: 30px;']) . '   ';
                    } else {
                        if ($rendezvous->status === 'CONFIRMED') {
                            echo '<button type="button" class="btn btn-danger" id="refuser_rendez_vous_btn">Refuser le rendez-vous</button>';
                        }
                    }
                    if (!$rendezvous->liste_noire) {
                        echo '<button type="button" class="btn btn-secondary" style="margin-left: 50px;" id="ajout_liste_noire_btn">Mettre sur liste noire</button>';
                    } else {
                        echo $this->Form->postLink(__('Retirer de la liste noire'), ['action' => 'liste_noire_delete', $rendezvous->id], ['class' => 'btn btn-secondary', 'style' => 'margin-left: 50px;', 'confirm' => __('Retirer cette personne de la liste noire ?')]);
                    }
                    ?>
                </div>
            </div>

            <div class="card-body">
                <div class="form-body">
                    <div class="row">

                        <div class="column-responsive column-80">

                            <div class="rendezvous view content">
                                <br>
                                <table class='table table-striped table-borderless' style="margin-bottom: 30px">
                                    <tr>
                                        <th><?= __('Date du rendez-vous') ?></th>
                                        <th>
                                            <div class="d-flex align-items-center">
                                                <h4 class="card-title"><?= $rendezvous_foyers_entity->format_date_to_fr($rendezvous->date_heure) ?></h4>
                                                <?php if ($rendezvous->date_heure > $date_actuelle) : ?>
                                                    <?php if ($rendezvous->status === 'CONFIRMED') : ?>
                                                        &nbsp;&nbsp;&nbsp;<div class="float-right">
                                                            <?= $this->Html->link(__('Modifier le créneau horaire'), ['action' => 'edit', $rendezvous->modification_token], ['class' => 'btn btn-primary']) ?>
                                                        </div>
                                                    <?php endif; ?>
                                                <?php endif; ?>
                                            </div>
                                        </th>
                                    </tr>
                                    <?php
                                    // echoFieldSimple($context, 'Id', 'id');
                                    echoFieldSimple($context, 'Nom', 'nom');
                                    ?>

                                    <tr>
                                        <th><?= __('Situation') ?></th>
                                        <th><?php
                                            switch ($rendezvous->situation) {
                                                case 'ETUDIANTS':
                                                    echo 'Étudiant';
                                                    break;
                                                case 'RETRAITES':
                                                    echo 'Retraité';
                                                    break;
                                                case 'HANDICAP':
                                                    echo 'En situation de handicap';
                                                    break;
                                                case 'SALARIES':
                                                    echo 'Salarié';
                                                    break;
                                                case 'CHOMEURS':
                                                    echo 'Chômeur';
                                                    break;
                                                case 'INDEPENDANTS':
                                                    echo 'Indépendant';
                                                    break;
                                                case 'AUTRE':
                                                    echo 'Autre';
                                                    break;
                                                default:
                                                    echo '';
                                                    break;
                                            }
                                            ?></th>
                                    </tr>
                                    <?php echoFieldSimple($context, 'Prénom', 'prenom'); ?>
                                    <?php if (!empty($rendezvous->email)) : ?>
                                        <tr>
                                            <th><?= __('Email') ?></th>
                                            <th><?= $this->Html->link($rendezvous->email, "mailto:$rendezvous->email") ?></th>
                                        </tr>
                                    <?php endif; ?>
                                    <?php
                                    $tel_formatee = rtrim(chunk_split($rendezvous->tel, 2, '.'), '.');
                                    ?>
                                    <tr>
                                        <th><?= __('Téléphone') ?></th>
                                        <th><?= $tel_formatee ?></th>
                                    </tr>
                                    <?php
                                    if (!empty($rendezvous->motif_annulation)) {
                                        echoFieldSimple($context, 'Motif d\'annulation', 'motif_annulation');
                                    }
                                    ?>
                                    <?php if ($rendezvous->liste_noire) : ?>

                                        <?= echoFieldSimple($context, 'Motif de la liste noire', 'liste_noire_motif') ?>
                                    <?php endif; ?>
                                    <tr>
                                        <th><?php echo __('Date de création') ?></th>
                                        <td><?= h($rendezvous->created->format('d/m/Y H:i:s')) ?></td>
                                    </tr>
                                    <tr>
                                        <th><?php echo  __('Date de modification') ?></th>
                                        <td><?= h($rendezvous->modified->format('d/m/Y H:i:s')) ?></td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>