<?php
/**
 * @var \App\View\AppView $this
 */
use App\Model\Entity\Message; 

/**
 * Variables set by Controller
 * @see \App\Controller\PagesController => display()
 */
$page = $page;
$subpage = $subpage;
$messagePublic = $messagePublic;
$messagePrive = $messagePrive;
#debug($page);
#debug($subpage);


$user = $this->request->getAttribute('identity') ?? null;
$message = new Message();
?>
<br>
<div class="d-flex justify-content-center align-items-center"> 
    <h1>Application de Gestion Main Tendue</h1>
</div>
<br>
<div class="d-flex justify-content-center align-items-center"> 
    <h3>Bienvenue sur la page d'accueil !</h3>
</div>

<div class="main-content container-fluid">
    <section class="section">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title"><u>Annonces</u></h3>
            </div>
            <div class="card-body">
                <p>
                    <?= $messagePublic->message; ?>
                </p>
            </div>
        </div>
    </section>
    <?php if($user->can('viewPrivateMessage', $message)): ?>
    <section class="section">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title"><i data-feather="star"></i><u>Annonces privées</u><i data-feather="star"></i></h3>
            </div>
            <div class="card-body">
                <p>
                    <?= $messagePrive->message; ?>
                </p>
            </div>
        </div>
    </section>
    <?php endif; ?>
</div>