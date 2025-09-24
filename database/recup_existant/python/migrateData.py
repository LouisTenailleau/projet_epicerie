# -*- coding: utf-8 -*-
# # Set-up

import input_parameters
import logging
import pandas
import numpy
import sys
from sqlalchemy import create_engine

# Config logging level
print(f"Fichier de log: {input_parameters.FIC_CENTRAL_LOG}", flush=True)
logging.basicConfig(filename=input_parameters.FIC_CENTRAL_LOG,level=input_parameters.LOG_LEVEL,
                    format='%(asctime)s - %(levelname)s:%(message)s')

# Nom et Path du fichier central ('ficentral.xlsx')
fic_central = input_parameters.FIC_CENTRAL
logging.info(f"Fichier central: {fic_central}")

# Pour la connexion à la base de données
connect_string = input_parameters.CONNECT_STRING
logging.info(f"URL de connexion DB: {connect_string}")

# # Lecture du fichier central

# +
# Lecture sheet famille
logging.info("Lecture sheet famille")
df_famille = pandas.read_excel(fic_central,'famille',header=1,
usecols="A,B,C,D,F,G,H,J,K,L,N,O,P,R,S,T,V,W,X,Z,AA,AB,AD,AE,AF,AH,AI,AJ",engine='openpyxl')
logging.info(f"Nombre de lignes lues dans familles : {len(df_famille)}")

# Lecture sheet coordonnees
logging.info("Lecture sheet coordonnees")
df_coordonnees = pandas.read_excel(fic_central,'coordonnées ',usecols="A:U",
dtype={'c-p':object,'gsm':object},engine='openpyxl')
logging.info(f"Nombre de lignes lues dans coordonnees : {len(df_coordonnees)}")

# Suppression des lignes non utiles
logging.info(f"Suppression des lignes non utiles dans les sheet")
# Identification des lignes non utiles à supprimer dans famille
list_famille = df_famille[(df_famille.nom.str.len()<=1) & (df_famille.prénom.isnull())].index.tolist()
list_famille.extend(df_famille[df_famille.nom.isnull()].index.tolist())
logging.debug(f"Nombre de lignes à supprimer dans familles : {len(list_famille)}")
logging.debug(f"Lignes à supprimer dans familles :\n {list_famille}")
# Identification des lignes à supprimer dans coordonnees
list_coordonnees = df_coordonnees[df_coordonnees.prénom == 0].index.tolist()
list_coordonnees.extend(df_coordonnees[df_coordonnees.prénom.isnull()].index.tolist())
logging.debug(f"Nombre de lignes à supprimer dans coordonnees : {len(list_coordonnees)}")
logging.debug(f"Lignes à supprimer dans coordonnees :\n {list_coordonnees}")
# Suppression des lignes dans les dataframes
df_famille.drop(list_famille,inplace=True)
df_coordonnees.drop(list_coordonnees,inplace=True)
# Check taille de famille et coordonnes sont identiques
if (len(df_coordonnees) != len(df_famille)) :
    logging.error("Après suppression des lignes inutiles, les lignes pour les familles et leurs coordonnées sont différentes. Arrêt du programme pour vérification")
    logging.error(f"Nombre de lignes pour les familles: {len(df_famille)}")
    logging.error(f"Nombre de lignes pour les coordonnées: {len(df_coordonnees)}")
    logging.info(f"familles:\n{df_famille.to_string()}")
    logging.info(f"coordonnées:\n{df_coordonnees.to_string()}")
    sys.exit(1)
# Changer le type de la colonne index de coordonnees et l'utiliser comme index des dataframes
df_coordonnees['index'] = df_coordonnees['index'].astype('int')
df_coordonnees.set_index('index',inplace=True)
df_coordonnees.rename_axis('famille_id',inplace=True)
df_famille.set_index(df_coordonnees.index,inplace=True)

logging.info(f"Nombre de lignes retenues et à traiter pour les familles et leurs coordonnées: {len(df_coordonnees)}")
# -

# # Traitement des colonnes enfants et conjoint pour en extraire le nom et le prénom avec possibilité de lien de parenté entre parenthèses

# +
logging.info(f"Extraction des noms et prénoms des conjoints et des enfants")
def extract_nom_prenom(nom_colonne):
    #split on regex du nom (le nom est tout en majuscules)
    df_tmp=df_famille[nom_colonne].str.split(r"(^[A-Z- ']+\b)",expand=True)
    pos_colonne=df_famille.columns.get_loc(nom_colonne)
    if df_tmp.shape[1] > 1 :
        df_famille.insert(pos_colonne,"prenom_"+nom_colonne,df_tmp.apply(lambda x: x[0] if x[0] else x[2],axis=1))
        df_famille.insert(pos_colonne,"nom_"+nom_colonne,df_tmp[1].str.strip())
    else:
        df_famille.insert(pos_colonne,"prenom_"+nom_colonne,df_tmp[0])
        df_famille.insert(pos_colonne,"nom_"+nom_colonne,numpy.nan)
    df_famille["prenom_"+nom_colonne]=df_famille["prenom_"+nom_colonne].str.strip()

