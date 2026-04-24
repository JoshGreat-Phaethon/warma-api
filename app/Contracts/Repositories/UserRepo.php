<?php

namespace App\Contracts\Repositories;

use App\Contracts\Interfaces\UserInterface;
use App\Models\User;

class UserRepo extends BaseRepo implements UserInterface
{
    public function __construct(User $model)
    {
        $this->model = $model;
    }
}
