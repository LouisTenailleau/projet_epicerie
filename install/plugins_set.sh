# Si ca ne marche pas bien, on peut essayer d'executer ce script avec "sudo"

# Se placer à la racine du projet (/))
cd ../

# Si update ne se fait pas bien, ne pas hesiter a supprimer tout le contenu de vendor/ pour tout re-telecharger :
#rm -rf vendor/*
#rm composer.lock

# Creation dossier vendor/ si n'existe pas encore
if [ ! -d vendor/ ] ; then
	mkdir vendor/
	chmod 777 vendor/
fi

# Pour eviter erreur suivante de php composer :
## Script App\Console\Installer::postInstall handling the post-install-cmd event terminated with an exception
##  [ErrorException]
##  chmod(): Operation not permitted
## ou encore celle-ci :
##  [ErrorException]
##  mkdir(): Permission denied
#sudo chmod -R 777 tmp/
[ -d tmp/ ] && chmod -R 777 tmp/





# Install/update plugins:
echo "Execution de composer..."
php composer.phar $1
#php composer.phar update
#php composer.phar install



# Installation manuelle du plugin Bootstrap-UI pour eviter d'installer NodeJS (npm) :
#[ ! -d webroot/bootstrap_u_i/ ] && mkdir webroot/bootstrap_u_i/ && cp -rp install/bootstrap_ui_install_sans_nodejs_npm/* webroot/bootstrap_u_i/


# Installation des Assets
# (EP 24/5/19) parfois necessaire
echo
echo "Execution de cake plugin assets..."
# tous les plugins :
bin/cake plugin assets symlink
# ou bien un par un :
#bin/cake plugin assets symlink DebugKit
#bin/cake plugin assets symlink CrudView
#bin/cake plugin assets symlink BootstrapUI
# (EP 20200125) Nécessite bin/cake et config/bootstrap.php
# Cela va creer les liens (ou dossiers) suivants (qui sont donc ignorés du git) :
# - For plugin: BootstrapUI
# => copied assets to directory /Users/epallier/_PROJ/_W/LABINVENT/SOURCE/labinvent202101/webroot/bootstrap_u_i
# - For plugin: DebugKit
# => created symlink /Users/epallier/_PROJ/_W/LABINVENT/SOURCE/labinvent202101/webroot/debug_kit
# - For plugin: Dompdf
# => created symlink /Users/epallier/_PROJ/_W/LABINVENT/SOURCE/labinvent202101/webroot/dompdf


# Installation manuelle des fichiers manquants de Bootstrap-UI pour eviter d'avoir a installer NodeJS (npm) :
[ ! -d webroot/bootstrap_u_i/css ] && echo "Le lien bootstrap_u_i n'a pas été créé dans webroot/ => ABORT !!" && exit 1
[ ! -f webroot/bootstrap_u_i/css/bootstrap.css ] && cp -r install/bootstrap_ui_install_sans_nodejs_npm/* webroot/bootstrap_u_i/


# Retour a la case depart
#cd -
cd install/
