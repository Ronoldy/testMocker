<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use App\Service\UserService;
use App\Repository\UserRepository;
use App\Service\EmailService;
use Mockery;

class UserServiceTest extends TestCase
{
    private UserService $userService;
    private UserRepository $userRepositoryMock;
    private EmailService $emailServiceMock;

    protected function setUp(): void
    {
        // Criando os mocks
        $this->userRepositoryMock = Mockery::mock(UserRepository::class);
        $this->emailServiceMock = Mockery::mock(EmailService::class);

        // Instanciando o serviço com as dependências mockadas
        $this->userService = new UserService(
            $this->userRepositoryMock,
            $this->emailServiceMock
        );
    }

    protected function tearDown(): void
    {
        Mockery::close();
    }

    public function testRegisterUserSuccess(): void
    {
        // Arrange
        $userData = [
            'name' => 'João Silva',
            'email' => 'joao@email.com'
        ];

        // Configurando expectativas dos mocks
        $this->userRepositoryMock
            ->shouldReceive('save')
            ->once()
            ->with($userData)
            ->andReturn(true);

        $this->emailServiceMock
            ->shouldReceive('send')
            ->once()
            ->with(
                'joao@email.com',
                'Bem-vindo!',
                'Olá João Silva, sua conta foi criada com sucesso!'
            )
            ->andReturn(true);

        // Act
        $result = $this->userService->registerUser($userData);

        // Assert
        $this->assertTrue($result);
    }

    public function testRegisterUserWithInvalidData(): void
    {
        // Arrange
        $invalidUserData = ['name' => '']; // Email faltando

        // Act
        $result = $this->userService->registerUser($invalidUserData);

        // Assert
        $this->assertFalse($result);
    }

    public function testGetUserById(): void
    {
        // Arrange
        $userId = 1;
        $expectedUser = [
            'id' => 1,
            'name' => 'Maria Santos',
            'email' => 'maria@email.com'
        ];

        $this->userRepositoryMock
            ->shouldReceive('findById')
            ->once()
            ->with($userId)
            ->andReturn($expectedUser);

        // Act
        $result = $this->userService->getUserById($userId);

        // Assert
        $this->assertEquals($expectedUser, $result);
    }

    public function testGetUserByIdNotFound(): void
    {
        // Arrange
        $userId = 999;

        $this->userRepositoryMock
            ->shouldReceive('findById')
            ->once()
            ->with($userId)
            ->andReturn(null);

        // Act
        $result = $this->userService->getUserById($userId);

        // Assert
        $this->assertNull($result);
    }
}