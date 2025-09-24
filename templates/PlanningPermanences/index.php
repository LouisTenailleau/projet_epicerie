<?php
use App\Model\Entity\PlanningPermanence;
use Cake\I18n\FrozenDate;

$planning = new PlanningPermanence();
$user = $this->request->getAttribute('identity') ?? null;
?>

<div class="d-flex justify-content-center align-items-center"> 
    <h1>Planning annuel des permanences</h1>
</div>

<div class='main-content container-fluid'>

    <div class='card'>
        
        <!-- HEADER - Boutons et liens -->
        <div class="card-header mb-0">
            
            <!-- Jours de fermeture -->
            <div class="d-flex justify-content-end align-items-center">
                <?php if($user->can('config',$planning)): ?>
                    <a href="/Planning/Config">Jours de fermeture</a>
                <?php endif; ?>
            </div>
            
            <!-- Boutons Années N-1, N, N+1 -->
            <div class="d-flex justify-content-center align-items-center">
                <ul class="pagination pagination-primary">
                    <li class="page-item"><a class="page-link" href="<?= $pfAnnee == $arrayAnneesPossibles[0] ? '#' : "/Planning/".strval($pfAnnee - 1) ?>">
                        <span aria-hidden="true"><i data-feather="chevron-left"></i></span>
                    </a></li>
                    <?php if($pfAnnee == $arrayAnneesPossibles[0]):?>
                        <li class="page-item active"><a class="page-link" href="#"><?= $pfAnnee.' - '.strval($pfAnnee+1) ?></a></li>
                        <li class="page-item"><a class="page-link" href="/Planning/2022"><?= strval($pfAnnee+1).' - '.strval($pfAnnee+2) ?></a></li>
                        <li class="page-item"><a class="page-link" href="/Planning/2023"><?= strval($pfAnnee+2).' - '.strval($pfAnnee+3) ?></a></li>
                    <?php elseif($pfAnnee == $arrayAnneesPossibles[count($arrayAnneesPossibles)-1]): ?>
                        <li class="page-item"><a class="page-link" href="/Planning/<?= strval($pfAnnee-2) ?>"><?= strval($pfAnnee-2).' - '.strval($pfAnnee-1) ?></a></li>
                        <li class="page-item"><a class="page-link" href="/Planning/<?= strval($pfAnnee-1) ?>"><?= strval($pfAnnee-1).' - '.strval($pfAnnee) ?></a></li>
                        <li class="page-item active"><a class="page-link" href="<?= strval($pfAnnee-1) ?>"><?= strval($pfAnnee).' - '.strval($pfAnnee+1) ?></a></li>
                    <?php else: ?>
                        <li class="page-item"><a class="page-link" href="/Planning/<?= strval($pfAnnee-1) ?>"><?= strval($pfAnnee-1).' - '.strval($pfAnnee) ?></a></li>
                        <li class="page-item active"><a class="page-link" href="/Planning/<?= strval($pfAnnee) ?>"><?= strval($pfAnnee).' - '.strval($pfAnnee+1) ?></a></li>
                        <li class="page-item"><a class="page-link" href="/Planning/<?= strval($pfAnnee+1) ?>"><?= strval($pfAnnee+1).' - '.strval($pfAnnee+2) ?></a></li>
                    <?php endif; ?>
                    <li class="page-item"><a class="page-link" href="<?= $pfAnnee == $arrayAnneesPossibles[count($arrayAnneesPossibles)-1] ? '#' : "/Planning/".strval($pfAnnee+1) ?>">
                        <span aria-hidden="true"><i data-feather="chevron-right"></i></span>
                    </a></li>
                </ul>
            </div>

        </div>

        <!-- Table Planning -->
        <div class='card-content'>

            <div class='card-body'>

                <div class='table-responsive'>

                    <table class='table mb-0 table-bordered'>

                        <!-- Affichage de 12 MOIS, de septembre N-1 à aout N -->
                        <thead>
                            <tr>
                                <?php 
                                $today = FrozenDate::now();
                                $current_month = $today->format('m');
                                // On commence au 1er septembre
                                $dateMois = (new FrozenDate($pfAnnee.'-01-01'))->addMonth(8);
                                for($m=1; $m<=12; $m++): // Affiche les 12 mois à partir de Septembre
                                    $th_class = "px-1 text-center";
                                    // Si mois en cours => en rouge
                                    if ($dateMois->format('m') == $current_month) $th_class .= " text-red";
                                    echo "<th class='".$th_class."'>" . $arrayMois[$dateMois->format('n')].'-'.$dateMois->format('y') . "</th>";
                                    # Mois suivant
                                    $dateMois = $dateMois->addMonth();
                                endfor;
                                ?>
                            </tr>
                        </thead>

                        <!-- Affichage de chaque ligne (1 jour), jusqu'à 31 lignes maxi (mois complet) -->
                        <tbody>

                            <!-- Pour chaque LIGNE $j (JOUR du mois de 1 à 31 max) : --> 
                            <?php for($j=1; $j<=31; $j++): ?>

                                <!-- 1 ligne (1 jour, pour tous les mois) -->
                                <tr>

                                    <!-- Pour chaque COLONNE $m (MOIS sept-N-1 à aout-N) --> 
                                    <?php for($m = 9; $m <= 9+12-1; $m++): // Affiche les jours (9 à 20)
                                        
                                        // Affiche 1 cellule de la ligne (jour en cours du mois en cours)
                                        // <TD>
                                        
                                        // Structure générale de la cellule TD :
                                        // <TD class=...> <a href='...'> content </a> </TD>
                                        // <TD class=$TD_class> $TD_href_start $TD_content $TD_href_stop </TD>

                                        // Par défaut, case de couleur grise pour un jour qui n'existe pas (ex: 30 février)
                                        $TD_class = "px-0 py-0 bg-grey";
                                        // Par défaut, TD vide (sans contenu)
                                        $TD_href_start='';
                                        $TD_content = '';
                                        $TD_href_stop='';
                                        
                                        //$date = (new FrozenDate($pfAnnee.'-0-'.$j))->addMonths($m);
                                        $date = (new FrozenDate($pfAnnee.'-01-'.$j))->addMonths($m-1);
                                        //$m > 12 ? $mois = $m-12 : $mois = $m;
                                        $mois = $m > 12 ? $m-12 : $m;
                                        
                                        // Si ce jour $j existe bien pour ce mois $m 
                                        // (permet de stopper à 28,29,30 si moins de 31 jours dans le mois)
                                        if ($date->format('j') == $j):
                                            
                                            $TD_class = "px-1 py-0 text-nowrap ";
                                            // Si today => mettre jour en rouge -->
                                            if ($date == $today) $TD_class .= "text-red ";

                                            // Si la date est une permanence
                                            if (isset($arrayPlanningPermanences[$date->format('Y-m-d')])):
                                                
                                                // si Congé (jour de fermeture) => pas de lien
                                                if (! isset($arrayPlanningPermanences[$date->format('Y-m-d')]->permanence->couleur) ): 
                                                    $TD_class .= $couleurBackground['NULL'];
                                                
                                                // Si la permanence n'est pas un congé => on met un lien vers la permanence
                                                else:
                                                    $TD_class .= $couleurBackground[$arrayPlanningPermanences[$date->format('Y-m-d')]->permanence->couleur];
                                                    $TD_href_start = "<a href='/Beneficiaires/Daily/".$date->format('dmy')."' class='";
                                                    // Si today => mettre jour en rouge -->
                                                    $TD_href_start .= $date==$today ? "text-red" : "text-gray-700";
                                                    $TD_href_start .= "'>";
                                                    $TD_href_stop = "</a>";
                                                
                                                endif;
                                            
                                            endif; // Si permanence

                                            // Affichage du nom du jour + numéro (ex: Vendredi 18)-->
                                            $TD_content = "
                                            <div class='row'>
                                                <div class='align-content-lg-start col-8'>"
                                                    .$arrayJours[$date->format('D')]."
                                                </div>
                                                <div class='align-content-lg-end col-4'>"
                                                    .$date->format('j')."
                                                </div>
                                            </div>
                                            ";

                                        endif; // si ce jour existe
                                             
                                        // <TD>
                                        echo "<TD class='$TD_class'>";
                                            echo $TD_href_start.$TD_content.$TD_href_stop;
                                        echo "</TD>";
                                        ?> 

                                    <?php endfor; ?> <!-- COLONNE (mois) -->

                                </TR>

                            <?php endfor; ?> <!-- LIGNE (jour) -->
                        </tbody>

                    </table>
                </div>
            </div>
        </div>
    </div>
</div>