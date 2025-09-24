<?php

/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\RendezvousCreneaux> $rendezvousCreneaux
 */
$jours = ['Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi', 'Dimanche'];

// Options pour le champ 'generer_avance'
$generation_options = [
    '1' => '1 jour',
    '2' => '2 jours',
    '3' => '3 jours',
    '4' => '4 jours',
    '5' => '5 jours',
    '6' => '6 jours',
    '7' => '1 semaine',
    '14' => '2 semaines',
    '30' => '1 mois',
    '60' => '2 mois'
];
?>

<div class="main-content container-fluid">
    <div class="float-right">
        <?= $this->Html->link(__('Liste des rendez-vous'), ['controller' => 'RendezvousFoyers', 'action' => 'index'], ['class' => 'btn btn-secondary']) ?>
        <?= $this->Form->button(__('Gestion des créneaux'), [
            'type' => 'button',
            'class' => 'btn btn-primary',
            'disabled' => 'disabled'
        ]);
        ?>
        <?= $this->Html->link(__('Prendre un rendez-vous'), ['controller' => 'RendezvousFoyers', 'action' => 'add'], ['class' => 'btn btn-secondary']) ?>
    </div><br>
    <div class="card">
        <div class="card-content">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="card-title">Gestion des créneaux hebdomadaires</h4>
            </div>
            <div class="card-body">
                <?= $this->Form->create(null, ['url' => ['controller' => 'RendezvousCreneaux', 'action' => 'update_creneaux_hebdo']]) ?>
                <div style="text-align: center;">
                    <?= $this->Form->button(__('Mettre à jour'), ['class' => 'btn btn-primary', 'id' => 'submit-btn']) ?>
                </div>
                <table class="table" id="planning">
                    <thead>
                        <tr>
                            <th></th>
                            <?php foreach ($jours as $jour) : ?>
                                <th><?= $jour ?></th>
                            <?php endforeach; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php for ($heure = 9; $heure <= 17; $heure++) : ?>
                            <tr>
                                <td><?= $heure ?>h-<?= ($heure + 1) ?>h</td>
                                <?php foreach ($jours as $jour) : ?>
                                    <td>
                                        <?php
                                        $options = ['value' => $heure . '-' . $jour, 'name' => 'creneaux[]'];
                                        $disabled = $rendezvous_settings != null ? !$rendezvous_settings->activer_generation : false;

                                        foreach ($rendezvous_creneaux as $creneau) {
                                            if ($creneau->heure_debut->format('H') == $heure && $creneau->jour_semaine == strtoupper($jour)) {
                                                $options['checked'] = true;
                                                break;
                                            }
                                        }
                                        $options['disabled'] = $disabled;
                                        echo $this->Form->checkbox('', $options);
                                        ?>
                                    </td>
                                <?php endforeach; ?>
                            </tr>
                        <?php endfor; ?>
                    </tbody>
                </table>
                <div class="mb-3">
                    <?= $this->Form->control('generer_avance', [
                        'label' => 'Générer les créneaux à l\'avance de ',
                        'options' => $generation_options,
                        'empty' => 'Sélectionner',
                        'default' => $rendezvous_settings != null ? $rendezvous_settings->generer_avance : 14
                    ]) ?>
                </div>
                <div class="mb-3">
                    <?= $this->Form->control('activer_generation', [
                        'type' => 'checkbox',
                        'label' => 'Désactiver la prise de rendez-vous',
                        'checked' => $rendezvous_settings != null ? !$rendezvous_settings->activer_generation : false,
                        'id' => 'activer-generation-checkbox'
                    ]) ?>
                </div>
                <?= $this->Form->end() ?>
            </div>
        </div>
    </div>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var activerGenerationCheckbox = document.getElementById('activer-generation-checkbox');
        activerGenerationCheckbox.addEventListener('change', function() {
            var message = !this.checked ? 'Activer la prise de rendez-vous ?' : 'Désactiver la prise de rendez-vous ?';
            if (confirm(message)) {
                document.querySelector('form').submit();
            } else {
                this.checked = !this.checked;
            }
        });
    });
</script>