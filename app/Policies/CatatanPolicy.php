<?php

namespace App\Policies;

use App\Models\Catatan;
use App\Models\Users;

class CatatanPolicy
{
    public function view(Users $user, Catatan $catatan): bool
    {
        return (int) $catatan->users_id === (int) $user->id;
    }

    public function update(Users $user, Catatan $catatan): bool
    {
        return (int) $catatan->users_id === (int) $user->id;
    }

    public function delete(Users $user, Catatan $catatan): bool
    {
        return (int) $catatan->users_id === (int) $user->id;
    }
}
