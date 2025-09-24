<?php
require '../vendor/autoload.php';

use Cake\Datasource\ConnectionManager;

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use \PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Reader\IReadFilter;

$ext = '.xlsx';

// Variables de config
$host = 'localhost';
$username = 'root';
$pwd = '';
$database_name = 'epicerie';
$pathToFile = './liste_benevoles'.$ext;
$roles = [ // Selection des rôles (by ID) en fonction du nom du fichier Excel 
    "RESTO'RUE CUISINE" => 33,
    "RESTO'RUE DISTRIBUTION" => 34,
    "GRAINE2VIE" => 35,
    "APPROVISIONNEMENT" => 5,
    "ACCUEIL" => 13,
    "COMMISSION" => 8,
    "SUIVI SOCIAL" => 14,
    "CONSEIL D'ADMINISTRATION" => 36,
    "SOLIDARIBUS" => 20,
    "INFORMATIQUE" => 23,
    "TRAVAUX" => 37,
    "NPT" => 37,
    "KoKeLiKo" => 21,
    "CALLIGRAPHIE" => 37,
];

/**  Define a Read Filter class implementing \PhpOffice\PhpSpreadsheet\Reader\IReadFilter  */
class MyReadFilter implements IReadFilter
{
    public function readCell($columnAddress, $row, $worksheetName = '')
    {
        // Read rows 1 to 7 and columns A to I only
        if ($row >= 5 && $row <= 142) {
            if (in_array($columnAddress, range('A', 'I'))) {
                return true;
            }
        }

        return false;
    }
}

$filterSubset = new MyReadFilter();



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
    'cacheMetadata' => true,
]);


// -------- MAIN --------

$connection = ConnectionManager::get('default');

$reader = IOFactory::createReaderForFile($pathToFile);
$reader->setReadFilter($filterSubset);
$spreadsheet = $reader->load($pathToFile);

$array = $spreadsheet->getActiveSheet()->toArray(null, true, true, true);
$idEquipe = null;
foreach ($array as $row) {
    if(!isset($row['B']) && isset($row['A'])){
        $idEquipe = $roles[$row['A']];
        echo '<h3>EQUIPE : '.$row['A'].'</h3>';
    }else if(isset($row['A']) && isset($row['B']) && isset($row['C']) && isset($row['D']) && isset($row['E']) && isset($row['F']) && isset($row['G']) && isset($row['H']) && isset($row['I'])){
        echo '[AJOUT] '.$row['A'].' '.$row['B'];
        $dateNaiss = new DateTime(date_format($row['C'],'Y-m-d'));/*
        $connection
            ->execute(
                "INSERT INTO `Utilisateurs` (nom,prenom,date_naissance,adresse,code_postal,ville,telephone,email,date_entree,password) 
                    VALUES (:nom,:prenom,:date_naissance,:adresse,:code_postal,:ville,:telephone,:email,:date_entree,'none')", 
                [
                    'nom' => $row['A'],
                    'prenom' => $row['B'],
                    'date_naissance' => date_format($row['C'],'Y-m-d'),
                    'adresse' => $row['D'],
                    'code_postal' => $row['E'],
                    'ville' => $row['F'],
                    'telephone' => preg_replace('# #','',$row['G']),
                    'email' => $row['H'],
                    'date_entree' => $row['I'],
                ]);*/
        echo var_dump($dateNaiss) . " : OK <BR>";
    }else{
        echo '<strong>[Erreur]</strong> : '.  $row['B'] . '<BR>';
    }

}
/*
foreach($array as $row){
    var_dump($row); echo '<BR>';
}*/
