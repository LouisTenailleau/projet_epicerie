<?php

/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Famille $famille
 */

#use Etat;
#use App\Model\Entity\Etat;
use App\Model\Entity\Personne;
use Cake\I18n\FrozenDate;

// Variables passed by the controller
$famille = $famille;
$nb_total_sol_used = $nb_total_sol_used;
$nb_total_chq_ca_used = $nb_total_chq_ca_used;
$nb_total_chq_ca_allowed = $nb_total_chq_ca_allowed;
$persPrincipale = $persPrincipale;
$liens = $liens;
$situationfams = $situationfams;
$situationpros = $situationpros;
$permanences = $permanences;
$horaires = $horaires;
$transactions = $transactions;
$addPersonne = $addPersonne;
$addContrat = $addContrat;
$newRecurrence = $newRecurrence;
$nextVisite = $nextVisite;

$TODAY = FrozenDate::now();


function displayFieldInTableRow($e, $fname, $fvalue) {
    echo '<tr>';
        echo '<th>' . __($fname) . '</th>';     echo '<td>' . $fvalue . '</td>';
    echo '</tr>';
}



$user = $this->request->getAttribute('identity') ?? null;

if (!empty($persPrincipale)) :
    if(null !== $persPrincipale) : 
?>


<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

<div class="main-content container-fluid">
    
    <h3>Foyer - fiche détaillée</h3>

    <div class="card">

        <div class="card-content">
        
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="card-title">Foyer : <?= $persPrincipale->nom ?></h4>
                <div class="float-right">
                    <?= $user->can('edit',$famille) ? $this->Html->link(__('Modifier'), ['action' => 'edit', $famille->id], ['class' => 'btn btn-primary  active']) : ''?>&nbsp;
                    <?= $this->Html->link(__('Liste des bénéficiaires'), ['action' => 'index'], ['class' => 'btn btn-outline-secondary']) ?>
                </div>
            </div>
        
            <div class="card-body">
                <div class="form-body">
                    <div class="row">
                        <div class="column-responsive column-100">
                            <table class="table table-striped table-borderless">
                                <tr>
                                    <th><?= __('Nom') ?></th>
                                    <td><?= $persPrincipale->nom ?></td>
                                </tr>
                                <tr>
                                    <th><?= __('Adresse') ?></th>
                                    <td><?= h($famille->adresse) ?></td>
                                </tr>
                                <tr>
                                    <th><?= __('Complement Adresse') ?></th>
                                    <td><?= h($famille->complement_adresse) ?></td>
                                </tr>
                                <tr>
                                    <th><?= __('Quartier') ?></th>
                                    <td><?= h($famille->quartier) ?></td>
                                </tr>
                                <tr>
                                    <th><?= __('Code Postal') ?></th>
                                    <td><?= h($famille->code_postal) ?></td>
                                </tr>
                                <tr>
                                    <th><?= __('Ville') ?></th>
                                    <td><?= h($famille->ville) ?></td>
                                </tr>
                                <tr>
                                    <th><?= __('Politique Ville') ?></th>
                                    <td><?= $famille->politique_ville ? __('Oui') : __('Non'); ?></td>
                                </tr>
                                <tr>
                                    <th><?= __('Orienté Par') ?></th>
                                    <td><?= h($famille->oriente_par) ?></td>
                                </tr>
                                <tr>
                                    <th><?= __('Nationalité') ?></th>
                                    <td><?= h($famille->nationalite) ?></td>
                                </tr>

                                <tr>
                                    <th><?= __('Vu par la CISP') ?></th>
                                    <?php
                                        // Pas de date rdv => "Non"
                                        if ( !isset($famille->rdv_cispas1) && !isset($famille->rdv_cispas2) )
                                            $content="Non";
                                        
                                        // Au moins 1 date rdv prise
                                        else {
                                            // On prend la 1ère date comme ref, sauf si 2ème date définie
                                            $date_rdv = isset($famille->rdv_cispas2) ? $famille->rdv_cispas2 : $famille->rdv_cispas1;
                                            // DATE passée (< today) => "Oui, le ..." (ou "Non" si voir_cisp coché)
                                            if ($date_rdv < $TODAY)
                                                $content = $famille->voir_cispas ? "Non" : "Oui le ".$date_rdv->format('d/m/Y');
                                            // DATE future ( >= today ) => "RDV le..."
                                            else
                                                $content = "Rendez-vous le ".$date_rdv->format('d/m/Y');
                                        }
                                    ?>
                                    <td>
                                        <?=__($content)?>
                                    </td>
                                </tr>
                                
                                <tr>
                                    <th><?= __('Premier Contact') ?></th>
                                    <td><?= isset($famille->contact_date) ? $famille->contact_date->format('d-m-Y') : ''?></td>
                                </tr>

								<!--
								SOLs et Chèques CA
								 -->
                                
                                <?php
                                #$famille->is_allowed_sol = true;
                                //var_dump($famille->is_allowed_sol);
                                $fvalue = $famille->is_allowed_sol ? __('Oui') : __('Non');
                                if ($famille->is_allowed_sol) $fvalue .= " - <i> $nb_total_sol_used utilisé(s) </i>";
                                displayFieldInTableRow($famille, 'SOL autorisé', $fvalue); 

                                #$famille->is_allowed_chqca = 0;
                                $fvalue = $famille->is_allowed_chqca ? __('Oui') : __('Non');
                                if ($famille->is_allowed_chqca) $fvalue .= " - <i> $nb_total_chq_ca_used/$nb_total_chq_ca_allowed (utilisés/dûs sur 4 mois maxi)</i>";
                                displayFieldInTableRow($famille, 'CHÈQUE CA autorisé', $fvalue); 
                                #if ($nb_total_chq_ca_allowed > 0) displayFieldInTableRow($famille, 'Chèques CA (utilisés/dûs)', $nb_total_chq_ca_used .'/'. $nb_total_chq_ca_allowed . ' <i>(sur 4 mois maxi)</i>');
                                ?>

                                <tr>
                                    <th><?= __('Absences') ?></th>
                                    <td><?= $famille->nb_absences > 0 ? "<strong><span class='text-danger'>$famille->nb_absences absence(s)</span></strong>" : '0 absence' ?></td>
                                </tr>

                                <tr>
                                    <th><?= __('Contrat en cours suspendu ?') ?></th>
                                    <?php 
                                    #$famille->contrat_suspendu = true; 
                                    #$famille->contrat_suspendu = false; 
                                    #$is_contrat_suspendu = $famille->contrat_susp_date_deb || $famille->contrat_susp_date_fin;
                                    $is_contrat_suspendu = $famille->contrat_susp_date_deb;
                                    ?>
                                    <td>
                                        <?php
                                        #echo $is_contrat_suspendu ? "<strong><span class='text-danger'>OUI</span></strong>" : 'NON';
                                        $precision = '';
                                        if ($is_contrat_suspendu) {
                                            $date_deb = $famille->contrat_susp_date_deb;
                                            $date_fin = $famille->contrat_susp_date_fin;
                                            # Le contrat est suspendu, mais Si la date de suspension est passée ou future, on considère que le contrat n'est PAS suspendu
                                            if ( 
                                                # Date début FUTURE
                                                #($date_deb && $date_deb > $TODAY) 
                                                ($date_deb > $TODAY) 
                                                ||
                                                # ou Date fin PASSÉE
                                                ($date_fin && $date_fin < $TODAY) 
                                            ) $is_contrat_suspendu = false;
                                            # On précise la période de suspension
                                            #$date_deb = $famille->contrat_susp_date_deb?->format('d/m/Y');
                                            $date_deb = $famille->contrat_susp_date_deb->format('d/m/Y');
                                            $date_fin = $famille->contrat_susp_date_fin?->format('d/m/Y');
                                            #if ($date_deb && $date_fin) $precision = "(du $date_deb au $date_fin)";
                                            $precision = $date_fin ? "(du $date_deb au $date_fin)" : "(à partir du $date_deb)";
                                            #if (!$date_deb && $date_fin) $precision = "(jusqu'au $date_fin)";
                                        }
                                        echo $is_contrat_suspendu ? "<strong><span class='text-danger'>OUI</span></strong>" : 'NON';
                                        echo ' '.$precision;
                                        ?>
                                    </td>
                                </tr>

                                <tr>
                                    <th><?= __('Notes') ?></th>
                                    <td><?= nl2br(h($famille->observation)) ?></td>
                                </tr>
                                <tr>
                                    <th><?= __('Date de création') ?></th>
                                    <td><?= isset($famille->created) ? $famille->created->format('d-m-Y') : ''?></td>
                                </tr>
                                <tr>
                                    <th><?= __('Dernière Modification') ?></th>
                                    <td><?= isset($famille->modified) ?$famille->modified->format('d-m-Y H:i:s') :''  ?></td>
                                </tr>
                            </table>
                        </div>

                            <?php endif; ?>
                        <?php endif; ?><br>

                                <div class="float-right" style="margin-right : 10px">
                                    <?= $user->can('edit',$famille) ? $this->Html->link(__('Modifier'), ['action' => 'edit', $famille->id], ['class' => 'btn btn-primary  active']) : ''?>&nbsp;
                                    <?= $user->can('delete',$famille) ? $this->Form->postLink(__('Supprimer'), ['action' => 'delete', $famille->id], ['confirm' => __("Etes-vous sûr de vouloir supprimer la famille {1}, ainsi que tous ses contrats, et toutes ses visites à l'épicerie ?", $famille->nom), 'class' => (count($famille->personnes) <= 1) ? 'btn btn-outline-danger' : 'btn btn-secondary  disabled']) : ''?>
                                </div>
                                

                                <!-- 
                                 II - MEMBRES FAMILLE
                                 -->
                                <div class="related" style="margin-top : 50px;">
                                    <!--Trigger fenetre ajout-->
                                    <h4><?= __('Membres de ce foyer') ?></h4>
                                    <div class="table-responsive">
                                        <?php #$famille->personnes = []; ?>
                                        <?php if (empty($famille->personnes)) : ?>
                                            Aucun membre
                                        <?php else: ?>

                                        <table class='table table-light table-striped table-borderless'>
                                        
                                            <!-- Titres -->
                                            <tr>
                                                <th><?= __('Nom') ?></th>
                                                <th><?= __('Prénom') ?></th>
                                                <th><?= __('Genre') ?></th>
                                                <th><?= __('Date de naissance') ?></th>
                                                <th><?= __('Numéro de téléphone') ?></th>
                                                <th><?= __('Adresse email') ?></th>
                                                <th><?= __('Lien') ?></th>
                                                <th><?= __('Situation pro') ?></th>
                                            </tr>
                                            
                                            <!-- Valeurs -->
                                            <?php foreach ($famille->personnes as $personne) : ?>
                                            <tr>

                                                <td><?= $this->Html->link(h($personne->nom), '#editPersonne' . $personne->id, array('data-bs-toggle' => 'modal','data-bs-target' => '#editPersonne' . $personne->id,'escape' => false)) ?></td>
                                                <td><?= $this->Html->link(h($personne->prenom), '#editPersonne' . $personne->id, array('data-bs-toggle' => 'modal','data-bs-target' => '#editPersonne' . $personne->id,'escape' => false)) ?></td>
                                                <!--
                                                <td><= !empty(h($personne->sexe)) ? (h($personne->sexe) == 'F' ? 'Femme' : 'Homme') : '' ?></td>
                                                -->
                                                <td><?= !empty(h($personne->sexe)) ? $personne->sexe : '' ?></td>

                                                <!-- AGE -->
                                                <?php 
                                                #$personne->date_naissance = 
                                                #null;
                                                #new FrozenDate('2022/01/16'); 
                                                $diff = null;
                                                if ($personne->date_naissance) {
                                                    $diff = FrozenDate::now()->diff($personne->date_naissance);
                                                    $diff_y = $diff->y . ' an' . ($diff->y > 1 ? 's':'');
                                                    $diff = ' ('.$diff_y.' '.$diff->m.' mois)';
                                                }
                                                #debug($diff);
                                                ?>
                                                <td><?= $personne->date_naissance ? h($personne->date_naissance->format('d/m/Y')).$diff : '' ?></td>
                                                
                                                <td><?= h($personne->num_portable) ?></td>
                                                <td><?= isset($personne->adresse_mail) ? $this->Html->link($personne->adresse_mail,"mailto:$personne->adresse_mail") : ''?></td>       

                                                <!-- Lien et Situation pro -->
                                                <td><?= $personne->lien->nom . ($personne->lien->nom=='principal' ? "<i data-feather='star'></i>" : '') ?></td>
                                                <td><?= $personne->situationpro->nom ?? '' ?></td>

                                                <!-- Editer un membre (fenetre modale) -->

                                                <!-- Modal edit-->
                                                <div id="editPersonne<?php echo $personne->id; ?>" class="modal fade" role="dialog" tabindex="-1" aria-labelledby="myModalLabel" aria-hidden="true">
                                                    <div class="modal-dialog" style="width: 80%">

                                                        <div class="modal-content">

                                                            <!-- title -->
                                                            <div class="modal-header">
                                                                <h4 class="modal-title" id="myModalLabel">Edition du membre <?php echo $personne->nom . ' ' . $personne->prenom ?></h4>
                                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                            </div>
                                                            
                                                            <!-- fields -->
                                                            <div class="modal-body">
                                                                <?php
                                                                
                                                                # START FORM
                                                                echo $this->Form->create($personne, array('url'=>array('controller'=>'Personnes', 'action'=>'editInPopup', $personne->id)));  ?>
                                                                    <?= $this->Form->control('nom', array('label' => 'Nom')); ?>
                                                                    <?= $this->Form->control('prenom', array('label' => 'Prénom')); ?>
                                                                    <?= $this->Form->control('sexe', array('label' => 'Sexe', 'options' => ['H' => 'Homme', 'F' => 'Femme'])); ?>
                                                                    <?= $this->Form->control('date_naissance', array('label' => 'Date de naissance')); ?>
                                                                    <?= $this->Form->control('num_portable', ['label' => 'Numéro de téléphone']); ?>
                                                                    <?= $this->Form->control('adresse_mail', ['label' => 'Adresse email']); ?>
                                                                    <?= $this->Form->control('lien_id', ['options' => $liens]); ?>
                                                                    <?= $this->Form->control('situationfam_id', ['label'=>'Situation famille', 'options'=>$situationfams, 'empty'=>true]); ?>
                                                                    <?= $this->Form->control('situationpro_id', ['label'=>'Situation pro', 'options'=>$situationpros, 'empty'=>true]); ?>
                                                            </div>
                                                            
                                                            <!-- buttons -->
                                                            <div class="modal-footer justify-content-center">
                                                                    
                                                                    <?php
                                                                    # Bouton Enregistrer
                                                                    #if ( $user->can('addInPopup', $addPersonne) )
                                                                    echo $this->Form->button(
                                                                        'Enregistrer les modifications', 
                                                                        [
                                                                            'type' => 'submit', 
                                                                            'class' => $user->can('editInPopup', $personne) ? 'btn btn-primary active' : 'btn btn-primary disabled'
                                                                        ]
                                                                    );
                                                                
                                                                # END FORM
                                                                echo $this->Form->end();
                                                                
                                                                # Bouton Supprimer
                                                                echo $this->Form->postLink(
                                                                    'Supprimer', 
                                                                    #array('controller' => 'Personnes', 'action' => 'deleteMember', $personne->id), 
                                                                    ['controller' => 'Personnes', 'action' => 'deleteMember', $personne->id], 
                                                                    array(
                                                                        'inline' => 'false',
                                                                        'confirm' => __('Etes-vous sûr de vouloir supprimer le membre {0} {1} ?', $personne->nom, $personne->prenom),
                                                                        'class' => ( $user->can('deleteMember', $addPersonne) && $personne->lien_id != 1 ) ? 'btn btn-danger  active' : 'btn btn-secondary  disabled'
                                                                        #'class' => ($personne->lien_id != 1) ? 'btn btn-danger  active' : 'btn btn-secondary  disabled'
                                                                    )
                                                                );  ?>

                                                            </div>

                                                        </div> <!-- modal-content -->
                                                        
                                                    </div>
                                                </div>

                                            </tr>
                                            <?php endforeach; ?>
                                        </table>
                                        <?php endif; ?>
                                    </div>

                                    <!-- Bouton Ajouter (ssi autorisé) -->
                                    <?php if ( $user->can('addInPopup', $addPersonne) ) { ?>
                                        <div class="float-right">
                                            <!-- chercher gestMember dans CE fichier -->
                                            <button type="button" class="btn btn-primary  active" data-bs-toggle="modal" data-bs-target="#gestMember">
                                                Ajouter un membre
                                            </button>
                                        </div>
                                    <?php } ?>
                                </div>

                                <!-- 
                                 III - CONTRATS
                                -->
                                <div class="related" style="margin-top : 50px;">

                                    <h4><?= __('Contrat(s) de ce foyer') ?></h4>
                                    
                                    <?php if (!empty($famille->contrats)) : ?>

                                        <div class='mt-4 mb-4'>

                                            <?php if (isset($nextVisite)) { ?>                                            
                                                <label><strong>Prochaine visite : </strong><?=$nextVisite->permanence->nom.' '.$nextVisite->permanence->couleur?>&nbsp;:&nbsp;<?= $nextVisite->date ?></label>
                                            <?php } ?>
                                        
                                            <div class="table-responsive mt-4">
                                               
                                                <table class="table table-responsive table-light table-striped table-borderless">

                                                    <tr>
                                                        <th><?= __('N°') ?></th>
                                                        <th><?= __('Type') ?></th>
                                                        <th><?= __('Date de début') ?></th>
                                                        <th><?= __('Date de fin') ?></th>
                                                        <th>Nombre de visites</th>
                                                        <th>Type d'achats</th>
                                                        <th>Permanence</th>
                                                        <th>Créneau</th>
                                                        <th>Statut dossier</th>
                                                    </tr>

                                                    <?php foreach ($famille->contrats as $contrat) : ?>
                                                        <tr>
                                                            <td><?= $this->Html->link(h($contrat->recurrence), '#addEditContrat' . $contrat->id, array('data-bs-toggle' => 'modal','data-bs-target' => '#addEditContrat' . $contrat->id)) ?></td>
                                                            <td><?= h($contrat->contrat_type->name) ?></td>
                                                            <td><?= h($contrat->date_debut->format('d/m/Y')) ?></td>
                                                            <td><?= h($contrat->date_fin ? $contrat->date_fin->format('d/m/Y'):'') ?></td>
                                                            <td><?= h($contrat->duree) ?></td>
                                                            <td><?= h($contrat->transaction->type) ?></td>
                                                            <td><?= h($contrat->permanence->nom).' '.$contrat->permanence->couleur ?></td>
                                                            <td><?= isset($contrat->horaire) ? h($contrat->horaire->heure_debut->format('G')).'H - '.h($contrat->horaire->heure_fin->format('G')).'H' : ''?></td>
                                                            <td>
                                                                <!--
                                                                <php if($contrat->temporaire): ?>
                                                                    Temporaire
                                                                -->
                                                                <?php 
                                                                if ($contrat->contrat_type->name=='normal') {
                                                                    echo !$contrat->frais_paid ? 
                                                                        "Attente de paiement (".h($contrat->frais.'€').')'
                                                                        :
                                                                        $this->Form->control('Payé', [
                                                                            'type' => 'checkbox',
                                                                            'checked' => true, 
                                                                            'disabled' => true
                                                                        ]);
                                                                }
                                                                ?>
                                                            </td>
                                                            
                                                            <?= $this->element('modal/modal_add_edit_Contrats',[
                                                                'contrat' => $contrat,
                                                                'newRecurrence' => $newRecurrence,
                                                                'modalId' => $contrat->id]) ?>
                                                                
                                                        </tr>
                                                    <?php endforeach; ?>
                                                </table>

                                            </div>

                                    <?php else: ?>
                                        Cette famille ne possède aucun contrat.
                                    <?php endif; ?>

                                    <?php if ( $user->can('addInPopup', $addContrat) ) { ?>
                                        <button type="button" class="btn btn-primary  active" data-bs-toggle="modal" data-bs-target="#addEditContrat0">
                                            Ajouter un contrat
                                        </button>
                                    <?php } ?>

                                </div> <!-- Contrats -->


	
                                <!-- 
                                 IV - VISITES (if at least 1 contrat)
                                 -->
                                <?php
                                if(!empty($famille->contrats)):
                                
                                    ?>
                                    <div name='Visites'>
                                        <br>
                                        <br>
                                        <h4><?= __("Visites à l'épicerie") ?></h4>
                                        <br>
                                        <div class="table-responsive">
                                            <table class="table table-responsive table-striped table-borderless">
                                                <thead>
                                                    <tr>
                                                        <th><?= __('Date') ?></th>
                                                        <th><?= __('Servi par') ?></th>
                                                        <th><?= __('Total achat') ?></th>
                                                        <th><?= __('Dette') ?></th>
                                                        <th>Cheque C.A.</th>
                                                        <th>Sols</th>
                                                        <th>Etat</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php 
                                                    // For each contrat c :
                                                    foreach($famille->contrats as $contrat): 
                                                    	
                                                        // For each visite v (in contrat c) :
                                                        foreach($contrat->epicerie_visites as $visite):
                                                            $perm_link = $visite->planning_permanence_date->format('dmy'); // 020722 for 02/07/2022
                                                            ?>
                                                            <tr>
                                                                <!-- 
                                                                <td><= $visite->planning_permanence_date->format('d/m/Y') ?></td>
                                                                 -->
                                                                <td><?= $this->Html->link($visite->planning_permanence_date->format('d/m/Y'), "Beneficiaires/Daily/$perm_link") ?></td>
                                                                <td><?= isset($visite->utilisateur) ? 
                                                                    $this->Html->link($visite->utilisateur->prenom.' '.$visite->utilisateur->nom ,['controller' => 'Utilisateurs','action' => 'view', $visite->utilisateur->id]) : ''?>
                                                                </td>
                                                                <td><?= $visite->total_achats.' €'?></td>
                                                                <td><?= $visite->dette > 0 ? "<strong><span class='text-danger'>$visite->dette</span></strong>" : $visite->dette ?></td>
                                                                <?php $nbChqCA = $visite->chq_ca/15 ?>
                                                                <td><?= $nbChqCA > 0 ? "<strong><span class='text-danger'>".$nbChqCA."</span></strong>" : $nbChqCA?></td>
                                                                <td><?= $visite->sole > 0 ? "<strong><span class='text-danger'>".$visite->sole."</span></strong>" : $visite->sole ?></td>
                                                                <td>
                                                                    <?php switch ($visite->etat) {
                                                                        case Etat::Absent:
                                                                            echo "<span class='text-danger'>Absent</span>";
                                                                            break;
                                                                        case Etat::EnAttente:
                                                                            echo 'En attente';
                                                                            break;
                                                                        case Etat::EnCours:
                                                                            echo 'Vente en cours';
                                                                            break;
                                                                        case Etat::Encaissement:
                                                                            echo 'Encaissement';
                                                                            break;
                                                                        case Etat::Excuse:
                                                                            echo "<span class='text-danger'>Excusé</span>";
                                                                            break;
                                                                        case Etat::Finished:
                                                                            echo "<span class='text-success'>Vente finie</span>";
                                                                            break;
                                                                    }
                                                                    ?>
                                                                </td>
                                                            </tr> 
                                                        	<?php 
                                                        endforeach; // contrat c :
                                                        
                                                    endforeach; // visite v (in contrat c) :
                                                    ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div> <!-- VISITES -->
                                <?php 
                                endif; // if contrats
                                ?>
                                
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        




        <!-- Ajouter un membre (fenetre modale) -->
        <div class="modal fade" id="gestMember" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
            <div class="modal-dialog" style="width: 80%">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title" id="myModalLabel">Ajout d'un membre</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <?php
                        echo $this->Form->create($addPersonne, array('url'=>array('controller' => 'Personnes', 'action'=>'addInPopup', $famille->id)));
                            echo $this->Form->control('personne.nom', array('label' => 'Nom'));
                            echo $this->Form->control('personne.prenom', array('label' => 'Prénom'));
                            echo $this->Form->control('personne.sexe', array('label' => 'Sexe', 'options' => ['F' => 'Femme', 'H' => 'Homme']));
                            echo $this->Form->control('personne.date_naissance', array('label' => 'Date de naissance'));
                            echo $this->Form->control('personne.num_portable', ['label' => 'Numéro de téléphone']);
                            echo $this->Form->control('personne.adresse_mail', ['label' => 'Adresse email']);
                            echo $this->Form->control('personne.lien_id', ['options' => $liens]);
                            echo $this->Form->control('personne.situationfam_id', ['label'=>'Situation famille', 'options' => $situationfams, 'empty' => true]);
                            echo $this->Form->control('personne.situationpro_id', ['label'=>'Situation pro', 'options' => $situationpros, 'empty' => true]);
                            echo $this->Form->button('Enregistrer', ['type' => 'submit','class' => 'btn btn-primary']);
                        echo $this->Form->end();  
                        ?>
                    </div>
                </div>
            </div>
        </div>

        <?php
        if(!empty($famille->contrats[0])){
            $addContrat->date_debut = $famille->contrats[0]->date_fin->format('Y-m-d');
            $addContrat->duree = $famille->contrats[0]->duree;
            $addContrat->transaction_id = $famille->contrats[0]->transaction_id;
            $addContrat->horaire_id = $famille->contrats[0]->horaire_id;
            $addContrat->frais = $famille->contrats[0]->frais;
            $addContrat->permanence_id = $famille->contrats[0]->permanence_id;
            $addContrat->transaction_id = $famille->contrats[0]->transaction_id;
        }
        echo $this->element('modal/modal_add_edit_Contrats',[
            'contrat' => $addContrat,
            'transactions' => $transactions, 
            'newRecurrence' => $newRecurrence,
            'modalId' => 0]);
        ?>




<!--
JAVASCRIPT
-->

        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
        
        <!-- important pour la date par défaut d'un nouveau contrat -->
        <script>
            let date = new Date(document.getElementById('EditDateDebut<?= $newRecurrence ?>').value);
            date.setDate(date.getDate()+ (document.getElementById('EditNbVisite<?= $newRecurrence ?>').value * 7 * 2));
            document.getElementById('EditDateFin<?= $newRecurrence ?>').valueAsDate = date;
        </script>