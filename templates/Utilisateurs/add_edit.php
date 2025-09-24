<?php
/**
 * @var \App\View\AppView $this
 */


 # From UtilisateursController
 $utilisateur = $utilisateur;
 $roles = $roles;
 $allRoles = $allRoles;
 $editSelf = $editSelf;


 $disabled = $editSelf;
 #$disabled = $editSelf==true ? true : false;

// From controller
$utilisateur = $utilisateur;
#debug($utilisateur);

$IS_ADD = is_null($utilisateur->id);
$IS_EDIT = !$IS_ADD;
$action = $IS_ADD ? "Ajouter" : "Modifier";

function echoDivider(string $label) {
    ?>
    <div class="divider">
        <div class="divider-text">
            <?=$label?>
        </div>
    </div>
    <?php
}

function echoField(array $context, string $label, string $field_name, bool $compulsory=false, bool $is_switch=false, array $more_options=[]) {
    $user = $context['user'];
    $form = $context['form'];
    echo "<div class='col-md-4'>";
        echo $form->label($label);
        if ($compulsory) echo "<span class='fs-4'>*</span>";
    echo "</div>";
    $class = "col-md-8";
    if ($is_switch) $class .= " form-check form-switch";
    echo "<div class='".$class."'>";
        $options = [];
        $options['label'] = false;
        if ($is_switch) {
            $options['class'] = 'form-switch form-check';
            $options['type'] = 'checkbox';
            $options['role'] = 'switch';
            $options['id'] = $user->$field_name ? 'flexSwitchCheckChecked':'flexSwitchCheckDefault';
        }
        else
            $options['placeholder'] = $label;
        if ($more_options) {
            $options = array_merge($options, $more_options);
        }
        #debug($options);
        echo $form->control($field_name, $options);
        /*
        # Simple
        echo $this->Form->control('nom', ['label' => false, 'placeholder' => 'Nom']);
        # Switch
        echo $form->control('can_connect', [
            'label' => false, 
            'class' => 'form-switch form-check', 
            'type' => 'checkbox', 
            'role' => 'switch', 
            'id' => $user->can_connect ? 'flexSwitchCheckChecked':'flexSwitchCheckDefault'
        ]);
        */
    echo "</div>";
}
function echoFieldSwitch(array $context, string $label, string $field_name, bool $compulsory=false) {
    echoField($context, $label, $field_name, $compulsory, true);
}
function echoFieldSimple(array $context, string $label, string $field_name, bool $compulsory=false, array $options=[]) {
    echoField($context, $label, $field_name, $compulsory, false, $options);
}
?>


