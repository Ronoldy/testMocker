<?php

namespace App\Service;

use App\Repository\UserRepository;
use App\Service\EmailService;

class UserService
{
    public function __construct(
        private UserRepository $userRepository,
        private EmailService $emailService
    ) {}

    public function registerUser(array $userData): bool
    {
        // Lógica de negócio
        if (empty($userData['email']) || empty($userData['name'])) {
            return false;
        }

        $saved = $this->userRepository->save($userData);
        
        if ($saved) {
            $this->emailService->send(
                $userData['email'],
                'Bem-vindo!',
                'Olá ' . $userData['name'] . ', sua conta foi criada com sucesso!'
            );
        }

        return $saved;
    }

    public function getUserById(int $id): ?array
    {
        return $this->userRepository->findById($id);
    }
}