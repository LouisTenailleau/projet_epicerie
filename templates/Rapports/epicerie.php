<?php

# From Controller (RapportsController.php)
$datas=$datas;
#dump($datas);
$dateDebut=$dateDebut;
$dateFin=$dateFin;

$nbperms = sizeof($datas);
#dump($nbperms);

# (EP 05/23) Calcule le nombre de permanences pour chaque type de jour de permanence (mardi jaune, vendredi rose, ...)
$perm_types = array();
foreach ($datas as $day=>$perm) {
    #$perm_name = $perm['permanence'];
    $perm_name = $perm['permanence']->nameAndColor;
    #$perm_types[$perm_name]['nb'] += 1;
    if (!isset($perm_types[$perm_name])) $perm_types[$perm_name] = array('nb'=>0);
    $perm_types[$perm_name]['perm'] = $perm['permanence'];
    $perm_types[$perm_name]['nb']++;
    $perm_types[$perm_name]['days'][$day] = $perm;
}
#dump($perm_types);

# function displayRowSelectPeriod()
echo $this->element('select_period', [
    #'action' => 'epicerie',
]);

# HEADERS ROW (TITLES)
function displayRowHeaders() {
    ?>
    <tr class='text-center' style='font-size: large; border:2px solid; background-color:aqua;' >
        <th colspan='1' class='px-1'>DATE</th>
        <!--
        <th colspan='2' class='px-1' data-type="date" data-format="DD/MM/YY">DATE</th>
        <th class='px-1'>JOUR</th>
        -->
        <th class='px-1'>PRÉSENCE</th>
        <!--                                        
        <th class='px-1 bg-grey'>CB</th>
        -->
        <th class='px-1'>CB</th>
        <th class='px-1'>ESPÈCES</th>
        <th class='px-1' style='background-color:yellowgreen;'>TOTAL (réel)</th>

        <th class='px-1'>CHÈQUE CA</th>
        <th class='px-1'>SOL</th>
        <!--
        <th class='px-1' style='background-color:yellowgreen;'>TOTAL (net)</th>
        -->
        <!--
        <th class='px-1 text-danger'>DETTE</th>
        -->
        <th class='px-1'>
            <i><span style='color:red;'>DETTE</span></i>
        </th>
    </tr>
    <?php
}

function s_if_plural(int $nbperms) {return $nbperms>1?'s':'';}

function displayRowTotal(int $nbperms, NumberFormatter $fmt, array $totauxAll) {?>
    <tr style="border:2px solid; font-size:large; background-color:aqua;">
        <th colspan="1" style='text-align:right;'>TOTAL (sur <?=$nbperms?> permanence<?=s_if_plural($nbperms)?>) ==></th>
        <!--
        <th colspan="1" style='text-align:right;'>TOTAL (sur <=$nbperms?> permanence(s)) ==></th>
        <td class='bg-grey'><strong><= $totauxAll['cb'] ?>€</strong></td>
        -->
        <td><strong></strong></td>

        <!--
        <td class='bg-grey'><strong><= $fmt->formatCurrency($totauxAll['cb'], "EUR") ?></strong></td>
        -->
        <td><strong><?= $fmt->formatCurrency($totauxAll['cb'], "EUR") ?></strong></td>
        <td><strong><?= $fmt->formatCurrency($totauxAll['especes'], "EUR") ?></strong></td>
        <td style='background-color:yellowgreen;'><strong><?= $fmt->formatCurrency( $totauxAll['cb'] + $totauxAll['especes'], "EUR" ) ?></strong></td>
        
        <td>
            <?= round($totauxAll['chq_ca']) .' €'. ' ('.round($totauxAll['chq_ca']/15 ,1).')' ?>
        </td>
        <td><?= $totauxAll['sol'] ?></td>
        <!--
        <td style='background-color:yellowgreen;'><strong><= $fmt->formatCurrency($totauxAll['all'], "EUR") ?></strong></td>
        -->
        <td>
            <i><strong><span style='color:red;'><?= $fmt->formatCurrency($totauxAll['dette'], "EUR")?></span></strong></i>
        </td>
        
    </tr>
    <?php
}

