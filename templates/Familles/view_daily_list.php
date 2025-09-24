<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Personne[]|\Cake\Collection\CollectionInterface $personnes
 */
use App\Model\Entity\Famille;
use Cake\I18n\FrozenDate;
use \App\View\AppView;
use App\Model\Entity\EpicerieVisite;
use App\Model\Entity\PlanningPermanence;
use App\Model\Entity\Utilisateur;


// Nouvelle solution EP (au lieu de ancienne LT)
const EP=true;
//const EP=false;


#
# From controller Familles.viewDailyList()
#

$vendeurs = $vendeurs;

# ex: 060123
$pfDate = $pfDate;

# vendredi rose
$permanencePlanif = $permanencePlanif;
# 13 permanences disponibles (7 avant, 7 après)  pour naviguer d'une perm à l'autre (passée ou future)
$permanences = $permanences;
# Permanences futures pour report (trop long, jusqu'à fin next year...)
$permanencesReport = $permanencesReport;

/* Debug
echo "<pre>";
print_r($permanencesReport);
#var_dump($permanencePlanif);
echo "</pre>";
*/

# ATTENTION : les Personnes (de chaque famille) contiennent déjà la mention (REPORT) dans le prénom !!!
$famillesColis = $famillesColis;
$famillesAchats = $famillesAchats;
$famillesContratsTemporaires = $famillesContratsTemporaires;
$famillesContratsExceptionnels = $famillesContratsExceptionnels;

$permanence = $permanence;
$permanenceSuivante = $permanenceSuivante;
$permanencePrecedente = $permanencePrecedente;
$totaux = $totaux;
$permanencesReport = $permanencesReport;
$isNextPermanence = $isNextPermanence;


$TODAY = FrozenDate::now();
# Date de la permanence
# Très important : le contexte, c'est CETTE date, et NON PAS la date d'aujourd'hui (TODAY)
# Tous les détails de cette permanence doivent être calculés et affichés PAR RAPPORT A CETTE date
$PERM_DATE = $permanencePlanif->date;

$STILL_TIME_TO_EXCUSE=$STILL_TIME_TO_EXCUSE;

$famille = new Famille();
$user = $this->request->getAttribute('identity') ?? null;


function displayTotalGeneralRow(array $totaux) {?>
    <div class="row mb-2">
        <div class="col-12 col-xl-2 col-md-4">
            <div class="card card-statistic">
                <div class="card-body p-0">
                    <div class="d-flex flex-column">
                        <div class='px-3 py-3 d-flex justify-content-between'>
                            <h3 class='card-title fs-6'>TOTAL</h3>
                            <div class="card-right d-flex align-items-center">
                                <p class='fs-6'><?= preg_replace('#[\.]#','<strong>,</strong>',$totaux['all']) ?> €</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-xl-2 col-md-4">
            <div class="card card-statistic">
                <div class="card-body p-0">
                    <div class="d-flex flex-column">
                        <div class='px-3 py-3 d-flex justify-content-between'>
                            <h3 class='card-title fs-6'>C.B.</h3>
                            <div class="card-right d-flex align-items-center">
                                <p class='fs-6'><?= preg_replace('#[\.]#','<strong>,</strong>',$totaux['cb']) ?> €</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-xl-2 col-md-4">
            <div class="card card-statistic">
                <div class="card-body p-0">
                    <div class="d-flex flex-column">
                        <div class='px-3 py-3 d-flex justify-content-between'>
                            <h3 class='card-title fs-6'>Especes</h3>
                            <div class="card-right d-flex align-items-center">
                                <p class='fs-6'><?= preg_replace('#[\.]#','<strong>,</strong>',$totaux['especes']) ?> €</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-xl-2 col-md-4">
            <div class="card card-statistic">
                <div class="card-body p-0">
                    <div class="d-flex flex-column">
                        <div class='px-3 py-3 d-flex justify-content-between'>
                            <h3 class='card-title fs-6'>Cheques C.A</h3>
                            <div class="card-right d-flex align-items-center">
                                <p class='fs-6'><?= preg_replace('#[\.]#','<strong>,</strong>',$totaux['chq_ca']) ?> €</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-xl-2 col-md-4">
        <div class="card bg-warning mx-0" style="
                text-transform: uppercase;
                color: #fff;
                letter-spacing: .8px;
                font-weight: 400;
                font-size: 1.3rem;">
                <div class="card-body p-0">
                    <div class="d-flex flex-column">
                        <div class='px-3 pt-3 pb-0 d-flex justify-content-between'>
                            <h3 class='text-white fs-6'>Dettes</h3>
                            <div class="card-right d-flex align-items-center">
                                <p class='fs-6'><?= preg_replace('#[\.]#','<strong>,</strong>',$totaux['dettes']) ?> €</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-xl-2 col-md-4">
            <div class="card bg-success mx-0" style="
                text-transform: uppercase;
                color: #fff;
                letter-spacing: .8px;
                font-weight: 400;
                font-size: 1.3rem;">
                <div class="card-body p-0">
                    <div class="d-flex flex-column">
                        <div class='px-3 pt-3 pb-0 d-flex justify-content-between'>
                            <p class='text-white fs-6 p-0'>Sols</p>
                            <div class="card-right d-flex align-items-center">
                                <p class='fs-6'><?= $totaux['sols'] ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div><?php
}
?>

