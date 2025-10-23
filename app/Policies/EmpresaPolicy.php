<?php

namespace App\Policies;

use App\Models\Empresa;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class EmpresaPolicy
{
   public function view(User $user, Empresa $empresa): bool {
    return $user->isAdmin() || $empresa->owner_id === $user->id;
}
public function update(User $user, Empresa $empresa): bool {
    return $this->view($user,$empresa);
}
public function delete(User $user, Empresa $empresa): bool {
    return $user->isAdmin();
}

}
