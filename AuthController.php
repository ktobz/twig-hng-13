<?php

namespace App\Controller;

use App\Security\Authenticator;
use App\Entity\User; // Assuming you have a User entity
use App\Form\RegistrationType; // Assuming you have a registration form type
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class AuthController extends AbstractController
{
    private $authenticator;

    public function __construct(Authenticator $authenticator)
    {
        $this->authenticator = $authenticator;
    }

    /**
     * @Route("/login", name="app_login")
     */
    public function login(Request $request): Response
    {
        // Logic for handling login
        return $this->render('auth/login.html.twig');
    }

    /**
     * @Route("/register", name="app_register")
     */
    public function register(Request $request): Response
    {
        $user = new User();
        $form = $this->createForm(RegistrationType::class, $user);

        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            // Logic for saving the user
            return $this->redirectToRoute('app_login');
        }

        return $this->render('auth/register.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    /**
     * @Route("/logout", name="app_logout")
     */
    public function logout(): void
    {
        // Logic for logging out
        throw new \Exception('This should never be reached!');
    }
}