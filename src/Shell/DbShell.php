<?php
namespace App\Shell;

use Cake\Console\Shell;
use Cake\Utility\Inflector;
//use Cake\Utility\Text;

use Cake\I18n\FrozenDate;

define("NL", "\n\n");

class DbShell extends Shell
{

    public function initialize():void
    {
        parent::initialize();
        $this->loadModel('Utilisateurs');
        $this->loadModel('Familles');
        $this->loadModel('Personnes');
        $this->loadModel('PlanningPermanences');
    }
    
    // bin/cake db show_user Admin
    public function showUser()
    {
        if (empty($this->args[0])) {
            // Utilisez error() avant CakePHP 3.2
            return $this->abort("Merci de rentrer un nom d'utilisateur.");
        }
        //$user = $this->Utilisateurs->findByUsername($this->args[0])->first();
        $user = $this->Utilisateurs->findByNom($this->args[0])->first();
        $this->out(print_r($user, true));
    }
    // bin/cake db voir_user_admin
    public function voirUserAdmin()
    {
        //$this->showUser('Admin');
        $user = $this->Utilisateurs->findByNom('Admin')->first();
        $this->out(print_r($user, true));
    }
    
    // bin/cake db hey_there Steven
	public function heyThere($name = 'Anonymous')
    {
        $this->out('Hey there ' . $name);
	}

	
	// bin/cake db liste_beneficiaires_et_personenes
	public function listePlanningPermanencesEtLeursVisites()
	{
	    $entities = $this->PlanningPermanences->find()->contain([
	        // 'Permanences', // TODO ajouter gestion de la table PlanningPermanences
	        // 'EpicerieVisites', // TODO
	    ]);
	    foreach ($entities as $e) print($e);
	}

	// bin/cake db listeBenevolesAvecLeurRoleEtEquipe
	public function listeBenevolesAvecLeurRoleEtEquipe()
	{
	    $entities = $this->Utilisateurs->find()->contain([
	        'Roles',
	        'Equipes',
	    ]);
	    foreach ($entities as $e) print($e);
	}

	# Cas de plusieurs familles en janvier 2024
	# https://book.cakephp.org/5/fr/orm/query-builder.html#utiliser-innerjoinwith
	/*
	Equivalent en SQL : 
		SELECT *
		FROM personnes AS p1, personnes AS p2
		WHERE p1.nom = p2.nom AND p1.prenom = p2.prenom AND p1.lien_id = p2.lien_id AND p1.id != p2.id
		ORDER BY p1.nom, p1.prenom ASC;	
	*/
	public function listePersonnesEnDoublon() {
	    $persons = $this->Personnes->find()
			->join([
				'p2' => [
					'table' => 'personnes',
					'type' => 'INNER',
					'conditions' => [
						'p2.nom = Personnes.nom',
						'p2.prenom = Personnes.prenom',
						'p2.lien_id = Personnes.lien_id',
						'p2.id != Personnes.id',
					]
				],
			]);	
		
		foreach ($persons as $p) print($p);
		#foreach ($persons as $p) var_dump($p);
		#foreach ($persons as $p) dump($p);
		#foreach ($persons as $p) print_r($p);
	    #foreach ($persons as $p) debug($p);
	}

	# Cas de la famille WONI en janvier 2024 (BD version 20/01/2024)
	public function listePersonnesEnDoublonDansMemeFamille() {
	    $persons = $this->Personnes->find()
			->join([
				'p2' => [
					'table' => 'personnes',
					'type' => 'INNER',
					'conditions' => [
						'p2.nom = Personnes.nom',
						'p2.prenom = Personnes.prenom',
						'p2.lien_id = Personnes.lien_id',
						'p2.famille_id = Personnes.famille_id',
						'p2.id != Personnes.id',
					]
				],
			]);	
		
		foreach ($persons as $p) print($p);
		#foreach ($persons as $p) var_dump($p);
		#foreach ($persons as $p) dump($p);
		#foreach ($persons as $p) print_r($p);
	    #foreach ($persons as $p) debug($p);
	}	

	
	public function listeBeneficiairesAvecLeursPersonnes() {
	    $familles_personnes = $this->Familles->find()->contain([
	        'Personnes' => [
	            'sort' => 'Personnes.prenom'
	        ],
	        'Personnes.Liens',
	        'Contrats' => [
	            'sort' => ['Contrats.date_fin' => 'DESC']
	        ]
	    ]);
	    #foreach ($familles_personnes as $fp) print($fp);
	    #foreach ($familles_personnes as $fp) dump($fp);
	    foreach ($familles_personnes as $f) {
			#dump($f);
			echo "*********\n";
			echo $f->adresse;
			echo $f->complement_adresse;
			echo $f->quartier;
			echo $f->code_postal;
			echo $f->ville;
			echo $f->contact_date;
			foreach($f->personnes as $p) {
				#dump($p);
				echo $p->lien->nom;
				echo "\t";
				echo $p->nom;
				echo "\t";
				echo $p->prenom;
				echo "\n";
			}
			echo "\n";
			echo "*********\n";
			echo "\n";
		}
	}


