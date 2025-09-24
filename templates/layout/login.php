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
    <title>Connexion - Gestion Main Tendue</title>
    <?=$this->Html->css('/bootstrap_template/css/bootstrap.css'); ?>

    <?= $this->Html->meta([
            'rel' => 'shortcut icon',
            'link' => '/img/mt31-epicerie_logo.png',
        ]); ?>
    <?= $this->Html->css('/bootstrap_template/css/app.css');?>

</head>
<body>

            <?= $this->Flash->render() ?>
            <?= $this->fetch('content') ?>

    <?php   
    echo $this->Html->script('/bootstrap_template/js/feather-icons/feather.min');
    echo $this->Html->script('/bootstrap_template/js/app');
    echo $this->Html->script('/bootstrap_template/js/main');
    ?>
</body>