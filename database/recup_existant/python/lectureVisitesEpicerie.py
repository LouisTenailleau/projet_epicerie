# -*- coding: utf-8 -*-
# # Set-up
#

import input_parameters
import pandas
import numpy
import logging
import sys
import locale

# Config logging level
print(f"Fichier de log: {input_parameters.FIC_EPICERIE_LOG}", flush=True)
logging.basicConfig(filename=input_parameters.FIC_EPICERIE_LOG,level=input_parameters.LOG_LEVEL,
                    format='%(asctime)s - %(levelname)s:%(message)s')

# Nom et Path du fichier des visites à l'épicerie
fic = ""
if len(sys.argv) == 2:
    fic = sys.argv[1]
else:    
    fic = input_parameters.FIC_EPICERIE
logging.info(f"Fichier des visites à traiter:\n{fic}")

# Pour la connexion à la base de données
connect_string = input_parameters.CONNECT_STRING
if connect_string == "":
    logging.error("La valeur de l'URL de connexion DB n'est pas définie, "
                  "à spécifier dans le fichier input_parameters.py dans la variable CONNECT_STRING")
    exit(1)
else:
    logging.info(f"URL de connexion DB:\n{connect_string}")

# # Lecture du fichier

try:
    df_read = pandas.read_excel(fic,None,header=1,engine='openpyxl')
except FileNotFoundError:
    logging.error("Le fichier des visites à traiter n'a pas été trouvé, revoir son nom et path")
    exit(1)
except Exception as exc:
    logging.error(f"Unexpected error: {exc.__class__}\n{exc}")
    exit(1)
else:
    logging.info(f"Nombre d'onglets lues : {len(df_read)}")

# # Formatage de chaque onglet et des données avec un stockage dans un dataframe

# Mise en locale français
locale.setlocale(locale.LC_ALL, 'fr_FR')
# Récupération des données de chaque onglet dans un dataframe
df_data=pandas.DataFrame()
for sheet_name,df_sheet in df_read.items():
    # Identification du format de l'excel
    if 'famille_id' in df_sheet:
        df_sheet.rename(columns={'Unnamed: 1':'nom','Unnamed: 2':'prenom'},inplace=True)
    else:
        df_sheet.rename(columns={'Unnamed: 2':'nom','Unnamed: 3':'prenom'},inplace=True)
        df_sheet.columns.values[0] = 'famille_id'
    # Suppression des lignes de TOTAL
    df_sheet.drop(df_sheet[df_sheet['nom'].str.startswith('TOTAL') == True].index.to_list(),inplace=True)
    # Ajout de la colonne de type_transaction
    row_achat = df_sheet[df_sheet.iloc[:,0].str.startswith('AUTORISATION') == True].index.item()
    df_sheet.insert(1,'type_transaction','colis')
    df_sheet.loc[row_achat+1:,'type_transaction'] = 'achat'
    # Ajout de la colonne situation_exceptionnelle
    row_repere = df_sheet[df_sheet.iloc[:,0].str.contains('URGENCE') == True].index.item()
    df_sheet['situation_exceptionnelle'] = False
    df_sheet.loc[row_repere+1:row_achat,'situation_exceptionnelle'] = True
    row_repere = df_sheet[df_sheet.iloc[:,0].str.contains('ETUDE') == True].index.item()
    df_sheet.loc[row_repere+1:,'situation_exceptionnelle'] = True
    # Suppression des lignes avec aucun nom
    df_sheet.dropna(subset=['nom'],inplace=True)
    logging.info(f"Nombre de familles pour la permanence {sheet_name} : {len(df_sheet)}")
    #Ajout de la date de permanence
    df_sheet.insert(0,'planning_permanence_date',pandas.to_datetime(sheet_name + ' 2021',format='%A %d %B %Y'))
    df_data=df_data.append(df_sheet,True)

# Renommage des colonnes
df_data.rename(columns={'ESPECES':'paiement','POIDS SECS':'poids_sec','POIDS FRAIS':'poids_frais'},inplace=True)
 
# Ajout colonne espece (booléen à True si paiement en espèces)
df_data = df_data.assign(espece = True) 

#Récupération des montants CB
if 'C.B.' in df_data:
    row_cb = df_data['C.B.'].notna()
    df_data.loc[row_cb,'paiement'] = df_data.loc[row_cb,'C.B.']
    df_data.loc[row_cb,'espece'] = False