<div class="main-content container-fluid">
    <h3><?=$action?> un bénévole</h3>

    <div class="card">
    
        <div class="card-content">
            <?= $this->Form->create($utilisateur) ?>
            
                <div class="card-header d-flex justify-content-between bd-highlight mb-2">
                    <div class="p-2 bd-highlight">
                        <h4 class="card-title"><?= $IS_EDIT ? 
                            __('Membre/Bénévole : ' . $utilisateur->prenom . ' ' . $utilisateur->nom) : 
                            __('Nouveau membre/bénévole') ?>
                        </h4>
                    </div>
                    <div class="p-2 bd-highlight">
                        <?= $this->Form->button(__('Enregistrer'),['class' => 'btn btn-primary']) ?>
                        <?= $this->Html->link(__('Annuler'), ['action' => 'index'], ['class' => 'btn btn-danger active']) ?>
                    </div>
                </div>
                
                <div class="card-body">
                    <p>Les champs marqués <span class="fs-5"> * </span>sont obligatoires.</p>

                    <div class="form-body">

                        <fieldset>
                            <div class="row">

                                <?php
                                echoDivider("Informations générales");

                                $context = [
                                    'user' => $utilisateur,
                                    'form' => $this->Form,
                                ];
                                if (! $disabled) {

                                    # Prénom
                                    echoFieldSimple($context, 'Prénom', 'prenom', true);

                                    # Nom
                                    echoFieldSimple($context, 'Nom', 'nom', true);
                                    /*
                                    echo "<div class='col-md-4'>";                      
                                        echo $this->Form->label('Nom') .  "<span class='fs-4'>*</span>";
                                    echo "</div><div class='col-md-8'>";
                                        echo $this->Form->control('nom', ['label' => false, 'placeholder' => 'Nom']);
                                    echo "</div>";
                                    */

                                    # Can Connect
                                    echoFieldSwitch($context, 'Peut se connecter', 'can_connect');
                                    #echoFieldSimple($context, 'Peut se connecter', 'can_connect');
                                    /*
                                    echo "<div class='col-md-4'>";                      
                                        echo $this->Form->label('Peut se connecter') .  "<span class='fs-4'>*</span>";
                                    echo "</div>";
                                    echo "<div class='col-md-8 form-check form-switch'>";
                                        echo $this->Form->control('can_connect', ['class' => 'form-switch form-check', 'label' => false, 'type' => 'checkbox', 'role' => 'switch', 'id' => $utilisateur->can_connect ? 'flexSwitchCheckChecked':'flexSwitchCheckDefault']);
                                    echo "</div>";
                                    */
                                }

                                # Mot de passe
                                $options = ['type' => 'password', 'required' => false, 'value' => ''];
                                #$options = ['label' => false, 'type' => 'password', 'placeholder' => 'Mot de passe', 'required' => false,'value' => ''];
                                echoFieldSimple($context, 'Mot de passe', 'password', false, $options);
                                /*
                                echo "<div class='col-md-4'>";                      
                                    echo $this->Form->label('Mot de passe');
                                echo "</div><div class='col-md-8'>";
                                    echo $this->Form->control('password', [
                                        'label' => false, 'type' => 'password', 'placeholder' => 'Mot de passe', 'required' => false,'value' => ''
                                    ]);
                                echo "</div>";
                                */

                                if (! $disabled) {

                                    #
                                    # STATUT
                                    #

                                    # Bénévole ?
                                    echoFieldSwitch($context, 'Bénévole', 'is_benevole');
                                    # Membre ?
                                    echoFieldSwitch($context, 'Membre', 'is_membre');
                                    # Salarié ?
                                    echoFieldSwitch($context, 'Salarié', 'is_salarie');
                                    # Service civique ?
                                    echoFieldSwitch($context, 'Service civique', 'is_service_civique');
                                    # Stagiaire ?
                                    echoFieldSwitch($context, 'Stagiaire', 'is_stagiaire');

                                    // Date paiement cotisation (membre)
                                    echoFieldSimple($context, 'Date paiement cotisation annuelle (membre)', 'cotisation_paid_date', true, [
                                        #'label' => false, 
                                        #'type' => 'date',
                                        #'value' => isset($utilisateur->cotisation_paid_date) ? $utilisateur->cotisation_paid_date : '']
                                        #'value' => $utilisateur->cotisation_paid_date ?? '',
                                    ]);
                                    /*
                                    echo "<div class='col-md-4'>";                      
                                        echo $this->Form->label('Date paiement cotisation annuelle (membre)') .  "<span class='fs-4'>*</span>";
                                    echo "</div><div class='col-md-8'>";
                                        echo $this->Form->control('cotisation_paid_date', [
                                            'label' => false, 
                                            'type' => 'date',
                                            'value' => isset($utilisateur->cotisation_paid_date) ? $utilisateur->cotisation_paid_date : '']
                                        );
                                    echo "</div>";
                                    */

                                }

                                echoDivider('Contact');

                                # Numéro de téléphone
                                echoFieldSimple($context, 'Numéro de téléphone', 'telephone', false, ['pattern'=>'[0-9]{10,15}']);
                                /*
                                echo "<div class='col-md-4'>";                      
                                    echo $this->Form->label('Numéro de téléphone');
                                echo "</div><div class='col-md-8'>";
                                    echo $this->Form->control('telephone',['label' => false, 'type' => 'tel', 'placeholder' => 'Téléphone', 'pattern' => '[0-9]{10,15}']);
                                echo "</div>";
                                */

                                # Email
                                echoFieldSimple($context, 'Email', 'email', true, ['type'=>'email']);
                                /*
                                echo "<div class='col-md-4'>";                      
                                    echo $this->Form->label('E-mail') .  "<span class='fs-4'>*</span>";
                                echo "</div><div class='col-md-8'>";
                                    echo $this->Form->control('email', ['label' => false,'type' => 'email', 'placeholder' => 'Email']);
                                echo "</div>";
                                */

                                # Date de naissance
                                echoFieldSimple($context, 'Date de naissance', 'date_naissance');
                                /*
                                echo "<div class='col-md-4'>";                      
                                    echo $this->Form->label('Date de naissance');
                                echo "</div><div class='col-md-8'>";
                                    echo $this->Form->control('date_naissance',  ['label' => false, 'type' => 'date']);
                                echo "</div>";
                                */

                                #
                                # ADRESSE
                                #
                                #<fieldset>

                                # - Adresse
                                echoFieldSimple($context, 'Adresse', 'adresse');
                                /*
                                echo "<div class='col-md-4'>";                      
                                    echo $this->Form->label('Adresse');
                                echo "</div><div class='col-md-8'>";
                                    echo $this->Form->control('adresse',  ['label' => false,'placeholder' => 'Adresse']);
                                echo "</div>";
                                */

                                # - Code Postal
                                echoFieldSimple($context, 'Code Postal', 'code_postal');
                                /*
                                echo "<div class='col-md-4'>";                      
                                    echo $this->Form->label('Code Postal');
                                echo "</div><div class='col-md-8'>";
                                    echo $this->Form->control('code_postal',  ['label' => false,'placeholder' => 'Code Postal']);
                                echo "</div>";
                                */

                                # - Ville
                                echoFieldSimple($context, 'Ville', 'ville');
                                /*
                                echo "<div class='col-md-4'>";                      
                                    echo $this->Form->label('Ville');
                                echo "</div><div class='col-md-8'>";
                                    echo $this->Form->control('ville',  ['label' => false,'placeholder' => 'Ville']);
                                echo "</div>";
                                */
                            
                                #</fieldset>

                                echoDivider("Informations liées à l'association");

                                $user = $this->request->getAttribute('identity') ?? null;
                                $isAdmin = $_SESSION['Auth']->role_id == array_search('Administrateur',$allRoles) && $_SESSION['Auth']->id == $utilisateur->id;
                                
                                # Liste rôles
                                # => limitée à 10 roles via le script choices.min.js (voir en fin de ce fichierr)
                                if ((!$disabled && $isAdmin) || ($user->can('editRoles',$utilisateur) && $utilisateur->id != $_SESSION['Auth']->id)) {
                                    $roles_id = [];
                                    if (isset($roles)) foreach($roles as $key => $value) $roles_id[] = $key;
                                    echoFieldSimple($context, 'Liste de rôles', 'role_liste', true, [
                                        'options'=>$allRoles, 
                                        'value'=>$roles_id,
                                        'empty' => true,
                                        'multiple' => 'multiple',
                                        'class' => 'choices form-select multiple-remove',
                                        'onChange' => 'update()',
                                    ]);
                                    /*
                                    echo "<div class='col-md-4'>";                      
                                        echo $this->Form->label('Liste de rôles'). "<span class='fs-4'>*</span>";
                                    echo "</div><div class='col-md-8'>";
                                        echo $this->Form->control('role_liste', [
                                            'options' => $allRoles,
                                            'value' => $roles_id,
                                            'empty' => true,
                                            'label' => false,
                                            'multiple' => 'multiple',
                                            'class' => 'choices form-select multiple-remove',
                                            'onChange' => 'update()',
                                        ]);                            
                                    echo "</div>";
                                    */
                                }

                                # Role actif
                                echoFieldSimple($context, 'Rôle Actif', 'role_id', true, [
                                    #'label' => false,
                                    'type' => 'select',
                                    'options' => isset($roles) ? $roles : $allRoles,
                                    'empty' => true,
                                    'class' => 'form-select'
                                ]);
                                /*
                                echo "<div class='col-md-4'>";                      
                                    echo $this->Form->label('Rôle Actif') . "<span class='fs-4'>*</span>";
                                echo "</div><div class='col-md-8'>";
                                    echo $this->Form->control('role_id', [
                                        'type' => 'select',
                                        'options' => isset($roles) ? $roles : $allRoles,
                                        'empty' => true,
                                        'label' => false,
                                        'class' => 'form-select'
                                    ]);                            
                                echo "</div>";
                                */

                                if (!$disabled):
                                    
                                    # Date_entree
                                    echoFieldSimple($context, "Date d'entrée", 'date_entree', true, [
                                        #'type' => 'date',
                                        #'label' => false, 
                                        #'value' => isset($utilisateur->date_entree) ? $utilisateur->date_entree : date('d-m-Y')
                                        'value' => $utilisateur->date_entree ?? date('d-m-Y'),
                                    ]);
                                    /*
                                    echo "<div class='col-md-4'>";                      
                                        echo $this->Form->label("Date d'entrée") .  "<span class='fs-4'>*</span>";
                                    echo "</div><div class='col-md-8'>";
                                        echo $this->Form->control('date_entree', [
                                            'type' => 'date',
                                            'label' => false, 
                                            'value' => isset($utilisateur->date_entree) ? $utilisateur->date_entree : date('d-m-Y')
                                        ]);
                                    echo "</div>";
                                    */

                                    # Date_sortie
                                    echoFieldSimple($context,"Date de sortie", 'date_sortie');
                                    /*
                                    echo "<div class='col-md-4'>";                      
                                        echo $this->Form->label('Date de sortie');
                                    echo "</div><div class='col-md-8'>";
                                        echo $this->Form->control('date_sortie', ['type' => 'date', 'label' => false]);
                                    echo "</div>";
                                    */

                                    # Informations diverses
                                    echoFieldSimple($context,"Informations diverses", 'observation');
                                    /*
                                    echo "<div class='col-md-4'>";                      
                                        echo $this->Form->label('Informations diverses');
                                    echo "</div><div class='col-md-8'>";
                                        echo $this->Form->control('observation',  ['type' => 'textarea','label' => false]);
                                    echo "</div>";
                                    */
                                endif;
                                ?>  
                            </div>
                        </fieldset>

                        <?= $this->Form->button(__('Enregistrer'),['class' => 'btn btn-primary']) ?>
                        <?= $this->Html->link(__('Annuler'), ['action' => 'index'], ['class' => 'btn btn-danger active']) ?>
                    </div>

                </div>

            <?= $this->Form->end() ?>
        </div>

    </div>