	// bin/cake db liste_beneficiaires_et_personenes
	public function listeBeneficiairesAvecLeursPersonnesLienEtLeursContratsTransactionPermanenceHoraireEtLeursVisites() {
	    $familles_personnes = $this->Familles->find()->contain([
	        'Personnes' => [
	            'sort' => 'Personnes.prenom'
	        ],
	        'Personnes.Liens',
	        'Contrats' => [
	            'sort' => ['Contrats.date_fin' => 'DESC']
	        ],
	        'Contrats.Transactions',
	        'Contrats.Horaires',
	        'Contrats.Permanences',
	        'Contrats.EpicerieVisites',
	    ]);
	    foreach ($familles_personnes as $fp) print($fp);
	}
	
	public function listeBeneficiairesAvecLeContactPrincipalEtLeDernierContratTransactionPermanenceHoraire() {
        $familles = $this->Familles->find()->contain([
            // - Seulement le contact principal de la famille
            'Personnes.Liens' => function ($q) {
                return $q->where(['Liens.nom' => 'principal']);
                //->limit(1);
            },
            // - Les contrats
            // On les trie du plus récent au plus ancien, par la date de fin, puis la date début
            // (pour le cas où 2 contrats avec même date fin)
	        'Contrats' => [
	            'sort' => ['Contrats.date_fin'=>'DESC', 'Contrats.date_debut'=>'DESC'],
	        ],
            /*
	        'Contrats.Transactions',
	        'Contrats.Horaires',
	        'Contrats.Permanences',
            // - Les visites (de chaque contrat)
	        //'Contrats.EpicerieVisites',
	         */
        ]);
        // Pour chaque famille :
	    foreach ($familles as $f) {
            // - on transforme le tableau de la personne principale en un seul élément personne (ce n'est plus un tableau)
	        $f->personnes = current($f->personnes);
    	    // - on ne garde que le dernier contrat
	        $f->contrats = current($f->contrats);
	        //print($f);
	    }
	    //$familles = $familles->order(['id'=>'DESC']);
	    //$familles = $familles->order(['personnes.nom'=>'DESC']);
	    //$familles = $familles->order(['personnes.nom'=>'ASC']);
	    //print_r($familles->toArray());
	    foreach ($familles as $f) print($f);
	    return $familles;
	}




	public function _listeFamillesToutesAvecSeulementLeContactPrincipalEtLeDernierContratSiExisteSortedByNomPrenom() {
	    $persons = $this->Personnes->find()
	       ->contain([
                'Liens', 
                'Familles.Contrats' => function ($q) {
					return $q
						->order(['Contrats.date_fin' => 'desc']);
						//->first();
				}
	       ])
	       ->where(['Liens.nom' => 'principal'])
	       ->order(['Personnes.nom'=>'asc', 'Personnes.prenom'=>'asc'])
	    ;
        // Ne garder que le DERNIER contrat (si existe) :
        foreach ($persons as $p) {
			if ($p->famille->contrats) $p->famille->contrats = [ $p->famille->contrats[0] ];
        }
        return $persons;
	}

	public function listeFamillesToutesAvecSeulementLeContactPrincipalEtLeDernierContratSiExisteSortedByNomPrenom() {
		$persons = $this->_listeFamillesToutesAvecSeulementLeContactPrincipalEtLeDernierContratSiExisteSortedByNomPrenom();
		//debug($persons);
        foreach ($persons as $e) print($e);
	}