extract_nom_prenom('conjoint')
for i in range(1,8):
    nom_colonne="enfant-"+str(i)
    extract_nom_prenom(nom_colonne)

# Renommage colonne sexe pour conjoint et enfant-1
df_famille = df_famille.rename(columns={'sexe.1':'sexe_conjoint','SEXE':'sexe.1'})

logging.info(f"Fin extraction des noms et prénoms des conjoints et des enfants")
# -

# # Extraction des contrats avec date fin = date debut + 6 mois (durée) si la date fin (colonne refusé) n'est pas renseignée

logging.info(f"Extraction des contrats")
# Extraction des jours de permanence
df_coordonnees['permanence']=df_coordonnees.xs(['ma-vert', 'ma-jaune', 've-bleu', 've-rose'],axis=1).notna().dot(pandas.Index(['ma-vert', 'ma-jaune', 've-bleu', 've-rose']))


# + tags=[]
def extract_contract(df,nom_colonne,recurrence):
    # Identification des lignes avec dates de début de contrat non nulles
    colonne_bool = df[nom_colonne].notna()
    # Extraction des colonnes utiles pour la table contrat
    df_tmp=df.loc[colonne_bool,[nom_colonne,'refusé','permanence']].copy()
    df_tmp.rename(columns={nom_colonne:'date_debut','refusé':'date_fin'},inplace=True)
    # Ajout de colonnes
    df_tmp['recurrence']=recurrence
    df_tmp['duree']=pandas.Series(dtype='Int8')
    # Récupération de la colonne famille_id avec génération d'un nouveau index
    df_tmp.reset_index(inplace=True)
    return df_tmp

df_contrats = pandas.DataFrame()
# Parcours des colonnes rep-i pour extraction des contrats quand les valeurs de rep-i = date de début de contrat sont non nulles
for i in range(1,4):
    nom_colonne='rep-'+str(i)
    if df_coordonnees[nom_colonne].count() > 0 : 
        recurrence=i+1
        df_contrats=df_contrats.append(df_coordonnees.pipe(extract_contract,nom_colonne,recurrence),ignore_index=True)
# Récupération des contrats quand les valeurs de contact = date de début de contrat sont non nulles
df_contrats=df_contrats.append(df_coordonnees.pipe(extract_contract,'contact',1),ignore_index=True)
logging.info(f"Fin extraction des contrats")

# +
# Mettre une date fin pour les contrats non actifs d'une famille ayant un contrat actif avec une recurrence > 1, date fin = date début + duree (=6)
duree = 6

liste_famille_id = df_contrats[df_contrats.recurrence > 1].famille_id.unique()
serie_tmp = df_contrats[df_contrats.famille_id.isin(liste_famille_id)].groupby('famille_id').recurrence.max()

for famille_id in liste_famille_id:
    rows_bool = (df_contrats.famille_id == famille_id) & (df_contrats.recurrence < serie_tmp[famille_id])
    df_contrats.loc[rows_bool,'date_fin'] = df_contrats['date_debut'] + pandas.DateOffset(months=duree)
    df_contrats.loc[rows_bool,'duree'] = duree   
# -

# Trier le dataframe contrats par famille_id et recurrence
df_contrats.sort_values(by=['famille_id','recurrence'],ignore_index=True,inplace=True)

# Revoir les dates de fin supérieure à la date de debut du prochain contrat, les remplacer par date de debut du prochain contrat moins 1 jour et re-calcule en mois de la durée
index_list = df_contrats[df_contrats.duree.notna()].index.to_list()
for i in index_list:
    if df_contrats.iloc[i +1]['date_debut'] < df_contrats.iloc[i]['date_fin']:
        df_contrats.iloc[i,df_contrats.columns.get_loc('date_fin')] = df_contrats.iloc[i +1]['date_debut'] - pandas.Timedelta(days=1)
        df_contrats.iloc[i,df_contrats.columns.get_loc('duree')] = (df_contrats.iloc[i]['date_fin'].to_period('M') - df_contrats.iloc[i]['date_debut'].to_period('M')).n

# # Chargement de la base de données

# ## Connexion à la DB

logging.info(f"Mise en place connexion à la DB")
# Open engine PyMySQL pour connection à la DB
engine = create_engine(connect_string)

# ## Chargement de la table familles

logging.info(f"Préparation chargement de la table familles")
#concaténation du N° et rue-1 dans adresse
df_coordonnees['adresse']=df_coordonnees['N°'].astype('string')+' '+df_coordonnees['rue-1']

