<?php

/**
 * @var \App\View\AppView $this
 */
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription à l'épicerie sociale - Prise de rendez-vous</title>
    <?= $this->Html->css('/bootstrap_template/css/bootstrap.css'); ?>
    <?= $this->Html->meta([
        'rel' => 'shortcut icon',
        'link' => '/img/mt31-epicerie_logo.png',
    ]); ?>
    <?= $this->Html->css('/bootstrap_template/css/app.css'); ?>
</head>

<body>
    <div class="container">
        <header class="my-4 text-center">
            <h1 class="display-4">Inscription à l'épicerie sociale</h1>
            <img src="/img/mt31-epicerie_logo.png" alt="Logo de l'épicerie sociale" class="img-fluid mx-auto mt-3" style="max-width: 200px;">
        </header>

        <main>
            <?= $this->Flash->render() ?>
            <?= $this->fetch('content') ?>
        </main>
    </div>

    <?php
    echo $this->Html->script('/bootstrap_template/js/feather-icons/feather.min');
    echo $this->Html->script('/bootstrap_template/js/app');
    echo $this->Html->script('/bootstrap_template/js/main');
    ?>
</body>

</html>