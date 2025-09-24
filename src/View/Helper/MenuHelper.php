<?php
namespace App\View\Helper;


use Cake\View\Helper; 

class MenuHelper extends Helper
{
    public $helpers = ['Html'];

    public function canAccess($title, $url)
    {
        // Utilise le Helper Html pour afficher la sortie
        // des données formatées:

        $link = $this->Html->link($title, $url, ['class' => 'edit']);
        return '<div class="editOuter">' . $link . '</div>';
    }
}