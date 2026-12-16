<?php

namespace App\Console\Commands;

use App\Enums\Rank;
use App\Models\User;
use Illuminate\Console\Command;

class MakeAdmin extends Command
{
    protected $signature = 'zibbi:make-admin {username : Nutzername des Kontos}';

    protected $description = 'Macht einen bestehenden Nutzer zum Admin';

    public function handle(): int
    {
        $name = (string) $this->argument('username');
        $user = User::where('username_lower', mb_strtolower($name))->first();

        if ($user === null) {
            $this->error("Kein Nutzer mit dem Namen „{$name}“ gefunden.");

            return self::FAILURE;
        }

        $user->forceFill(['rank' => Rank::Admin])->save();
        $this->info("{$user->username} ist jetzt Admin.");

        return self::SUCCESS;
    }
}