# Vérification de l'intégrité du paiement
if(df_data.paiement.count() != df_data.nom.count()):
    logging.warning(f"La valeur de la colonne espèces est nulle pour ligne(s) suivante(s) \n {df_data[df_data.paiement.isna()].to_string()}")

# Propagation des horaires de passage
list_index_horaire = df_data[df_data['HEURE PASSAGE'].notna()].index.to_list()
index_horaire_start = list_index_horaire[0]
for index_list in range(1,len(list_index_horaire)):
    index_horaire_end = list_index_horaire[index_list]
    horaire = df_data.loc[index_horaire_start,'HEURE PASSAGE']
    df_data.loc[index_horaire_start+1:index_horaire_end-1,'HEURE PASSAGE'] = horaire
    index_horaire_start = index_horaire_end
horaire = df_data.loc[index_horaire_start,'HEURE PASSAGE']
df_data.loc[index_horaire_start+1:,'HEURE PASSAGE'] = horaire
# Enlever les horaires pour les situations exceptionnelles qui sont bénévoles
df_data.loc[df_data['situation_exceptionnelle'],'HEURE PASSAGE'] = numpy.nan


# Identification des valeurs non numériques de paiement
row_absences = df_data.paiement.isna() | (df_data.paiement.str.isdigit() == False)
# Report des valeurs non numériques de paiement dans Observation
df_data.loc[row_absences & df_data.OBSERVATION.notna(),'OBSERVATION'] = df_data.loc[row_absences,'OBSERVATION'] + ' ' + df_data.loc[row_absences,'paiement'] 
df_data.loc[row_absences & df_data.OBSERVATION.isna(),'OBSERVATION'] = df_data.loc[row_absences,'paiement']
# Création de la colonne présence
df_data['presence'] = True
df_data.loc[row_absences,'presence'] = False
# Remplacement des valeurs non numériques de paiement par 0
df_data.loc[row_absences,'paiement'] = 0

# Suppression des colonnes Unnamed
columns_to_remove = [x for x in df_data.columns.to_list() if str(x).startswith("Unnamed")]
df_data.drop(columns_to_remove,axis=1,inplace=True)

# Suppression des espaces de fin dans nom et prenom
df_data.nom = df_data.nom.str.rstrip()
df_data.prenom = df_data.prenom.str.rstrip()

# Personnes dans le fichier sans famille_id
logging.warning(f"Personnes dans le fichier sans famille_id:\n{df_data[df_data.famille_id.isna()].to_string()}")

# # Relation des données excel avec celles de la base de données

# ## Connexion à la DB

from sqlalchemy import create_engine
logging.info(f"Mise en place connexion à la DB")
# Open engine PyMySQL pour connection à la DB
engine = create_engine(connect_string)

# Récupération de toutes les famille_id distinctes
list_famille_id = sorted(df_data[df_data.famille_id.notna()]['famille_id'].unique().astype(int))
logging.info(f"Nombre de familles (avec famille_id) distinctes dans le fichier: {len(list_famille_id)}")
logging.debug(f"Liste des familles distinctes dans le fichier:\n{list_famille_id}")

# Récupération de la DB des contrats pour les famille_id de l'excel
sql_requête = """select contrats.famille_id,contrats.id as contrat_id,
permanences.nom  as permanences,transactions.type as transaction_type, horaires.heure_debut
from contrats
left Join permanences on permanences.id = contrats.permanence_id
left JOIN transactions on transactions.id = contrats.transaction_id
left JOIN horaires ON horaires.id = contrats.horaire_id
where contrats.famille_id in """ + str(tuple(list_famille_id)) + """ group by contrats.famille_id;"""
df_contrats = pandas.read_sql(sql_requête,engine)

logging.info(f"Nombre de contrats trouvés: {len(df_contrats)}")

# Association des contrats trouvés en DB aux données de l'excel
df_merge_from_excel=df_data.merge(df_contrats,how='left',on=['famille_id'])