function displayRowsMoyenneParTypePermanence(array $perm_types, NumberFormatter $fmt) {?>

    <tr style="background-color:white; border:2px solid;">
        <td colspan='9' class='text-center'>MOYENNE PAR TYPE DE PERMANENCE</td>
    </tr>
    
    <?php
    # Pour chaque TYPE de jour de permanence
    foreach ($perm_types as $day_type => $perm_type) {
        
        #$totauxAll['cb'] = 0; $totauxAll['especes'] = 0; $totauxAll['chq_ca'] = 0; $totauxAll['sol'] = 0; $totauxAll['dette'] = 0; $totauxAll['all'] = 0;
        $totauxAll = array(
            'all' => 0,
            'cb' => 0,
            'especes' => 0,
            'chq_ca' => 0,
            'sol' => 0,
            'dette' => 0,
            #'presence' => 0,
            'nb_familles_attendues' => 0,
            'nb_familles_presentes' => 0,
        );                                        
        $nbperms = $perm_type['nb'];

        # Pour chaque JOUR de permanence (de ce TYPE)
        foreach ($perm_type['days'] as $day_data) {

            # Cumul du total général sur toutes les permanences pour cb, especes, chq_Ca, ...
            $totauxAll['cb']        += $day_data['cb']; 
            $totauxAll['especes']   += $day_data['especes']; 
            $totauxAll['chq_ca']    += $day_data['chq_ca']; 
            $totauxAll['sol']       += $day_data['sol']; 
            $totauxAll['dette']     += $day_data['dette']; 
            $totauxAll['all']       += $day_data['total'];
            $visites = $day_data['visites'];
            $nb_familles_attendues = count($visites);

            # (EP 05/23) Calcul du taux de presence de chaque permanence (%)
            $nb_familles_presentes = count(
                array_filter($visites, function($v) {
                    return !in_array($v->etat,[Etat::Absent,Etat::Excuse]);
                })
            );
            /*
            # Si 0 famille présente (permanence non traitée avec le soft) => on ne comptabilise pas
            if ($nb_familles_presentes == 0) {
                $nbperms--;
                continue;
            }
            */
            /*
            $presence = round( ($nb_familles_presentes*100)/$nb_familles_attendues, 0);  
            # ne marche pas car pas gardé en mémoire pour la suite...
            #$data['presence'] = $presence;
            # ...donc il faut faire come ça :
            $datas[$date]['presence'] = $presence;
            $totauxAll['presence'] += $presence;
            */
            $totauxAll['nb_familles_attendues'] += $nb_familles_attendues; 
            $totauxAll['nb_familles_presentes'] += $nb_familles_presentes; 
            
        } # pour chaque JOUR de permanence (de ce TYPE)
        ?>

        <!-- Pour chaque TYPE de permanence -->
        <tr style="border: 2px solid;">
            <!--
            <th colspan='2' style='font-size: large;'><= get_colored_permanence($day_type) . " (sur $nbperms permanence(s))" ?></th>
            -->
            <th colspan='1' style='font-size: large; text-align:left;'><?= $perm_type['perm']->colored . " (sur $nbperms permanence".($nbperms>1?'s':'').')' ?></th>
            <td style='text-align:left;'>
                <strong>
                <?= get_colored_presence( round( 100 * $totauxAll['nb_familles_presentes'] / $totauxAll['nb_familles_attendues'] , 2 ) ) . ' %' ?>
                </strong>
            </td>

            <td><strong><?= $fmt->formatCurrency($totauxAll['cb']/$nbperms, "EUR") ?></strong></td>
            <td><strong><?= $fmt->formatCurrency($totauxAll['especes']/$nbperms, "EUR") ?></strong></td>
            <td class='bg-grey'><strong><?= $fmt->formatCurrency( ($totauxAll['cb'] + $totauxAll['especes'])/$nbperms, "EUR" ) ?></strong></td>
            
            <td><?= round($totauxAll['chq_ca']/$nbperms) ?> €</td>
            <td><?= round($totauxAll['sol']/$nbperms, 1) ?></td>
            <!--
            <td class='bg-grey'><strong><= $fmt->formatCurrency($totauxAll['all']/$nbperms, "EUR") ?></strong></td>
            -->
            <td>
                <?php if ($totauxAll['dette']) 
                { 
                    ?>
                    <i><strong><span style='color:red;'><?= $fmt->formatCurrency($totauxAll['dette']/$nbperms, "EUR")?></span></strong></i>
                    <?php 
                } 
                ?>                                                
            </td>

        </tr>
        <?php
    
    } # pour chaque TYPE de permanence
    ?>

    <?php
}



function formatEuro(NumberFormatter $fmt, float $montant) {
    return $fmt->formatCurrency($montant, "EUR");
}


