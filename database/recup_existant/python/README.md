# Epicerie solidaire de La Main tendue 31
Récupération de l'existant

## Description
Migration des données des bénéficiaires de l'épicerie ainsi que l'historique de leur visites à l'épicerie stockées actuellement dans excel vers une base de donnée

## Technologie
Python: version 3.7.3 (sur ovh)

## Installation

* Récupération des scripts suivants dans le répertoire Git Lab du projet "database/recup_existant":
requirements.txt
input_parameters.py
migrateData.py
lectureVisitesEpicerie.py

* Création environment virtuel par la commande:
`python -m venv <environment name>`

* Activer l'environment virtuel par la commande (sous unix/linux):
`source env/bin/activate` 

* Installation des packages nécessaires aux scripts dans l'environment virtuel:
`python install -r requirements.txt`

* Pour déactiver l'environment virtuel si besoin:
`deactivate`

* Arborescence conseillée avec création des dossiers suivants:
  * "Input_fichiers" pour le dépot des fichiers excel à traiter (le fichier central et les fichiers de visites à l'épicerie)
  * "Log" pour la stockage des logs

## Execution

### Pré-requis

Environment virtuel activé

#### Fichier de configuration
Le fichier **input_parameters.py** doit être mis à jour pour renseigner:
* Le niveau de LOG
* Les noms des fichiers excel à traiter
* L'url de la base de donnée
* Les noms des fichiers de log

#### Etat de la base données
Les tables référentielles doivent être renseignées comme à l'initialisation de la base de donnée.

La table "planning_permanences" doit contenir toutes les dates de permanences des fichiers de visite à charger.

Toutes les tables non référentielles doivent être vides.
Le script "vidage_tables_non_referentielles.sql" permet de vider ces tables.
Ce script peut être récupéré dans le répertoire Git Lab du projet "database/recup_existant"

### Traitement du fichier central
Lancement du traitement via la commande:
`python migrateData.py`

### Traitement d'un fichier épicerie
Lancement du traitement de 2 façons possibles, le fichier à traiter est donné en argument de la ligne de commande:
`python lectureVisitesEpicerie.py <Nom du fichier épicerie>` 
le fichier à traiter est donné dans le fichier dans le fichier "input_parameters.py"
`python lectureVisitesEpicerie.py`

La première façon prédomine sur la deuxième. 
Si le fichier est donné en argument, la valeur dans le fichier "input_parameters.py" ne sera pas vérifiée.

Pour traiter automatiquement tous les fichiers épicerie, il est possible donc de créer un script shell qui lit et boucle sur tous les fichiers à traiter en les passant en argument de la ligne de commande.