# Association des id de transaction aux transactions
def associate_id_to_data(df_merge_from_excel,data_type,col_excel,col_data_type):
    # Extraction des données de la table {data_type}
    dataframe_data_type = pandas.read_sql_table(data_type,engine)
    logging.info(f"Lecture de la table {data_type} :\n {dataframe_data_type.to_string()}")
    # Association de la colonne id à la data_type trouvée dans excel
    df_merge_from_excel = df_merge_from_excel.merge(dataframe_data_type,how='left',left_on=col_excel,
    right_on=col_data_type,suffixes=(False,data_type))
    return df_merge_from_excel
            
df_merge_from_excel = associate_id_to_data (df_merge_from_excel,'transactions','type_transaction','type')

# ## Chargement de la table epicerie_visites

logging.info(f"Préparation chargement de la table epicerie_visites")
# Récupération des colonnes à insérer dans la table
df_visites = df_merge_from_excel[['contrat_id','planning_permanence_date','presence','poids_sec','poids_frais','LAIT','paiement','espece','DETTE','OBSERVATION']]
# Insertion colonnes manquantes
index_insertion = df_visites.columns.get_loc('paiement')
df_visites.insert(index_insertion,'total_achats',numpy.nan)
df_visites.insert(index_insertion,'prix_total',numpy.nan)
###df_visites['rectification_achats'] = numpy.nan
###df_visites['utilisateur_id'] = numpy.nan
# Ajout transaction_id
###df_visites['transaction_id'] = df_merge_from_excel.id
df_visites = df_visites.assign(rectification_achats = numpy.nan, utilisateur_id = numpy.nan,transaction_id = df_merge_from_excel.id)
# Identification des lignes avec un contrat
df_visites = df_visites[df_visites.contrat_id.notna()]
logging.debug(df_visites)

# Chargement de la table epicerie_visites
df_visites.to_sql('epicerie_visites',engine,if_exists='append',index=False)
logging.info(f"Nombre de records importés dans la table epicerie_visites "+str(len(df_visites)))


# # Mise à jour de la table contrats pour le jour de permanence, le type de transaction et la tranche horaire

def update_contrats(col,serie_id):
    with engine.connect() as conn:
        for index,liste_contrats in serie_id.items():
            in_values = str(tuple(liste_contrats))
            if len(liste_contrats) == 1:
                in_values = in_values.replace(',','')
            sql_requête = "Update contrats set " + col + " = " + str(index) + \
            " where id in " + in_values + ";"
            logging.info(f"SQL requête: {sql_requête}")
            result = conn.execute(sql_requête)
            logging.info(f"Nombre de lignes mises à jour {result.rowcount}")  

