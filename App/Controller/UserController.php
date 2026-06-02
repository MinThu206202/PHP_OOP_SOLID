<?php

namespace App\Controller;

use App\Service\UserService;
use App\Validation\Validator;
use App\Request\LoginRequest;
use App\Request\RegisterUserRequest;
use App\DTO\UserDTO;

class UserController
{
    private UserService $service;
    private Validator $validator;

    public function __construct(UserService $service, Validator $validator)
    {
        $this->service = $service;
        $this->validator = $validator;
    }

    public function showLogin()
    {
        require BASE_PATH . '/view/auth/login.php';
    }

    public function showRegister()
    {
        require BASE_PATH . '/view/auth/register.php';
    }

    public function login()
    {
        $data = [
            'email' => $_POST['email'] ?? '',
            'password' => $_POST['password'] ?? '',
        ];

        $this->validator->validate($data, LoginRequest::rules());

        $this->service->login($data['email'], $data['password']);

        header('Location: ' . BASE_URL . '/Public/index.php?page=catalog');
        exit;
    }

    public function register()
    {
        $data = [
            'name' => $_POST['name'] ?? '',
            'email' => $_POST['email'] ?? '',
            'password' => $_POST['password'] ?? '',
        ];

        $this->validator->validate($data, RegisterUserRequest::rules());

        $dto = new UserDTO(
            $data['name'],
            $data['email'],
            $data['password']
        );

        $this->service->register($dto);

        header('Location: ' . BASE_URL . '/Public/index.php?page=login');
        exit;
    }

    public function logout()
    {
        $this->service->logout();

        header('Location: ' . BASE_URL . '/Public/index.php?page=login');
        exit;
    }
}
