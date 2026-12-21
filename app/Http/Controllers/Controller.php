<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

abstract class Controller
{
    /**
     * Records are private: anything that belongs to someone else does not exist for them.
     */
    protected function ensureOwns(Model $model): void
    {
        abort_unless((int) $model->getAttribute('user_id') === (int) auth()->id(), 404);
    }

    protected function user(): User
    {
        /** @var User $user */
        $user = auth()->user();

        return $user;
    }

    /**
     * The message for a phone number that is not a Tanzanian mobile.
     *
     * @return array<string, string>
     */
    protected function phoneMessages(): array
    {
        return ['phone.regex' => __('Enter a Tanzanian mobile number, e.g. 0712 345 678.')];
    }
}
