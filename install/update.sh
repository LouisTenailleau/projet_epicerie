#!/usr/bin/env bash



function abort() {
	error_msg=$1
	echo "******************************************************"
	echo "!!! Script $0 aborté à cause d'une erreur d'exécution !!!"	
	echo "******************************************************"
	echo $error_msg
	exit 1
}


# ----------------------------------------
# 0a) Affichage de la version courante du logiciel
# ----------------------------------------

echo
echo "------------------------------"
echo " Version actuelle du logiciel"
echo "------------------------------"
grep Application ../templates/layout/bootstrap_with_navbar.php
#grep "^Version:" ../README.md
#grep "^Date:" ../README.md
echo
echo




# ----------------------------------------
# 0b) Sauvegarde de certains éléments (dans /tmp) 
# (pour voir s'ils vont changer après le "git pull") 
# ----------------------------------------

# a) Sauvegarde du fichier composer.json
cp -fp ../composer.json /tmp/ || abort
######[[ $TEST == 1 ]] && cp ../composer.lock /tmp/composer.json
composer_json_prev=/tmp/composer.json





# ----------------------------------------
# 1) Mise à jour du code source (git pull)
# ----------------------------------------
#db_update_scripts_after=( "key1" "key2" "key3" "key4" "key5" "key6" "key7" "key8" "key9" "key10" "key0" "key11" )
echo
echo "********************************************"
echo "* 1) Mise à jour du code source (git pull) *"
echo "********************************************"
cd ../ || abort
#git -c http.sslVerify=false pull || abort
git pull || abort
cd - > /dev/null || abort



# ----------------------------------------
# 2) Mise a jour des plugins php (dossier vendor/) si nécessaire 
# (seulement si le fichier composer.json a changé)
# ----------------------------------------
echo
echo
echo
echo
echo "************************************************************"
echo "* 2) Mise à jour des plugins php (seulement si nécessaire) *"
echo "************************************************************"

#chmod +x plugins_set.sh
#chmod +x plugins_update.sh
#chmod +x plugins_install.sh

diff ../composer.json $composer_json_prev >/dev/null

# Attention, ne pas faire "update" mais "install"
# car "install" n'installe que les NOUVEAUX plugins non déjà installés
# et "update" risquerait aussi d'installer des versions plus récentes
# que les plugins qui sont déjà installés (et donc pas encore testés)
##[[ $? == 1 ]] && ./plugins_install.sh
if [[ $? == 0 ]] ; then
	echo "==> PAS NÉCESSAIRE"
else
	#echo "OUI"
	#./plugins_install.sh
	./plugins_update.sh
fi

# Positionnement correct des droits pour DebugKit dans /tmp/
# Le fichier sqlite de debugkit doit etre accessible en ecriture au serveur web
# (ou par défaut a tout le monde...)
# drwxrwxrwx  tmp/
# -rw-rw-rw-  debug_kit.sqlite
chmod 777 ../tmp
chmod 666 ../tmp/debug_kit.sqlite

# Les liens vers les plugins dans /webroot/ ne doivent pas etre absolus mais relatifs
# (car sinon, on risque d'avoir un refus d'access "access denied")
# Les liens doivent donc etre de la forme ../vendor/...
# ex, pour debugkit :
# debug_kit@ -> ../vendor/cakephp/debug_kit/webroot
# TODO: ...TODO...


# ----------------------------------------
# 3) Mise a jour de la BD (si nécessaire) 
# (seulement s'il y a au moins 1 nouveau script db-update-YYYY-MM-DD.sql dans database/update/script_sql/)
# ----------------------------------------

echo
echo
echo
echo
echo "******************************************************************"
echo "* 3) Mise à jour de la Base de Données (seulement si nécessaire) *"
echo "******************************************************************"
echo
echo "TODO: PAS ENCORE FAIT - (TODO !!!)"


echo
echo
echo "CLEAR CACHE"
cd ../
bin/cake cache clear_all

echo
echo "------------------------------"
echo " Nouvelle Version du logiciel"
echo "------------------------------"
grep Application templates/layout/bootstrap_with_navbar.php


echo
echo
echo
echo "=> MISE À JOUR TERMINÉE"
echo



