<?php
require '../vendor/autoload.php';

use Cake\Datasource\ConnectionManager;
use Cake\I18n\FrozenDate;
use Cake\ORM\TableRegistry;
use \PhpOffice\PhpSpreadsheet\IOFactory;
use Cake\Error\Debugger;

const EXT = '.xlsx';

// Variables de config
$host = 'localhost';
$username = 'root';
$pwd = '';
$database_name = 'epicerie';
$pathToFile = './fichierCentral'.EXT;


ConnectionManager::setConfig('default', [
    'className' => 'Cake\Database\Connection',
    'driver' => 'Cake\Database\Driver\Mysql',
    'persistent' => false,
    'host' => $host,
    'username' => $username,
    'password' => $pwd,
    'database' => $database_name,
    'encoding' => 'utf8mb4',
    'timezone' => 'UTC',
]);


// -------- MAIN --------

$reader = IOFactory::createReaderForFile($pathToFile);
$spreadsheet = $reader->load($pathToFile);

$arrayCoordonnees = $spreadsheet->getSheetByName('coordonnées ')->rangeToArray('A2:U1353',null);
$array = $spreadsheet->getSheetByName('famille')->rangeToArray('A3:AJ1354','');

unset($spreadsheet);

$arrayColonnesAges = [4,8,12,16,20,24,28,32];

//ORM Cake
$connection = ConnectionManager::get('default');
$tableFamilles = TableRegistry::getTableLocator()->get('Familles');
$tablePersonnes = TableRegistry::getTableLocator()->get('Personnes');
$tableContrats = TableRegistry::getTableLocator()->get('Contrats');
$tableLiens = TableRegistry::getTableLocator()->get('Liens');
$tableHoraires = TableRegistry::getTableLocator()->get('Horaires');
$tableTransactions = TableRegistry::getTableLocator()->get('Transactions');
$tablePermanences = TableRegistry::getTableLocator()->get('Permanences');

$lienPrincipal = $tableLiens->find()->where(['nom' => 'principal'])->firstOrFail();
$lienEnfant = $tableLiens->find()->where(['nom' => 'enfant'])->firstOrFail();
$lienConjoint = $tableLiens->find()->where(['nom' => 'conjoint'])->firstOrFail();
$lienDivers = $tableLiens->find()->where(['nom' => 'divers'])->firstOrFail();
$horaire14 = $tableHoraires->find()->where(['heure_debut' => '14:00:00'])->firstOrFail();
$horaire10 = $tableHoraires->find()->where(['heure_debut' => '10:00:00'])->firstOrFail();
$achats = $tableTransactions->find()->where(['type' => 'achat'])->firstOrFail();

