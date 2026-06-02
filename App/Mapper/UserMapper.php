<?php

namespace App\Mapper;

use App\DTO\UserDTO;
use App\Model\User;

class UserMapper
{
    public static function dtoToModel(UserDTO $dto): User
    {
        return new User(
            $dto->getName(),
            $dto->getEmail(),
            $dto->getPassword()
        );
    }

    public static function modelToArray(User $user): array
    {
        return [
            'name' => $user->getName(),
            'email' => $user->getEmail(),
            'password' => $user->getPassword()
        ];
    }
}