#!/bin/bash

# Mac ou Linux (par défaut)
MACOS=0
# Mac
if [[ $1 == "macos" ]] ; then
	MACOS=1
	# on supprime $1
	shift
fi
#echo $MACOS

CONF_FILE=../../config/app_local.php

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

# Ce script attend un argument $1 qui est le nom du script sql à exécuter
# Exit if no argument
[[ $1 == '' ]] && abort "il faut indiquer un nom de script sql"
sqlscript=$1
#echo $sqlscript




# Exit si ce script n'existe pas
# Juste le nom du script sql, sans le path qui pourrait être devant
sqlscript=$(basename $sqlscript)
if [[ ! -f ./script_sql/$sqlscript ]] ; then
	abort "Le script SQL ./script_sql/$sqlscript n'existe pas" 
fi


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
	exit
fi


#cp -p ./script_sql/db-update-2016-07-01-irap.sql ./script_sql/db-update-2016-07-01-irap-build.sql
#cp -p ./script_sql/$sqlscript.sql ./script_sql/$sqlscript-build.sql || abort
cp ./script_sql/$sqlscript_name.sql ./script_sql/$sqlscript_name-build.sql || abort
#ls -l ./script_sql/

# Execute sql update script
if [[ $MACOS == 1 ]] ; then
	# MacOS only :
	sed -e "s/_database_/$database/" -i '' ./script_sql/$sqlscript_name-build.sql || abort
else
	# Linux :
	sed -e "s/_database_/$database/" -i ./script_sql/$sqlscript_name-build.sql || abort
fi
mysql --user=$username --password=$password -h $host < ./script_sql/$sqlscript_name-build.sql || abort

# Delete temporary file and cakephp cache (-f avoids warning if no file)
rm -f ./script_sql/$sqlscript_name-build.sql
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


echo "NOW, it is better to clear cakephp cache : "
echo "bin/cake cache clear_all"
echo "OR (maybe with sudo)"
echo "cd tmp/ ; rm -f cache/models/*"
echo
echo
