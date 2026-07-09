<?php

namespace App\Tests;

use PHPUnit\Framework\TestCase;
use App\Services\AuthService;
use App\Repositories\UserRepository;
use App\Repositories\TokenRepository;
use Mockery;
use Mockery\LegacyMockInterface;
use Mockery\MockInterface;

class TestAuth extends TestCase
{
    private $authService;
    private $userRepository;
    private $tokenRepository;

    protected function setUp(): void
    {
        $this->userRepository = Mockery::mock(UserRepository::class);
        $this->tokenRepository = Mockery::mock(TokenRepository::class);
        $this->authService = new AuthService($this->userRepository, $this->tokenRepository);
    }

    protected function tearDown(): void
    {
        Mockery::close();
    }

    public function testLoginSuccess()
    {
        $username = 'testuser';
        $password = 'testpassword';

        $this->userRepository->shouldReceive('getUserByUsername')->with($username)->andReturn([
            'id' => 1,
            'username' => $username,
            'password' => password_hash($password, PASSWORD_DEFAULT),
        ]);

        $this->tokenRepository->shouldReceive('generateToken')->andReturn('token');

        $result = $this->authService->login($username, $password);

        $this->assertEquals('token', $result);
    }

    public function testLoginFailure()
    {
        $username = 'testuser';
        $password = 'testpassword';

        $this->userRepository->shouldReceive('getUserByUsername')->with($username)->andReturn(null);

        $result = $this->authService->login($username, $password);

        $this->assertNull($result);
    }

    public function testRegisterSuccess()
    {
        $username = 'testuser';
        $password = 'testpassword';

        $this->userRepository->shouldReceive('getUserByUsername')->with($username)->andReturn(null);
        $this->userRepository->shouldReceive('createUser')->with([
            'username' => $username,
            'password' => password_hash($password, PASSWORD_DEFAULT),
        ])->andReturn([
            'id' => 1,
            'username' => $username,
            'password' => password_hash($password, PASSWORD_DEFAULT),
        ]);

        $this->tokenRepository->shouldReceive('generateToken')->andReturn('token');

        $result = $this->authService->register($username, $password);

        $this->assertEquals('token', $result);
    }

    public function testRegisterFailure()
    {
        $username = 'testuser';
        $password = 'testpassword';

        $this->userRepository->shouldReceive('getUserByUsername')->with($username)->andReturn([
            'id' => 1,
            'username' => $username,
            'password' => password_hash($password, PASSWORD_DEFAULT),
        ]);

        $result = $this->authService->register($username, $password);

        $this->assertNull($result);
    }
}


This test file covers the following scenarios:

- `testLoginSuccess`: Tests that the `login` method returns a valid token when the username and password are correct.
- `testLoginFailure`: Tests that the `login` method returns `null` when the username or password is incorrect.
- `testRegisterSuccess`: Tests that the `register` method returns a valid token when the username and password are correct and the user does not exist.
- `testRegisterFailure`: Tests that the `register` method returns `null` when the username already exists.

Note: This code assumes that the `AuthService` class has methods `login` and `register`, and that the `UserRepository` and `TokenRepository` classes have methods `getUserByUsername`, `createUser`, and `generateToken`.