<?php
declare(strict_types=1);

namespace App\Controller;

use Etat;
#use App\Model\Entity\Etat;
use App\Model\Entity\Utilisateur;
use Cake\Collection\Collection;
use Cake\I18n\FrozenDate;

/**
 * Rapports Controller
 */
class RapportsController extends AppController
{

    private function _getPeriod() : array {
        //CONFIG
        $this->request->allowMethod(['GET','POST']);

        $user = $this->request->getAttribute('identity') ?? null;
        $this->Authorization->authorize(new Utilisateur(),'indexRapports');   

        //MAIN
        $prev_next = $this->request->getData()["prev-next"] ?? null;
        $dateDebut = $this->request->getData()["date_debut"] ?? null;
        $dateDebut = !isset($dateDebut) ? FrozenDate::now()->startOfMonth() : FrozenDate::createFromFormat('Y-m-d',$dateDebut);
        $dateFin = $this->request->getData()["date_fin"] ?? null;
        $dateFin = !isset($dateFin) ? FrozenDate::now()->endOfMonth() : FrozenDate::createFromFormat('Y-m-d',$dateFin);
        if ($dateDebut > $dateFin){
            $this->Flash->warning("<i data-feather='alert-circle'></i> Erreur : Veuillez saisir un intervalle valide.",['escape' => false]);
            return $this->redirect('/Rapports');
        }
        # Bouton PREV ou NEXT clicked ?
        #$prev_next = $this->request->getData()["prev-next"];
        if ( $prev_next ) {
            #dump($prev_next);
            $add_month = ($prev_next=='PREV') ? -1 : 1;
            $dateDebut = $dateDebut->addMonth($add_month);
            # Date fin : on passe au mois précédent ou suivant, mais à la FIN du mois (pour avoir un mois complet par défaut)
            $dateFin = $dateFin->addMonth($add_month)->endOfMonth();
        }

        # (EP 2023 05) 
        # Ca n'a pas de sens de faire des stats sur le futur, ou même sur TODAY (il faut que la journée d'ajourd'hui soit terminée)
        # => Si la période atteint le PRÉSENT ou le FUTUR, corriger les dates pour les ramener au PASSÉ : 
        # => [Début du mois en cours - HIER]
        if ($dateDebut >= $this->TODAY) $dateDebut = FrozenDate::now()->startOfMonth();
        if ($dateFin >= $this->TODAY) $dateFin = FrozenDate::now()->subDay();

        return [$prev_next, $dateDebut, $dateFin];
    }


    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     * @see \templates\Rapports\index.php
     */
    public function index() {

        list($prev_next, $dateDebut, $dateFin) = $this->_getPeriod();

        /*
        //CONFIG
        $this->request->allowMethod(['GET','POST']);

        $user = $this->request->getAttribute('identity') ?? null;
        $this->Authorization->authorize(new Utilisateur(),'indexRapports');   

        //MAIN
        $prev_next = $this->request->getData()["prev-next"] ?? null;
        $dateDebut = $this->request->getData()["date_debut"] ?? null;
        $dateDebut = !isset($dateDebut) ? FrozenDate::now()->startOfMonth() : FrozenDate::createFromFormat('Y-m-d',$dateDebut);
        $dateFin = $this->request->getData()["date_fin"] ?? null;
        $dateFin = !isset($dateFin) ? FrozenDate::now()->endOfMonth() : FrozenDate::createFromFormat('Y-m-d',$dateFin);
        if($dateDebut > $dateFin){
            $this->Flash->warning("<i data-feather='alert-circle'></i> Erreur : Veuillez saisir un intervalle valide.",['escape' => false]);
            return $this->redirect('/Rapports');
        }
        # Bouton PREV ou NEXT clicked ?
        #$prev_next = $this->request->getData()["prev-next"];
        if ( $prev_next ) {
            #dump($prev_next);
            $add_month = ($prev_next=='PREV') ? -1 : 1;
            $dateDebut = $dateDebut->addMonth($add_month);
            $dateFin = $dateFin->addMonth($add_month);
        }
        */


        // Calcul des familles
        // Step 1 : On trouve les contrats actifs sur la période
        $famillesIdsActives = $this->getTableLocator()->get('Contrats')->find('list',['keyField' => 'id','valueField' => 'famille_id'])
            ->where([
                'date_fin >=' => $dateDebut,
                'date_debut <=' => $dateFin, 
            ])
            ->toArray();
        $famillesActives = $this->getTableLocator()->get('Familles')->find()
            ->where(['id IN' => $famillesIdsActives])
            ->contain([
                'Personnes',
                'Personnes.Liens',
                'Contrats' => function ($q) use ($dateDebut,$dateFin) {
                    return $q->where([
                        'Contrats.date_fin >=' => $dateDebut,
                        'Contrats.date_debut <=' => $dateFin, ]);
                },
                'Contrats.Transactions'])
            ->all();
        #debug($famillesActives);

        // Step 1.1 : On filtre les familles par achats et colis
        $famillesAchats = $famillesActives->filter(function ($famille, $key) {
            foreach($famille->contrats as $contrat)
                if ($contrat->transaction->type == 'achat') return true;
            return false;
        });
        $famillesColis = $famillesActives->filter(function ($famille, $key) {
            foreach($famille->contrats as $contrat)
                if ($contrat->transaction->type == 'colis') return true;
            return false;
        });
        $famillesColisEtAchats = $famillesActives->filter(function ($famille, $key) {
            $contratAchat = false;
            $contratColis = false;
            foreach ($famille->contrats as $contrat) {
                if ($contrat->transaction->type == 'colis') $contratColis = true;
                if ($contrat->transaction->type == 'achat') $contratAchat = true;
                if ($contratAchat && $contratColis) return true;
            }
            return false;
        });
        #dump($famillesAchats->count());
        # MAintenant on enlève de familllesAchats les familles qui ont aussi un contrat "colis"
        $famillesAchats = $famillesAchats->filter(function ($famille, $key) {
            $contratAchat = false;
            $contratColis = false;
            foreach ($famille->contrats as $contrat) {
                if ($contrat->transaction->type == 'colis') $contratColis = true;
                if ($contrat->transaction->type == 'achat') $contratAchat = true;
                if ($contratAchat && $contratColis) return false;
            }
            return true;
        });
        #dump($famillesAchats->count());

        // Calcul des visites
        // Step 2 : On calcule les visites
        $visites = $this->getTableLocator()->get('EpicerieVisites')->find()
            ->where([
                'EpicerieVisites.planning_permanence_date >=' => $dateDebut,
                'EpicerieVisites.planning_permanence_date <=' => $dateFin,
            ])
            ->contain([
                'Contrats',
                'Contrats.Transactions',
                'Contrats.Familles',
                'Contrats.Familles.Personnes',
                'Contrats.Familles.Personnes.Liens'
            ])
            ->all();

        // Répartition selon différents critères
        $visitesPresents = $visites->filter(
            function ($visite, $key) {
                return !in_array($visite->etat,[Etat::Absent,Etat::Excuse]);
            }
        );
        $visitesAbsents = $visites->filter(function ($visite, $key) {
            return $visite->etat == Etat::Absent;
        });
        $visitesExcuses = $visites->filter(function ($visite, $key) {
            return $visite->etat == Etat::Excuse;
        });

        /*
        $visitesColis = $visites->filter(function ($visite, $key) {
            return $visite->contrat->transaction->type === 'colis' && !in_array($visite->etat,[Etat::Absent,Etat::Excuse]);
        });
        $visitesAchats = $visites->filter(function ($visite, $key) {
            return $visite->contrat->transaction->type === 'achat'&& !in_array($visite->etat,[Etat::Absent,Etat::Excuse]);
        });
        */
        $visitesColis = $visitesPresents->filter(function ($visite, $key) {
            return $visite->contrat->transaction->type === 'colis';
        });
        $visitesAchats = $visitesPresents->filter(function ($visite, $key) {
            return $visite->contrat->transaction->type === 'achat';
        });
        

        //Calculs et affichage
        $this->_calculate(
            $dateDebut,
            $dateFin,
            $famillesActives,
            $visites,
            $visitesColis,
            $visitesAchats,
            $visitesAbsents,
            $visitesExcuses,
            $famillesAchats,
            $famillesColis,
            $famillesColisEtAchats
        );
    }