def data_to_update(df_merge_from_excel,data_type,col_db,col_excel,col_contrats,col_data_type,associate):
    # Recherche des datas(data_type) qui changent par contrat id dans le fichier excel
    logging.info(f"Recherche des {data_type} qui changent par contrat id dans le fichier excel")
    df_tmp = df_merge_from_excel.groupby(by='contrat_id')[col_excel].nunique()
    list_contrat_id_excel = df_tmp[df_tmp >1].index.to_list()
    if len(list_contrat_id_excel) > 0:
        logging.warning(f"Liste des contrat_id avec des différences dans excel: {list_contrat_id_excel}")
        df_logging = df_merge_from_excel.loc[df_merge_from_excel.contrat_id.isin(list_contrat_id_excel),
                                         ['planning_permanence_date','contrat_id','famille_id','presence',col_excel,
                                          col_db]]
        logging.info(f"\n{df_logging.to_string()}")
    else:
        logging.info(f"Pas de données trouvées")
    
    # Identification des datas(data_type) différentes dans DB (non nulles) et excel
    list_contrat_id = df_merge_from_excel[df_merge_from_excel[col_db].notna() & df_merge_from_excel.famille_id.notna() &
                                          (df_merge_from_excel[col_excel] != df_merge_from_excel[col_db])]['contrat_id'].unique()

    list_contrat_id = list(set(list_contrat_id)-set(list_contrat_id_excel))
    if len(list_contrat_id) > 0 :
        logging.warning(f"Liste des contrats avec des différences de valeurs non nulles dans DB et excel: {list_contrat_id}")
        df_logging = df_merge_from_excel.loc[df_merge_from_excel.contrat_id.isin(list_contrat_id),
                                         ['planning_permanence_date','contrat_id','famille_id','presence',col_excel,
                                          col_db]]
        logging.info(f"\n{df_logging.to_string()}")
    else:
        logging.info(f"Aucun contrat trouvé avec des différences non nulles de {data_type} dans DB et excel")
    
    # Liste des contrat_id avec des {data_type} nulles en DB
    list_contrat_id_nodatadb = df_merge_from_excel[df_merge_from_excel.famille_id.notna() & 
                                                   df_merge_from_excel[col_excel].notna() &
                                                   df_merge_from_excel[col_db].isna()]['contrat_id'].unique()
    logging.info(f"Nombre de contrats du fichier Excel avec des {data_type} nulles en DB et non nulles dans excel: "
                 f"{len(list_contrat_id_nodatadb)}")
    if len(list_contrat_id_nodatadb) > 0:
        # On ôte ceux qui ont des valeurs différentes dans excel car on ne peut pas savoir la valeur à insérer
        list_contrat_id_nodatadb = list(set(list_contrat_id_nodatadb) - set (list_contrat_id_excel))
        logging.info(f"Nombre de contrats à mettre à jour en DB (en ôtant ceux qui ont des valeurs différentes dans excel): "
                     f"{len(list_contrat_id_nodatadb)}")
        if len(list_contrat_id_nodatadb) > 0:
            if associate:
                df_merge_from_excel = associate_id_to_data(df_merge_from_excel,data_type,col_excel,col_data_type)
                id = 'id'+data_type
            else:
                id = 'id'
            #Identification des contrats à mettre à jour
            serie_id_contrat = df_merge_from_excel.loc[df_merge_from_excel.contrat_id.isin(list_contrat_id_nodatadb),
                                                   ['contrat_id',id]].groupby(id).contrat_id.unique()
            logging.info(f"Liste des contrats à mettre à jour pour les {data_type}:\n{serie_id_contrat}")
            # Update de la table contrats pour mettre à jour les data_type non renseignées dans la DB et trouvées dans l'excel
            update_contrats(col_contrats,serie_id_contrat)


# ## Traitement des permanences

# Récupération du type de permanence dans l'excel, 1ère ligne de chaque onglet
df_read = pandas.read_excel(fic,None,header=None,nrows=1,engine='openpyxl')

# Stockage dans le dataframe avec association de la date
df_merge_from_excel['permanence_excel'] = numpy.nan
logging.info(f"Type de permanence dans l'excel:")
for sheet_name,df_sheet in df_read.items():
    permanence = df_sheet[0].str.lower().item().strip()
    logging.info(f"{sheet_name} - {permanence}")
    df_merge_from_excel.loc[df_merge_from_excel.planning_permanence_date == pandas.to_datetime(sheet_name + ' 2021',format='%A %d %B %Y'),'permanence_excel'] = permanence

# Tri du dataframe par famille_id et date
df_merge_from_excel = df_merge_from_excel.sort_values(by=['famille_id','planning_permanence_date'])

# Vérification des permanences dans excel et DB et mise à jour en DB si non renseignée
data_to_update(df_merge_from_excel,'permanences','permanences','permanence_excel','permanence_id','nom',True)

# ## Traitement du type de transaction (colis ou achat)

# Vérification des transactions (colis ou achat) dans excel et DB et mise à jour en DB si non renseignée
data_to_update(df_merge_from_excel,'transactions','transaction_type','type_transaction','transaction_id','type',False)

# ## Traitement des horaires

# Split HEURE PASSAGE pour récupérer heure de début
df_tmp = df_merge_from_excel['HEURE PASSAGE'].str.split(expand=True)
df_merge_from_excel['HEURE PASSAGE début'] = pandas.to_datetime(df_tmp[0], format="%Hh%M").dt.time


# Formatage de l'heure de début dans la DB (si déjà renseignée) pour comparaison avec celle de l'excel
if df_merge_from_excel['heure_debut'].count() > 0:
    df_tmp = df_merge_from_excel['heure_debut'].astype('object').astype('str').str.split(expand=True)
    df_merge_from_excel['heure_debut'] = pandas.to_datetime(df_tmp[2], format="%H:%M:%S").dt.time

# Vérification des horaires de passage à l'épicerie dans excel et DB et mise à jour en DB si non renseignée
data_to_update(df_merge_from_excel,'horaires','heure_debut','HEURE PASSAGE début','horaire_id','heure_debut',True)