</div>






<!-- JAVASCRIPT -->

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

<script>
    function update() {

        var selectRolePrincipalOptions = document.getElementById('role-id').options;
        var selectAllRoles = document.getElementById('role-liste').options;
        var val1 = []; 
        $('select[name="role_liste[]"]').each(function() {
            val1.push($(this).val());
        });
        var val2 = []; // Liste des rôles principaux possibles
        for (let index = 1; index < selectRolePrincipalOptions.length; index++) {
            const element = selectRolePrincipalOptions[index];
            val2.push(element.value);
        }
        for (let i = 1; i < selectRolePrincipalOptions.length; i++) {
            let idRole = selectRolePrincipalOptions[i].value;
            if(!val1[0].includes(idRole)){ // Si pas dans liste de tous les rôles on supprime
                selectRolePrincipalOptions[i] = null;
            }         
        }
        //Pour chaque element de AllRoles
        for(let i = 0; i < selectAllRoles.length; i++){
            let idRole = selectAllRoles[i].value;
            if(!val2.includes(idRole)){ // Si l'id du role n'est pas dans la liste des rôles principaux possibles
                var c = document.createElement("option"); // On créer un élément option
                c.value = idRole;
                c.text = selectAllRoles[i].text;
                selectRolePrincipalOptions.add(c);
            }
        }
    }
</script>

<!-- C'est ce script (modifié à la fin) qui permet de limiter le nb de roles !!! -->
<?= $this->Html->script('/bootstrap_template/vendors/choices.js/choices.min.js');