	public function listeFamillesActivesAvecSeulementLeContactPrincipalEtLeDernierContratSortedByNomPrenom() {
		$persons = $this->_listeFamillesToutesAvecSeulementLeContactPrincipalEtLeDernierContratSiExisteSortedByNomPrenom();
        // Ne garder que les familles ACTIVES (contrat en cours) :
		$persons = $persons->all()->filter(function ($person, $key) {
			return $person->famille->contrats && new FrozenDate($person->famille->contrats[0]->date_fin) >= new FrozenDate(date('Y-m-d'));
			//return $person->famille->contrats[0]->date_fin > date('Y-m-d');
		});
		foreach ($persons as $e) print($e);
	}

	public function listeFamillesInactivesAvecSeulementLeContactPrincipalEtLeDernierContratSiExisteSortedByNomPrenom() {
		$persons = $this->_listeFamillesToutesAvecSeulementLeContactPrincipalEtLeDernierContratSiExisteSortedByNomPrenom();
        // Ne garder que les familles INACTIVES (pas de contrat OU aucun contrat en cours) :
		$persons = $persons->all()->filter(function ($person, $key) {
			return $person->famille->contrats == [] || new FrozenDate($person->famille->contrats[0]->date_fin) < new FrozenDate(date('Y-m-d'));
		});
		foreach ($persons as $e) print($e);
	}
	
	
	public function listeFamillesAvecSeulementLeContactPrincipalEtSonDernierContratActifSortedByNomPrenom() {

		$familles = $this->Familles->find()
            ->contain([
				// Seulement le contact principal
				'Personnes' => function ($q) {return $q->where(['Liens.nom' => 'principal']); },
				// Seulement le (dernier) contrat actif
                'Contrats' => function ($q) {
                    return $q
						->where(['Contrats.date_fin >' => new FrozenDate(date('Y-m-d')) ])
						->order(['Contrats.date_fin' => 'desc']);
						//->all()->toList()[0];
						//->first();
                },
                'Contrats.Permanences',
                'Contrats.Horaires',
                'Personnes.Liens', // Important pour la requête sur Personnes
                'Contrats.Transactions',
            ]);
		//debug($familles);

		// Ne garder que les familles qui ont 1 contrat
		$familles_actives = $familles->all()->filter(function ($famille, $key) {
			return $famille->contrats != [];
		});

        foreach ($familles_actives as $e) print($e);
        return $familles_actives;
	}

	
	public function listeContactPrincipalEtSonDernierContratActifSortedByNomPrenom() {
	    //$persons = $this->Familles->Personnes->find()->where(['Liens.nom' => 'principal']);
	    $persons = $this->Personnes->find()
	       ->contain([
                'Liens', 
                'Familles.Contrats' => function ($q) {
					return $q->where(['Contrats.date_fin >' => new FrozenDate(date('d-m-Y')) ]);
				}
	       ])
	       ->where(['Liens.nom' => 'principal'])
	       ->order(['Personnes.nom'=>'asc', 'Personnes.prenom'=>'asc'])
	    ;
        // Pour chaque personne :
		/*
        foreach ($persons as $p) {
            // - garder seulement le dernier contrat de la liste famille->contrats et le nommer "contrat" :
            //$e->famille->contrats = current($e->famille->contrats);
            $p->contrat = current($p->famille->contrats);
            // - supprimer (mettre à null) la liste des contrats qui ne sert plus à rien
            $p->famille->contrats = null;
        }
		*/
        foreach ($persons as $e) print($e);
        return $persons;
	}

	
	public function listeContactPrincipalEtSonDernierContratInactifSortedByNomPrenom() {
	    //$persons = $this->Familles->Personnes->find()->where(['Liens.nom' => 'principal']);
	    $persons = $this->Personnes->find()
	       ->contain([
                'Liens', 
                //'Familles.Contrats'
                'Familles.Contrats' => [
    	            'sort' => ['Contrats.date_fin'=>'DESC', 'Contrats.date_debut'=>'DESC'],
    	        ],
	       ])
	       ->where(['Liens.nom' => 'principal'])
	       ->order(['Personnes.nom'=>'asc', 'Personnes.prenom'=>'asc'])
	    ;
        // Pour chaque personne :
        foreach ($persons as $e) {
            // - garder seulement le dernier contrat de la liste famille->contrats et le nommer "contrat" :
            //$e->famille->contrats = current($e->famille->contrats);
            $e->contrat = current($e->famille->contrats);
            // - supprimer (mettre à null) la liste des contrats qui ne sert plus à rien
            $e->famille->contrats = null;
        }
        foreach ($persons as $e) print($e);
        return $persons;
	}

	
	public function listeContactPrincipalEtSonDernierContratTransactionPermanenceHoraireSortedByNomPrenom() {
	    //$persons = $this->Familles->Personnes->find()->where(['Liens.nom' => 'principal']);
	    $persons = $this->Personnes->find()
	       ->contain([
                'Liens', 
                //'Familles.Contrats'
                'Familles.Contrats' => [
    	            'sort' => ['Contrats.date_fin'=>'DESC', 'Contrats.date_debut'=>'DESC'],
    	        ],
	       ])
	       ->where(['Liens.nom' => 'principal'])
	       ->order(['Personnes.nom'=>'asc', 'Personnes.prenom'=>'asc'])
	    ;
        // Pour chaque personne :
        foreach ($persons as $e) {
            // - garder seulement le dernier contrat de la liste famille->contrats et le nommer "contrat" :
            //$e->famille->contrats = current($e->famille->contrats);
            $e->contrat = current($e->famille->contrats);
            // - supprimer (mettre à null) la liste des contrats qui ne sert plus à rien
            $e->famille->contrats = null;
        }
        foreach ($persons as $e) print($e);
        return $persons;
	}
	
	
	
	
	
	
	public function beneficiaireAvecLeContactPrincipalEtLeDernierContratTransactionPermanenceHoraire($id) {
	    $familles = $this->listeBeneficiairesAvecLeContactPrincipalEtLeDernierContratTransactionPermanenceHoraire();
	    echo NL.NL.NL;
	    $f = $familles->where(['id' => $id])->first();
	    echo $f;
	    $f->contrats = current($f->contrats);
	    echo $f;
	}
	
