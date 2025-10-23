<?php

namespace App\Policies;

use App\Models\Cupon;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class CuponPolicy
{public function viewAny(User $user): bool { return true; }
public function view(?User $user, Cupon $cupon): bool { return true; }

public function create(User $user): bool { return $user->isEmpresa() || $user->isAdmin(); }

public function update(User $user, Cupon $cupon): bool {
    return $user->isAdmin() || ($user->isEmpresa() && $cupon->empresa->owner_id === $user->id);
}
public function delete(User $user, Cupon $cupon): bool {
    return $this->update($user,$cupon);
}

}
