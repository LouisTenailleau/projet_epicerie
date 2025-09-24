<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Famille $famille
 */

 // Variables passées par le controleur
$famille = $famille;
$personnePrincipal = $personnePrincipal;

?>

<div class="main-content container-fluid">
    <?= $this->Flash->render() ?>
    <div class="card">
        <div class="card-content">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title">Édition de la famille <?=$personnePrincipal->nom?></h3>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="column-responsive column-80">
                        <div class="familles form content">
                            <?= $this->Form->create($famille) ?>
                            <fieldset>
                                <?php
                                    echo $this->Form->control('adresse', ['label' => 'Adresse']);
                                    echo $this->Form->control('complement_adresse', ['label' => 'Complément d\'adresse']);
                                    echo $this->Form->control('quartier', ['label' => 'Quartier']);
                                    echo $this->Form->control('politique_ville', ['label' => 'Politique de la ville']);
                                    echo $this->Form->control('code_postal', ['label' => 'Code postal']);
                                    echo $this->Form->control('ville', ['label' => 'Ville']);
                                    echo $this->Form->control('oriente_par', ['label' => 'Orienté par']);
                                    echo $this->Form->control('nationalite', ['label' => 'Nationalité']);

                                    echo $this->Form->control('voir_cispas', ['label' => 'voir CISP/AS ?']);
                                    echo $this->Form->control('rdv_cispas1', ['label' => '- Date 1er Rendez-vous CISP/AS']);
                                    echo $this->Form->control('rdv_cispas2', ['label' => '- Date 2e Rendez-vous CISP/AS']);
                                    echo $this->Form->control('contact_date',['label' => 'Date de première prise de contact']);
                                    
                                    // SOLs et Chq CA
                                    echo $this->Form->control('is_allowed_sol', ['label' => 'SOL autorisé']);
                                    echo $this->Form->control('sol_solde_init', ['label' => 'SOLs déjà utilisés (arriéré)']);
                                    echo $this->Form->control('is_allowed_chqca', ['label' => 'CHEQUE CA autorisé']);
                                    echo $this->Form->control('chq_ca_solde_init', ['label' => 'Chèques CA déjà utilisés (arriéré)']);
                                    
                                    echo $this->Form->control('nb_absences', ['label' => 'Absences']);

                                    echo "<div class=container>";
                                        #echo $this->Form->control('is_contrat_suspendu', ['label' => 'Contrat en cours suspendu ?']);
                                        $tooltip1 = "Date DÉBUT suspension contrat (cette date est OBLIGATOIRE)";
                                        $tooltip2 = "Date FIN suspension contrat (pas de date = jusqu'à nouvel ordre)";
                                        #echo "<label class='btn btn-secondary' data-bs-toggle='tooltip' data-bs-placement='top' title='$tooltip'>$action_name</label>";
                                        echo $this->Form->control('contrat_susp_date_deb', [
                                            #'label' => 'Contrat en cours suspendu de :', 
                                            # ne marche pas
                                            'tooltip'=> $tooltip1,
                                            'label' => [
                                                'text' => 'Contrat en cours suspendu de :',
                                                # Pour le TOOLTIP, il faut que le label soit un bouton : 
                                                'title'=>$tooltip1,
                                                'class' => 'btn btn-secondary',
                                                'data-bs-toggle'=>'tooltip',
                                                'data-bs-placement'=>'top',
                                            ]                                            
                                        ]); 
                                        echo $this->Form->control('contrat_susp_date_fin', [
                                            #'label' => 'à :', 
                                            # ne marche pas
                                            'tooltip'=>$tooltip2,
                                            'label' => [
                                                'text' => 'à :',
                                                # Pour le TOOLTIP, il faut que le label soit un bouton : 
                                                'title'=>$tooltip2,
                                                'class' => 'btn btn-secondary',
                                                'data-bs-toggle'=>'tooltip',
                                                'data-bs-placement'=>'top',
                                            ]                                            
                                        ]);
                                    echo "</div>";
                                    
                                    //echo $this->Form->control('observation');
                                    echo $this->Form->control('observation', ['label' => 'Notes']);
                                ?>
                            </fieldset>
                            <?= $this->Form->button(__('Enregistrer'), ['class' => 'btn btn-primary active']) ?>&nbsp;
                            <?= $this->Html->link(__('Annuler'), ['action' => 'view', $famille->id], ['class' => 'btn btn-light active']) ?>
                            <?= $this->Form->end() ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

