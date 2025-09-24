<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Message[]|\Cake\Collection\CollectionInterface $messages
 */
?>
<div class="main-content container-fluid">
    <section class="section">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="card-title">Liste des messsages</h4>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class='table table-striped' id="table2">
                        <thead>
                            <tr>
                                <th>Visibilité</th>
                                <th>Message Affiché</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($messages as $message):
                                echo '<tr><td>';
                                    if($message->id == 1){
                                        echo 'Public </td>';
                                    }
                                    else{
                                        echo 'Privé </td>';
                                    }?>
                                <td><?= $message->message ?></td>
                                <td><?= $this->Html->link(__('Modifier'), ['action' => 'edit/'.$message->id], ['class' => 'btn btn-warning active float-right']) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
</div>