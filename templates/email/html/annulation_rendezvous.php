<!DOCTYPE html>
<html>

<head>
    <title>Rendez-vous annulé</title>
</head>

<body>
    <div style="text-align: center;">
        <img src="https://epicerie.maintendue31.ovh/img/mt31-epicerie_logo.png" style="width: 120px; background-color: white" alt="Main Tendue 31">
        <h2>Rendez-vous annulé</h2>
        <?php if (!empty($motif_annulation)) : ?>
            <p>Motif d'annulation : <?= h($motif_annulation) ?></p>
        <?php endif; ?>
        <?php if (!empty($is_annulation)) : ?>
            <p>Votre rendez-vous du <?= h($date_heure) ?> a bien été annulé.</p>
            <p>Vous pouvez choisir un nouveau créneau de rendez-vous en suivant ce lien.</p>
        <?php else : ?>
            <p>Votre rendez-vous du <?= h($date_heure) ?> a malheureusement été annulé.</p>
            <p>Nous vous invitons à choisir un nouveau créneau en cliquant sur le lien ci-dessous.</p>
        <?php endif; ?>
        <div style="text-align: center;">
            <a href="https://epicerie.maintendue31.org/RendezvousFoyers/edit/<?= $modification_token ?>" class="btn btn-info">Choisir un nouveau créneau</a>
        </div>
    </div>
</body>

</html>