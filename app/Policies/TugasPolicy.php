<?php

namespace App\Policies;

use App\Models\Tugas;
use App\Models\Users;

class TugasPolicy
{
    public function view(Users $user, Tugas $tugas): bool
    {
        return (int) $tugas->users_id === (int) $user->id;
    }

    public function update(Users $user, Tugas $tugas): bool
    {
        return (int) $tugas->users_id === (int) $user->id;
    }

    public function delete(Users $user, Tugas $tugas): bool
    {
        return (int) $tugas->users_id === (int) $user->id;
    }
}
