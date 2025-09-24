<?php
declare(strict_types=1);

namespace App\Command;

use Cake\Command\Command;
use Cake\Console\Arguments;
use Cake\Console\ConsoleIo;
use Cake\Console\ConsoleOptionParser;
use DateTime;

/**
 * All command.
 */
class EpicerieCommand extends Command
{

    public function buildOptionParser(ConsoleOptionParser $parser): ConsoleOptionParser
    {
        $parser
            ->addArgument('action', [
                'required' => true,
                'choices'  => ['create_admin', 'delete_admin', 'reset_admin_password']
            ]);

        return $parser;
    }

    public function execute(Arguments $args, ConsoleIo $io)
    {
        $action = $args->getArgument('action');

        echo ($this->$action($io));
    }

    /**
     * Creates a superuser in the table Utilisateurs, allowing for first login on the app epicerie, prints the password in console
     */
    private function create_admin(ConsoleIo $io) {
        $this->loadModel('Utilisateurs');
        $this->loadModel('Roles');
        #Creates the "Administrateur" role, if it doesn't already exist.
        $administrator_role = $this->Roles->findByNom("Administrateur")->first();
        if (is_null($administrator_role)) {
            $rolesTable = $this->getTableLocator()->get('Roles');
            $administrator_role = $rolesTable->newEmptyEntity();
            $administrator_role->nom = 'Administrateur';
            $rolesTable->save($administrator_role);
        }
        #Creates the superuser role, if it doesn't already exist.
        $administrator_user = $this->Utilisateurs->findByEmail("admin@admin.default")->first();
        if (is_null($administrator_user)) {
            $utilisateursTable = $this->getTableLocator()->get('Utilisateurs');
            $administrator_user = $utilisateursTable->newEntity([
                'email'     => 'admin@admin.default',
                'nom'       => 'Admin',
                'prenom'    => 'Istrateur',
                'telephone' => '0102030405',
                'created' => new DateTime('now'),
                'can_connect' => true,
            ]);
            $generated_password = $administrator_user->set_random_password($show_generated_password = true);
            $administrator_user->role = $administrator_role;
            try {
                $utilisateursTable->save($administrator_user);
                $io->out("Le compte Administrateur a ete cree, voici les identifiants");
                $io->out("--> login    : admin@admin.default" );
                $io->out("--> password : " . $generated_password );
                $io->out("Ces identifiants peuvent etre utilises pour se connecter sur la page de connexion du site (/login)");
                $io->out("Ils peuvent etre modifies sur la page crud-view des utilisateurs");
            }catch(Exception $e) {
                $io->out("Une erreur est parvenue lors de la creation du compte Administrateur");
                $io->out($e);
            }
            try{
                $io->out("Ajout du lien entre l'utilisateur et le rôle");
                $user = $utilisateursTable->find()->where(['email' => 'admin@admin.default'])->firstOrFail();
                $tableRolesUtils = $this->getTableLocator()->get('RolesUtilisateurs');
                $roleUtil = $tableRolesUtils->newEmptyEntity();
                $roleAdmin = $this->getTableLocator()->get('Roles')->find()->where(['nom' => 'Administrateur'])->firstOrFail();
                $roleUtil->role_id = $roleAdmin->id;
                $roleUtil->utilisateur_id = $user->id;
                $tableRolesUtils->save($roleUtil);
                $io->out("Vous pouvez désormais vous connecter à l'application.");
            }catch(Exception $e) {
                $io->out("Une erreur est parvenue lors de l'ajout du lien");
                $io->out($e);
            }
        } else {
            $io->out("Le compte administrateur a déjà été créé avec l'identifiant admin@admin.default");
            $io->out("Si vous ne vous rapellez pas du mot de passe, utilisez la commande 'bin/cake epicerie reset_admin_password'");
        }
    }

    /**
     * Resets the superuser's password if forgotten, prints the new password in console
     */
    private function reset_admin_password(ConsoleIo $io)
    {
        $this->loadModel('Utilisateurs');
        $administrator_user = $this->Utilisateurs->findByEmail("admin@admin.default")->first();
        if (!is_null($administrator_user)) {
            try {
                $utilisateursTable = $this->getTableLocator()->get('Utilisateurs');
                $generated_password = $administrator_user->set_random_password($show_generated_password = true);
                $utilisateursTable->save($administrator_user);
                $io->out("Le mot de passe du compte Administrateur a été regenéré, voici les identifiants");
                $io->out("--> login    : admin@admin.default" );
                $io->out("--> password : " . $generated_password );
            }catch(Exception $e) {
                $io->out("Une erreur est parvenue lors de la regénération du mot de passe du compte Administrateur");
                $io->out($e);
            }
        } else {
            $io->out("Le compte Administrateur n'existe pas");
        }
    }

    /**
     * Deletes the admin account
     */
    private function delete_admin(ConsoleIo $io)
    {
        $this->loadModel('Utilisateurs');
        $administrator_user = $this->Utilisateurs->findByEmail("admin@admin.default")->first();
        if (!is_null($administrator_user)) {
            $utilisateursTable = $this->getTableLocator()->get('Utilisateurs');
            try {
                $this->getTableLocator()->get('Logs')->deleteAll(['utilisateur_id' => $administrator_user->id]);
                $this->getTableLocator()->get('RolesUtilisateurs')->deleteAll(['utilisateur_id' => $administrator_user->id]);
                $utilisateursTable->delete($administrator_user);
                $io->out("Le compte Administrateur a été supprimé");
            } catch(Exception $e) {
                $io->out("Une erreur est parvenue lors de la suppression du compte Administrateur");
                $io->out($e);
            }
        } else {
            $io->out("Le compte Administrateur n'existe pas");
        }
    }

}