# (EP 05/23)
# TODO: move to Permanence Entity
function get_colored_presence(float $presence) {
    #$color = $presence<=50 ? 'red' : ($presence>=80 ? 'lime' : 'black');
    #$color = $presence<=50 ? 'red' : ($presence>=80 ? 'springgreen' : 'black');
    $color = $presence<=50 ? 'red' : ($presence>=80 ? 'green' : 'black');
    return "<span style='color:$color;'>$presence</span>";
}


/* (EP 05/23) moved to Permanence Entity
function get_colored_permanence($day_type) {
    #return ucwords($day_type);
    $colors = array(
        'vert' => 'green',
        
        'bleu' => 'blue',
        #'bleu' => 'aqua',
        
        'orange' => 'orange',
        
        'jaune' => 'gold',
        #'jaune' => 'yellow',
        
        'rose' => 'magenta',
        #'rose' => 'pink',
        
        'violet' => 'darkviolet',
        #'violet' => 'violet',
        #'violet' => 'darkorchid',
        #'violet' => 'rebeccapurple',
        #'violet' => 'blueviolet',
        #'violet' => 'indigo',
        #'violet' => 'purple',
    );
    $perm_color = explode(' ',$day_type)[1];
    return "<span style='color:".$colors[$perm_color].";'>".ucwords($day_type).'</span>';
}
*/


# Calculs

$totauxAll = array(
    'all' => 0,
    'cb' => 0,
    'especes' => 0,
    'chq_ca' => 0,
    'sol' => 0,
    'dette' => 0,
    'presence' => 0,
    'nb_familles_attendues' => 0,
    'nb_familles_presentes' => 0,
);

# Pour chaque JOUR de permanence
foreach ($datas as $date => $day_data) {
        
    # Cumul du total général sur toutes les permanences pour cb, especes, chq_Ca, ...
    #dump($day_data);
    $totauxAll['cb'] += $day_data['cb']; 
    $totauxAll['especes'] += $day_data['especes']; 
    $totauxAll['chq_ca']+= $day_data['chq_ca']; 
    $totauxAll['sol'] += $day_data['sol']; 
    $totauxAll['dette'] += $day_data['dette']; 
    $totauxAll['all'] += $day_data['total'];
    $visites = $day_data['visites'];
    $nb_familles_attendues = count($visites);
    
    # (EP 05/23) Calcul du taux de presence de chaque permanence (%)
    $nb_familles_presentes = count(
        array_filter($visites, function($v) {
            return !in_array($v->etat,[Etat::Absent,Etat::Excuse]);
        })
    );
    $presence = round( ($nb_familles_presentes*100)/$nb_familles_attendues, 0);  
    /* debug
    dump("*************");
    dump($date);
    dump($nb_familles_presentes);
    dump($nb_familles_attendues);
    dump($presence);
    */
    # ne marche pas car pas gardé en mémoire pour la suite...
    #$data['presence'] = $presence;
    # ...donc il faut faire come ça :
    $datas[$date]['presence'] = $presence;
    $totauxAll['presence'] += $presence;
    # (EP) Pour ne pas fausser les calculs
    # On évite les permanences vides (0 présence, anciennes permanences non traitées avec le soft, cad avant 17/06/22)
    if ($nb_familles_presentes>0) {
        $totauxAll['nb_familles_attendues'] += $nb_familles_attendues; 
        $totauxAll['nb_familles_presentes'] += $nb_familles_presentes;
    }

}            
?>


