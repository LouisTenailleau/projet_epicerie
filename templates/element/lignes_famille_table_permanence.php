<?php
/**
 * @var \App\View\AppView $this
 * @var App\Model\Entity\Permanence $permanencePlanif
 * @var App\Model\Entity\Famille $famille
 */

#use App\Model\Entity\Etat;

#use Etat;
use App\Controller\EpicerieVisitesController;
use App\Controller\FamillesController;
use App\Model\Entity\EpicerieVisite;
use Cake\I18n\FrozenDate;

?>
<!--
<style>
    table td.textblack {
        color: black;
    }
</style>
-->


<?php

# From the caller view of this element (view_daily_list) :

# - Parameters passed when this element is called
$familles = $familles;
# de temps en temps il y a aussi 
$vendeurs = $vendeurs;

# - Variables set for the caller view by the controller Familles.viewDailyList()
$STILL_TIME_TO_EXCUSE = $STILL_TIME_TO_EXCUSE;
$pfDate = $pfDate;
$permanences = $permanences;
$permanencePlanif = $permanencePlanif;

$famillesColis = $famillesColis;
$famillesAchats = $famillesAchats;
//debug($famillesAchats); exit;
$famillesContratsTemporaires = $famillesContratsTemporaires;
$famillesContratsExceptionnels = $famillesContratsExceptionnels;

$permanence = $permanence;
$permanenceSuivante = $permanenceSuivante;
$permanencePrecedente = $permanencePrecedente;
$totaux = $totaux;
$permanencesReport = $permanencesReport;
$isNextPermanence = $isNextPermanence;


$TODAY = FrozenDate::now();
$PERM_DATE = $permanencePlanif->date;

$user = $this->request->getAttribute('identity') ?? null;
$creneau = null;

