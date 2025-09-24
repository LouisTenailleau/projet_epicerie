<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Message $message
 */
?>
<div class="main-content container-fluid">
    <div class="card">
        <div class="card-content">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title">Modifier le message <?= ($message->id == 1) ? ('Public') : ('Privé'); ?></h3>
                    
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="column-responsive column-80">
                        <div class="familles form content">
                            <?= $this->Form->create($message) ?>
                            <fieldset>
                                <?= $this->Form->control('message',['type' => 'textarea', 'label' => false,'value' => $message->message]) ?>
                                <br>
                            </fieldset>
                            <?= $this->Form->button(__('Enregistrer'), ['class' => 'btn btn-primary active']) ?>&nbsp;
                            <?= $this->Html->link(__('Annuler'), ['action' => '/'], ['class' => 'btn btn-light active']) ?>
                            <?= $this->Form->end() ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-content">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title">Trucs et astuces</h3>
            </div>
            <div class="card-body">
                <div class="divider">
                    <div class="divider-text">Retours à la ligne</div>
                </div>
                <p>Balise <?= h("<BR>") ?></p>
                <p>Exemple :</p>
                <div class="card">
                    <div class='card-header d-flex justify-content-between align-items-center'>
                        Du texte <?= h("<BR>") ?><BR>
                        <?= h("<BR>") ?><BR>
                        Une autre ligne
                    </div>
                </div>
                Produira :
                <div class="card">    
                    <div class="card-header d-flex justify-content-between align-items-center">
                        Du texte <BR>
                        <BR>
                        Une autre ligne
                    </div>
                </div>
                <div class="divider">
                    <div class="divider-text">Icones</div>
                </div>
               <p>Balise <?= h("<i data-feather='valeur'></i>") ?></p><br>

               <p>Pour changer l'icône, modifier valeur par le nom de l'icône disponible sur le site <a href='https://feathericons.com/'>Feather Icon</a>.</p><br>

               <p>Exemple :</p>
               <div class="card">
                    <div class='card-header d-flex justify-content-between align-items-center'>
                        Soleil : <?= h("<i data-feather='sun'></i>") ?><br><br>

                        Coeur : <?= h("<i data-feather='heart'></i>") ?>
                    </div>
                </div>
                Produira :
                <div class="card">    
                    <div class='card-header d-flex justify-content-between align-items-center'>
                        <p>Soleil : <i data-feather='sun'></i><br><br>

                        Coeur : <i data-feather='heart'></i> </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php
echo $this->Html->script('/bootstrap_template/vendors/quill/quill.min.js');
echo $this->Html->script('/bootstrap_template/js/pages/form-editor.js');
?>