	// bin/cake db liste_beneficiaires_et_contrats
	// Liste de toutes les familles avec seulement leur dernier contrat, en 2 étapes
	// (plus de détails sur https://book.cakephp.org/4/fr/orm/retrieving-data-and-resultsets.html)
	public function listeBeneficiairesEtContrats($LAST_CONTRAT_ONLY=false)
	{
	    //$familles = Cake\ORM\TableRegistry::getTableLocator()->get('Familles');
	    //$familles_contrats = $this->Familles->find()->contain('Contrats');
	    
	    // 1) On récupère toutes les familles et tous leurs contrats, en triant les contrats par date de fin décroissante.
	    $familles_contrats = $this->Familles->find()->contain([
	        'Contrats' => [
	            'sort' => ['Contrats.date_fin' => 'DESC']
	            //'sort' => ['Contrats.date_fin' => 'ASC']
	        ]
	    ]);
	    // NB: si on remplace DESC par ASC on obtiendra le contrat le plus ancien (à l'étape 2)
	    
	    
	    /*
	    $q = $this->Familles->find();
	    $familles_contrats = $q->select([
	        'Familles.id',
	        'Familles.adresse',
	        'Familles.complement_adresse',
            'last_contrat_date' => $q->func()
	           ->min('Contrats.date_fin')
	           ->partition('Contrats.famille_id'),
	        /S
	        'Contrats.id',
	        'Contrats.date_debut',
	        'Contrats.date_fin',
	        'Contrats.recurrence',
	        S/
	    ])
	    ->innerJoinWith('Contrats');
	    */
	    /*
	    $this->Familles->hasOne('FirstContrat', [
	        'className' => 'Contrats',
	        'foreignKey' => 'famille_id'
	    ]);
	    $familles_contrats = $this->Familles->find()->contain([
	        'FirstContrat' => [
	            'strategy' => 'select',
	            'queryBuilder' => function ($q) {
            	    return $q->order(['FirstContrat.date_fin' =>'DESC'])->limit(1);
	            }
            ]
        ]);
        */
	    /*
	    $this->Familles->hasOne('FirstContrat', [
	        'className' => 'Contrats',
	        'foreignKey' => 'famille_id',
	        'strategy' => 'select',
	        'sort' => ['FirstContrat.date_fin' => 'DESC'],
	        'conditions' => function ($e, $query) {
	           $query->limit(1);
	           return [];
	        }
        ]);
        */
	    /*
	    $this->Familles->hasOne('LastContrat', [
	        'className' => 'Contrats',
	        'foreignKey' => 'famille_id',
	        'strategy' => 'select',
	        'sort' => ['LastContrat.date_fin' => 'DESC'],
	        //'sort' => ['LastContrat.date_fin' => 'ASC'],
	        'conditions' => function ($e, $query) {
	           return [];
	        }
	        ]);
	    $familles_contrats = $this->Familles->find()->contain('LastContrat');
	    */
	    /*
	    $this->hasOne('FirstImage', [
	        'className' => 'Images',
	        'foreignKey' => 'image_id',
	        'strategy' => 'select',
	        'sort' => ['FirstImage.created' => 'DESC'],
	        'conditions' => function ($e, $query) {
	        $query->limit(1);
	        return [];
	        }
	        ])
	    */
	    /*
        $familles_contrats = $this->Familles->find()->contain([
	        'Contrats' => [
	            // changement de stratégie inutile
	            //'strategy' => 'select',
	            'strategy' => 'subquery',
	            'queryBuilder' => function ($q) {
	               //return $q->order(['Contrats.date_fin' =>'ASC'])->limit(1);
	               //return $q->order(['Contrats.date_fin' =>'DESC'])->limit(1);
                   return $q->order(['Contrats.date_fin' =>'DESC'])->limit(1);
	            }
            ]
        ]);
	    */
	    
	    // 2) Puis on traite les familles une par une, et pour chacune, on prend seulement le dernier contrat, c'est à dire le 1er de la liste :
        //foreach ($familles_contrats as $f) echo $f;
	    foreach ($familles_contrats as $f) {
	        //print_r($f->contrats);
	        //if ( $LAST_CONTRAT_ONLY && count($f->contrats)>0 ) $f->contrats = $f->contrats[0];
	        if ($LAST_CONTRAT_ONLY) $f->contrats = current($f->contrats);
	        echo $f;
	    }
        
	    /*
	    // Si on veut afficher seulement la famille 215 (qui a 3 contrats) => n'affiche QUE le contrat le plus récent, soit le 240 (date fin 2021-06-01)
	    $f215 = $familles_contrats->where(['id' => 215])->first();
	    echo($f215);
	    */
	}
	
