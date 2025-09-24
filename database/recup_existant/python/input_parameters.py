# -*- coding: utf-8 -*-
import logging

# Niveau de log (logging.DEBUG,logging.INFO)
LOG_LEVEL = logging.INFO

# Nom et Path du fichier central ('ficentral.xlsx')
FIC_CENTRAL = "Input_fichiers/ficentral_ 2020-09-22_19h40 - N 13.xlsx"

# Fichier de log de la lecture du fichier central
FIC_CENTRAL_LOG = "Log/Lecture_fic_central.log"

# Nom et Path du fichier des visites à l'épicerie
FIC_EPICERIE = "Input_fichiers/Visites_epicerie/Recette des Mardis - JANVIER 2021.xlsx"

# Fichier de log de la lecture des fichiers de visites à l'épicerie
FIC_EPICERIE_LOG = "Log/Lecture_visites.log"

# Pour la connexion à la base de données
# mysql+pymysql://<username>:<password>@<host>/<dbname> (mysql+pymysql://root:pwd@localhost:3306/epicerie)
CONNECT_STRING = ""