<div class='main-content container-fluid' style='color:rebeccapurple'>

    <?= $this->Flash->render() ?>
    <div class="d-flex py-0 justify-content-center align-items-center"> 
        <h1>Rapports - Graine 2 Vie (activité Epicerie)</h1>
    </div>

    <!-- A - Sélection de la période (début - fin), par défaut 1 mois -->
    <?php 
    #displayRowSelectPeriod($this->Form, $dateDebut, $dateFin, 'epicerie');
    displayRowSelectPeriod($this->Form, $dateDebut, $dateFin); 
    ?>

    <!-- B - Affichage des stats pour la période sélectionnée -->

    <div class="row">
        <div class='col'>
            <div class='card'>
                <div class='card-content'>
                    <div class='card-body'>

                        <div class='table-responsive'>

                            <?php
                            # No data => ne rien afficher
                            if (empty($datas)): echo "AUCUNE DONNÉE POUR CETTE PÉRIODE";

                            else:
                            ?>

                            <!--
                                (EP) Pour une description des classes CSS (thème Bootstrp Voler), voir https://zuramai.github.io/voler/table.html
                            -->
                            <table class='table text-end text-nowrap table-striped table-bordered'>

                                <!-- 
                                    1 - HEADERS	
                                        (1 ligne)
                                -->
                                <thead style="border:2px solid; background-color:aqua;">
                                    <?php displayRowHeaders(); ?>
                                </thead>

                                <tbody>

                                    <?php
                                    #$fmt = new NumberFormatter( 'de_DE', NumberFormatter::CURRENCY );
                                    $fmt = new NumberFormatter( 'fr_FR', NumberFormatter::CURRENCY );
                                    ?>

                                    <!--
                                        2 -  TOTAL de chaque colonne (pour toutes les permanences)
                                            (1 ligne)
                                    -->
                                    <?php displayRowTotal($nbperms, $fmt, $totauxAll); ?>
                                    <!--
                                    <tr>
                                        <td colspan="9"></td>
                                    </tr>
                                    -->


                                    <!-- 
                                        3 - MOYENNE GÉNÉRALE 
                                            (1 ligne)	
                                    -->
                                    <tr style='border:2px solid; font-size:large; background-color:aqua' >                                    
                                        <th colspan='1' style='text-align: right;'>MOYENNE (sur <?=$nbperms?> permanence<?=$nbperms>1?'s':''?>) ==></th>
                                        <td style='text-align:left;'>
                                            <strong>
                                            <?= 
                                            # pas exact (moyenne des moyennes)
                                            # $totauxAll['presence'] / $nbperms
                                            # exact (moyenne sur toutes les permanences)
                                            #round( 100 * $totauxAll['nb_familles_presentes'] / $totauxAll['nb_familles_attendues']) . ' %'
                                            get_colored_presence( round( 100 * $totauxAll['nb_familles_presentes'] / $totauxAll['nb_familles_attendues'] , 2 ) ) . ' %'
                                            ?>
                                            </strong>
                                        </td>
                                        <!--
                                        <td class='bg-grey'><strong><?= $fmt->formatCurrency($totauxAll['cb']/$nbperms, "EUR") ?></strong></td>
                                        -->
                                        <td><strong><?= $fmt->formatCurrency($totauxAll['cb']/$nbperms, "EUR") ?></strong></td>
                                        <td><strong><?= $fmt->formatCurrency($totauxAll['especes']/$nbperms, "EUR") ?></strong></td>
                                        <td style='background-color:yellowgreen;'><strong><?= $fmt->formatCurrency( ($totauxAll['cb'] + $totauxAll['especes'])/$nbperms, "EUR" ) ?></strong></td>

                                        <td>
                                            <?php $total_chq_ca = $totauxAll['chq_ca']/$nbperms; ?>
                                            <?= round($total_chq_ca) .' €'. ' ('.round($total_chq_ca/15 ,1).')' ?>
                                        </td>
                                        <td><?= round($totauxAll['sol']/$nbperms, 1) ?></td>
                                        <!--
                                        <td class='bg-grey'><strong><= $fmt->formatCurrency($totauxAll['all']/$nbperms, "EUR") ?></strong></td>
                                        <td style='background-color:yellowgreen;'><strong><= $fmt->formatCurrency($totauxAll['all']/$nbperms, "EUR") ?></strong></td>
                                        -->
                                        <td>
                                            <i><strong><span style='color:red;'><?= $fmt->formatCurrency($totauxAll['dette']/$nbperms, "EUR")?></span></strong></i>
                                        </td>
                                        
                                    </tr>

                                    <!--
                                        4 - MOYENNE pour chaque type de jour de permanence (mardi jaune, vendredi rose, ...) 
                                            (1 à 6 lignes max)
                                    -->
                                    <?php displayRowsMoyenneParTypePermanence($perm_types, $fmt); ?>

                                    <!--
                                        5 - Calcul et affichage du total de CHAQUE JOUR de permanence
                                            (N lignes, autant que de permanences)
                                    -->
                                    <tr style="background-color:white; border:2px solid;">
                                        <td colspan='9' class='text-center'>TOTAL PAR PERMANENCE</td>
                                    </tr>

                                    <?php 
                                    foreach ($datas as $date => $data) {

                                        /* Cas où PERSONNE n'est venu
                                        * En fait, c'est une permanence qui n'a pas été traitée avec le logiciel, mais seulement sur papier
                                        * (c'est à dire, AVANT le 17/06/2022)
                                        * 
                                        * => dans ce cas, on ne compte pas ces permanences (car elles sont inutiles et en plus elles fausseraient la moyenne)
                                        */
                                        #dump($data['nb_familles_presentes']);
                                        if ($data['presence'] === 0) continue;

                                        # Date au format 'dmy' // 020722 for 02/07/22
                                        $perm_link = str_replace('/', '', $date); ?>

                                        <!-- Affichage 1 permanence -->
                                        <tr style="border: 2px solid;">                                            
    
                                            <td colspan='1' style='text-align:left;'><?= $this->Html->link($date, "Beneficiaires/Daily/$perm_link") . ' ' . $data['permanence']->colored ?></td>
                                            <!--
                                            <td colspan='2' class='text-center'><= $this->Html->link($date, "Beneficiaires/Daily/$perm_link") . ' ' . $data['permanence']->colored ?></td>
                                            <td style='text-align:left;'><= get_colored_permanence($data['permanence']) ?></td>
                                            <td style='text-align:left;'><= $data['permanence']->colored ?></td>
                                        -->
                                            <td style='text-align:left;'><?= get_colored_presence($data['presence']).' %' ?></td>
                                            <!--
                                            <td class='bg-grey'><= $data['cb'] ?>€</td>
                                            <td class='bg-grey'><= $data['especes'] ?>€</td>
                                            <td class='bg-grey'><strong><= $data['cb'] + $data['especes']?>€</strong></td>
                                            -->
                                            <td><?= $fmt->formatCurrency($data['cb'], "EUR") ?></td>
                                            <td><?= $fmt->formatCurrency($data['especes'], "EUR") ?></td>
                                            <td class='bg-grey'><?= $fmt->formatCurrency($data['cb']+$data['especes'], "EUR") ?></td>
                                        
                                            <td><?= $data['chq_ca'] ?> €</td>
                                            <td><?= $data['sol'] ?></td>
                                            <!--
                                            <td class='bg-grey'><strong><= $fmt->formatCurrency($data['total'], "EUR") ?></strong></td>
                                            -->
                                            <td>
                                                <?php if ($data['dette']) 
                                                { 
                                                    ?>
                                                    <i><strong><span style='color:red;'><?= $fmt->formatCurrency($data['dette'], "EUR")?></span></strong></i>
                                                    <?php 
                                                } 
                                                ?>
                                            </td>

                                        </tr>
                                        
                                        <?php
                                    } 

                                    # 6 - Pour finir, on affiche à nouveau les Titres
                                    displayRowHeaders();
                                    ?>


                                    <!-- Séparation des 2 sous-tableaux 
                                    <tr style="background-color: white; border: 2px solid;">
                                        <td colspan="10"></td>
                                    </tr>
                                    -->


                                    <!--
                                        Sous-tableau 2 - liste de la moyenne sur chaque TYPE de permanence 
                                        (MOYENNE de chaque colonne de la partie précédente)
                                    -->

                                    <!-- 
                                        2.a HEADERS	(pour rappel)
                                    <tr class='text-center' style='border:2px solid; font-size:large; background-color:aqua;' >                                    
                                        <th colspan="2">MOYENNE (par type de permanence)</th>
                                        <th class='px-1'>PRÉSENCE</th>

                                        <!--
                                        <th class='px-1 bg-grey'>CB</th>
                                        --
                                        <th class='px-1'>CB</th>
                                        <th class='px-1'>ESPÈCES</th>
                                        <th class='px-1' style='background-color:yellowgreen;'>TOTAL (réel)</th>
                                        
                                        <th class='px-1'>CHÈQUE CA</th>
                                        <th class='px-1'>SOL</th>
                                        <!--
                                        <th class='px-1' style='background-color:yellowgreen;'>TOTAL (net)</th>                                  
                                        --
                                        <th class='px-1'><i><span style='color:red;'>DETTE</span></i></th>
                                    </tr>
                                    -->

                                </tbody>

                            </table>
                            <?php endif; ?>

                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class='col'>
            <div class='card'>
                <div class='card-content'>
                    <div class='card-body'>
                    <p>
                        <h4><i data-feather='info'></i>Méthode de calcul</h4>
                        Total (réel) = CB + Espèces <BR>
                        <!--
                        Total de droite = Total réel + chèque CA<br/>
                        -->
                        <i>(les dettes sont juste là à titre indicatif, elles sont normalement déjà remboursées)</i>
                        </p>        
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    
</div>

<script>
    function submitForm(){
        document.getElementById("Dates").submit();
    }
</script>