	/*
	 $query->contain([
    'Comments' => [
        'sort' => ['Comments.created' => 'DESC']
    ]
]);
	 */
    
    
	public function listeBeneficiairesEtTousContrats() { $this->listeBeneficiairesEtContrats(false); }
	public function listeBeneficiairesEtDernierContrat() { $this->listeBeneficiairesEtContrats(true); }
	
	function sl() {
	    echo "\n\n";
	    //echo $this->nl(2);
	}
	
    // Methode exécutée par défaut si on n'appelle aucune fonction : bin/cake db
    public function main()
    {
        $requests = [
            'listeBenevolesAvecLeurRoleEtEquipe',
            'listeBeneficiairesEtTousContrats',
            'listeBeneficiairesEtDernierContrat',
            'listeBeneficiairesAvecLeursPersonnesLienEtLeursContratsTransactionPermanenceHoraireEtLeursVisites',
            'listeBeneficiairesAvecLeContactPrincipalEtLeDernierContratTransactionPermanenceHoraire',
            'BeneficiaireAvecLeContactPrincipalEtLeDernierContratTransactionPermanenceHoraire',
            'listePlanningPermanencesEtLeursVisites',
        ];
        
        //$this->out('Hello world.');
        echo NL."Requêtes disponibles :";
        foreach ($requests as $req) {
            echo NL."- " . Inflector::underscore($req);
        }
        echo NL;
    }


}

?>