# Construction du dataframe, image de la table à charger
df_table_familles=df_coordonnees.xs(['adresse','rue-2'],axis=1).rename(columns={'rue-2':'complement_adresse'})
df_table_familles=df_table_familles.assign(quartier=numpy.nan,politique_ville=df_coordonnees['poli-ville'].notna(),code_postal=df_coordonnees['c-p'],ville=df_coordonnees['ville'],oriente_par=numpy.nan).rename_axis('id')
# Chargement de la table familles
df_table_familles.to_sql('familles',engine,if_exists='append')
logging.info(f"Nombre de records importés dans la table familles "+str(len(df_table_familles)))

# ## Chargement de la table personnes

logging.info(f"Préparation chargement de la table personnes")
# Extraction des données de la table liens
dataframe_liens=pandas.read_sql_table("liens",engine)
logging.debug(f"Lecture de la table liens :\n {dataframe_liens.to_string()}")


# +
# Construction du dataframe, image de la table à charger
def fill_df_personnes(nom,prenom,sexe,date_naissance,lien_nom):
    to_extract = df_famille[nom].notna() | df_famille[prenom].notna()
    logging.debug(f"{nom} {prenom}")
    logging.debug(f"{to_extract.value_counts()}")
    df_personnes = df_famille.loc[to_extract,[nom,prenom,sexe,date_naissance]].rename(columns={nom:'nom',prenom:'prenom',sexe:'sexe',date_naissance:'date_naissance'})
    df_personnes['famille_id']=df_personnes.index
    df_personnes['lien_id']=dataframe_liens.loc[dataframe_liens['nom']== lien_nom,'id'].item()
    return df_personnes

#personnes principales
df_personnes=fill_df_personnes('nom','prénom','sexe','dat-naiss','principal')
#conjoints
df_personnes=df_personnes.append(fill_df_personnes('nom_conjoint','prenom_conjoint','sexe_conjoint','dat-naiss.1','conjoint'),ignore_index=True)
#enfants
for i in range(1,8):
    enfant="enfant-"+str(i)
    df_personnes=df_personnes.append(fill_df_personnes('nom_'+enfant,'prenom_'+enfant,'sexe.'+str(i),'dat-naiss.'+str(i+1),'enfant'),ignore_index=True)
# Strip des noms et prenoms non nuls
df_personnes.nom = df_personnes[df_personnes.nom.notna()].nom.str.strip()
df_personnes.prenom = df_personnes[df_personnes.prenom.notna()].prenom.str.strip()
# -

# Ajout de la colonne statut
df_personnes['statut'] = numpy.nan

# reformater les numéros de téléphone
df_coordonnees.gsm = df_coordonnees.gsm.astype('string')
df_coordonnees.gsm = df_coordonnees.gsm.str.split('.',expand=True).get(0).str.zfill(10)
# Extraction du dataframe ccordonnees, des numéros de téléphone et email
df_contact_donnees = df_coordonnees.xs(['gsm','mail'],axis=1).rename(columns={'gsm':'num_portable','mail':'adresse_mail'})
# Association des numéros de téléphone et email au contact principal des famille
df_personnes = df_personnes.merge(df_contact_donnees,on='famille_id')
df_personnes.loc[(df_personnes.lien_id != 1) & (df_personnes.num_portable.notna()),'num_portable'] = numpy.nan
df_personnes.loc[(df_personnes.lien_id != 1) & (df_personnes.adresse_mail.notna()),'adresse_mail'] = numpy.nan

# Nommage d l'index avec démarrage à 1
df_personnes = df_personnes.rename_axis('id')
df_personnes.index+=1
# Chargement de la table personnes
df_personnes.to_sql('personnes',engine,if_exists='append')
logging.info(f"Nombre de records importés dans la table personnes "+str(len(df_personnes)))

# ## Chargement de la table contrats

logging.info(f"Préparation chargement de la table contrats")
# Extraction des données de la table permanences
dataframe_permanences=pandas.read_sql_table("permanences",engine)
# Extraction de la couleur de permanence pour jointure avec l'excel
dataframe_permanences['couleurs']=dataframe_permanences.nom.str.extract(r'(\w+\b$)',expand=True)

# récupération de l'id de la permanence
df_contrats['couleurs'] = df_contrats.permanence.str.split('-',expand=True)[1]
df_contrats = df_contrats.merge(dataframe_permanences,how='left')
# Construction du dataframe, image de la table à charger
df_contrats.drop(['permanence','couleurs','nom'],axis=1,inplace=True)
df_contrats = df_contrats.rename(columns={'id':'permanence_id'})
df_contrats = df_contrats[['date_debut','duree','date_fin','permanence_id','famille_id','recurrence']]
df_contrats = df_contrats.assign(transaction_id=numpy.nan,horaire_id=numpy.nan,frais_paye=numpy.nan)
## Renommage de l'index avec démarrage à 1
df_contrats = df_contrats.rename_axis('id')
df_contrats.index +=1
# Chargement de la table contrats
df_contrats.to_sql('contrats',engine,if_exists='append')
logging.info(f"Nombre de records importés dans la table contrats "+str(len(df_contrats)))


