<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Personne[]|\Cake\Collection\CollectionInterface $personnes
 */
?>
<div class="personnes index content">
    <?= $this->Html->link(__('Nouveau bénéficiaire'), ['action' => 'add'], ['class' => 'btn btn-primary btn-lg active float-right']) ?>
    <h3><?= __('Bénéficiaires') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('nom', ['label' => 'Nom']) ?></th>
                    <th><?= $this->Paginator->sort('prenom', ['label' => 'Prénom']) ?></th>
                    <th><?= $this->Paginator->sort('num_portable', ['label' => 'Numéro de téléphone']) ?></th>
                    <th><?= $this->Paginator->sort('adresse_mail', ['label' => 'Adresse email']) ?></th>
                    <th><?= $this->Paginator->sort('adresse', ['label' => 'Adresse']) ?></th>
                    <th><?= $this->Paginator->sort('statut', ['label' => 'Statut']) ?></th>
                    <th><?= $this->Paginator->sort('oriente_par', ['label' => 'Orienté par']) ?></th>
                    <th><?= $this->Paginator->sort('date_debut', ['label' => 'Date de début']) ?></th>
                    <th><?= $this->Paginator->sort('date_fin', ['label' => 'Date de fin']) ?></th>
                    <th><?= $this->Paginator->sort('jour_permanence', ['label' => 'Jour de permanence']) ?></th>
                    <th><?= $this->Paginator->sort('creneau_horaire', ['label' => 'Créneau horaire']) ?></th>
                    <th><?= $this->Paginator->sort('type_achat', ['label' => 'Type d\'achat']) ?></th>
                    <th><?= $this->Paginator->sort('frais_dossier', ['label' => 'Frais de dossier']) ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($personnes as $personne): ?>
                <tr>
                    <td><?= $personne->has('famille') ? $this->Html->link($personne->nom, ['controller' => 'Familles', 'action' => 'view', $personne->famille->id]) : '' ?></td>
                    <td><?= $personne->has('famille') ? $this->Html->link($personne->prenom, ['controller' => 'Familles', 'action' => 'view', $personne->famille->id]) : '' ?></td>
                    <td><?= h($personne->num_portable) ?></td>
                    <td><?= h($personne->adresse_mail) ?></td>
                    <td><?= $personne->has('famille') ? $personne->famille->adresse . ' ' . $personne->famille->complement_adresse . ' ' . $personne->famille->code_postal . ' ' . $personne->famille->ville : '' ?></td>
                    <td><?= h($personne->statut) ?></td>
                    <td><?= $personne->has('famille') ? $personne->famille->oriente_par : '' ?></td>
                    <td><?= $personne->has('contrat') ? $personne->contrat->date_debut->format('d/m/Y') : '' ?></td>
                    <td><?= $personne->has('contrat') ? $personne->contrat->date_fin->format('d/m/Y') : '' ?></td>
                    <td><?= $personne->has('contrat') && $personne->contrat->has('permanence') ? $personne->contrat->permanence->nom : '' ?></td>
                    <td><?= $personne->has('contrat') && $personne->contrat->has('horaire') ? $personne->contrat->horaire->heure_debut->format('H') . 'H - ' . $personne->contrat->horaire->heure_fin->format('H') . 'H'  : '' ?></td>
                    <td><?= $personne->has('contrat') && $personne->contrat->has('transaction') ? $personne->contrat->transaction->type : '' ?></td>
                    <td><?= $personne->has('contrat') ? ($personne->contrat->frais_paye == null ? '' : ($personne->contrat->frais_paye == 1 ? 'Payé' : ($personne->contrat->frais_paye == 0 ? 'Non payé' : ''))) : '' ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="paginator">
        <ul class="pagination">
            <?= $this->Paginator->first('<< ' . __('first')) ?>
            <?= $this->Paginator->prev('< ' . __('previous')) ?>
            <?= $this->Paginator->numbers() ?>
            <?= $this->Paginator->next(__('next') . ' >') ?>
            <?= $this->Paginator->last(__('last') . ' >>') ?>
        </ul>
        <p><?= $this->Paginator->counter(__('Page {{page}} of {{pages}}, showing {{current}} record(s) out of {{count}} total')) ?></p>
    </div>
</div>