foreach ($familles as $famille):
    
    # Calls /Model/Entity/Famille.php/_getLienPrincipal()
    $personne = $famille->lienPrincipal;
    
    if ($creneau != $famille->horaireDebut): ?>
        <?php $creneau = $famille->horaireDebut; ?>
        <tr class='p-0 m-0'>
            <td colspan="13" class='bg-dark' style='padding:0.8px;'></td>
        </tr>
    <?php endif; ?>
    
    <tr>
        
        <!-- C1 - Nom Prénom -->
        <td class='py-1 px-2 text-nowrap text-start textblack'>
            <?= isset($personne->nom) && isset($personne->prenom) ? 
                    ($user->can('view',$famille) ? 
                        $this->Html->link($personne->nom.' '.$personne->prenom, ['controller' => 'Familles', 'action' => 'view', $famille->id],['escape' => false]) 
                        : 
                        #'<b>'.
                        $personne->nom.' '.$personne->prenom
                        #.'</b>'
                    ) 
                    : 
                    ''
            ?>
        </td>
        

        <!-- C2 - Composition (A/E) -->
        <td class='py-1 px-1 pe-1 text-nowrap'>
            <!-- PAS BON, on calcule par rapport au présent, alors qu'il faut faire par rapport à PERM_DATE 
            <= h(count($famille->adultes))?> / <= h(count($famille->enfants))?>
            -->
            <?php
            $composition = $famille->getNbAdultesEnfants($PERM_DATE);
            echo h($composition['adultes']) .' / '. h($composition['enfants']);
            #echo h(count($composition['adultes'])) .' / '. h(count($composition['enfants']));
            ?>

        </td>


        <!-- C3 - Sol/Chq - SOLs & Chq CA used (déjà utilisés AVANT CETTE visite) et à donner
            (ceux utilisés PENDANT CETTE visite seront comptabilisés pour la PROCHAINE permanence)
            On indique d'abord le nb de chq total à donner, puis ceux déjà donnés, 
        -->
        <?php
        #
        # (TODO:) Puis s'il en reste à donner, on indique le mois pendant lequel il faut le(s) donner
        # On donne les cheques sur 4 mois donc :
        # - si 12 à donner => 12/4 = 3 par mois
        # - si 8 à donner  => 8/4 = 2 par mois
        # - si 4 à donner => 1 par mois
        # - ...
        # ex1: fin décembre, on peut avoir "4/8 JANVIER" 
        # => sur 8 chq à donner, on doit en donner 8/4 = 2 par mois
        # => 4 ont déjà été donnés
        # => et il faut donner les 2 suivants en janvier (1 par 1 ou 2 à la fois, comme on veut)
        # ex2: courant janvier, on peut avoir "5/8 JANVIER" 
        # => sur 8 chq à donner, on doit en donner 8/4 = 2 par mois
        # => 5 ont déjà été donnés
        # => il reste donc 1 chq à donner en janvier
        /*
        # TEST only
        $famille->is_allowed_sol=true;
        $famille->is_allowed_sol=false;
        */
        #$nb_sol_and_chq_ca = $famille->nb_sol_and_chq_ca;
        $nb_sol_and_chq = $famille->getNbSolAndChqCAForPermDay($PERM_DATE);
        #$nb_sol_and_chq_ca = $famille->nbSolAndChqCA;
        $nb_sol_used = $nb_sol_and_chq["nb_sol_used"];
        $nb_chq_used = $nb_sol_and_chq["nb_chq_ca_used"];
        $nb_chq_a_donner = $nb_sol_and_chq["nb_chq_ca_allowed"];
        
        //if ($famille->is_allowed_sol)
        $nb_used = '';

        # SOL à donner
        if ($famille->is_allowed_sol) $nb_used = "$nb_sol_used sol(s)";
        # Chq CA à donner
        if ($famille->is_allowed_chqca && $nb_chq_a_donner>0) {
            $nb_used = "$nb_chq_used/$nb_chq_a_donner chq(s)";
            /* TODO:
            # Faut-il en donner encore ? si oui, pendant ce mois en cours ou bien le suivant ?
            if ($nb_chq_used < $nb_chq_a_donner) {
                $nb_chq_par_mois = $nb_chq_a_donner / 4;
                $CE_MOIS = 'JANVIER';
                $nb_chq_deja_donnes_dans_ce_mois = 0;
                $nb_chq_a_donner_dans_ce_mois = $nb_chq_par_mois - $nb_chq_deja_donnes_dans_ce_mois;
                $nb_used .= " (JANVIER) $nb_chq_a_donner_dans_ce_mois";
            }
            */
        }
        ?>
        <td class='py-1 px-1 pe-1 text-nowrap'><?= $nb_used ?></td>


        <!-- C4 - CISP/AS -->
        <td class='py-1 px-1 text-nowrap'>
            <?php //if(!isset($famille->vu_cisp)): 
            $span = '';
            $content = '';
            
            // Pas de date rdv
            if ( !isset($famille->rdv_cispas1) && !isset($famille->rdv_cispas2) ) {
                // Si rdv à prendre => afficher croix rouge (sinon rien)
                if ($famille->voir_cispas) {
                    $span = "class='text-danger'";
                    $content = "<i data-feather='x'></i>";
                }
            }

            // Au moins 1 date rdv prise
            else {
                
                // On prend la 1ère date comme ref, sauf si 2ème date définie
                $date_rdv = isset($famille->rdv_cispas2) ? $famille->rdv_cispas2 : $famille->rdv_cispas1;
                
                // DATE passée (< date perm) => OK (coche verte) sauf si rdv à prendre coché => croix rouge
                if ($date_rdv < $PERM_DATE) {
                    if ($famille->voir_cispas) {
                        $span = "class='text-danger'";
                        $content = "<i data-feather='x'></i>";
                    } 
                    else {
                        $span = "class='text-success'";
                        $content = "<i data-feather='check'></i>";
                    }
                }
                
                // DATE future ( >= today ) => clock orange ou rouge (présent)
                else {
                    $span = $date_rdv == $PERM_DATE ? "class='text-danger'" : "class='text-warning'";
                    $content = "<i data-feather='clock'></i>";
                }
            }
            echo "<strong><span $span>$content</span></strong>";
            ?>
        </td>


        <!-- C5 - Abs. -->
        <?php
        if (EP) {
            $style='py-1 px-1 text-nowrap';
            $nbabs = $famille->visite_for_this_perm->absences ?? $famille->nb_absences ?? 0;
            # Trop d'absences => rouge
            #debug($nbabs);
            if ($nbabs>=3) $style .= ' text-danger';
            ?>
            <td class='<?= $style ?>'>
                <?= $nbabs>0 ? $nbabs : '' ?>
            </td>
        <?php
        }
        ?>
        <?php
        /* OLD WAY
        <td class='py-1 px-1 text-nowrap'>
            if (EP) {
            if (!is_null($famille->visite_for_this_perm))
                echo $famille->visite_for_this_perm->absences > 0 ? $famille->visite_for_this_perm->absences : '';
            else
                echo $famille->nb_absences > 0 ? $famille->nb_absences : '';
            }
            else {
            if (isset($famille->lastContrat->epicerie_visites[0]))
                echo $famille->lastContrat->epicerie_visites[0]->absences > 0 ? $famille->lastContrat->epicerie_visites[0]->absences : '';
            else
                echo $famille->nb_absences > 0 ? $famille->nb_absences : '';
            }
            ?>
        </td>
        */
        ?>

        <!-- C6 - Date fin -->
        <td class='py-1 px-1 text-nowrap'><?php
            if(isset($famille->contrats[0]->date_fin)){
                $date_fin = new FrozenDate($famille->contrats[0]->date_fin);
                #$delay = $date_fin->diffInDays($PERM_DATE, false);
                $delay = $PERM_DATE->diffInDays($date_fin, false);
                /*
                debug($date_fin);
                debug($permanencePlanif->date);
                debug($delay);
                if ($famille->id==1655) {
                    debug($pfDate);
                    debug($famille->contrats[0]);
                }
                */
                /* En fonction de la date de permanence */
                $cell = "<span class='badge %s'>".$famille->contrats[0]->date_fin->format('d/m/y')."</span>";
                # contrat déjà fini => ERROR (ça ne devrait pas arriver car dans ce cas, la personne n'est pas invitée à la perm)
                #debug($delay);
                if ($delay<0) { 
                    # ERROR
                    echo "<span class='badge bg-danger'>".'!!'.$famille->contrats[0]->date_fin->format('d/m/y').'!!'."</span>";
                    #echo sprintf($cell, 'bg-danger');
                }
                # Fin de contrat dans moins de 15 jours, c'est donc la DERNIÈRE visite => RED
                elseif ($delay<14)
                    echo sprintf($cell, 'bg-danger');
                    #echo "<span class='badge bg-danger'>".$famille->contrats[0]->date_fin->format('d/m/y')."</span>";
                # Fin de contrat dans moins de 30 jours, c'est donc l'AVANT DERNIÈRE visite => ORANGE
                elseif ($delay<28)
                    echo sprintf($cell, 'bg-warning');
                    #echo "<span class='badge bg-warning'>".$famille->contrats[0]->date_fin->format('d/m/y')."</span>";
                # Fin de contrat lointaine, pas d'urgence donc
                else
                    echo sprintf($cell, 'bg-success');
                    #echo "<span class='badge bg-success'>".$famille->contrats[0]->date_fin->format('d/m/y')."</span>";
                /* En fonction de la date du jour (mais c'est nul)
                # ORANGE
                if ($date_fin->isWithinNext('4 weeks') && $date_fin->addDays(-1) > $TODAY)
                    echo "<span class='badge bg-warning'>".$famille->contrats[0]->date_fin->format('d/m/y')."</span>";
                # ROUGE
                elseif ($date_fin->addDays(-1) <= $TODAY)
                    echo "<span class='badge bg-danger'>".$famille->contrats[0]->date_fin->format('d/m/y')."</span>";
                # VERT
                else
                    echo "<span class='badge bg-success'>".$famille->contrats[0]->date_fin->format('d/m/y')."</span>";
                */
            }?>
        </td>


        <!-- C7 - Horaire -->
        <td class='py-1 px-1 text-nowrap'>
            <?= isset($famille->contrats[0]->horaire) ? $famille->contrats[0]->horaire->heure_debut->format('H') . 'H-' . $famille->contrats[0]->horaire->heure_fin->format('H') . 'H' : '' ?>
        </td>


        <!-- C8 - Type transaction (achat/colis) -->
        <td class='py-1 px-1 text-nowrap'><?= isset($famille->contrats[0]->transaction) ? $famille->contrats[0]->transaction->type : '' ?></td>

    
        <!-- C9 - Frais dossier -->
        <td class='py-1 px-1 text-nowrap'><?= isset($famille->contrats[0]) ? (($famille->contrats[0]->frais_paid ? "Payé" : 'Non payé')) : '' ?></td>
        

        <!-- 
            Colonnes C10-12 : Etat/Total, Vendeur, et Dette

            SEULEMENT SI permanence PASSÉE ou PRESENTE
            (pour FUTUR, on n'affiche pas ces 3 colonnes) 
        -->
        <?php if ($PERM_DATE <= $TODAY) {

            if (EP)
                $condition = !is_null($famille->visite_for_this_perm);
            else
                $condition = 
                isset($famille->lastContrat->epicerie_visites) 
                && !empty($famille->lastContrat->epicerie_visites);
                
            # Si cette famille a une visite pour cette perm
            if ($condition) {
                if (EP)
                $visite = $famille->visite_for_this_perm;
                else
                $visite = $famille->lastContrat->epicerie_visites[0]; 

                // a) Colonnes C10 et C11 - Etat/Total (absent, en cours...) et Vendeur

                # C10 Etat/Total
                echo "<td class='py-1 px-1 text-nowrap'>";

                switch ($visite->etat) {
                    
                    // 4
                    case Etat::Absent:
                        
                        #debug($famille->visite_for_this_perm);
                        # Etat
                        //echo "<td class='py-1 px-1 text-nowrap'>";
                        echo "<span class='text-danger'><i data-feather='user-x'></i></span>&nbsp;Absent";
                        echo "</td>";

                        # Vendeur - bouton "Annuler Absence"
                        if ($user->can('annulerAbsence',$visite)){
                            echo "<td class='py-1 px-1 text-nowrap'>";
                            echo $this->Form->postLink(
                                "<span class='badge bg-light'>Annuler Absence</span>",
                                ['controller' => 'EpicerieVisites', 'action' => 'annulerAbsence', $famille->lastContrat->id],
                                ['escape' => false,
                                'data' => [
                                    'date' => $PERM_DATE->format('Y-m-d'),
                                    'contratId' => $visite->contrat_id,
                                ]]);
                            echo "</td>";
                        }else{
                            echo "<td class='py-1 px-1 text-nowrap'></td>";
                        }
                        break;
                    
                    // 0
                    case Etat::EnAttente:
                        
                        # Etat
                        //echo "<td class='py-1 px-1 text-nowrap'>";
                        if ($user->can('modifierVendeur',$visite)) {
                            echo $this->Html->link("<span class='badge bg-info'><i data-feather='info'></i>&nbsp;En attente</span>",'#',['escape' => false,'data-bs-target' => '#startVisite'.$famille->lastContrat->id,'data-bs-toggle' => "modal"]);
                            echo $this->element('modal/modalStartVisite',[
                                'famille' => $famille,
                                'vendeurs' => $vendeurs,
                                # (EP) ajout pour afficher le vendeur déjà sélectionné le cas échéant
                                #'vendeur_nom' => $visite->utilisateur->get_pnom_nom(),
                                'vendeur' => $visite->utilisateur,
                                #'visite' => $visite,
                        ]);
                        } elseif ($user->can('accessEdit',$visite)){
                            echo $this->Form->postLink(
                                "<span class='badge bg-warning'><i data-feather='clock'></i>&nbsp;Lancer la vente</span>",
                                ['controller' => 'EpicerieVisites', 'action' => 'accessEdit'],
                                ['escape' => false,
                                'data' => [
                                    'date' => $PERM_DATE->format('Y-m-d'),
                                    'contratId' => $visite->contrat_id,
                                ]]);
                        }else{
                            echo "<span class='text-info'><i data-feather='clock'></i></span>&nbsp;En attente";
                        }
                        echo "</td>";

                        # Vendeur
                        echo "<td class='py-1 px-1 text-nowrap'>";
                        echo getLienVendeur($user,$visite,$this);
                        echo "</td>";
                        break;
                    
                    // 1
                    case Etat::EnCours:
                        
                        # Etat
                        //echo "<td class='py-1 px-1 text-nowrap'>";
                        if ($user->can('accessEdit',$visite)){
                            echo $this->Form->postLink(
                                "<span class='badge bg-warning'><i data-feather='clock'></i>&nbsp;En cours</span>",
                                ['controller' => 'EpicerieVisites', 'action' => 'accessEdit'],
                                ['escape' => false,
                                'data' => [
                                    'date' => $PERM_DATE->format('Y-m-d'),
                                    'contratId' => $visite->contrat_id,
                                ]]);
                        }else{
                            echo "<span class='text-warning'><i data-feather='clock'></i></span>&nbsp;En cours";
                        }
                        echo "</td>";

                        # Vendeur
                        echo "<td class='py-1 px-1 text-nowrap'>";
                        echo getLienVendeur($user,$visite,$this);
                        echo "</td>";
                        break;

                    // 2
                    case Etat::Encaissement:
                        
                        # Etat
                        //echo "<td class='py-1 px-1 text-nowrap'>";
                        if ($user->can('accessEncaissement',$visite)){
                            echo $this->Form->postLink(
                                "<span class='badge bg-warning'><i data-feather='clock'></i>&nbsp;Encaissement</span>",
                                ['controller' => 'EpicerieVisites', 'action' => 'accessEncaissement'],
                                ['escape' => false,
                                'data' => [
                                    'date' => $PERM_DATE->format('Y-m-d'),
                                    'contratId' => $visite->contrat_id,
                                ]]);
                        }else{
                            echo "<span class='text-warning'><i data-feather='clock'></i></span>&nbsp;Encaissement";
                        }
                        echo "</td>";

                        # Vendeur
                        echo "<td class='py-1 px-1 text-nowrap'>";
                        echo getLienVendeur($user,$visite,$this);
                        echo "</td>";
                        break;

                    // 3
                    case Etat::Finished:
                        
                        # Etat
                        #echo "<td class='py-1 px-1 text-nowrap'>";
                        $cell = "<span class='text-success'><i data-feather='check-circle'></i></span>&nbsp;(Total = $visite->prix_total &euro;)";
                        if ($user->can('achats',$visite)) {
                            # Calls /src/Controller/EpicerieVisitesController.php/achats()
                            echo $this->Html->link(
                                $cell,
                                //"<span class='text-success'><i data-feather='check-circle'></i></span>&nbsp;(Total = $visite->prix_total &euro;)",
                                //['controller' => 'EpicerieVisites', 'action' => 'achats', $famille, $PERM_DATE->format('dmy')],
                                [
                                    'controller' => 'EpicerieVisites', 
                                    'action' => 'achats', $famille->lastContrat->id, $PERM_DATE->format('dmy')
                                ],
                                [
                                    'escape' => false,
                                    'data' => [
                                        'date' => $PERM_DATE->format('Y-m-d'),
                                        'contratId' => $visite->contrat_id,
                                    ]
                                ]
                            );
                        } else
                            echo $cell;
                            #echo "<span class='text-success'><i data-feather='check-circle'></i></span>&nbsp;(Total = $visite->prix_total &euro;)";
                        echo "</td>";

                        # Vendeur
                        echo "<td class='py-1 px-1 text-nowrap'>";
                        echo getLienVendeur($user,$visite,$this);
                        echo "</td>";

                        break;

                    // 5
                    case Etat::Excuse:
                            
                            # Etat "Excusé"
                            //echo "<td class='py-1 px-1 text-nowrap'>";
                            echo "<span class='text-danger'><i data-feather='user-x'></i></span>&nbsp;Excusé";
                            echo "</td>";
    
                            # Vendeur - bouton "Annuler Absence Excusée"
                            if ($user->can('annulerAbsenceExcuse',$visite)){
                                echo "<td class='py-1 px-1 text-nowrap'>";
                                echo $this->Form->postLink(
                                    "<span class='badge bg-light'>Annuler Absence</span>",
                                    ['controller' => 'EpicerieVisites', 'action' => 'annulerAbsenceExcuse', $famille->lastContrat->id],
                                    ['escape' => false,
                                    'data' => [
                                        'date' => $PERM_DATE->format('Y-m-d'),
                                        'contratId' => $visite->contrat_id,
                                    ]]);
                                echo "</td>";
                            }
                            else
                                echo "<td class='py-1 px-1 text-nowrap'></td>";
                            break;

                            /*
                            if($user->can('annulerAbsenceExcuse',$visite)){
                                echo "<td class='py-1 px-1 text-nowrap'>";
                                echo $this->Form->postLink(
                                    "<span class='badge bg-light'>Annuler Absence</span>",
                                    ['controller' => 'EpicerieVisites', 'action' => 'annulerAbsence', $famille->lastContrat->id],
                                    ['escape' => false,
                                    'data' => [
                                        'date' => $PERM_DATE->format('Y-m-d'),
                                        'contratId' => $visite->contrat_id,
                                    ]]);
                                echo "</td>";
                            }else{
                                echo "<td class='py-1 px-1 text-nowrap'></td>";
                            }*/
                            #break;
                    
                } // end switch

                // b) Colonne C12 - NOUVELLE Dette éventuelle (pas l'ancienne mais la NOUVELLE)
                $dette = ($visite->dette > 0 && $visite->etat == Etat::Finished) ? "$visite->dette €" : "";
                echo "<td class='py-1 px-1 text-nowrap text-red'>$dette</td>";
                /*
                if ($visite->dette > 0 && Etat::Finished == $visite->etat)
                    echo "<td class='py-1 px-1 text-nowrap text-red'>$visite->dette €</td>";
                else
                    echo "<td class='py-1 px-1 text-nowrap'></td>";
                */
            } # Si cette famille a une visite pour cette perm


            # Permanence PRÉSENTE (et PAS de visite encore) et can startVisite => bouton Démarrer...
            #elseif ( $PERM_DATE==$TODAY && $user->can('startVisite',$famille) ) {
            elseif ( $PERM_DATE==$TODAY && $user->can('startVisite',new EpicerieVisite()) ) {
                
                // C10 - Etat => Démarrer
                echo "<td class='py-1 px-1 text-nowrap'>";
                    echo $this->Html->link("<span class='badge bg-primary'>Démarrer</span>",'#',['escape' => false,'data-bs-target' => '#startVisite'.$famille->lastContrat->id,'data-bs-toggle' => "modal"]);
                    # Clic sur bouton Démarer affiche ce modal :
                    echo $this->element('modal/modalStartVisite',[
                        'famille' => $famille,
                        'vendeurs' => $vendeurs,
                    ]);
                echo "</td>";

                // C11 - Vendeur => vide
                echo "<td class='py-1 px-1 text-nowrap'></td>";

                // C12 - Dette => la dette PRÉCÉDENTE
                $dettePrec = $famille->dette_prec;
                // Calls src/Model/Entity/Famille.php/_getDettePrecedente() 
                #$dettePrec = $famille->dettePrecedente;
                if (isset($dettePrec) && $dettePrec > 0) {
                    echo "<td class='py-1 px-1 text-danger text-nowrap'>$dettePrec €</td>";
                }else{
                    echo "<td class='py-1 px-1 text-nowrap'></td>";
                }
            }


            # VISITE PASSÉE qu'on a oublié de noter Absent => C10='x' et C11='Aucune donnée' 
            # (en fait, tous les AUTRES cas : Pas de visite existante et pas présent ou pas can startVisites...)
            else {

                # C10 - Etat => x
                echo "<td class='py-1 px-1 text-nowrap'><span class='text-danger'><i data-feather='x'></i></span>&nbsp;</td>";

                # C11 - Vendeur => "Aucune donnée"
                # Si aucune donnée pour cette visite, ça veut dire que la personne aurait dû être notée absente et que l'Accueil ne l'a pas fait... (pas bien)
                # => On corrige donc directement en mettant cette personne absente
                echo "<td class='py-1 px-1 text-nowrap'>";
                    # Garde-fou car opération dangeureuse
                    # On s'assure que c'est bien une PERM passée et qu'il n'y a pas de donnée pour cette visite
                    if ( $PERM_DATE < $TODAY && is_null($famille->visite_for_this_perm) ) {
                        #echo "oui";
                        #debug($famille);
                        $data = [
                            'date' => $permanencePlanif->date->format('Y-m-d'),
                            'contratId' => $famille->lastContrat->id,
                            'user' => $user,
                        ];
                        #debug($data);
                        /*
                        $http = new Cake\Http\Client();
                        $response = $http->post('http://mt31epicerie/Familles/absent', [
                            #'title' => 'testing',
                            #'body' => 'content in the post',
                            'data' => $data
                        ]);
                        */
                        ##(new FamillesController())->_setAsAbsent($data);
                        (new EpicerieVisitesController())->_setAsAbsent($data);
                    }
                    # On garde le comportement d'avant, juste au cas où... mais on ne devrait JAMAIS être dans ce cas !!!
                    else
                        echo "Aucune donnée";
                echo "</td>";

                # C12 - Dette => Dette PRÉCÉDENTE
                if ($PERM_DATE >= FrozenDate::now()->addWeeks(-2)->addDay()){
                    #$dettePrec = $famille->dettePrecedente;
                    $dettePrec = $famille->dette_prec;
                    if (isset($dettePrec) && $dettePrec > 0)
                        echo "<td class='py-1 px-1 text-danger text-nowrap'>$dettePrec €</td>";
                    else
                        echo "<td class='py-1 px-1 text-nowrap'></td>";
                }
                else
                    echo "<td class='py-1 px-1 text-nowrap'></td>";
            }

        } # Permanence PASSÉE ou PRESENTE (Colonnes C10-C12)


        // C-13 Colonne Absence Excusée (Abs. E.)
        // cf FamillePolicy
        #if ($user->can('absenceExcuse',$famille)) {
        if ($user->can('absenceExcuse',new EpicerieVisite())) {

            echo "<td class='py-1 px-1 text-nowrap'>";

                if (EP)
                $condition = 
                    !is_null($famille->visite_for_this_perm)
                    && $famille->visite_for_this_perm->etat == Etat::Excuse;
                else
                $condition = 
                    isset($famille->lastContrat->epicerie_visites) 
                    && !empty($famille->lastContrat->epicerie_visites)
                    && $famille->lastContrat->epicerie_visites[0]->etat == Etat::Excuse;
                
                # Affichage d'une absence excusée déjà présente (Etat "Excuse") (+ bouton "Annuler Absence")
                if ($condition) {
                    
                    if (EP)
                    $visite = $famille->visite_for_this_perm;
                    else
                    $visite = $famille->lastContrat->epicerie_visites[0];
                    //isset($visite->date_report) ? $report = ' ('.$visite->date_report->format('d/m/Y').')' : $report = '';
                    $report = isset($visite->date_report) ? ' (report '.$visite->date_report->format('d/m/Y').')' : '';
                    # Si on il est trop tard pour modifier la date de report, le bouton n'est plus actif
                    $button_excused = "<span class='badge bg-yellow'><i data-feather='user-x'></i>&nbsp;Excusé".$report.'</span>';
                    if ($STILL_TIME_TO_EXCUSE)
                        echo $this->Html->link(
                            $button_excused,
                            '#',
                            [
                                'escape' => false,
                                'data-bs-target' => '#modalAbsenceExcuse'.$famille->id,
                                'data-bs-toggle' => "modal"
                            ]
                        );
                    else
                        echo $button_excused;
                    
                    # Bouton "Annuler Absence"
                    if($user->can('annulerAbsenceExcuse',$visite) && $TODAY < $PERM_DATE){
                        echo "<BR>";
                        echo $this->Form->postLink(
                            "<span class='badge bg-light mt-1'>Annuler Absence</span>",
                            ['controller' => 'EpicerieVisites', 'action' => 'annulerAbsenceExcuse', $famille->lastContrat->id],
                            ['escape' => false,
                            'data' => [
                                'date' => $PERM_DATE->format('Y-m-d'),
                                'contratId' => $visite->contrat_id,
                            ]]);
                    }
                } 
                
                # sinon, Affichage du bouton "Excuser" (seulement si on peut encore faire cette action, c'est à dire si on est pas trop loin dans le passé ou dans le futur)
                else {
                    # (EP) 05/2023
                    # On doit quand meme afficher le bouton même si (!STILL_TIME_TO_EXCUSE)
                    # car on doit pouvoir Excuser une personne même si on ne peut plus lui donner une date de report
                    # => On pourra l'excuser mais il n'y aura aucune date disponible pour le report
                    #if ($STILL_TIME_TO_EXCUSE)
                    echo $this->Html->link("<span class='badge bg-yellow'>Excuser</span>",'#',['escape' => false,'data-bs-target' => '#modalAbsenceExcuse'.$famille->id,'data-bs-toggle' => "modal"]);
                }
                echo $this->element('modal/modalAbsenceExcuse',[
                    'famille' => $famille,
                    'permanences' => $permanencesReport,
                ]);

            echo "</td>";
        }
        
        # (EP) On devrait jamais passer ici, si ???
        #elseif ($user->can('seeAbsenceExcuse',$famille)) echo "<td class='py-1 px-1'></td>";
        #elseif ($user->can('seeAbsenceExcuse',$visite)) echo "<td class='py-1 px-1'></td>";
        elseif ($user->can('seeAbsenceExcuse',new EpicerieVisite())) echo "<td class='py-1 px-1'></td>";
        ?>
    
    </tr>

<?php endforeach; ?>
