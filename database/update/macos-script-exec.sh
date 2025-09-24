# Pour Mac OS recent (10.10, Yosemite), la syntaxe du SED est differente
# Il faut donc transformer les instructions sed a l'interieur des fichiers bash

# USAGE: macos-db-update.sh db-update.sh db-update-xxxx-xx-xx.sql
#### old USAGE: macos-db-update.sh db-update-xxxx-xx-xx.sh

cp $1 $1.macos
chmod +x $1.macos
sed -e "s/ -i / -i '' /" -i '' $1.macos
./$1.macos $2
rm -rf $1.macos