    private function _calculate($dateDebut, $dateFin, $famillesActives, $visites, $visitesColis,
        $visitesAchats, $visitesAbsents, $visitesExcuses, $famillesAchats, $famillesColis, $famillesColisEtAchats) {

        /*
        ATTENTION

        debug($famillesAchats);
        => donne seulement ce résultat
        object(Cake\Collection\Iterator\FilterIterator) id:0 {
        'count' => (int) 165
        }

        alors que
        dump($famillesAchats);
        => donne la liste des familles filtrées
        */


        #
        #       I - CALCULS
        #

        #
        # A - FOYERS
        #

        /* LT

        $nombrePersonne = 0;
        $femmes = 0;
        $hommes = 0;
        $tranche1 = 0;
        $tranche2 = 0;
        $tranche3 = 0;
        $tranche4 = 0;
        $tranche5 = 0;

        foreach($famillesActives as $famille) {
            
            foreach($famille->personnes as $personne) if ($personne->lien->nom != 'hébergeur') {
                
                $nombrePersonne++;

                # sexe
                if ($personne->sexe == 'F')
                    $femmes++;
                elseif($personne->sexe == 'H')
                    $hommes++;

                # age
                if ($personne->date_naissance) {
                    $age = $dateFin->diff($personne->date_naissance)->y;
                    if ($age <= 3) {
                        $tranche1++;
                    } elseif ($age >= 4 && $age <= 14) {
                        $tranche2++;
                    } elseif ($age >= 15 && $age <= 25) {
                        $tranche3++;
                    } elseif ($age >= 26 && $age <= 64) {
                        $tranche4++;
                    } elseif ($age >= 65) {
                        $tranche5++;
                    }
                }

            }

        }

        //Achats
        $nombrePersonneAchats = 0;
        $femmesAchats = 0;
        $hommesAchats = 0;
        $tranche1Achats = 0;
        $tranche2Achats = 0;
        $tranche3Achats = 0;
        $tranche4Achats = 0;
        $tranche5Achats = 0;
        foreach($famillesAchats as $famille){
            foreach($famille->personnes as $personne){
                if ($personne->lien->nom != 'hébergeur') {
                    $nombrePersonneAchats++;
                    //sexe
                    if ($personne->sexe == 'F'){
                        $femmesAchats++;
                    } elseif($personne->sexe == 'H') {
                        $hommesAchats++;
                    }

                    //age
                    $age = $dateFin->diff($personne->date_naissance)->y;
                    if ($age <= 3) {
                        $tranche1Achats++;
                    } elseif ($age >= 4 && $age <= 14) {
                        $tranche2Achats++;
                    } elseif ($age >= 15 && $age <= 25) {
                        $tranche3Achats++;
                    } elseif ($age >= 26 && $age <= 64) {
                        $tranche4Achats++;
                    } elseif ($age >= 65) {
                        $tranche5Achats++;
                    }
                }
            }
        }
        //Colis
        $nombrePersonneColis = 0;
        $femmesColis = 0;
        $hommesColis = 0;
        $tranche1Colis = 0;
        $tranche2Colis = 0;
        $tranche3Colis = 0;
        $tranche4Colis = 0;
        $tranche5Colis = 0;
        foreach($famillesColis as $famille){
            foreach($famille->personnes as $personne){
                if ($personne->lien->nom != 'hébergeur') {
                    $nombrePersonneColis++;
                    //sexe
                    if ($personne->sexe == 'F'){
                        $femmesColis++;
                    } elseif($personne->sexe == 'H') {
                        $hommesColis++;
                    }

                    //age
                    $age = $dateFin->diff($personne->date_naissance)->y;
                    if ($age <= 3) {
                        $tranche1Colis++;
                    } elseif ($age >= 4 && $age <= 14) {
                        $tranche2Colis++;
                    } elseif ($age >= 15 && $age <= 25) {
                        $tranche3Colis++;
                    } elseif ($age >= 26 && $age <= 64) {
                        $tranche4Colis++;
                    } elseif ($age >= 65) {
                        $tranche5Colis++;
                    }
                }
            }
        }

        */

        /* (EP) Nouvelle méthode de calcul */

        $types_familles = [

            'actives' => [
                $famillesActives,
                'nom' => '',
            ],

            'achats' => [
                $famillesAchats, 
                'nom' => 'Achats',
            ],

            'colis' => [
                $famillesColis,
                'nom' => 'Colis',
            ],

        ];

        foreach($types_familles as $type => $type_familles) {

            $familles = $type_familles[0];
            $nombrePersonne = 0;
            $femmes = 0;
            $hommes = 0;
            $tranche1 = 0;
            $tranche2 = 0;
            $tranche3 = 0;
            $tranche4 = 0;
            $tranche5 = 0;    

            foreach($familles as $famille) {

                foreach($famille->personnes as $personne) if ($personne->lien->nom != 'hébergeur') {
                    
                    $nombrePersonne++;

                    # sexe
                    if ($personne->sexe == 'F') $femmes++; else $hommes++;
                    #elseif($personne->sexe == 'H') $hommes++;

                    # age
                    if ($personne->date_naissance) {
                        $age = $dateFin->diff($personne->date_naissance)->y;
                        /*
                        if ($age <= 3)
                            $tranche1++;
                        elseif ($age >= 4 && $age <= 14)
                            $tranche2++;
                        elseif ($age >= 15 && $age <= 25)
                            $tranche3++;
                        elseif ($age >= 26 && $age <= 64)
                            $tranche4++;
                        elseif ($age >= 65)
                            $tranche5++;
                        */
                        if ($age <= 3) $tranche1++;
                        elseif ($age <= 14) $tranche2++;
                        elseif ($age <= 25) $tranche3++;
                        elseif ($age <= 64) $tranche4++;
                        # >= 65 ans
                        else $tranche5++;
                    } else {
                        $this->Flash->warning("<i data-feather='alert-triangle'></i> $personne->nom $personne->prenom n'a pas de date de naissance définie. Elle n'est donc pas comptée dans les statistiques (Age).",['escape' => false]);
                    }

            } # personnes

            } # familles

            # Ajout de nouvelles entrées dans le tableau
            $type_familles['nbp'] = $nombrePersonne;
            $type_familles['nbf'] = $femmes;
            $type_familles['nbh'] = $hommes;
            $type_familles['age1'] = $tranche1;
            $type_familles['age2'] = $tranche2;
            $type_familles['age3'] = $tranche3;
            $type_familles['age4'] = $tranche4;
            $type_familles['age5'] = $tranche5;
            
            # Réaffectation du tableau
            $types_familles[$type] = $type_familles;

        } # familles types

        # Correspondance avec les noms utilisés par LT (en attendant de les remplacer plus tard...)
        foreach($types_familles as $type_familles) {
            $nom = $type_familles['nom'];
            ${'nombrePersonne'.$nom} = $type_familles['nbp'];
            ${'femmes'.$nom} = $type_familles['nbf'];
            ${'hommes'.$nom} = $type_familles['nbh'];
            ${'tranche1'.$nom} = $type_familles['age1'];
            ${'tranche2'.$nom} = $type_familles['age2'];
            ${'tranche3'.$nom} = $type_familles['age3'];
            ${'tranche4'.$nom} = $type_familles['age4'];
            ${'tranche5'.$nom} = $type_familles['age5'];
        }




        #
        # B - VISITES
        #

        $personneColisEtAchats = 0;
        foreach ($famillesColisEtAchats as $famille)
            foreach($famille->personnes as $personne)
                if ($personne->lien->nom != 'hébergeur')
                    $personneColisEtAchats++;


        $poid_sec = 0;
        $poid_frais = 0;
        $lait = 0;
        $totalEpicerie = 0;
        $totalAchat = 0;
        $totalColis = 0;
        $totalPrixColis = 0;
        $totalAchatColis = 0;
        $colisUrgence = 0;
        $totalVisitePersonnesPhysiquesPresent = 0;

        # Partie Colis
        $nbVisitesHommes = 0;
        $nbVisitesFemmes = 0;
        $ages = array(0,0,0,0,0);
        #foreach ($visitesColis as $key => $visite) {
        foreach ($visitesColis as $visite) {
            $poid_frais += $visite->poids_frais;
            $poid_sec += $visite->poids_sec;
            $lait += $visite->lait;
            $totalEpicerie += $visite->paiement;
            $totalColis += $visite->paiement;
            $totalAchatColis += $visite->total_achats;
            if ($visite->total_colis == 0 && ($visite->poids_sec > 0 || $visite->poids_frais > 0 || $visite->lait > 0)) 
                $colisUrgence++;
            elseif ($visite->total_totalVisitePersonnesPhysiquesAllcolis > 0) 
                $totalPrixColis += $visite->total_colis;
            foreach ($visite->contrat->famille->personnes as $p)
                if ($p->lien->nom != 'hébergeur') {
                    $totalVisitePersonnesPhysiquesPresent++;
                    if ($p->sexe=='F') $nbVisitesFemmes++; else $nbVisitesHommes++;   
                    if ($p->date_naissance) {
                        $age = $dateFin->diff($p->date_naissance)->y;
                        if ($age <= 3) $ages[0]++;
                        elseif ($age <= 14) $ages[1]++;
                        elseif ($age <= 25) $ages[2]++;
                        elseif ($age <= 64) $ages[3]++;
                        # >= 65 ans
                        else $ages[4]++;
                    }                                                
                }
        }
        $nbVisitesColisHommes = $nbVisitesHommes;
        $nbVisitesColisFemmes = $nbVisitesFemmes;
        $agesColis = $ages;

        # Partie Achats
        $nbVisitesHommes = 0;
        $nbVisitesFemmes = 0;
        $ages = array(0,0,0,0,0);
        foreach ($visitesAchats as $visite) {
            $totalAchat += $visite->paiement;
            $totalEpicerie += $visite->paiement;
            foreach ($visite->contrat->famille->personnes as $p)
                if ($p->lien->nom != 'hébergeur') {
                    $totalVisitePersonnesPhysiquesPresent++;
                    if ($p->sexe=='F') $nbVisitesFemmes++; else $nbVisitesHommes++;
                    if ($p->date_naissance) {
                        $age = $dateFin->diff($p->date_naissance)->y;
                        if ($age <= 3) $ages[0]++;
                        elseif ($age <= 14) $ages[1]++;
                        elseif ($age <= 25) $ages[2]++;
                        elseif ($age <= 64) $ages[3]++;
                        # >= 65 ans
                        else $ages[4]++;
                    }                            
                }
        }
        $nbVisitesAchatsHommes = $nbVisitesHommes;
        $nbVisitesAchatsFemmes = $nbVisitesFemmes;
        $agesAchats = $ages;


        # Partie All
        $solsDistribues = 0;
        $totalVisitePersonnesPhysiquesAll = 0;
        foreach ($visites as $visite) {
            $solsDistribues += $visite->sole;
            foreach ($visite->contrat->famille->personnes as $personne)
                if ($personne->lien->nom != 'hébergeur')
                    $totalVisitePersonnesPhysiquesAll++;
        } 

        # Partie absence
        $totalVisitePersonnesPhysiquesAbsents = 0;
        foreach ($visitesExcuses as $visite) {
            foreach ($visite->contrat->famille->personnes as $personne)
                if ($personne->lien->nom != 'hébergeur')
                    $totalVisitePersonnesPhysiquesAbsents++;
        }
        foreach($visitesAbsents as $visite) {
            foreach ($visite->contrat->famille->personnes as $personne)
                if ($personne->lien->nom != 'hébergeur')
                    $totalVisitePersonnesPhysiquesAbsents++;
        }
        $totalEpicerie -= $solsDistribues * 15;


        #
        #       II - AFFICHAGE DES RÉSULTATS
        #

        $this->set(compact(

            'dateDebut',
            'dateFin',
            
            'famillesActives',
            'visitesAbsents',
            'visitesExcuses',
            'visites',
            'totalEpicerie',
            'totalVisitePersonnesPhysiquesPresent',
            'totalVisitePersonnesPhysiquesAbsents',
            'totalVisitePersonnesPhysiquesAll',
            'solsDistribues',
            
            # Tous
            'nombrePersonne',
            'femmes',
            'hommes',
            'tranche1',
            'tranche2',
            'tranche3',
            'tranche4',
            'tranche5',
            'nbVisitesFemmes',
            'nbVisitesHommes',
            
            # Colis (& Achats)
            'colisUrgence',
            'totalColis',
            'totalPrixColis',
            'totalAchatColis',
            'personneColisEtAchats',
            'nombrePersonneColis',
            'femmesColis',
            'hommesColis',
            'tranche1Colis',
            'tranche2Colis',
            'tranche3Colis',
            'tranche4Colis',
            'tranche5Colis',
            'poid_sec',
            'poid_frais',
            'lait',
            'visitesColis',
            'famillesColis',
            'famillesColisEtAchats',            
            'nbVisitesColisHommes', 'nbVisitesColisFemmes',

            # Achats seuls
            'famillesAchats',
            'visitesAchats',
            'totalAchat',
            'nombrePersonneAchats',
            'femmesAchats',
            'hommesAchats',
            'tranche1Achats',
            'tranche2Achats',
            'tranche3Achats',
            'tranche4Achats',
            'tranche5Achats',
            'nbVisitesAchatsHommes', 'nbVisitesAchatsFemmes',
            'agesColis',
            'agesAchats',
        ));
    }


