<?php
/**
 * @var \App\View\AppView $this
 */
?>
<div id="auth">
    <div class="container">
        <div class="row">
            <div class="col-md-5 col-sm-12 mx-auto">
                <div class="card pt-4">
                    <div class="card-body">
                        <div class="text-center mb-5">
                            <?= $this->Html->image('/img/mt31-epicerie_logo.png', ['alt' => 'Voler', 'height' => "72", 'class' => 'mb-4']) ?>
                            <h3>Connexion</h3>
                            <p>Veuillez vous connecter pour continuer.</p>
                        </div>
                        <?= $this->Flash->render() ?>
                        <?= $this->Form->create() ?>
                            <div class="form-group position-relative has-icon-left">
                                <label for="username">Identifiant</label>
                                <div class="position-relative">
                                    <?= $this->Form->control('email', ['label' => false]) ?>
                                    <div class="form-control-icon">
                                        <i data-feather="user"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group position-relative has-icon-left">
                                <div class="clearfix">
                                    <label for="password">Mot de passe</label>
                                </div>
                                <div class="position-relative">
                                    <?= $this->Form->control('password', ['label' => false]) ?>
                                    <div class="form-control-icon">
                                        <i data-feather="lock"></i>
                                    </div>
                                </div>
                            </div>

                            <div class="d-grid gap-2 col-4 mx-auto">
                                <?= $this->Form->button(__('Connexion'),['class' => 'btn btn-primary float-end']); ?>
                            </div>
                        <?= $this->Form->end() ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

