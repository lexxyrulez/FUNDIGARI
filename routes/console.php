<?php

use App\Models\User;
use Illuminate\Support\Facades\Artisan;

Artisan::command('app:admin {phone : Phone number of an account that is already registered}', function (string $phone) {
    $user = User::where('phone', User::normalisePhone($phone))->first();

    if ($user === null) {
        $this->error('No account has that phone number. Register on the website first.');

        return 1;
    }

    $user->forceFill(['is_admin' => true])->save();
    $this->info("{$user->name} is now the super admin.");

    return 0;
})->purpose('Make a registered person the super admin');
