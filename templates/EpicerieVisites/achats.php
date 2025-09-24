<?php

#use Etat;
#use App\Model\Entity\Etat;
use Cake\I18n\FrozenDate;
use App\Model\Entity\Utilisateur;

/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Utilisateur[]|\Cake\Collection\CollectionInterface $utilisateurs
 * 
 */

 # 
 # From Controller EpicerieVisitesController/achats()
 #
 # $this->set(compact('famille','contrat','permanence','visite','dette','ligneAchats','groupsArticles'));
$famille = $famille;
#debug($famille); exit;
$contrat = $contrat;
#debug($contrat); exit;
$permanence = $permanence;
$visite = $visite;
# Ancienne dette
$dette = $dette;
$ligneAchats = $ligneAchats;
$groupsArticles = $groupsArticles;

$user = $this->request->getAttribute('identity') ?? null;
$utilisateur = new Utilisateur();

/* n'importe nawak
$user->can('editAchats',$visite) ? $disabled = false : $disabled = true;
$user->can('editPaiements',$visite) ? $disabledPaiement = false : $disabledPaiement = true;
*/
$disabled = ! $user->can('editAchats',$visite);
$disabledPaiement = ! $user->can('editPaiements',$visite);

$TOTAL = $dette + $visite->total_achats + $visite->total_colis;

$TODAY = FrozenDate::now();

?>



