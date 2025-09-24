<?php 
use Cake\I18n\FrozenDate; 

/**
 * Variables set by Controller
 * @see \App\Controller\RapportsController
 */

$dateDebut=$dateDebut;
$dateFin=$dateFin;
$famillesActives=$famillesActives;
$visites=$visites;
$visitesColis=$visitesColis;
$visitesAchats=$visitesAchats;
$visitesAbsents=$visitesAbsents;
$visitesExcuses=$visitesExcuses;
$famillesAchats=$famillesAchats;
$famillesColis=$famillesColis;
$famillesColisEtAchats=$famillesColisEtAchats;
#dump($famillesAchats);

# function displayRowSelectPeriod()
echo $this->element('select_period', [
    #'action' => 'index',
]);

?>

<style rel='stylesheet' type="text/css">
    table.table_stats, table.table_stats th, table.table_stats td {
        border: 1px solid black;
        border-collapse: collapse;
        padding: 5px;
        margin-bottom: 5px;
    }
    table.table_stats th {
        background-color: aqua;
        text-align: center;
        font-weight: bold;
    }
    table.table_stats th.visites, td.visites {
        background-color: aquamarine;
    }
    table.table_stats td.header {
        background-color: antiquewhite;
        font-weight: bold;
    }
</style>

<div class='main-content container-fluid'>

    <?= $this->Flash->render() ?>

    <!-- TITRE -->
    <div class="d-flex py-0 justify-content-center align-items-center"> 
        <h1>Rapports - Graine2Vie</h1>
    </div>

    <!-- Sélection de la PÉRIODE (dates début et fin) => formulaire -->
    <?php
    #displayRowSelectPeriod($this->Form, $dateDebut, $dateFin, 'index');
    displayRowSelectPeriod($this->Form, $dateDebut, $dateFin);
    ?>
    <!--
    <div class='card'>
        <div class='card-content'>
            <div class='card-body'>
                <= $this->Form->create(null, ['url' => ['controller'=>'Rapports', 'action'=> "index"],'id' => 'Dates']) ?>
                    <div class='d-flex justify-content-center'>          
                        <div class='d-flex me-5'>
                            <= $this->Form->control('date_debut',[
                                'type' => 'date',
                                'label' => false,
                                'class' => 'm-0',
                                'value' => $dateDebut,
                                'onChange' => 'submitForm()'
                            ]) ?>
                        </div>
                        <div class='pt-2'>à</div>
                        <div class='d-flex ms-5'>
                            <= $this->Form->control('date_fin',[
                                'type' => 'date',
                                'label' => false,
                                'value' => $dateFin,
                                'onChange' => 'submitForm()'
                            ]) ?>
                        </div>
                    </div>
                <= $this->Form->end() ?>
            </div>
        </div>
    </div>
    -->

    <!-- Tableau de la répartition des foyers et personnes pour TOUS les contrats, puis seulement pour les VISITES EFFECTIVES -->
    <div>
        <table class='table_stats'>            
            
            <!-- HEADERS -->

            <thead>
                <tr>
                    <th rowspan="2"></th>
                    <th colspan="3"> FOYERS INSCRITS</th>
                    <th colspan="3" class="visites"> VISITES EFFECTIVES</th>
                </tr>
                <tr>
                    <!-- foyers inscrits (tous) -->
                    <th>TOUS<br/><br/><br/><br/></th>
                    <th>COLIS & ACHATS<br/><br/><br/><br/></th>
                    <th>ACHATS SEULS<br/><br/><br/><br/></th>
                    <!-- foyers avec visites effectives (seulement) -->
                    <th class="visites">
                        TOUS<br/><br/>
                        ( <?= $totalEpicerie ?>€ ; Sol-violettes non comptés )<BR>
                        (<i> <?= $solsDistribues ?> Sol-violette(s) distribué(s) </i>)
                    </th>
                    <th class="visites">
                        COLIS & ACHATS<br/><br/>
                        (colis : <?= $totalPrixColis ?>€ ; achats : <?= $totalAchatColis ?>€)<br/>
                        (sec : <?= $poid_sec ?> Kg, frais : <?= $poid_frais ?> Kg, lait : <?= $lait ?> L)<br/>
                    </th>
                    <th class="visites">
                        ACHATS SEULS<br/><br/><br/>
                        (<?= $totalAchat ?>€)
                        <br/>
                    </th>
                </tr>
            </thead>


            <!-- DONNÉES -->

            <tbody>

                <tr>
                    <td class="header">FOYERS</td>
                    <!-- foyers inscrits (tous) -->
                    <td> <b><?= count($famillesActives) ?></b> </td>
                    <td> <b><?= $famillesColis->count() ?></b> </td>
                    <td> <b><?= $famillesAchats->count() ?></b> </td>
                    <!-- foyers avec visites effectives (seulement) -->
                    <td class="visites"> 
                        <?= ($visitesColis->count() + $visitesAchats->count()) . " (sur " . count($visites) . " prévues, avec " . ($visitesAbsents->count()+$visitesExcuses->count()) . " absences "
                        ."<br/>dont ".$visitesExcuses->count()." excusées)" 
                        ?> 
                    </td>
                    <td class="visites"> <?= $visitesColis->count(). " (dont $colisUrgence colis d'urgence)" ?> <br/><br/></td>
                    <td class="visites"> <?= $visitesAchats->count() ?> <br/><br/></td>
                </tr>

                <tr>
                    <td class="header">PERSONNES</td>
                    <!-- foyers inscrits (tous) -->
                    <td> <b><?= $nombrePersonne ?></b> </td>
                    <td> <?= $nombrePersonneColis ?> </td>
                    <td> <?= $nombrePersonneAchats ?> </td>                    
                    <!-- foyers avec visites effectives (seulement) -->
                    <td class="visites"> <?= $totalVisitePersonnesPhysiquesPresent . " (sur ".$totalVisitePersonnesPhysiquesAll." prévues, avec ".$totalVisitePersonnesPhysiquesAbsents." absents)" ?> </td>
                    <td class="visites"> <?= $nbVisitesColisHommes + $nbVisitesColisFemmes ?> </td>
                    <td class="visites"> <?= $nbVisitesAchatsHommes + $nbVisitesAchatsFemmes ?> </td>
                </tr>

                <!-- SEXE -->
                <tr>
                    <td class="header">
                        SEXE :<br/>
                        <ul>
                            <li>Hommes</li>
                            <li>Femmes</li>
                        </ul>
                    </td>

                    <!-- foyers inscrits (tous) -->
                    <td> 
                        <br/>
                        <ul>
                            <!-- Hommes -->
                            <li><?= $hommes ?></li>
                            <!-- Femmes -->
                            <li><?= $femmes ?></li>
                        </ul>                        
                    </td>

                    <td> 
                        <br/>
                        <ul>
                            <!-- Hommes -->
                            <li><?= $hommesColis ?></li>
                            <!-- Femmes -->
                            <li><?= $femmesColis ?></li>
                        </ul>                                         
                    </td>

                    <td> 
                        <br/>
                        <ul>
                            <!-- Hommes -->
                            <li><?= $hommesAchats ?></li>
                            <!-- Femmes -->
                            <li><?= $femmesAchats ?></li>
                        </ul>                                         
                    </td>

                    <!-- foyers avec visites effectives (seulement) -->
                    <td class="visites">
                        <br/>
                        <ul>
                            <!-- Hommes -->
                            <li><?= $nbVisitesColisHommes + $nbVisitesAchatsHommes ?></li>
                            <!-- Femmes -->
                            <li><?= $nbVisitesColisFemmes + $nbVisitesAchatsFemmes ?></li>
                        </ul>                             
                    </td>
                    <td class="visites">
                        <br/>
                        <ul>
                            <!-- Hommes -->
                            <li><?= $nbVisitesColisHommes ?></li>
                            <!-- Femmes -->
                            <li><?= $nbVisitesColisFemmes ?></li>
                        </ul>                              
                    </td>
                    <td class="visites">
                        <br/>
                        <ul>
                            <!-- Hommes -->
                            <li><?= $nbVisitesAchatsHommes ?></li>
                            <!-- Femmes -->
                            <li><?= $nbVisitesAchatsFemmes ?></li>
                        </ul>                         
                    </td>
                </tr>

                <!-- AGES -->
                <tr>
                    <td class="header">
                        ÂGE :<br/>
                        <ul>
                            <li>0-3 ans</li>
                            <li>4-14</li>
                            <li>15-25</li>
                            <li>26-64</li>
                            <li>65 et+</li>
                        </ul>
                    </td>
                    <!-- foyers inscrits (tous) -->
                    <td> 
                        <br/>
                        <ul>
                            <li><?= $tranche1 ?></li>
                            <li><?= $tranche2 ?></li>
                            <li><?= $tranche3 ?></li>
                            <li><?= $tranche4 ?></li>
                            <li><?= $tranche5 ?></li>
                        </ul>                        
                    </td>

                    <td> 
                        <br/>
                        <ul>
                            <li><?= $tranche1Colis ?></li>
                            <li><?= $tranche2Colis ?></li>
                            <li><?= $tranche3Colis ?></li>
                            <li><?= $tranche4Colis ?></li>
                            <li><?= $tranche5Colis ?></li>
                        </ul>                            
                    </td>

                    <td> 
                        <br/>
                        <ul>
                            <li><?= $tranche1Achats ?></li>
                            <li><?= $tranche2Achats ?></li>
                            <li><?= $tranche3Achats ?></li>
                            <li><?= $tranche4Achats ?></li>
                            <li><?= $tranche5Achats ?></li>
                        </ul>                            
                    </td>
                    <!-- foyers avec visites effectives (seulement) -->
                    <td class="visites">
                        <br/>
                        <ul>
                            <?php
                            # Somme : $agesColis + $agesAchats
                            foreach($agesColis as $key=>$ageColis) echo '<li>'.($ageColis+$agesAchats[$key]).'</li>';
                            ?>
                        </ul>                            
                    </td>
                    <td class="visites">
                        <br/>
                        <ul>
                            <?php
                            foreach($agesColis as $age) echo "<li>$age</li>";
                            ?>
                        </ul>
                    </td>
                    <td class="visites">
                        <br/>
                        <ul>
                            <?php
                            foreach($agesAchats as $age) echo "<li>$age</li>";
                            ?>
                        </ul>
                    </td>
                </tr>


            </tbody>

        </table>

        <br/>
        <!-- 
            \MR - MANAGEMENT RULE (\RG - RÈGLE de GESTION)
        -->
        <em>(*) Le nombre de foyers est calculé à partir du nombre de contrats actifs sur la période, 
            c’est à dire les contrats qui débutent AVANT ou PENDANT la période (même si c'est le dernier jour de la période) 
            ET qui terminent PENDANT ou APRÈS la période 
            (une personne isolée compte aussi pour un foyer)
            (dans le calcul du nombre de personnes du foyer, on ne compte pas les "hébergeurs")
        </em>
        <BR><BR>
        <?php 
        if ($famillesColisEtAchats->count()) 
            echo 
                "<em>"
                ." NB : "
                .'<br/>'
                .$famillesColisEtAchats->count(). " foyer(s) (comportant ". $personneColisEtAchats ." personne(s)) a/ont eu 2 types de contrats différents."
                .'<br/>'
                ." C'est le cas lorsqu'un foyer passe d'un contrat colis à un contrat achat (ou inversement)."
                .'<br/>'
                ." Ces foyers pourraient donc être comptés 2 fois (dans colis et dans achats) mais ils n'ont été comptés qu'une seule fois (dans Colis, et pas dans Achats) pour la justesse des calculs."
                .'<br/>'
                ."</em>";
        ?>
        <br/>
        <?= $this->Form->postLink(
                "=> Accéder au chiffres d'affaires de l'épicerie",
                ['controller' => 'Rapports', 'action' => 'epicerie'],
                [
                    'escape' => false,
                    'data' => [
                        'date_debut' => $dateDebut->format('Y-m-d'),
                        'date_fin' => $dateFin->format('Y-m-d'),
                        'prev-next' => '',
                    ]]
            );
        ?>

    </div>

</div>

<script>
    function submitForm(){
        document.getElementById("Dates").submit();
    }
</script>