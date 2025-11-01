<?php

namespace App\Tests\Security;

use App\Security\Authenticator;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\Security\Core\Exception\AuthenticationException;

class AuthenticatorTest extends WebTestCase
{
    private $authenticator;

    protected function setUp(): void
    {
        self::bootKernel();
        $this->authenticator = self::$container->get(Authenticator::class);
    }

    public function testAuthenticateValidUser()
    {
        $user = 'validUser';
        $password = 'validPassword';

        $this->assertTrue($this->authenticator->authenticate($user, $password));
    }

    public function testAuthenticateInvalidUser()
    {
        $user = 'invalidUser';
        $password = 'invalidPassword';

        $this->expectException(AuthenticationException::class);
        $this->authenticator->authenticate($user, $password);
    }
}