<!--
    (EP 06/23) Texte du tableau en NOIR (et non pas en gris ou noir pâle qu'on ne voit pas bien)
-->
<style>
    table.text-black {
        color: black;
        font-weight: bold;
    }
</style>

<div class="main-content container-fluid">
    <?= $this->Flash->render() ?>

    <h3>Permanence du jour</h3>

    <section class="section">

        <!-- 
            LIGNE BLEUE TOTAL RECETTE JOURNÉE (sauf si permanence future)
        -->
        <?php
        if ( ($user->can('totalCaisseToday',new Famille()) && $TODAY == $PERM_DATE) || ($user->can('totalCaisse',new Famille() ) && $TODAY >= $PERM_DATE) )
            displayTotalGeneralRow($totaux);
        ?>

        <div class="card">

            <!-- TITRE "Permanence : mardi jaune (13/06/2023)" -->
            <div class="card-header d-flex justify-content-between align-items-center">

                <!-- Titre "Permanence (exemple : vendredi bleu (12/05/2023) -->
                <h6 class="card-title">
                    <?php 
                    if (! isset($permanencePlanif))
                        echo "Choisir une Permanence";
                    
                    else {


                        /*
                        $nb_familles_total = strval( 
                            count($famillesColis) 
                            +count($famillesAchats) 
                            +count($famillesContratsTemporaires) 
                            +count($famillesContratsExceptionnels) 
                        );
                        */

                        #TODO: 
                        /*
                        $familles_types = [ 
                            $famillesColis,
                            $famillesAchats,
                            $famillesContratsTemporaires,
                            $famillesContratsExceptionnels,
                        ];
                        */
                        $familles = [ 
                            ...$famillesColis,
                            ...$famillesAchats,
                            ...$famillesContratsTemporaires,
                            ...$famillesContratsExceptionnels,
                        ];
                        $nb_familles_total = count($familles);
                        /*
                        $nb_familles_total = 0;
                        foreach ($familles_types as $ft) {
                            $nb_familles_total += count($ft);
                            foreach ($ft as $f) {
                                if ( $f->visite_for_this_perm && !in_array($f->visite_for_this_perm->etat,[Etat::Absent,Etat::Excuse]) ) $nb_familles_presentes++;
                            }
                        }
                        */
                        /*
                        $nb_familles_presentes = 0;
                        foreach ($familles as $f) {
                            if ( $f->visite_for_this_perm && !in_array($f->visite_for_this_perm->etat,[Etat::Absent,Etat::Excuse]) ) $nb_familles_presentes++;
                        } 
                        */        
                        $nb_familles_presentes = count(
                            array_filter($familles, function($f) {
                                return $f->visite_for_this_perm && !in_array($f->visite_for_this_perm->etat,[Etat::Absent,Etat::Excuse]);
                            })
                        );               

                        # Par défaut : no style (permanence quelconque)
                        $style = '';
                        # Permanence du jour
                        if ($PERM_DATE == $TODAY)
                            $style = 'text-danger';
                        # Permanence suivante
                        elseif ($PERM_DATE == $isNextPermanence->date)
                            $style = 'text-warning';
                        if ($style) echo "<span class='$style'>";
                        echo "Permanence : ".$permanencePlanif->permanence->nom.' '.$permanencePlanif->permanence->couleur;
                        if (isset($PERM_DATE)) {
                            echo " (".$PERM_DATE->format('d/m/Y').") " . ($style ? '</span>' : '') . '<br/>';
                            $s = $nb_familles_presentes>1?'s':'';                           #echo "<i><b>$nb_familles_presentes</b> sur $nb_familles_total famille(s) présente(s) ";
                            echo "<i><b>$nb_familles_presentes</b> sur $nb_familles_total famille$s présente$s ";
                            if ($nb_familles_total) echo " (<b>".round($nb_familles_presentes*100/$nb_familles_total,0)."%</b>)</i>";
                        }
                        #if ($style) echo "</span>";                            
                    }
                    ?>
                </h6>

                <!-- Lien vers le planning annuel -->
                <?php 
                if($user->can('index',new PlanningPermanence())) { ?>
                    <div><a href="/Planning">Planning annuel des permanences</a></div>
                    <?php 
                }
                ?>
            </div>

            <div class="card-body">
                
                <!-- LISTE DES DATES DE PERMANENCES (avec boutons prev/next) -->
                <div class="d-flex align-items-center justify-content-center"> 
                    <ul class="pagination pagination-primary">
                        
                        <!-- PREV -->
                        <li class="page-item"><a class="page-link" href="<?= isset($permanencePrecedente) ? "/Beneficiaires/Daily/".$permanencePrecedente->date->format('dmy') : '#' ?>">
                            <span aria-hidden="true"><i data-feather="chevron-left"></i></span>
                        </a></li>
                        
                        <!-- LISTE permanences -->
                        <li>
                        <form method="get" accept-charset="utf-8" action="/Beneficiaires/Daily" role="form" id='FormFilters'>
                            <select class="form-select mx-0" name='id'>
                                
                                <!-- today -->
                                <option value="" <?= !isset($permanencePlanif->permanence_id) ? "selected='selected'" : ""?> >Aujourd'hui</option>
                                
                                <!-- autres jours -->
                                <?php foreach ($permanences as $permanenceFor): ?>
                                    <option value='<?= $permanenceFor->date->format('dmy') ?>' <?= isset($PERM_DATE) && $PERM_DATE->format('dmy')==$permanenceFor->date->format('dmy') ? 'selected' : '' ?> >
                                            <?= $permanenceFor->date->format('d/m/Y')
                                            .' ('.$permanenceFor->permanence->nom.' '
                                            .$permanenceFor->permanence->couleur.')'?>
                                    </option>
                                <?php endforeach; ?>

                            </select>
                        </form>
                        </li>
                        
                        <!-- NEXT -->
                        <li class="page-item"><a class="page-link" href="<?= isset($permanenceSuivante) ? "/Beneficiaires/Daily/".$permanenceSuivante->date->format('dmy') : '#' ?>">
                            <span aria-hidden="true"><i data-feather="chevron-right"></i></span>
                        </a></li>
                    </ul>
                </div>
                
                <!-- 
                C - LISTE familles (visites)
                 -->
                <?php 
                if(
                    isset($famillesColis) && !empty($famillesColis) 
                    || isset($famillesAchats) && !empty($famillesAchats) 
                    || isset($famillesContratsTemporaires) && !empty($famillesContratsTemporaires)
                    || isset($famillesContratsExceptionnels) && !empty($famillesContratsExceptionnels)
                ):
                ?>
                <div class='table-responsive'>
                    <table class='table text-center text-black'>
                    
                    	<!-- 
                        C.0 - HEADERS	
                    	 -->
                        <thead>
                            <tr>
                                <th class='px-1'>Nom Prénom</th>
                                <th class='px-1'>Compos.<br>(A/E)</th>
                                
                                <!-- Sol/Chq utilisés et à donner -->
                                <th class='px-1'>Sol/Chq<br>(utilisés)</th>
                                
                                <th class='px-1'>CISP/AS</th>
                                <th class='px-1'>Abs.</th>
                                <th class='px-1' data-type="date" data-format="DD/MM/YY">Date fin</th>
                                <th class='px-1'>Horaire</th>
                                <th class='px-1'>Type achat</th>
                                <th class='px-1'>Frais dossier</th>
                                <?php if($PERM_DATE == $TODAY): ?>
                                    <th class='px-1'>Etat</th>
                                    <th class='px-1'>Vendeur</th>
                                <?php elseif($PERM_DATE < $TODAY): ?>
                                    <th class='px-1'>Total</th>
                                    <th class='px-1'>Vendeur</th>
                                <?php endif; ?>
                                <?= $TODAY >= $PERM_DATE ? "<th class='px-1'>Dette</th>" : ''?>
                                <?php #?= $user->can('absenceExcuse',new Famille()) ? "<th class='px-1'>Abs. E.</th>" : '' ?>
                                <?= $user->can('absenceExcuse',new EpicerieVisite()) ? "<th class='px-1'>Abs. E.</th>" : '' ?>
                            </tr>
                        </thead>
                        
                        <tbody>

                    	<!-- 
                        C.1 - COLIS (ET ACHATS)	
                    	 -->
                        <?php if (isset($famillesColis) && !empty($famillesColis)): ?>
                            <tr class='bg-grey '>
                                <td colspan='13' class=''>
                                    <div class='d-flex justify-content-center align-items-center'>
                                        <b>COLIS (ET ACHATS)</b>
                                    </div>
                                </td>
                            </tr>
                            <!-- ALL Rows familles colis -->
                            <?= $this->element('lignes_famille_table_permanence',[
                                    'familles' => $famillesColis,
                                    'vendeurs' => $vendeurs,
                                ]) ?>
	                    <?php endif; ?>
	                    
                    	<!-- 
                        C.2 - ACHATS	
                    	 -->
                        <?php if (isset($famillesAchats) && !empty($famillesAchats)): ?>
                            <tr class='bg-grey'>
                                <td colspan='13' class='my-1 mp-1'>
                                    <div class='d-flex justify-content-center align-items-center'>
                                        <b>ACHATS</b>
                                    </div>
                                </td>
                            </tr>
                            <!-- ALL Rows familles Achats -->
                            <?= $this->element('lignes_famille_table_permanence',[
                                'familles' => $famillesAchats,
                                ]) ?>
                        <?php endif; ?>

                    	<!-- 
                        C.3 - CONTRATS TEMPORAIRES	
                    	 -->
                        <?php if (isset($famillesContratsTemporaires) && !empty($famillesContratsTemporaires)): ?>
                            <tr class='bg-grey'>
                                <td colspan='13' class='my-1 mp-1'>
                                    <div class='d-flex justify-content-center align-items-center'>
                                        <b>CONTRATS TEMPORAIRES</b>
                                    </div>
                                </td>
                            </tr>
                            <!-- ALL Rows familles -->
                            <?= $this->element('lignes_famille_table_permanence',[
                                'familles' => $famillesContratsTemporaires,
                                ]) ?>
                        <?php endif; ?>

                    	<!-- 
                        C.4 - CONTRATS EXCEPTIONNELS	
                    	 -->
                         <?php if (isset($famillesContratsExceptionnels) && !empty($famillesContratsExceptionnels)): ?>
                            <tr class='bg-grey'>
                                <td colspan='13' class='my-1 mp-1'>
                                    <div class='d-flex justify-content-center align-items-center'>
                                        <b>CONTRATS EXCEPTIONNELS</b>
                                    </div>
                                </td>
                            </tr>
                            <!-- ALL Rows familles -->
                            <?= $this->element('lignes_famille_table_permanence',[
                                'familles' => $famillesContratsExceptionnels,
                                ]) ?>
                        <?php endif; ?>

                    </table>
                <?php endif; ?>
                </div> <!-- Table Liste visites -->
                
            </div>
        </div>

    </section>




<script>
    document.getElementById('FormFilters').addEventListener("change", function() {
        document.getElementById('FormFilters').submit();
    });
</script>

<?php 
if (isset($permanencePlanif)) :         
    echo $this->Html->script('/bootstrap_template/js/feather-icons/feather.min');?>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

    <?php 
    if ($PERM_DATE == $TODAY): ?>
        <script>
            setTimeout(function(){
                rafraichirTable("<?= $PERM_DATE->format('Y-m-d') ?>");
            }, 5000);

            function rafraichirTable(date){
                //Requête AJAX pour la date de fin du contrat
                var DATA = 'datePermanence=' + date;
                $.ajax({
                    type: "GET",
                    url: "/Familles/genererBodyTablePermanence",
                    data: DATA,
                    success: function (data) {
                        console.log("Ok!");
                        console.log(data);
                        if(data == 'Oui'){
                            location.reload();
                        }else{
                            setTimeout(function(){
                                rafraichirTable("<?= $PERM_DATE->format('Y-m-d') ?>");
                            }, 5000);
                        }
                    },
                    error: function(data) {
                        console.log(data);
                    }
                });
                return false;
            }
        </script>
        <?php 
    endif;
endif;


function getLienVendeur(Utilisateur $pfUser, EpicerieVisite $pfVisite,AppView $instance) {
    if (isset($pfVisite->utilisateur)) {
        $utilisateur = $pfVisite->utilisateur;
        /*
        if ($pfUser->can('view',$utilisateur)) { 
            return $instance->Html->link($utilisateur->prenom.' '.$utilisateur->nom, ['controller' => 'Utilisateurs', 'action' => 'view', $utilisateur->id]);
        }else {
            return $utilisateur->prenom.' '.$utilisateur->nom;
        }*/
        return $utilisateur->prenom.' '.$utilisateur->nom;
    }
    return '';
}