<div class="main-content container-fluid pt-0">

    <!-- Message d'erreur éventuel (set by controller) -->
    <?= $this->Flash->render() ?>

    <!-- 1 - SECTION GÉNÉRALE -->
    <div class="card">
        
        <!-- Achats de ... et boutons Modifier -->
        <div class="card-header d-flex justify-content-between align-items-center py-2" >
            <h4 class="card-title" id="headingOne" data-bs-toggle="collapse" data-bs-target="#collapseOne"
                aria-expanded="false" aria-controls="collapseOne" role="button">Achats de <?= $famille->lienPrincipal->nom.' '.$famille->lienPrincipal->prenom ?> (<?= $permanence->date->format('d/m/y') ?>)
            </h4>
            <div class="float-right">
                <?php
                if($user->can('annulerVente',$visite) && $visite->etat == Etat::EnCours){
                    echo $this->Html->link('Annuler la vente', '#', ['escape' => false,'data-bs-target' => '#cancelVisite','data-bs-toggle' => "modal",'class' => 'btn btn-outline-danger ms-2']);
                    echo $this->element('modal/modalCancelVisite');
                }elseif($user->can('annulerValidationAchats',$visite) && $visite->etat == Etat::Encaissement){
                    echo $this->Html->link('Modifier Achats', '#', ['escape' => false,'data-bs-target' => '#cancelVisite','data-bs-toggle' => "modal",'class' => 'btn btn-outline-danger ms-2']);
                    echo $this->element('modal/modalCancelAchats');
                }elseif($visite->etat == Etat::Finished){
                    if($user->can('AnnulerValidationPaiement',$visite)){
                        echo $this->Html->link('Modifier paiement', '#', ['escape' => false,'data-bs-target' => '#cancelPaiement','data-bs-toggle' => "modal",'class' => 'btn btn-outline-danger ms-2']);
                        echo $this->element('modal/modalCancelPaiement');
                    }
                    if($user->can('AnnulerPaiementAndAchats',$visite)){
                        echo $this->Html->link('Modifier achats et paiement', '#', ['escape' => false,'data-bs-target' => '#cancelPaiementAndAchats','data-bs-toggle' => "modal",'class' => 'btn btn-outline-danger ms-2']);
                        echo $this->element('modal/modalCancelPaiementAndAchats');
                    }
                }?>
                <?= $this->Html->link('Retour', ['controller' => 'Familles','action' => 'viewDailyList',$permanence->date->format('dmy')], ['class' => ' btn btn-outline-secondary ms-2']) ?>
            </div>
        </div>

        <!-- Nb adultes, Vendeur -->
        <div id="collapseOne" class="collapse pt-1" aria-labelledby="headingOne"
            data-parent="#cardAccordion">
            <div class="card-body">
                <div class='row'>
                    <div class='col-12'>
                        <?= count($famille->adultes) ?> Adulte(s) - <?= count($famille->enfants) ?> Enfant(s)
                    </div>
                </div>
                <div class='row'>
                    <div class='col-12'>
                        Vendeur : <?= $visite->utilisateur->prenom.' '.$visite->utilisateur->nom ?>
                    </div>
                </div>
            </div>
        </div>

    </div>


    <!-- 2 - TOTAL GÉNÉRAL -->    
    <div class="card">

        <div class="card-header d-flex justify-content-between align-items-center py-2" id="headingOne" data-bs-toggle="collapse" data-bs-target="#collapse2"
            aria-expanded="false" aria-controls="collapseOne" role="button">
            <div class="float-right">
                <h4 class="card-title">Total général (<?=$TOTAL?>€)</h4>
            </div>
        </div>
        
        <div id="collapse2" class="collapse pt-1" aria-labelledby="headingOne"
            data-parent="#cardAccordion">
            <div class="card-body">
            
                <div class='row ms-5'>
                    <div class='col-8'>
                        Report de dette : 
                    </div>
                    <div class='col-4'>
                        <?= $dette ?>€
                    </div>
                </div>

                <div class='row ms-5'>
                    <div class='col-8'>
                        Total achats : 
                    </div>
                    <div class='col-4'>
                        <?= $visite->total_achats?>€
                    </div>
                </div>

                <div class='row ms-5'>
                    <div class='col-8'>
                        Total colis : 
                    </div>
                    <div class='col-4'>
                        <?= $visite->total_colis ?>€
                    </div>
                </div>

                <div class='row mx-5'>
                    <hr>
                </div>

                <div class='row ms-5'>
                    <div class='col-8'>
                        <strong>Total : </strong>
                    </div>
                    <div class='col-4'>
                        <strong><?= $TOTAL ?>€</strong>
                    </div>
                </div>

            </div>
        </div>
    </div>


    <!-- 3 - COLIS -->
    <?php if($user->can('seeColis',$visite)): ?>
        <div class='card'>
            <div class="card-content">
                <div class='card-header pt-2 pb-1' data-bs-toggle="collapse" data-bs-target="#collapse4" role="button" aria-expanded="true" onClick='updateCookieColis()'>
                    <h4 class="card-title">Colis</h4>
                </div>
                <div id="collapse4" class="collapse pt-1 <?= isset($_COOKIE['PartieColis']) ? $_COOKIE['PartieColis'] : '' ?>" aria-labelledby="headingOne" 
                data-parent="#cardAccordion">
                    
                    <!-- FORM (COLIS) -->
                    <div class="card-body mx-0">
                        
                        <div class='d-flex justify-content-center'>
                        <?= $this->Form->create($visite, ['url' => ['controller'=>'EpicerieVisites', 'action'=>"editColis"],'id' => "FormColis",'type' => 'POST']) ?>
        
                            <?= $this->Form->hidden('contratId',['value' => $visite->contrat_id]) ?>
                            <?= $this->Form->hidden('date',['value' => $visite->planning_permanence_date->format('Y-m-d')]) ?>
                            
                            <div class='row'>
                                
                                <div class='col'>
                                    <?= $this->Form->control('poids_sec',[
                                            'onChange' => "submitForm2()",
                                            'disabled' => $disabled,
                                            'value' => $visite->poids_sec > 0 && $visite->etat == Etat::EnCours ? $visite->poids_sec : ($visite->etat != Etat::EnCours ? $visite->poids_sec : '')
                                        ]) ?>
                                </div>
                                
                                <div class='col'>
                                    <?= $this->Form->control('poids_frais',[
                                            'onChange' => "submitForm2()",
                                            'disabled' => $disabled,
                                            'value' => $visite->poids_frais > 0 && $visite->etat == Etat::EnCours ? $visite->poids_frais : ($visite->etat != Etat::EnCours ? $visite->poids_frais : '')
                                        ]) ?>
                                </div>

                                <div class='col'>
                                    <?= $this->Form->control('lait',[
                                            'onChange' => "submitForm2()",
                                            'disabled' => $disabled,
                                            'value' => $visite->lait > 0 && $visite->etat == Etat::EnCours ? $visite->lait : ($visite->etat != Etat::EnCours ? $visite->lait : '')
                                        ]) ?>
                                </div>

                                <!-- Total Colis -->
                                <div class='col-4'>
                                   
                                    <!-- row1 : prix AUTO -->
                                    <div class='row'>
                                        <div class='col'>
                                            Prix colis (auto) : 
                                        </div>
                                        <div class='col'>
                                            <?php
                                            # Dates des changements de tarif
                                            $COLIS_PRICES = [

                                                # Make a FUTURE date by adding 1 year
                                                $TODAY->addYear()->format('Y-m-d') => [],

                                                # NEXT changement tarif ?
                                                #"2023-09-01" => [4, 2.5]

                                                # prix par adulte, et par enfant
                                                #"2022-11-15" => [3.5, 1.75],
                                                "2022-11-15" => [3.5, 2.0],
                                                
                                                "2010-01-01" => [3, 1.5]
                                            ];
                                            /* TEST data
                                            $permanence->date = new FrozenDate('2022-11-16');
                                            $permanence->date = new FrozenDate('2022-11-15');
                                            $permanence->date = new FrozenDate('2022-11-13');
                                            $permanence->date = new FrozenDate('2010-01-02');
                                            $permanence->date = new FrozenDate('2010-01-01');
                                            */
                                            /*
                                            # Permanence future => dernier tarif
                                            if ($permanence->date->isFuture()) {
                                                $COLIS_PRICE_PER_PERSON = next($COLIS_PRICES);
                                            }
                                            # Sinon, dépend de la date perm
                                            */
                                            while (true) {
                                                $change_next = key($COLIS_PRICES);
                                                $price_start = next($COLIS_PRICES);
                                                $change_start = key($COLIS_PRICES);
                                                if ( $permanence->date >= new FrozenDate($change_start) && $permanence->date <= new FrozenDate($change_next) ) {
                                                    $COLIS_PRICE_PER_PERSON = $price_start;
                                                    break;
                                                }
                                            }
                                            echo $this->Form->number('prix_auto',[
                                                'value' => strval(
                                                    count($famille->adultes) * $COLIS_PRICE_PER_PERSON[0] 
                                                    + 
                                                    count($famille->enfants) * $COLIS_PRICE_PER_PERSON[1]
                                                ),
                                                'disabled' => true
                                            ]); 
                                            ?>
                                        </div>
                                    </div>
                                    
                                    <!-- row2 : prix réel (facturé) -->
                                    <div class='row'>
                                        <div class='col'>
                                            Prix vente : 
                                        </div>
                                        <div class='col'>
                                            <?= $this->Form->control('total_colis',[
                                                'label' => false,
                                                'disabled' => $disabled,
                                                'onChange' => "submitForm2()",
                                                ]) ?>
                                        </div>
                                    </div>
                                </div> <!-- col-4 -->

                            </div> <!-- row -->

                        <?= $this->Form->end() ?>
                        </div>

                    </div>
                </div>
                <!-- END form (COLIS) -->

            </div>
        </div>
    <?php endif; ?>


    <!-- 4 - ACHATS -->
    <div class='card'>
        <div class="card-content">
            <div class='card-header pt-2 pb-1' data-bs-toggle="collapse" data-bs-target="#collapse3" role="button" aria-expanded="true">
                <h4 class="card-title">Achats</h4>
            </div>
            <div id="collapse3" class="collapse <?= !$disabled ? 'show' : '' ?> pt-1" aria-labelledby="headingOne" data-parent="#cardAccordion">
                
                <!-- FORM (ACHATS) -->            
                <div class="card-body mx-0">
                    <div class='justify-content-center'>
                        <?= $this->Form->create(null, ['url' => ['controller'=>'EpicerieVisites', 'action'=>"editArticles"],'id' => "FormAchats"]) ?>
                            <?= $this->Form->hidden('contratId',['value' => $visite->contrat_id]) ?>
                            <?= $this->Form->hidden('date',['value' => $visite->planning_permanence_date->format('Y-m-d')]) ?>
                            <div class='table-responsive'>
                                <table class='table my-0 table-bordered'>
                                    <thead>
                                        <tr>
                                            <th class='px-2'>Catégorie</th>
                                            <th class='px-2'>0,50 €</th>
                                            <th class='px-2'>1 €</th>
                                            <th class='px-2'>1,50 €</th>
                                            <th class='px-2'>2 €</th>
                                            <th class='px-2'>xx €</th>
                                            <th class='px-2'>Total</th>
                                        </tr>
                                    </thead>
                                    <?php foreach ($groupsArticles as $groupeArticle){ ?>
                                        <tbody data-bs-toggle="collapse" data-bs-target="#collapseArticles<?=$groupeArticle->id?>" role="button" aria-expanded="true" onclick="updateEtatCategorieAchats(<?=$groupeArticle->id?>)">
                                            <tr class='bg-grey' >
                                                <td colspan="7" class='py-1'>
                                                    <strong><div class='d-flex justify-content-center'><?= $groupeArticle->nom ?></div></strong>
                                                </td>
                                            </tr>
                                        </tbody>
                                        <tbody id="collapseArticles<?= $groupeArticle->id ?>" class="collapse pt-1 <?= isset($_COOKIE['GroupArticle'.$groupeArticle->id]) ? $_COOKIE['GroupArticle'.$groupeArticle->id] : '' ?>" aria-labelledby="headingOne" data-parent="#cardAccordion">
                                            <?php foreach ($groupeArticle->articles as $article){ ?> 
                                                <?php $total = 0; ?>
                                                <tr>
                                                    <td class='py-0'>
                                                        <?= $article->nom ?>
                                                    </td>
                                                    <?php for ($i=50; $i <= 200; $i = $i + 50){ ?>
                                                        <?php if(isset($ligneAchats[$article->id])){ $total = $total + ($i/100) * $ligneAchats[$article->id]->get('q'.strval($i)); } ?>
                                                        <td class='py-0 px-0'>
                                                            <?= $this->Form->number(strval($article->id.'-'.$i),[
                                                                'label' => false,
                                                                'onChange' => "submitForm()",
                                                                'value' => ( isset($ligneAchats[$article->id]) ? $ligneAchats[$article->id]->get('q'.strval($i)) : ''),
                                                                'disabled' => $disabled,
                                                                'min' => 0,
                                                                ]) ?>                                               
                                                        </td>
                                                    <?php } ?>
                                                    <td class='py-0 px-0'>
                                                        <?php if(isset($ligneAchats[$article->id])){ $total = $total + $ligneAchats[$article->id]->autre_montant; } ?>
                                                        <?= $this->Form->number($article->id.'-autreMontant',[
                                                            'label' => false,
                                                            'onChange' => "submitForm()",
                                                            'value' => ( isset($ligneAchats[$article->id]) ? $ligneAchats[$article->id]->autre_montant : ''),
                                                            'disabled' => $disabled,
                                                            'min' => 0,
                                                            ]) ?>
                                                    </td>
                                                    <td class='py-0 px-2'>
                                                        <?= $total > 0 ? $total.' €' : ''?>
                                                    </td>
                                                </tr>
                                            <?php } ?>
                                        </tbody>
                                    <?php } ?>                                
                                </table>
                            </div>
                        <?= $this->Form->end() ?>

                        <!-- FORM Observation -->
                        <div class='mt-3'>
                            <?= $this->Form->create(null, ['url' => ['controller'=>'EpicerieVisites', 'action'=>"editObservation"]]) ?>
                            <?= $this->Form->hidden('contratId',['value' => $visite->contrat_id]) ?>
                            <?= $this->Form->hidden('date',['value' => $visite->planning_permanence_date->format('Y-m-d')]) ?>
                            <?= $this->Form->control('observation', ['label' => 'Commentaires','type' => 'text','value' => $visite->observation]) ?>
                            <?= $this->Form->submit('Enregistrer commentaires'); ?>
                            <?= $this->Form->end() ?>
                        </div>
                            
                    </div>
                </div>
                <!-- END form (ACHATS) -->            

            </div>
        </div>
    </div>


    <!-- 5 - PAIEMENT -->
    <?php if ( $user->can('editPaiements',$visite) ): 
        #&& ($visite->etat == Etat::Encaissement || $visite->etat == Etat::Finished)
        ?>

        <!-- CARTE Paiements réalisés -->
        <div class="card">
            <div class="card-content">
                
                <!-- Titre "Paiements réalisés" -->
                <div class='card-header'>
                    <div class='d-flex justify-content-center'>
                        <?php 
                        if ($visite->etat != Etat::Encaissement)
                            $title = 'Paiement réalisé';
                        else {
                            $total_to_pay = $TOTAL - $visite->paiement;
                            $title = $total_to_pay < 0 ? 'Trop payé' : 'Montant restant à payer';
                            $montantAPayer = strval($total_to_pay).' €';
                            # Paiement insuffisant ou trop important => on affiche le montant à payer (positif ou négatif)
                            if ($total_to_pay != 0)
                                $montantAPayer = "<span class='text-danger'>".$montantAPayer."</span>";                            
                            # Le paiement est équilibré (=0) MAIS s'il y avait une dette existante, 
                            # on vérifie que la dette n'a pas été reportée, ou (pire) augmentée => interdit
                            else if ($dette>0) {
                                # reportée
                                if ($visite->dette == $dette)
                                    $montantAPayer = "<span class='text-danger'>".$montantAPayer." (mais la dette doit être payée ou au moins diminuée)</span>";
                                # augmentée
                                if ($visite->dette > $dette)
                                    $montantAPayer = "<span class='text-danger'>".$montantAPayer." (mais la dette ne peut pas être augmentée)</span>";
                            }
                            $title .= " : <strong>".$montantAPayer."</strong>";
                        }
                        echo "<h4>$title</h4>";
                        ?>
                    </div>
                </div>
                
                <!-- Champs paiement : CB | Espèces | Chq CA | Sol | Dette -->
                <div class="card-body">
                    <div class='row'>
                    <?= $this->Form->create($visite, ['url' => ['controller'=>'EpicerieVisites', 'action'=>"editPaiements"],'id' => "FormPaiement",'type' => 'POST']) ?>
                        <?= $this->Form->hidden('contratId',['value' => $visite->contrat_id]) ?>
                        <?= $this->Form->hidden('date',['value' => $visite->planning_permanence_date->format('Y-m-d')]) ?>
                        <div class='row'>
                            
                            <!-- CB -->
                            <div class='col'>
                                <?= $this->Form->control('cb',[
                                        'onChange' => "submitForm3()",
                                        'disabled' => $disabledPaiement,
                                        'label' => 'Carte bancaire',
                                        'min' => 0,
                                        'value' => $visite->cb > 0 && $visite->etat == Etat::Encaissement ? $visite->cb : ($visite->etat != Etat::Encaissement ? $visite->cb : ''),
                                    ]) ?>
                            </div>

                            <!-- Espèces -->
                            <div class='col'>
                                <?= $this->Form->control('especes',[
                                        'label' => 'espèces',
                                        'onChange' => "submitForm3()",
                                        'disabled' => $disabledPaiement,
                                        'min' => 0,
                                        'value' => $visite->especes > 0 && $visite->etat == Etat::Encaissement ? $visite->especes : ($visite->etat != Etat::Encaissement ? $visite->especes : ''),
                                    ]) ?>
                            </div>

                            <!-- Chq CA -->
                            <div class='col'>
                                <?= $this->Form->control('chq_ca',[
                                        'onChange' => "submitForm3()",
                                        'disabled' => $disabledPaiement,
                                        'label' => 'Chèques C.A. (Montant 15€)',
                                        'min' => 0,
                                        'value' => $visite->chq_ca > 0 && $visite->etat == Etat::Encaissement ? $visite->chq_ca : ($visite->etat != Etat::Encaissement ? $visite->chq_ca : ''),
                                    ]) ?>
                            </div>

                            <!-- Sol-Violette -->
                            <div class='col'>
                                <?= $this->Form->control('sole',[
                                            'onChange' => "submitForm3()",
                                            'disabled' => $disabledPaiement,
                                            'label' => 'Sol-violette (qté)',
                                            'min' => 0,
                                            'value' => $visite->sole > 0 && $visite->etat == Etat::Encaissement ? $visite->sole : ($visite->etat != Etat::Encaissement ? $visite->sole : ''),
                                        ]) ?>
                            </div>

                            <!-- DETTE -->
                            <div class='col'>
                                <?= $this->Form->control('dette',[
                                        'onChange' => "submitForm3()",
                                        'disabled' => $disabledPaiement,
                                        'label' => 'Dette (Nouvelle)',
                                        'min' => 0,
                                        'value' => $visite->dette > 0 && $visite->etat == Etat::Encaissement ? 
                                            $visite->dette 
                                            : 
                                            ($visite->etat != Etat::Encaissement ? $visite->dette : ''),
                                    ]) ?>
                            </div>                   

                        </div>
                    <?= $this->Form->end() ?>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <!-- 
        BOUTON "Valider achats" ou "Valider paiement" 
        => affichage conditionné
    -->
    <?php if (
                ( 
                    $user->can('validerAchats',$visite) && $visite->etat == Etat::EnCours 
                )
                || 
                ( 
                    $user->can('validerPaiement',$visite) && $visite->etat == Etat::Encaissement 
                    && ( $TOTAL - $visite->paiement ) == 0
                )
            ): ?>
                <div class="card">
                    <div class="card-content">
                        <div class="card-body">
                            <div class='d-flex justify-content-center'>
                                <?php
                                $colisGratuit = $user->can('seeColis',$visite) && ($visite->total_colis == 0 && ($visite->lait > 0 || $visite->poids_sec > 0 || $visite->poids_frais > 0));
                                # BOUTON "Valider les achats"
                                if ( $user->can('validerAchats',$visite) && $visite->etat == Etat::EnCours )
                                    echo $this->Html->link('Valider les achats', '#', ['escape' => false,'data-bs-target' => '#validerAchats','data-bs-toggle' => "modal",'class' => 'btn btn-success']) . $this->element('modal/modalValiderAchats' , ['colisGratuit' => $colisGratuit]);
                                # BOUTON "Valider le paiement des achats"
                                if (
                                    $user->can('validerPaiement',$visite) && $visite->etat == Etat::Encaissement 
                                    #&& (($dette + $visite->total_achats + $visite->total_colis) - $visite->paiement) == 0 
                                    && $total_to_pay == 0 
                                    /*
                                    \MR - MANAGEMENT RULE (\RG - RÈGLE de GESTION)
                                    Si le Bénéficiaire a une dette antérieure (visite précédente),
                                    il DOIT la rembourser entièrement ou au moins PARTIELLEMENT.
                                    Il ne DOIT PAS reporter sa dette (nouvelle dette = ancienne dette) et SURTOUT PAS l'augmenter (nouvelle dette > ancienne dette)
                                    EXCEPTION : le RB peut outrepasser cette règle                                   
                                    */
                                    #&& ! ( $dette>0 && $visite->dette >= $dette && !$user->can('acceptReportOrBiggerDette',$visite) )
                                    && ( 
                                        $dette==0 
                                        || $visite->dette < $dette 
                                        || $user->can('acceptReportOrBiggerDette',$visite) 
                                    )
                                )
                                    echo $this->Html->link('Valider le paiement des achats', '#', ['escape' => false,'data-bs-target' => '#validerEncaissement','data-bs-toggle' => "modal",'class' => 'btn btn-success']) . $this->element('modal/modalValiderEncaissement');
                                ?>
                            </div>
                        </div>
                    </div>
                </div>
    <?php endif; ?>

</div>



<!-- 
    JAVASCRIPT 
-->

<script>

    function submitForm(){
        document.getElementById("FormAchats").submit();
    }
    function submitForm2(){
        document.getElementById("FormColis").submit();
    }
    function submitForm3(){
        document.getElementById("FormPaiement").submit();
    }

    function updateCookieColis() {
        setTimeout(function(){
            let isActive = document.getElementById("collapse4").classList.contains('show');
            
            if(!isActive){
                setCookie('PartieColis','0');
                console.log('PartieColis : 0');                
            }else{
                setCookie('PartieColis','show');
                console.log('PartieColis : show');   
            }
        }, 500);
    }

    function updateEtatCategorieAchats(idCat) {
        setTimeout(function(){
            let isActive = document.getElementById("collapseArticles"+idCat).classList.contains('show');
            
            if(!isActive){
                setCookie('GroupArticle' + idCat,'0');
                console.log('GroupArticle' + idCat + ' : 0');
                document.getElementById("collapseArticles"+idCat)
            }else{
                setCookie('GroupArticle' + idCat,'show');
                console.log('GroupArticle'+idCat + ' : show');
            }
        }, 500);
    }

</script>