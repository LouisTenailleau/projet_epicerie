<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Personne[]|\Cake\Collection\CollectionInterface $personnes
 */

use App\Model\Entity\Famille;
use Cake\I18n\FrozenTime;

/**
 * Variables set by Controller
 * @see \App\Controller\FamillesController => index()
 */
$filtreActif = $filtreActif;
$personnes = $personnes;
#debug($personnes);


$famille = new Famille();
$user = $this->request->getAttribute('identity') ?? null;
$now = FrozenTime::now();
?>

<div class="main-content container-fluid">
    <h3>Liste des foyers</h3>

    <section class="section">

        <div class="card">
        
            <!-- ------  Lien vers Liste par permanence ------ -->
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="card-title">Foyers (<?= count($personnes) ?>)</h4>
                <?php if($user->can('viewDailyList',$famille)): ?>
                    <div><a href="/BeneficiairesUdaf">Afficher au format UDAF</a></div>
                    <div><a href="/Beneficiaires/Daily">Liste par permanence</a></div>
                <?php endif; ?>
            </div>
            
            <div class="card-body">

                <!-- Bouton "Ajouter une famille" -->
                <?= $user->can('add',$famille) ? $this->Html->link(__('Ajouter un foyer'), ['action' => 'creation'], ['class' => 'btn btn-danger']) : '' ?><br>

                <!-- ------  Filtres ------ -->
                <form method="get" accept-charset="utf-8" action="/Beneficiaires" role="form" id='FormFilters'>
                    <div class="d-flex justify-content-center align-items-center"> 
                        <label class='text-nowrap mx-2'>Filtres :</label>
                        <div class="d-flex justify-content-center mx-2">
                            <?php
                            echo $this->Form->select('filters', [
                                    #'Activité' => [
                                    'All' => 'Toutes',
                                    'Actifs' => 'Actives',
                                    'Inactifs' => 'Inactives',
                                    #],
                                    'NewOnly' => "Nouvelles seulement (moins d'1 mois)",
                                    'SansContrats' => 'Sans Contrats',
                                    'ContratsTemp' => 'Contrats Temporaires (actifs)',
                                    'ContratsSusp' => 'Contrats Suspendus (actifs)',
                                    'Etudiants' => 'Etudiants (actifs)',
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
                            */
                            ?>
                        </div>
                    </div>
                </form>

                <!-- Liste des emails des personnes filtrées -->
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

                <!-- TABLEAU des bénéficiaires (liste) -->

                <table class='table table-striped' id="table2">
                    <thead>
                        <tr>
                            <th>Nom</th>
                            <th>Téléphone</th>
                            <th>Adresse email</th>
                            <th>Adresse</th>
                            <th>Nationalité</th>
                            <th>Situation famille</th>
                            <th>Situation pro</th>
                            <!-- 
                                <th>Jour Anniv</th>
                            -->
                            <th data-type="date" data-format="DD/MM/YY">Date début</th>
                            <th data-type="date" data-format="DD/MM/YY">Date fin</th>
                            <th>Permanence</th>
                            <th>Type d'achat</th>
                            <th>Frais de dossier</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($personnes as $personne): 
                        #$jour_naiss = $personne->date_naissance ? $personne->date_naissance->format('m-d') : '';?>
                        <tr>
                            <td><?= isset($personne->nom) && isset($personne->prenom) ? $this->Html->link($personne->nom.' '.$personne->prenom, ['controller' => 'Familles', 'action' => 'view', $personne->famille->id]) : 'none'?></td>
                            <td><?= h($personne->num_portable)?></td>
                            <td><?= isset($personne->adresse_mail) ? $this->Html->link($personne->adresse_mail,"mailto:$personne->adresse_mail") : ''?></td>                       
                            
                            <!-- ADRESSE -->
                            <td>
                                <?= h($personne->famille->adresse) ?><BR>
                                <?= h($personne->famille->complement_adresse) ?><BR>
                                <?= h($personne->famille->code_postal).' '.h($personne->famille->ville) ?>
                            </td>

                            <td><?= h($personne->famille->nationalite)?></td>

                            <td><?= h($personne->situationfam->nom??'')?></td>
                            <td><?= h($personne->situationpro->nom??'')?></td>

                            <!--
                            <td><= h(($personne->date_naissance))?></td>
                            <td><= h($jour_naiss)?></td>
                        -->

                            <td><?= isset($personne->famille->contrats[0]->date_debut) ? $personne->famille->contrats[0]->date_debut->format('d/m/y') : '' ?></td>
                            <td><?php
                                if(isset($personne->famille->contrats[0]->date_fin)){
                                    $time = new FrozenTime($personne->famille->contrats[0]->date_fin);
                                    if($time->isWithinNext('4 weeks') || $time->isToday()){
                                        echo "<span class='badge bg-warning'>".$personne->famille->contrats[0]->date_fin->format('d/m/y')."</span>";
                                    }else if($time->isPast()){
                                        echo "<span class='badge bg-danger'>".$personne->famille->contrats[0]->date_fin->format('d/m/y')."</span>";
                                    }else{
                                        echo "<span class='badge bg-success'>".$personne->famille->contrats[0]->date_fin->format('d/m/y')."</span>";
                                    }
                                }?>
                            </td>
                            <td>
                                <?= (isset($personne->famille->contrats[0]->permanence) && isset($personne->famille->contrats[0]->horaire)) ? $personne->famille->contrats[0]->permanence->nom.' '.$personne->famille->contrats[0]->permanence->couleur.' : '. $personne->famille->contrats[0]->horaire->heure_debut->format('H') . 'H-' . $personne->famille->contrats[0]->horaire->heure_fin->format('H') . 'H' : '' ?>
                            </td>
                            <td><?= isset($personne->famille->contrats[0]->transaction) ? $personne->famille->contrats[0]->transaction->type : '' ?></td>
                            <td><?= isset($personne->famille->contrats[0]) ? (($personne->famille->contrats[0]->frais_paid ? "Payé" : 'Non payé')) : '' ?></td>

                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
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