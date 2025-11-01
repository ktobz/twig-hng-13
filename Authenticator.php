<?php

namespace App\Security;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Security\Core\Exception\AuthenticationException;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Security\Core\User\UserProviderInterface;
use Symfony\Component\Security\Http\Authentication\AuthenticationSuccessHandlerInterface;
use Symfony\Component\Security\Http\Authentication\AuthenticationFailureHandlerInterface;
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;

class Authenticator implements AuthenticationSuccessHandlerInterface, AuthenticationFailureHandlerInterface
{
    private $entityManager;
    private $authenticationUtils;

    public function __construct(EntityManagerInterface $entityManager, AuthenticationUtils $authenticationUtils)
    {
        $this->entityManager = $entityManager;
        $this->authenticationUtils = $authenticationUtils;
    }

    public function onAuthenticationSuccess(Request $request, TokenInterface $token, $providerKey)
    {
        // Handle successful authentication
    }

    public function onAuthenticationFailure(Request $request, AuthenticationException $exception)
    {
        // Handle authentication failure
    }

    public function supports(UserInterface $user): bool
    {
        return $user instanceof User;
    }
}