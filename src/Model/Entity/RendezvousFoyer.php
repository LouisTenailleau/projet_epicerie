<?php

declare(strict_types=1);

namespace App\Model\Entity;

use Cake\I18n\FrozenTime;
use Cake\Mailer\Mailer;
use Cake\ORM\Entity;
use Cake\ORM\TableRegistry;

/**
 * RendezvousFoyer Entity
 *
 * @property int $id
 * @property string|null $prenom
 * @property string|null $nom
 * @property string|null $email
 * @property string|null $tel
 * @property \Cake\I18n\FrozenTime|null $date_heure
 * @property string|null $annulation_token
 * @property string|null $modification_token
 * @property string|null $confirmation_token
 * @property string|null $motif_annulation
 * @property string $status
 * @property string $situation
 * @property boolean $liste_noire
 * @property boolean $liste_noire_motif
 * @property \Cake\I18n\FrozenTime|null $created
 * @property \Cake\I18n\FrozenTime|null $modified
 */
class RendezvousFoyer extends Entity
{
    /**
     * Fields that can be mass assigned using newEntity() or patchEntity().
     *
     * Note that when '*' is set to true, this allows all unspecified fields to
     * be mass assigned. For security purposes, it is advised to set '*' to false
     * (or remove it), and explicitly make individual fields accessible as needed.
     *
     * @var array<string, bool>
     */
    // protected $_accessible = [
    //     '*' => true,
    //     'id' => false
    // ];

    protected $_accessible = [
        'prenom' => true,
        'nom' => true,
        'email' => true,
        'tel' => true,
        'date_heure' => true,
        'annulation_token' => true,
        'modification_token' => true,
        'confirmation_token' => true,
        'motif_annulation' => true,
        'status' => true,
        'situation' => true,
        'liste_noire' => true,
        'liste_noire_motif' => true,
        'created' => true,
        'modified' => true,
    ];

    protected $rendezvous_foyers_table;
    private $rendezvous_creneaux_table;
    private $rendezvous_settings_table;

    public function init_tables()
    {
        $this->rendezvous_foyers_table = TableRegistry::getTableLocator()->get('RendezvousFoyers');
        $this->rendezvous_creneaux_table = TableRegistry::getTableLocator()->get('RendezvousCreneaux');
        $this->rendezvous_settings_table = TableRegistry::getTableLocator()->get('RendezvousSettings');
    }

    /**
     * Cette fonction récupère les créneaux disponibles en utilisant la fonction `generer_creneaux()` 
     * et vérifie ensuite chaque créneau pour déterminer s'il est libre en appelant la fonction `is_creneau_libre()`.
     * Les créneaux qui ne sont pas libres sont supprimés de la liste des créneaux disponibles.
     *
     * @return array Liste des créneaux disponibles.
     */
    public function get_creneaux_libres()
    {
        $creneaux_libres = $this->generer_creneaux();
        foreach ($creneaux_libres as $index => $creneau) {
            if (!$this->is_creneau_libre($creneau['date'], $creneau['heure'])) {
                unset($creneaux_libres[$index]);
            }
        }
        return $creneaux_libres;
    }

    /**
     * Cette fonction vérifie si un créneau spécifique est libre en consultant la base de données pour voir 
     * s'il existe un rendez-vous confirmé à cette date et heure.
     *
     * @param string $date Date du créneau.
     * @param string $heure Heure du créneau.
     * @return bool True si le créneau est libre, False sinon.
     */
    public function is_creneau_libre($date, $heure)
    {
        $rdv_existants = $this->rendezvous_foyers_table->find()
            ->where([
                'date_heure >=' => date('Y-m-d H:i:s'),
                'date_heure' => $date . ' ' . $heure,
                'status' => 'CONFIRMED'
            ])
            ->count();
        return $rdv_existants === 0;
    }

