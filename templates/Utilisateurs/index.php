<?php
use Cake\I18n\FrozenDate;

/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Utilisateur[]|\Cake\Collection\CollectionInterface $utilisateurs
 * 
 */

use App\Model\Entity\Utilisateur;

// from controller src/Controller/UtilisateursController:index()
$utilisateurs = $utilisateurs;
$filtreActif = $filtreActif;
$FORMAT_UDAF = isset($_GET['udaf']);

$user = $this->request->getAttribute('identity') ?? null;
$utilisateur = new Utilisateur();
?>


<div class="main-content container-fluid">
    <div class="card">

        <div class="card-content">
            
            <div class="card-header d-flex justify-content-between align-items-center">
                <!--
                <h4 class="card-title">Liste des membres et bénévoles (<= count($utilisateurs) ?>)</h4>
                --> 
                <h4 class="card-title">Liste des membres et bénévoles (<?= $utilisateurs->count() ?>)</h4>
                <!-- ------  Lien vers format UDAF ------ -->
                <?php #if($user->can('viewDailyList',$famille)): 
                    if ($FORMAT_UDAF) { ?>
                        <div><a href="/Utilisateurs">Afficher au format MT31</a></div>
                    <?php
                    }
                    else { ?>
                        <div><a href="/Utilisateurs?filters=Actifs_Membres&udaf">Afficher au format UDAF</a></div>
                    <?php
                    }
                    ?>
                    <!--
                    <div><a href="/Utilisateurs">avec lien</a></div>
                    <div><a href="/Utilisateurs?lienoff">sans lien</a></div>
                    -->
                    
                <?php #endif; ?>
            </div>

            <div class="card-body">
                
                <!-- BOUTON Nouveau membre -->
                <?php echo $user->can('add', $utilisateur) ? $this->Html->link(
                        __('Nouveau membre/bénévole'), 
                        ['action' => 'add'], 
                        ['class' => 'btn btn-danger active float-right']
                    )
                    :'';
                ?>

                <!-- FILTRES -->
                <form method="get" accept-charset="utf-8" action="/Utilisateurs" role="form" id='FormFilters'>
                    <div class="d-flex justify-content-center align-items-center"> 
                        <label class='text-nowrap mx-2'>Filtres :</label>
                        <div class="d-flex justify-content-center">
                            <?= $this->Form->select(
                                'filters',
                                [
                                    #'Activité' => [
                                    'All' => 'Tous',
                                    'Inactifs' => 'Inactifs',
                                    'Actifs' => 'Actifs',
                                    'Répartition des actifs :' => [
                                        'Actifs_Benevoles' => 'Bénévoles',
                                        'Actifs_Membres' => 'Membres',
                                        'Actifs_Salaries' => 'Salariés',
                                        'Actifs_Civiques' => 'Services Civiques',
                                        'Actifs_Stagiaires' => 'Stagiaires',
                                        'Actifs_Benevoles_et_Membres' => 'Bénévoles et Membres',
                                        'Actifs_ni_Benevoles_ni_Membres' => 'ni Bénévoles ni Membres',
                                        'Actifs_Anniversaires' => 'Anniversaires du mois',
                                    ]
                                ],
                                [
                                    'class' => 'form-select', 
                                    'value' => $filtreActif
                                ]
                            ); 
                            ?>
                        </div>
                    </div>
                </form>

                <!-- BOUTON Envoyer un mail à la liste -->
                <div id='Liste_emails'>
                    <?php
                    if ($user->can('add',$utilisateur)) {
                        $mailto = '';
                        #$personnes = $utilisateurs->toArray();
                        $personnes = $utilisateurs->toList();
                        #dump($personnes);
                        $iter = new CachingIterator(new ArrayIterator($personnes));                        
                        foreach ($personnes as $p) {
                            if ($p->email) {
                                $mailto .= $p->email;
                                #if ($p->nom != $utilisateurs->last()->nom) $mailto .= ',';
                                if ($iter->hasNext()) $mailto .= ',';
                            }
                        }
                        if ($mailto) echo $this->Html->link(
                            #__('Envoyer un mail à cette liste'), 
                            'Envoyer un mail à cette liste', 
                            "mailto:$mailto",
                            ['class' => 'btn btn-primary active float-left']
                        ); 
                        #echo "<A HREF='mailto:$mailto'>Liste des emails des personnes sélectionnées (mailing list)</A>";
                    }
                    ?>
                </div>


                <!-- TABLEAU DES PERSONNES (LISTE) -->

                <table class='table table-striped' id="table2">

                    <thead>
                        <tr>
                            <!--
                            <th data-sortable="true" >Civ.</th>
                            <th data-sortable="true" >Prénom nom</th>
                            -->
                            <?php if ($FORMAT_UDAF) { ?> <th data-sortable="true" >Civ. Adhérent</th> <?php } ?>
                            <th data-sortable="true" >Nom</th>
                            <th data-sortable="true" >Prénom</th>
                            
                            <?php if ($FORMAT_UDAF) { ?>
                                <th>Civ. Conjoint</th>
                                <th>Nom Conjoint</th>
                                <th>Prénom Conjoint</th>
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
                            <?php 
                            }
                            else {
                            ?>
                                <th data-sortable="true" >Téléphone</th>
                                <th data-sortable="true" >Email</th>
                                <th data-sortable="true" >Rôle</th>
                                <th data-sortable="true" >Equipe</th>
                                <th data-type="date" data-format="DD/MM/YY">Date d'entrée</th>
                                <th data-sortable="true">Anniv (MM-JJ)</th>
                            <?php }?>
                        </tr>
                    </thead>
                    
                    <tbody>
                        <?php
                        foreach ($utilisateurs as $utilisateur): 
                            #debug($utilisateur);
                            $jour_naiss = $utilisateur->date_naissance ? $utilisateur->date_naissance->format('m-d') : '';
                            $nom = $utilisateur->nom;
                            $prenom = $utilisateur->prenom;
                            if (!$FORMAT_UDAF) {
                                $nom = $this->Html->link($nom, ['action' => 'view', $utilisateur->id]);
                                $prenom = $this->Html->link($prenom, ['action' => 'view', $utilisateur->id]);
                            }
                            ?>

                            <tr>
    
                                <?php if ($FORMAT_UDAF) { #Civ. ?> <td></td> <?php } ?>

                                <!--
                                <td><= $utilisateur->sexe ?></td>
                                <td><= $this->Html->link($utilisateur->prenom.' '.$utilisateur->nom, ['action' => 'view', $utilisateur->id]) ?></td>
                                <td><= $this->Html->link($utilisateur->nom, ['action' => 'view', $utilisateur->id]) ?></td>
                                <td><= $this->Html->link($utilisateur->prenom, ['action' => 'view', $utilisateur->id]) ?></td>
                                -->
                                <td><?=$nom?></td>
                                <td><?=$prenom?></td>

                                <?php if ($FORMAT_UDAF) { ?>
                                    <td><? #Civ. Conjoint ?></td>
                                    <td><? #Nom Conjoint ?> </td>
                                    <td><? #Prénom Conjoint ?></td>
                                    <td><? #Situation Familiale ?></td>
                                    <td><?= $utilisateur->adresse ?></td>
                                    <td><? #Rue2 ?></td>
                                    <td><? #Rue3 ?></td>
                                    <td><?= $utilisateur->code_postal ?></td>
                                    <td><?= $utilisateur->ville ?></td>

                                    <td><? #Suffrage Adhérent ?></td>
                                    <td><? #Suffrage Conjoint ?></td>
                                    <td><? #Nb tot enf ?></td>
                                    <td><? #Nb enf maj ?></td>
                                    <td><? #Nb enf min ?></td>
                                    <td><? #Nb enf maj handicap ?></td>
                                    <td><? #Nb enf maj morts pour la France ?></td>

                                <?php 
                                }
                                else { ?>                                
                                    <td><?= h($utilisateur->telephone) ?></td>     
                                    <td><?= isset($utilisateur->email) ? $this->Html->link($utilisateur->email,"mailto:$utilisateur->email") : ''?></td>
                                    <td><?= $utilisateur->has('role') ? $this->Html->link($utilisateur->role->nom_visible, ['controller' => 'Roles', 'action' => 'view', $utilisateur->role->id]) : '' ?></td>
                                    <td><?= $utilisateur->has('role') && $utilisateur->role->has('equipe') ? $this->Html->link($utilisateur->role->equipe->nom, ['controller' => 'Equipes', 'action' => 'view', $utilisateur->role->equipe->id]) : '' ?></td>
                                    
                                    <td>
                                    <?php
                                        $date_entree = new FrozenDate($utilisateur->date_entree);
                                        echo $date_entree->format('d/m/Y');
                                    ?>
                                    </td>

                                    <td><?= h($jour_naiss) ?></td>
                                <?php } ?>

                                <!--<td class="actions">
                                    <= $this->Html->link(__('Edit'), ['action' => 'edit', $utilisateur->id]) ?>
                                    <= $this->Form->postLink(__('Delete'), ['action' => 'delete', $utilisateur->id], ['confirm' => __('Are you sure you want to delete # {0}?', $utilisateur->id)]) ?>
                                </td>-->
                            </tr>
                        <?php 
                        endforeach; 
                        ?>
                    </tbody>
                
                </table>
            </div>
        </div>
    </div>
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