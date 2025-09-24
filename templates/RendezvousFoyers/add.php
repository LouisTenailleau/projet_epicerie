<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>

<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\RendezvousFoyer $rendezvous_foyer
 */

use Cake\I18n\FrozenTime;

$user = $this->request->getAttribute('identity');
?>
<div class="modal fade" id="question_ressources_form" tabindex="-1" role="dialog" aria-labelledby="question_ressources_form_label" aria-hidden="true">

    <?php
    $div = $this->Flash->render();

    if (preg_match('/alert-(success|danger)/', $div, $matches)) {
        $type = ($matches[1] === 'success') ? 'Succès' : 'Erreur';
        $message = str_replace('alert-' . $matches[1], '', $div);
        $alert_class = 'border-' . $matches[1];
    } else {
        $type = '';
        $message = strip_tags($div);
        $alert_class = '';
    }
    $message = str_replace('<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>', '', $message);
    ?>

    <!-- Affiche les erreurs / confirmations si il y en a -->
    <?php if (!empty($type) || !empty($message)) : ?>
        <div class="modal-dialog <?php echo $alert_class; ?>" role="document">
            <div class="modal-content" style="font-size: 20px;">
                <div class="modal-header">
                    <h5 class="modal-title" id="alert_modal_label"><?php echo $type; ?></h5>
                </div>
                <div class="modal-body">
                    <p><?php echo $message; ?></p>
                </div>
                <div class="modal-footer">
                    <a href="<?= $this->Url->build(['action' => 'add']) ?>" class="btn btn-secondary">Fermer</a>
                </div>
            </div>
        </div>

    <?php else : ?>
        <!-- Sinon affichage de la question sur les ressources -->
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="question_ressources_form_label">Bénéficiez-vous de ressources ?</h5>
                </div>
                <div class="modal-body">
                    <?= $this->Form->create(null, ['id' => 'question_ressources_form_tag']) ?>
                    <?= $this->Form->control('ressources', [
                        'label' => false,
                        'type' => 'select',
                        'options' => [
                            '' => 'Aucune ressource',
                            'salaire' => 'Salaire',
                            'caf' => 'CAF',
                            'france_travail' => 'France Travail',
                            'retraite' => 'Retraite',
                            'autre' => 'Autre'
                        ],
                        'empty' => 'Aucune ressource'
                    ]) ?>
                    <div class="text-center">
                        <?= $this->Form->button(__('Continuer'), ['class' => 'btn btn-primary', 'id' => 'question_ressources_submit']) ?>
                    </div>
                    <?= $this->Form->end() ?>
                </div>
            </div>
        </div>
</div>
<?php endif; ?>

