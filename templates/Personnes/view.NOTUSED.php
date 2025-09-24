<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Personne $personne
 */
?>
<div class="row">
    <div class="column-responsive column-80">
        <div class="personnes view content">
            <h3><?= h($personne->id) ?></h3>
            <table>
                <tr>
                    <th><?= __('Nom') ?></th>
                    <td><?= h($personne->nom) ?></td>
                </tr>
                <tr>
                    <th><?= __('Prenom') ?></th>
                    <td><?= h($personne->prenom) ?></td>
                </tr>
                <tr>
                    <th><?= __('Sexe') ?></th>
                    <td><?= h($personne->sexe) ?></td>
                </tr>
                <tr>
                    <th><?= __('Date Naissance') ?></th>
                    <td><?= h($personne->date_naissance) ?></td>
                </tr>
                <tr>
                    <th><?= __('Numéro de téléphone') ?></th>
                    <td><?= h($personne->num_portable) ?></td>
                </tr>
                <tr>
                    <th><?= __('Adresse email') ?></th>
                    <td><?= h($personne->adresse_mail) ?></td>
                </tr>
                <tr>
                    <th><?= __('Famille') ?></th>
                    <td><?= $personne->has('famille') ? $this->Html->link($personne->famille->id, ['controller' => 'Familles', 'action' => 'view', $personne->famille->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Lien') ?></th>
                    <td><?= $personne->has('lien') ? $this->Html->link($personne->lien->id, ['controller' => 'Liens', 'action' => 'view', $personne->lien->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Statut') ?></th>
                    <td><?= h($personne->statut) ?></td>
                </tr>
                <tr>
                    <th><?= __('Id') ?></th>
                    <td><?= $this->Number->format($personne->id) ?></td>
                </tr>
            </table>
        </div>
    </div>
</div>
