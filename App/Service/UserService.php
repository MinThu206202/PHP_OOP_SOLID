<?php

namespace App\Service;

use App\Contract\UserRepositoryInterface;
use App\DTO\UserDTO;
use App\Mapper\UserMapper;
use App\Exceptions\BusinessException;

class UserService
{
    private UserRepositoryInterface $userRepo;

    public function __construct(UserRepositoryInterface $userRepo)
    {
        $this->userRepo = $userRepo;
    }

    public function register(UserDTO $dto)
    {
        if ($this->userRepo->findByEmail($dto->getEmail())) {

            throw new BusinessException(
                "Email already exists"
            );
        }

        $hashedPassword = password_hash($dto->getPassword(), PASSWORD_DEFAULT);
        $user = UserMapper::dtoToModel(new UserDTO(
            $dto->getName(),
            $dto->getEmail(),
            $hashedPassword
        ));

        $this->userRepo->create(
            UserMapper::modelToArray($user)
        );

        return true;
    }

    public function login($email, $password)
    {
        $user = $this->userRepo->findByEmail($email);

        if (!$user) {

            throw new BusinessException(
                "User not found"
            );
        }

        if (!password_verify($password, $user['password'])) {

            throw new BusinessException(
                "Invalid password"
            );
        }

        $_SESSION['user'] = $user;

        return true;
    }

    public function logout()
    {
        unset($_SESSION['user']);
        session_destroy();
    }
}