    public function epicerie() {

        list($prev_next, $dateDebut, $dateFin) = $this->_getPeriod();

        /*
        //CONFIG
        $this->request->allowMethod(['GET','POST']);

        $user = $this->request->getAttribute('identity') ?? null;
        $this->Authorization->authorize(new Utilisateur(),'indexRapports');  

        #dump($this->request->getData());

        if (!isset($this->request->getData()["date_fin"] )|| !isset($this->request->getData()["date_debut"])) {
            $this->Flash->error("<i data-feather='x-circle'></i> Une erreur est survenue (POST : Dates non renseignées)",['escape' => false]);
            return $this->redirect([
                'action' => 'index'
            ]);
        }
 
        //MAIN
        $dateDebut = $this->request->getData()["date_debut"] ?? null;
        $dateDebut = !isset($dateDebut) ? FrozenDate::now()->startOfMonth() : FrozenDate::createFromFormat('Y-m-d',$dateDebut);
        $dateFin = $this->request->getData()["date_fin"] ?? null;
        $dateFin = !isset($dateFin) ? FrozenDate::now()->endOfMonth() : FrozenDate::createFromFormat('Y-m-d',$dateFin);
        if ($dateDebut > $dateFin) {
            $this->Flash->error("<i data-feather='alert-circle'></i> Erreur : Veuillez réessayer en saisisant un intervalle valide.",['escape' => false]);
            return $this->redirect('/Rapports');
        }

        # Bouton PREV ou NEXT clicked ?
        $prev_next = $this->request->getData()["prev-next"];
        if ( $prev_next != '') {
            #dump($prev_next);
            $add_month = ($prev_next=='PREV') ? -1 : 1;
            $dateDebut = $dateDebut->addMonth($add_month);
            $dateFin = $dateFin->addMonth($add_month);
        }
        */

        $visites = $this->getTableLocator()->get('EpicerieVisites')->find()
        ->where([
            'planning_permanence_date >=' => $dateDebut,
            'planning_permanence_date <=' => $dateFin,
        ])
        ->contain('PlanningPermanences.Permanences')
        ->all();

        $datas = [];
        foreach ($visites as $visite) {
            $dateFormat = $visite->planning_permanence_date->format('d/m/y');
            if (!isset($datas[$dateFormat])) {
                $datas[$dateFormat] = [
                    'total' => 0,
                    'cb' => 0,
                    'especes' => 0,
                    'chq_ca' => 0,
                    'sol' => 0,
                    'dette' => 0,
                    #'permanence' => $visite->planning_permanence->permanence->nom.' '.$visite->planning_permanence->permanence->couleur
                    #'permanence' => $visite->planning_permanence->permanence->nameAndColor,
                    'permanence' => $visite->planning_permanence->permanence,
                ];
            }

            $datas[$dateFormat]['total'] += ($visite->cb + $visite->especes + $visite->chq_ca); #- $visite->dette;
            $datas[$dateFormat]['cb'] += $visite->cb;
            $datas[$dateFormat]['especes'] += $visite->especes;
            $datas[$dateFormat]['chq_ca'] += $visite->chq_ca;
            $datas[$dateFormat]['sol'] += $visite->sole;
            $datas[$dateFormat]['dette'] += $visite->dette; 

            $datas[$dateFormat]['visites'][] = $visite;
        }

        # (EP 05/23) On supprime tous les jours de permanence où il y a eu 0 présent (jour de permanence non traité par le soft, c'est à dire AVANT le 17/06/2022)
        $datas = array_filter(
            $datas, 
            function($day_data) {
                return $day_data['total'] > 0;
            }
        );

        uksort($datas, function ($time1, $time2)
        {
            $time1 = FrozenDate::createFromFormat('d/m/Y',$time1);
            $time2 = FrozenDate::createFromFormat('d/m/Y',$time2);
            if ($time1 < $time2) return -1;
            else if ($time1 > $time2) return 1;
            #else return 0;
            return 0;
        });

        // debug($date);
        // debug($datas);

        $this->set(compact('datas', 'dateDebut', 'dateFin'));

    }
}