<!-- Affiche le message avec les liens des associations possibles en cas d'aucune ressource -->
<div class="modal fade" id="association_message_modal" tabindex="-1" role="dialog" aria-labelledby="association_message_modal_label" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="association_message_modal_label">Nous ne pouvons pas donner suite à votre demande</h5>
            </div>
            <div class="modal-body text-center">
                <?php if ($user) {
                    echo $this->Html->link(__('Revenir à la liste des rendez-vous'), ['action' => 'index'], ['class' => 'btn btn-secondary']) . '<br><br>';
                } ?>
                <p>Vous pouvez vous réorienter vers :</p>
                <div class="association-logos d-flex">
                    <!-- Liens vers les associations -->
                    <a href="https://www.restosducoeur.org/">
                        <img src="https://www.restosducoeur.org/wp-content/uploads/2016/04/logo.svg" alt="Resto du Cœur" style="width: 150px;">
                    </a>
                    <a href="https://www.secours-catholique.org/">
                        <img src="https://www.secours-catholique.org/themes/custom/sc/logo.svg" alt="Secours Catholique" style="width: 150px;">
                    </a>
                    <a href="https://www.secourspopulaire.fr/">
                        <img src="https://images.secourspopulaire.fr//app/uploads/sites/3/2023/06/logo-desktop.svg" alt="Secours Populaire" style="width: 150px;">
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Formulaire de prise de rendez-vous -->
<div id="formContainer" style="display: none; margin-left: 1%;">
    <?php if ($user) : ?>
        <div class="float-right"><br>
            <?= $this->Html->link(__('Liste des rendez-vous'), ['controller' => 'RendezvousFoyers', 'action' => 'index'], ['class' => 'btn btn-secondary']) ?>
            <?= $this->Html->link(__('Gestion des créneaux'), ['controller' => 'RendezvousCreneaux', 'action' => 'index'], ['class' => 'btn btn-secondary']) ?>
            <?= $this->Form->button(__('Prendre un rendez-vous'), [
                'type' => 'button',
                'class' => 'btn btn-primary',
                'disabled' => 'disabled'
            ]);
            ?>
        </div><br>
    <?php endif; ?>
    <h3>Prendre un rendez-vous</h3>
    <h5>Vous pouvez aussi appeler le 06 74 70 27 82 le mardi et vendredi de 9 à 12h.</h5>
    <div class="card">
        <div class="card-content">
            <div class="rendezvous form content">
                <div class="card-body">
                    <?= $this->Form->create($rendezvous) ?>
                    <fieldset>
                        <?php
                        echo $this->Form->control('nom', ['label' => 'Nom']);
                        echo $this->Form->control('prenom', ['label' => 'Prénom']);
                        echo $this->Form->control('email', ['label' => 'Email', 'required' => $user == null ? "true" : "false"]);
                        echo $this->Form->control('tel', ['label' => 'Téléphone']);
                        if (count($rendezvous_creneaux) > 0) {
                            echo '<h6>Liste des créneaux disponibles :</h6>';
                            echo $this->Form->select(
                                'date_choisi',
                                array_map(function ($creneau) {
                                    $date_heure = $creneau['date'] . ' ' . $creneau['heure'];
                                    $date = new FrozenTime($date_heure);
                                    return $date->i18nFormat('EEEE d MMMM YYYY HH:mm', null, 'fr_FR');
                                }, $rendezvous_creneaux),
                                [
                                    'empty' => false,
                                    'class' => 'form-select'
                                ]
                            );
                            echo '<br>';
                        } else {
                            echo '<h5>Aucun créneau disponible <i class="fas fa-times" style="color: red;"></i> veuiller réessayer plus tard</h5>';
                        }
                        echo $this->Form->control('situation', [
                            'options' => [
                                'ETUDIANTS' => 'Étudiant',
                                'RETRAITES' => 'Retraité',
                                'HANDICAP' => 'En situation de handicap',
                                'SALARIES' => 'Salarié',
                                'CHOMEURS' => 'Chômeur',
                                'INDEPENDANTS' => 'Indépendant',
                                'AUTRE' => 'Autre'
                            ],
                            'empty' => false,
                            'label' => 'Situation'
                        ]);
                        ?>
                    </fieldset>
                    <?= $this->Form->button(__('Prendre le rendez-vous'), ['disabled' => count($rendezvous_creneaux) === 0]) ?>
                    <?= $this->Form->end() ?>
                </div>
            </div>
        </div>
    </div>
</div>
</div>

<script>
    $(document).ready(function() {
        $('#question_ressources_form').modal({
            backdrop: 'static',
            keyboard: false
        });

        $('#association_message_modal').modal({
            backdrop: 'static',
            keyboard: false
        });

        $(document).on('click', '.modal-backdrop', function(e) {
            e.preventDefault();
            e.stopPropagation();
            return false;
        });

        var ressourceAnswered = false;

        if (!ressourceAnswered) {
            $('#question_ressources_form').modal('show');
        } else {
            $('#formContainer').show();
        }

        $('#question_ressources_submit').click(function(e) {
            e.preventDefault();

            if ($('#ressources').val() === '') {
                $('#question_ressources_form').modal('hide');
                $('#association_message_modal').modal('show');
            } else {
                ressourceAnswered = true;
                $('#question_ressources_form').modal('hide');
                $('#formContainer').show();
            }
        });
    });
</script>