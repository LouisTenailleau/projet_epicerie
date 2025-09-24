#!/bin/bash


# Mac ou Linux (par défaut)
MACOS=0
# Mac
[[ $1 == "macos" ]] && MACOS=1
#echo $MACOS

CONF_FILE=../../config/app_local.php
sqlscript=test_data.sql

function abort() {
	echo "******************************************************"
	echo "!!! Script $0 aborté à cause d'une erreur d'exécution !!!"	
	echo "******************************************************"
	echo $1
	exit 1
}


# Pour Mac OS recent (>=10.10, Yosemite), la syntaxe du SED est differente
# Il faut donc exécuter ce script de la manière suivante :
# ./macos-db-update.sh <ce_script.sh> db-update-AAAA-MM-JJ.sql

# Mode DEBUG (=1 pour activer)
DEBUG=0
#DEBUG=1



if [ ! -f $CONF_FILE ] ; then
	echo "Vous devez executer ce script depuis le dossier database/update/"
	exit 1
fi

#echo $sqlscript




# Nom du script sql, sans l'extension .sql
sqlscript_name=${sqlscript%%.*}
#echo $sqlscript_name

# Get login, pass, dbname, and hostname
host=$(grep " 'host' =>" $CONF_FILE | cut -d"'" -f4 | head -1) || abort
database=$(grep " 'database'" $CONF_FILE | cut -d"'" -f4 | head -1) || abort
username=$(grep " 'username'" $CONF_FILE | cut -d"'" -f4 | head -1) || abort
password=$(grep " 'password'" $CONF_FILE | cut -d"'" -f4 | head -1) || abort

if [[ $DEBUG == 1 ]] ; then
	echo "host: $host"
	echo "db: $database"
	echo "user: $username"
	echo "pass: $password"
	#exit
fi


# Copie temporaire du script sql (on lui ajoute un "use database" et le vidage initial des tables non referentielles)
f='.'
sqlscript_tmp_name=$sqlscript_name-build.sql

#cp -p ./script_sql/db-update-2016-07-01-irap.sql ./script_sql/db-update-2016-07-01-irap-build.sql
#cp -p ./script_sql/$sqlscript.sql ./script_sql/$sqlscript-build.sql || abort

#cp -p ./$f/$sqlscript_name.sql ./$f/$sqlscript_tmp_name || abort
#ls -l ./script_sql/

echo "use _database_;" > ./$f/$sqlscript_tmp_name
cat ../recup_existant/vidage_tables_non_referentielles.sql >> ./$f/$sqlscript_tmp_name
cat ./$f/$sqlscript_name.sql >> ./$f/$sqlscript_tmp_name || abort


# Remplace _database_
if [[ $MACOS == 1 ]] ; then
	# MacOS only :
	sed -e "s/_database_/$database/" -i '' ./$f/$sqlscript_tmp_name || abort
else
	# Linux :
	sed -e "s/_database_/$database/" -i ./$f/$sqlscript_tmp_name || abort
fi

# Execute sql update script
if [[ $DEBUG == 0 ]] ; then 
	mysql --user=$username --password=$password -h $host < ./$f/$sqlscript_tmp_name || abort
fi

# Delete temporary file and cakephp cache (-f avoids warning if no file)
[[ $DEBUG == 0 ]] && rm -f ./$f/$sqlscript_tmp_name
##sudo rm -f ../../tmp/cache/models/*
# Vraiment utile ?
##sudo rm -f ../../tmp/cache/persistent/*
#ls -l ./script_sql/

# Faire ca aussi si ca suffit pas...
#sudo chmod -R 777 ../../tmp
#sudo chmod -R 777 ../../vendor
#sudo chmod -R 777 ../../webroot


# PLUGIN update
# Installation plugin cakephp-dompdf
# (on va a la racine du projet)
#cd ../../
#php composer.phar require daoandco/cakephp-dompdf
#bin/cake plugin assets symlink
#cd -
