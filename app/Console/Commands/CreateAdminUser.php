<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class CreateAdminUser extends Command
{
    protected $signature = 'app:create-admin';

    protected $description = 'Créer l’unique administrateur du site';

    public function handle(): int
    {
        if (User::where('role', 'admin')->exists()) {
            $this->error('Un administrateur existe déjà.');
            $this->warn('La création d’un second administrateur est interdite.');

            return self::FAILURE;
        }

        $name = trim($this->ask('Nom complet'));
        $email = strtolower(trim($this->ask('Adresse e-mail')));

        if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->error('Nom ou adresse e-mail invalide.');

            return self::FAILURE;
        }

        $existingUser = User::where('email', $email)->first();

        if ($existingUser) {
            $this->warn('Un compte existe déjà avec cette adresse e-mail.');

            if (!$this->confirm(
                'Voulez-vous le promouvoir en administrateur et réinitialiser son mot de passe ?'
            )) {
                return self::FAILURE;
            }
        }

        $password = $this->secret('Mot de passe (12 caractères minimum)');
        $confirmation = $this->secret('Confirmer le mot de passe');

        if (
            !$password ||
            strlen($password) < 12 ||
            $password !== $confirmation
        ) {
            $this->error('Mot de passe invalide ou confirmation incorrecte.');

            return self::FAILURE;
        }

        User::updateOrCreate(
            ['email' => $email],
            [
                'name' => $name,
                'password' => Hash::make($password),
                'role' => 'admin',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        $this->newLine();
        $this->info('Administrateur créé avec succès !');
        $this->line('Adresse e-mail : ' . $email);
        $this->warn('Conserve tes identifiants en lieu sûr.');

        return self::SUCCESS;
    }
}