$idInit = 499;
foreach ($arrayCoordonnees as $keyRowCoord => $rowCoordonnees){
    $idInit++;

    if($rowCoordonnees[2] != ''){
        //Famille et lien principal
        echo 'Famille : '.$rowCoordonnees[1].' '.$rowCoordonnees[2].' | ';
        
        $newFamille = $tableFamilles->newEmptyEntity();
        $newFamille->id = $idInit;
        $newFamille->adresse = $rowCoordonnees[3].' '.$rowCoordonnees[4];
        $newFamille->complement_adresse = $rowCoordonnees[5];
        $newFamille->code_postal = $rowCoordonnees[6];
        $newFamille->ville = $rowCoordonnees[7];
        $rowCoordonnees[10] == 'OUI' ? $newFamille->politique_ville = true : $newFamille->politique_ville = false;
        if(isset($rowCoordonnees[11]) && $rowCoordonnees[11] != ''){
            $newFamille->contact_date = FrozenDate::createFromFormat('n/j/Y',strval($rowCoordonnees[11]))->format('Y-m-d');
        }
        
        $persPrinc = $tablePersonnes->newEmptyEntity();
        $persPrinc->famille_id = $idInit;
        $persPrinc->lien_id = $lienPrincipal->id;
        $persPrinc->nom = $rowCoordonnees[1];
        $persPrinc->prenom = $rowCoordonnees[2];
        $persPrinc->sexe = $array[$keyRowCoord][2];
        $persPrinc->num_portable = preg_replace('# #','',strval($rowCoordonnees[8]));
        $persPrinc->mail = $rowCoordonnees[9];
        if(isset($array[$keyRowCoord][11]) && $array[$keyRowCoord][11] != ''){
            $persPrinc->date_naissance = FrozenDate::createFromFormat('n/j/Y',strval($array[$keyRowCoord][11]))->format('Y-m-d');
        }

        echo $tableFamilles->save($newFamille) != false ? '. | ' : 'KO |';

        if(isset($array[$keyRowCoord][5]) && $array[$keyRowCoord][5] != ''){
            $conjoint = $tablePersonnes->newEmptyEntity();
            $conjoint->famille_id = $idInit;
            $conjoint->lien_id = $lienConjoint->id;
            $conjoint->nom = $rowCoordonnees[1];
            $conjoint->prenom = $array[$keyRowCoord][5];
            $conjoint->sexe = $array[$keyRowCoord][6];
            if(isset($array[$keyRowCoord][7]) && $array[$keyRowCoord][7] != ''){
                $conjoint->date_naissance = FrozenDate::createFromFormat('n/j/Y',strval($array[$keyRowCoord][7]))->format('Y-m-d');
            }
            echo $tablePersonnes->save($conjoint) != false ? '. | ' : 'KO |';
        }

        for ($i=0; $i < 7 ; $i++) { 
            $indexColonnePrenom = 9 + ($i * 4);
            if(!isset($array[$keyRowCoord][$indexColonnePrenom]) || $array[$keyRowCoord][$indexColonnePrenom] == ""){
                break;
            }
            
            $enfant = $tablePersonnes->newEmptyEntity();
            $enfant->famille_id = $idInit;
            if($array[$keyRowCoord][$indexColonnePrenom+3] > 15){
                $enfant->lien_id = $lienDivers->id;
            }else{
                $enfant->lien_id = $lienEnfant->id;
            }
            $enfant->nom = $rowCoordonnees[1];
            $enfant->prenom = $array[$keyRowCoord][$indexColonnePrenom];
            $enfant->sexe = $array[$keyRowCoord][$indexColonnePrenom+1];
            if(isset($array[$keyRowCoord][$indexColonnePrenom+2]) && $array[$keyRowCoord][$indexColonnePrenom+2] != '' && $i != 6){
                $enfant->date_naissance = FrozenDate::createFromFormat('n/j/Y',strval($array[$keyRowCoord][$indexColonnePrenom+2]))->format('Y-m-d');
            }
            echo $tablePersonnes->save($enfant) != false ? '. | ' : 'KO | ';
        }
        echo $tablePersonnes->save($persPrinc) != false ? '. | ' : 'KO | ';
        
        
        // CONTRATS 
        echo ' CONTRATS | ';

        // Contrat 1
        $contrat1 = $tableContrats->newEmptyEntity();
        $contrat1->recurrence = 1;
        if($rowCoordonnees[11] == ''){
            $contrat1->date_debut = FrozenDate::createFromFormat('n/j/Y',strval($rowCoordonnees[16]))->addDays(-1)->format('Y-m-d'); echo '<strong>WARNING DATE ! </strong>| ';
            $contrat1->date_fin = FrozenDate::createFromFormat('n/j/Y',strval($rowCoordonnees[16]))->format('Y-m-d');
        }else{
            $contrat1->date_debut = FrozenDate::createFromFormat('n/j/Y',strval($rowCoordonnees[11]))->format('Y-m-d');
        }
        $contrat1->duree = 1;
        $contrat1->famille_id = $idInit;
        $contrat1->transaction_id = $achats->id;
        $contrat1->frais = 5;
        $contrat1->frais_paid = true;

        // Contrat 2
        if($rowCoordonnees[12] != '' && $rowCoordonnees[12] != '8/05/2/2022'){
            $contrat1->date_fin = FrozenDate::createFromFormat('n/j/Y',strval($rowCoordonnees[12]))->format('Y-m-d');
            $contrat2 = $tableContrats->newEmptyEntity();
            $contrat2->recurrence = 2;
            $contrat2->date_debut = FrozenDate::createFromFormat('n/j/Y',strval($rowCoordonnees[12]))->format('Y-m-d');
            $contrat2->duree = 1;
            $contrat2->famille_id = $idInit;
            $contrat2->transaction_id = $achats->id;
            $contrat2->frais = 5;
            $contrat2->frais_paid = true;

            // Contrat 3
            if($rowCoordonnees[13] != ''){
                $contrat2->date_fin = FrozenDate::createFromFormat('n/j/Y',strval($rowCoordonnees[13]))->format('Y-m-d');
                $contrat3 = $tableContrats->newEmptyEntity();
                $contrat3->recurrence = 3;
                $contrat3->date_debut = FrozenDate::createFromFormat('n/j/Y',strval($rowCoordonnees[13]))->format('Y-m-d');
                $contrat3->duree = 1;
                $contrat3->famille_id = $idInit;
                $contrat3->transaction_id = $achats->id;
                $contrat3->frais = 5;
                $contrat3->frais_paid = true;
    
                // Contrat 4
                if($rowCoordonnees[14] != ''){
                    $contrat3->date_fin = FrozenDate::createFromFormat('n/j/Y',strval($rowCoordonnees[14]))->format('Y-m-d');
                    $contrat4 = $tableContrats->newEmptyEntity();
                    $contrat4->recurrence = 4;
                    $contrat4->date_debut = FrozenDate::createFromFormat('n/j/Y',strval($rowCoordonnees[14]))->format('Y-m-d');
                    if($rowCoordonnees[16] == ''){
                        $contrat4->date_fin = '2022-09-15';
                    }else{
                        $contrat4->date_fin = FrozenDate::createFromFormat('n/j/Y',strval($rowCoordonnees[16]))->format('Y-m-d');
                    }
                    $contrat4->duree = 1;
                    $contrat4->famille_id = $idInit;
                    $contrat4->transaction_id = $achats->id;
                    $contrat4->frais = 5;
                    $contrat4->frais_paid = true;

                    // Permanence
                    if ($rowCoordonnees[15] == 'X'){
                        if($rowCoordonnees[17] == 'X'){
                            $contrat4->permanence_id = $tablePermanences->find()->where(['nom' => 'mardi','couleur' => 'vert'])->firstOrFail()->id;
                            $contrat4->horaire_id = $horaire14->id;
                        }elseif ($rowCoordonnees[18] == 'X'){
                            $contrat4->permanence_id = $tablePermanences->find()->where(['nom' => 'mardi','couleur' => 'jaune'])->firstOrFail()->id;
                            $contrat4->horaire_id = $horaire14->id;
                        }elseif($rowCoordonnees[19] == 'X'){
                            $contrat4->permanence_id = $tablePermanences->find()->where(['nom' => 'vendredi','couleur' => 'bleu'])->firstOrFail()->id;
                            $contrat4->horaire_id = $horaire14->id;
                        }elseif($rowCoordonnees[20] == 'X'){
                            $contrat4->permanence_id = $tablePermanences->find()->where(['nom' => 'vendredi','couleur' => 'rose'])->firstOrFail()->id;
                            $contrat4->horaire_id = $horaire14->id;
                        }else{ // Mardi jaune par défaut
                            $contrat4->permanence_id = $tablePermanences->find()->where(['nom' => 'mardi','couleur' => 'jaune'])->firstOrFail()->id;
                            $contrat4->horaire_id = $horaire14->id;
                        }
                    } elseif($rowCoordonnees[15] == 'SO'){
                        $contrat4->permanence_id = $tablePermanences->find()->where(['nom' => 'samedi','couleur' => 'orange'])->firstOrFail()->id;
                        $contrat4->horaire_id = $horaire10->id;
                    } elseif($rowCoordonnees[15] == 'SV'){
                        $contrat4->permanence_id = $tablePermanences->find()->where(['nom' => 'samedi','couleur' => 'violet'])->firstOrFail()->id;
                        $contrat4->horaire_id = $horaire10->id;
                    }else {
                        $contrat4->permanence_id = $tablePermanences->find()->where(['nom' => 'mardi','couleur' => 'jaune'])->firstOrFail()->id;
                        $contrat4->horaire_id = $horaire14->id;
                    }

                    echo $tableContrats->save($contrat4) != false ? '. | ' : 'KO | ';
                }
                // Permanence
                if ($rowCoordonnees[15] == 'X'){
                    if($rowCoordonnees[17] == 'X'){
                        $contrat3->permanence_id = $tablePermanences->find()->where(['nom' => 'mardi','couleur' => 'vert'])->firstOrFail()->id;
                        $contrat3->horaire_id = $horaire14->id;
                    }elseif ($rowCoordonnees[18] == 'X'){
                        $contrat3->permanence_id = $tablePermanences->find()->where(['nom' => 'mardi','couleur' => 'jaune'])->firstOrFail()->id;
                        $contrat3->horaire_id = $horaire14->id;
                    }elseif($rowCoordonnees[19] == 'X'){
                        $contrat3->permanence_id = $tablePermanences->find()->where(['nom' => 'vendredi','couleur' => 'bleu'])->firstOrFail()->id;
                        $contrat3->horaire_id = $horaire14->id;
                    }elseif($rowCoordonnees[20] == 'X'){
                        $contrat3->permanence_id = $tablePermanences->find()->where(['nom' => 'vendredi','couleur' => 'rose'])->firstOrFail()->id;
                        $contrat3->horaire_id = $horaire14->id;
                    }else{ // Mardi jaune par défaut
                        $contrat3->permanence_id = $tablePermanences->find()->where(['nom' => 'mardi','couleur' => 'jaune'])->firstOrFail()->id;
                        $contrat3->horaire_id = $horaire14->id;
                    }
                } elseif($rowCoordonnees[15] == 'SO'){
                    $contrat3->permanence_id = $tablePermanences->find()->where(['nom' => 'samedi','couleur' => 'orange'])->firstOrFail()->id;
                    $contrat3->horaire_id = $horaire10->id;
                } elseif($rowCoordonnees[15] == 'SV'){
                    $contrat3->permanence_id = $tablePermanences->find()->where(['nom' => 'samedi','couleur' => 'violet'])->firstOrFail()->id;
                    $contrat3->horaire_id = $horaire10->id;
                } else {
                    $contrat3->permanence_id = $tablePermanences->find()->where(['nom' => 'mardi','couleur' => 'jaune'])->firstOrFail()->id;
                    $contrat3->horaire_id = $horaire14->id;
                }
                if(!isset($contrat3->date_fin)){
                    if($rowCoordonnees[16] == ''){
                        $contrat3->date_fin = '2022-09-15';
                    }else{
                        $contrat3->date_fin = FrozenDate::createFromFormat('n/j/Y',strval($rowCoordonnees[16]))->format('Y-m-d');
                    }
                }
                echo $tableContrats->save($contrat3) != false ? '. | ' : 'KO | ';
            }
            // Permanence
            if ($rowCoordonnees[15] == 'X'){
                if($rowCoordonnees[17] == 'X'){
                    $contrat2->permanence_id = $tablePermanences->find()->where(['nom' => 'mardi','couleur' => 'vert'])->firstOrFail()->id;
                    $contrat2->horaire_id = $horaire14->id;
                }elseif ($rowCoordonnees[18] == 'X'){
                    $contrat2->permanence_id = $tablePermanences->find()->where(['nom' => 'mardi','couleur' => 'jaune'])->firstOrFail()->id;
                    $contrat2->horaire_id = $horaire14->id;
                }elseif($rowCoordonnees[19] == 'X'){
                    $contrat2->permanence_id = $tablePermanences->find()->where(['nom' => 'vendredi','couleur' => 'bleu'])->firstOrFail()->id;
                    $contrat2->horaire_id = $horaire14->id;
                }elseif($rowCoordonnees[20] == 'X'){
                    $contrat2->permanence_id = $tablePermanences->find()->where(['nom' => 'vendredi','couleur' => 'rose'])->firstOrFail()->id;
                    $contrat2->horaire_id = $horaire14->id;
                }else{ // Mardi jaune par défaut
                    $contrat2->permanence_id = $tablePermanences->find()->where(['nom' => 'mardi','couleur' => 'jaune'])->firstOrFail()->id;
                    $contrat2->horaire_id = $horaire14->id;
                }
            } elseif($rowCoordonnees[15] == 'SO'){
                $contrat2->permanence_id = $tablePermanences->find()->where(['nom' => 'samedi','couleur' => 'orange'])->firstOrFail()->id;
                $contrat2->horaire_id = $horaire10->id;
            } elseif($rowCoordonnees[15] == 'SV'){
                $contrat2->permanence_id = $tablePermanences->find()->where(['nom' => 'samedi','couleur' => 'violet'])->firstOrFail()->id;
                $contrat2->horaire_id = $horaire10->id;
            } else {
                $contrat2->permanence_id = $tablePermanences->find()->where(['nom' => 'mardi','couleur' => 'jaune'])->firstOrFail()->id;
                $contrat2->horaire_id = $horaire14->id;
            }
            if(!isset($contrat2->date_fin)){
                if($rowCoordonnees[16] == ''){
                    $contrat2->date_fin = '2022-09-15';
                }else{
                    $contrat2->date_fin = FrozenDate::createFromFormat('n/j/Y',strval($rowCoordonnees[16]))->format('Y-m-d');
                }
            }
            echo $tableContrats->save($contrat2) != false ? '. | ' : 'KO | ';
        }
        // Permanence
        if ($rowCoordonnees[15] == 'X'){
            if($rowCoordonnees[17] == 'X'){
                $contrat1->permanence_id = $tablePermanences->find()->where(['nom' => 'mardi','couleur' => 'vert'])->firstOrFail()->id;
                $contrat1->horaire_id = $horaire14->id;
            }elseif ($rowCoordonnees[18] == 'X'){
                $contrat1->permanence_id = $tablePermanences->find()->where(['nom' => 'mardi','couleur' => 'jaune'])->firstOrFail()->id;
                $contrat1->horaire_id = $horaire14->id;
            }elseif($rowCoordonnees[19] == 'X'){
                $contrat1->permanence_id = $tablePermanences->find()->where(['nom' => 'vendredi','couleur' => 'bleu'])->firstOrFail()->id;
                $contrat1->horaire_id = $horaire14->id;
            }elseif($rowCoordonnees[20] == 'X'){
                $contrat1->permanence_id = $tablePermanences->find()->where(['nom' => 'vendredi','couleur' => 'rose'])->firstOrFail()->id;
                $contrat1->horaire_id = $horaire14->id;
            }else{ // Mardi jaune par défaut
                $contrat1->permanence_id = $tablePermanences->find()->where(['nom' => 'mardi','couleur' => 'jaune'])->firstOrFail()->id;
                $contrat1->horaire_id = $horaire14->id;
            }
        } elseif($rowCoordonnees[15] == 'SO'){
            $contrat1->permanence_id = $tablePermanences->find()->where(['nom' => 'samedi','couleur' => 'orange'])->firstOrFail()->id;
            $contrat1->horaire_id = $horaire10->id;
        } elseif($rowCoordonnees[15] == 'SV'){
            $contrat1->permanence_id = $tablePermanences->find()->where(['nom' => 'samedi','couleur' => 'violet'])->firstOrFail()->id;
            $contrat1->horaire_id = $horaire10->id;
        } else {
            $contrat1->permanence_id = $tablePermanences->find()->where(['nom' => 'mardi','couleur' => 'jaune'])->firstOrFail()->id;
            $contrat1->horaire_id = $horaire14->id;
        }
        if(!isset($contrat1->date_fin)){
            if($rowCoordonnees[16] == ''){
                $contrat1->date_fin = '2022-09-15';
            }else{
                $contrat1->date_fin = FrozenDate::createFromFormat('n/j/Y',strval($rowCoordonnees[16]))->format('Y-m-d');
            }
        }
        echo $tableContrats->save($contrat1) != false ? '. | ' : 'KO | ';
        echo '<BR>';
    }

}

?>
<!-- DEBUG
<table border="1">
    <tbody>
<?php
foreach($arrayCoordonnees as $keyRow => $row){
    echo "<tr><td>$keyRow</td>";
    foreach($row as $key => $value){
        //if(!in_array($key,$arrayColonnesAges)){
            echo '<td>'.$key.' '.$value.'</td>';
        //}
    }
    echo "</tr>";
}
?>
</tbody>
</table>
-->