    /**
     * Cette fonction génère une liste de créneaux pour les x prochains jours en fonction des paramètres 
     * définis dans la table `RendezvousSettings`. Elle récupère les créneaux hebdomadaires de la table `RendezvousCreneaux` 
     * et génère des créneaux pour chaque jour de la semaine.
     *
     * @return array Liste des créneaux générés.
     */
    private function generer_creneaux()
    {
        $creneaux_generes = [];
        $rendezvous_settings = $this->rendezvous_settings_table->find()->first();

        if ($rendezvous_settings != null) {

            $nb_jours = $rendezvous_settings->generer_avance;

            if ($rendezvous_settings->activer_generation) {

                // Génération des créneaux pour les x prochains jours
                $date_debut = date('Y-m-d', strtotime('+1 day'));
                $date_fin = date('Y-m-d', strtotime('+' . $nb_jours . ' days'));

                $jours_francais = [
                    'Monday' => 'Lundi',
                    'Tuesday' => 'Mardi',
                    'Wednesday' => 'Mercredi',
                    'Thursday' => 'Jeudi',
                    'Friday' => 'Vendredi',
                    'Saturday' => 'Samedi',
                    'Sunday' => 'Dimanche'
                ];

                for ($date = $date_debut; $date <= $date_fin; $date = date('Y-m-d', strtotime($date . ' +1 day'))) {

                    // Récupére le jour de la semaine en anglais
                    $jours_anglais = date('l', strtotime($date));
                    // Convertit le jour de la semaine en français
                    $jour = $jours_francais[$jours_anglais];

                    $creneaux_hebdo = $this->rendezvous_creneaux_table->find()
                        ->where(['jour_semaine' => strtoupper($jour)])
                        ->toArray();

                    if (!empty($creneaux_hebdo)) {
                        foreach ($creneaux_hebdo as $creneau_hebdo) {
                            $creneaux_generes[] = [
                                'date' => $date,
                                'heure' => $creneau_hebdo->heure_debut->format('H:i:s')
                            ];
                        }
                    }
                }
            }
        }
        return $creneaux_generes;
    }

    /**
     * Lance la mise à jour quotidienne pour envoyer les mails de rappel un jour avant le rendez-vous.
     */
    public function start_daily_update()
    {
        $rendezvous_settings = $this->rendezvous_settings_table->find()->first();
        if ($rendezvous_settings->derniere_maj->format('Y-m-d') < date('Y-m-d')) {
            $this->envoyer_mails_rappel();
            // Met à jour la date de la derniere mise à jour
            $rendezvous_settings->derniere_maj = Date('Y-m-d');
            $this->rendezvous_settings_table->save($rendezvous_settings);
        }
    }

    /**
     * Envoie les mails de rappel pour les rendez-vous confirmés prévus pour le jour suivant.
     */
    private function envoyer_mails_rappel()
    {
        $date_actuelle = FrozenTime::now();
        $date_jour_suivant = $date_actuelle->modify('+1 day');

        // Récupérer les rendez-vous selon les critères
        $rendezvous = $this->rendezvous_foyers_table->find()
            ->where([
                'date_heure >' => date('Y-m-d H:i:s'),
                'status' => 'CONFIRMED'
            ])
            ->toArray();

        foreach ($rendezvous as $rdv) {
            if ($rdv->date_heure->format('Y-m-d') == $date_jour_suivant->format('Y-m-d')) {
                if (!empty($rdv->email)) {
                    // Envoi du mail de confirmation
                    $email = new Mailer('default');
                    $email->setTo($rdv->email)
                        ->setSubject("Main Tendue 31 : rappel de votre rendez-vous pour l'inscription à l'épicerie sociale")
                        ->setEmailFormat('html')
                        ->setViewVars([
                            'date_heure' => $this->format_date_to_fr($rdv->date_heure),
                            'situation' => $rdv->situation,
                            'annulation_token' => $rdv->annulation_token,
                            'titre' => "Rappel de votre rendez-vous"
                        ])
                        ->viewBuilder()
                        ->setTemplate('confirmation_rendezvous');
                    $email->deliver();
                }
            }
        }
    }

    /**
     * Formate une date et une heure en format compatible avec la base de données.
     *
     * @param string $date La date à formater (au format 'Y-m-d').
     * @param string $heure L'heure à formater (au format 'H:i:s').
     * @return string La date et l'heure formatées pour la base de données (au format 'Y-m-d H:i:s').
     */
    public function format_date_to_db($date, $heure)
    {
        return date('Y-m-d H:i:s', strtotime("$date $heure"));
    }

    /**
     * Formate une date et une heure en format français.
     *
     * @param string $date_heure La date et l'heure à formater.
     * @return string La date et l'heure formatées en français (au format 'EEEE d/m/Y à H\hi').
     */
    public function format_date_to_fr($date)
    {
        $date_formatee = "";
        try {
            $date_heure = new FrozenTime($date);
            $date_formatee =  $date_heure->i18nFormat('EEEE d/MM/Y à HH:mm', null, 'fr_FR');
        } catch (\Throwable $th) {
        }
        return $date_formatee;
    }
}
