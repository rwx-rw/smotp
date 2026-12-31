<?php

namespace App\Enums\V1\Auth;

enum VerificationActionType:string
{
    case REGISTER = 'register';

    case LOGIN = 'login';

    public function needToBeExists():bool
    {
        return in_array($this,[self::LOGIN]);
    }

    public function needToBeUnique():bool
    {
        return in_array($this,[self::REGISTER]);
    }
}
