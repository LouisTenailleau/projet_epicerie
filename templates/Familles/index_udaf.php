<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Personne[]|\Cake\Collection\CollectionInterface $personnes
 */
use App\Model\Entity\Famille;
use Cake\I18n\FrozenDate;
use Cake\I18n\FrozenTime;

/**
 * Variables set by Controller
 * @see \App\Controller\FamillesController => indexUdaf()
 */
#$filtreActif = $filtreActif;
$last_year = $last_year;
$personnes = $personnes;
$WITH_LINK = !isset($_GET['lienoff']);

$famille = new Famille();
$user = $this->request->getAttribute('identity') ?? null;
$now = FrozenTime::now();
?>

<div class="main-content container-fluid">
    <h3>Liste des foyers actifs sur l'année passée (<?=$last_year?>)</h3>

    <section class="section">

        <div class="card">
        
            <!-- ------  Lien vers Liste par permanence ------ -->
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="card-title">Foyers (<?= count($personnes) ?>)</h4>
                <?php if($user->can('viewDailyList',$famille)): ?>
                    <div><a href="/BeneficiairesUdaf">avec lien</a></div>
                    <div><a href="/BeneficiairesUdaf?lienoff">sans lien</a></div>
                    <div><a href="/Beneficiaires">Afficher au format MT31</a></div>
                    <div><a href="/Beneficiaires/Daily">Liste par permanence</a></div>
                <?php endif; ?>
            </div>
            
            <div class="card-body">

                <!-- Bouton "Ajouter une famille" -->
                <?php 
                /*
                echo $user->can('add',$famille) ? $this->Html->link(__('Ajouter une famille'), ['action' => 'creation'], ['class' => 'btn btn-danger']) : ''; 
                <br>
                */
                ?>

                <!-- ------  Filtres ------ -->
                <?php
                /*
                <form method="get" accept-charset="utf-8" action="/BeneficiairesUdaf" role="form" id='FormFilters'>
                    <div class="d-flex justify-content-center align-items-center"> 
                        <label class='text-nowrap mx-2'>Filtres :</label>
                        <div class="d-flex justify-content-center mx-2">
                            <?php
                            echo $this->Form->select('filters', [
                                    'Activité' => [
                                        'All' => 'Toutes',
                                        'Actifs' => 'Actives',
                                        'Inactifs' => 'Inactives'
                                    ],
                                    'NewOnly' => 'Nouvelles seulement',
                                    'SansContrats' => 'Sans Contrats',
                                    'ContratsTemp' => 'Contrats Temporaires (actifs)',
                                    'ContratsSusp' => 'Contrats Suspendus (actifs)',
                                ],
                                [
                                    'class' => 'form-select', 
                                    'value' => $filtreActif
                                ]
                            );
                            /* (ex code LT à virer)
                            switch($filtreActif){
                                case 'NewOnly':
                                    echo $this->Form->select('filters', [
                                        'Activité' => ['All' => 'Toutes', 'Actifs' => 'Actives', 'Inactifs' => 'Inactives'],
                                        'NewOnly' => 'Nouvelles seulement',
                                        'SansContrats' => 'Sans Contrats'
                                    ],
                                    [
                                        'class' => 'form-select', 
                                        'value' => 'NewOnly']
                                    ) ;
                                    break;
                                case 'SansContrats':
                                    echo $this->Form->select('filters',['Activité' => ['All' => 'Toutes','Actifs' => 'Actives','Inactifs' => 'Inactives'],'NewOnly' => 'Nouvelles seulement','SansContrats' => 'Sans Contrats'],['class' => 'form-select', 'value' => 'SansContrats']) ;
                                    break;
                                case 'Inactifs':
                                    echo $this->Form->select('filters',['Activité' => ['All' => 'Toutes','Actifs' => 'Actives','Inactifs' => 'Inactives'],'NewOnly' => 'Nouvelles seulement','SansContrats' => 'Sans Contrats'],['class' => 'form-select', 'value' => 'Inactifs']) ;
                                    break;
                                case 'Actifs':
                                    echo $this->Form->select('filters',['Activité' => ['All' => 'Toutes','Actifs' => 'Actives','Inactifs' => 'Inactives'],'NewOnly' => 'Nouvelles seulement','SansContrats' => 'Sans Contrats'],['class' => 'form-select', 'value' => 'Actifs']) ;
                                    break;
                                case 'All':
                                    echo $this->Form->select('filters',['Activité' => ['All' => 'Toutes','Actifs' => 'Actives','Inactifs' => 'Inactives'],'NewOnly' => 'Nouvelles seulement','SansContrats' => 'Sans Contrats'],['class' => 'form-select', 'value' => 'All']) ;
                                    break;
                            }
                            #/
                            ?>
                        </div>
                    </div>
                </form>
                */
                ?>

                <!-- Liste des emails des personnes filtrées -->
                <?php
                /*
                <div id='Liste_emails'>
                    <?php
                    if ($user->can('view',$famille)) {
                        $mailto = '';
                        $iter = new CachingIterator(new ArrayIterator($personnes));
                        foreach ($personnes as $p) {
                            if ($p->adresse_mail) {
                                $mailto .= $p->adresse_mail;
                                if ($iter->hasNext()) $mailto .= ',';
                            }
                        }
                        #if ($mailto) echo "<A HREF='mailto:$mailto'>Liste des emails des personnes sélectionnées (mailing list)</A>";
                        if ($mailto) echo $this->Html->link(
                            #__('Envoyer un mail à cette liste'), 
                            'Envoyer un mail à cette liste', 
                            "mailto:$mailto",
                            ['class' => 'btn btn-primary active float-left']
                        );                         
                    }
                    ?>
                </div>
                */
                ?>

                <!-- LISTE BÉNÉFICIAIRES POUR L'UDAF -->
                <?php
                /*
                $DOIT=false;
                #$DOIT=true;
                if ($DOIT) foreach ($personnes as $p) {
                    dump($p);
                    echo '<br>';
                }
                */
                ?>

                <table class='table table-striped' id="table2">
                    <thead>                    
                        <tr>
                                <th>Civ. Adhérent</th>
                                <th>Nom Adh</th>
                                <th>Prénom Adh</th>

                                <th>Civ. Conjoint</th>
                                <th>Nom Conjoint</th>
                                <th>Prénom Conjoint</th>

                                <!--
                                <th>Nb enfants</th>
                                -->
                                <th>Situation Familiale</th>

                                <th>Rue1</th>
                                <th>Rue2</th>
                                <th>Rue3</th>
                                <th>Code Postal</th>
                                <th>Ville</th>

                                <th>Suffrage Adhérent</th>
                                <th>Suffrage Conjoint</th>
                                <th>Nb tot enf</th>
                                <th>Nb enf maj</th>
                                <th>Nb enf min</th>
                                <th>Nb enf maj handicap</th>
                                <th>Nb enf maj morts pour la France</th>

                        </tr>
                    </thead> 
                    <tbody>    
                        <?php
                        #$WITH_LINK=true;
                        #$WITH_LINK=false;
                        foreach ($personnes as $a) {
                            #debug($a);
                            #unset($a->nom);
                            ?>
                            <tr>
                                
                                <!-- Principal Adherent $a -->

                                <td> <?= $a->sexe=='H' ? 'M.' : 'MME' ?> </td>

                                <?php
                                $nom = $a->nom;
                                $prenom = $a->prenom;
                                if ($WITH_LINK) {
                                    $nom = $this->Html->link($nom, 
                                        ['controller' => 'Familles', 'action' => 'view', $a->famille->id]
                                    );
                                    $prenom = $this->Html->link($prenom, 
                                        ['controller' => 'Familles', 'action' => 'view', $a->famille->id]
                                    );
                                }
                                ?>
                                <td><?=$nom?></td>
                                <td><?=$prenom?></td>
                                
                                <!-- Conjoint (si existe) -->

                                <?php
                                unset($c_nom); unset($c_prenom); unset($c_sexe);
                                $a_has_conjoint = false;
                                foreach ($a->famille->personnes as $c) if ($c->lien->nom == "conjoint") {
                                    $a_has_conjoint = true;
                                    $c_sexe = $c->sexe=='H'?'M.':'MME';
                                    $c_nom = $c->nom;
                                    $c_prenom = $c->prenom;
                                    break;
                                }
                                ?>

                                <td> <?= $c_sexe ?? '' ?> </td>
                                
                                <td> <?= $c_nom ?? '' ?> </td>
                                
                                <td> <?= $c_prenom ?? '' ?> </td>

                                <!-- 
                                    Situation familiale : 
                                        V=Veuf/veuve, 
                                        P=Monoparentale, 
                                        M=Marié, 
                                        D=Divorcé, 
                                        C=Célibataire, 
                                        A=Pacsé, 
                                        B=Concubin                                    

                                        <td> <= $a->situationfam->nom ?? '' ?> </td>
                                -->
                                <td> <?= $a->situationfam->short ?? '' ?> </td>
                                <?php
                                $nb_enf = 0;
                                #$a_situation = 'M';
                                foreach ($a->famille->personnes as $p) if ($p->lien->nom == "enfant") $nb_enf++;
                                /*
                                if (! $a_has_conjoint) {
                                    $a_situation = $nb_enf>0 ? 'P' : 'C';
                                }
                                ?>
                                <!-- <td> <= count($a->famille->personnes) ?> </td> -->
                                <!-- <td> <= $nb_enf ?> </td> -->
                                <td> <?= $a_situation ?> </td>
                                */
                                ?>

                                <!-- Adresse -->
                                <td> <?= $a->famille->adresse ?> </td>
                                <td> </td>
                                <td> </td>
                                <td> <?= $a->famille->code_postal ?> </td>
                                <td> <?= $a->famille->ville ?> </td>

                                <!-- Suffrages -->
                                <!--
                                <td> <= $a_situation=='C' ? 0 : 1 ?> </td>
                                <td> <= $a->situationfam->nom=='Célibataire' ? 0 : 1 ?> </td>
                                -->
                                <td> <?= isset($a->situationfam) ? ($a->situationfam->short=='C'?0:1) : 0 ?> </td>
                                <td> <?= $a_has_conjoint ? 1 : 0 ?> </td>

                                <!-- Enfants -->
                                <td> <?= $nb_enf ?> </td>
                                <?php
                                $nb_mineurs = 0;
                                $nb_majeurs = 0;
                                foreach ($a->famille->personnes as $p) if ($p->lien->nom == "enfant") {
                                    $age = 15; # mineur par défaut
                                    if ($p->date_naissance) {
                                        $age = FrozenDate::now()->diff($p->date_naissance)->y;
                                    }
                                    if ($age<18) $nb_mineurs++;
                                    else $nb_majeurs++;
                                }
                                ?>
                                <td> <?= $nb_majeurs ?> </td>
                                <td> <?= $nb_mineurs ?> </td>
                                <td> <?= 0 ?> </td>
                                <td> <?= 0 ?> </td>

                            </tr>
                            <?php
                        }
                        ?>
                    </tbody>    
                </table>


                <!-- TABLEAU des bénéficiaires (liste) -->

            </div> <!-- card-body -->

        </div>
    </section>
</div>
<script>
    document.getElementById('FormFilters').addEventListener("change", function() {
        document.getElementById('FormFilters').submit();
    });
</script>
<?php
echo $this->Html->script('/bootstrap_template/vendors/simple-datatables/simple-datatables');
echo $this->Html->script('/bootstrap_template/js/vendors.js');
?>