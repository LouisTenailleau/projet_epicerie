<!DOCTYPE html>
<html>

<head>
    <title>Confirmation de rendez-vous</title>
</head>

<body style="text-align: center;">
    <div style="display: inline-block; text-align: left;">
        <a href="http://www2.maintendue31.org/">
            <img src="https://epicerie.maintendue31.ovh/img/mt31-epicerie_logo.png" style="width: 120px; background-color: white;" alt="Main Tendue 31">
        </a>
        <div class="main-content container-fluid">
            <h2 style="text-align: center;"> <?= $titre ?></h2>
            <h3 style="color: red;">Merci d'apporter les justificatifs suivants lors du rendez-vous :</h3>
            <p>- Pièce d’identité de tous les membres du foyer</p>
            <p>- Avis d’imposition</p>
            <p>- Justificatifs de ressources (salaire, retraite, caf, france travail, bourses, pension alimentaire, OFII, etc)</p>
            <p>- Justificatifs de charges fixes (loyer, électricité, gaz, eau, téléphone, mutuelle, assurance etc)</p>
            <p>- Crédits si concerné</p>
            <?php if ($situation === 'ETUDIANTS') : ?>
                <p>- Certificat de scolarité</p>
                <p>- Justificatif de bourse</p>
            <?php endif; ?>
            <div style="text-align: center;">
                <p>Lieu du rendez-vous : 12 Rue de Fenouillet, 31200 Toulouse</p>
                <p>Date et heure : <?= h($date_heure) ?></p>
                <?php
                $annulation_lien = $this->Url->build([
                    'controller' => 'Rendezvous',
                    'action' => 'annulation',
                    $annulation_token
                ]);
                ?>
                <a href="https://epicerie.maintendue31.org/RendezvousFoyers/annulation/<?= $annulation_token ?>" class="btn btn-danger">Annuler le rendez-vous</a>
            </div>
        </div>
    </div>
</body>

</html>