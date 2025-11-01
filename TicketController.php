<?php

namespace App\Controller;

use App\Entity\Ticket;
use App\Form\TicketType;
use App\Repository\TicketRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class TicketController extends AbstractController
{
    private $ticketRepository;

    public function __construct(TicketRepository $ticketRepository)
    {
        $this->ticketRepository = $ticketRepository;
    }

    /**
     * @Route("/tickets", name="ticket_index")
     */
    public function index(): Response
    {
        $tickets = $this->ticketRepository->findAll();
        return $this->render('tickets/index.html.twig', [
            'tickets' => $tickets,
        ]);
    }

    /**
     * @Route("/tickets/new", name="ticket_new")
     */
    public function new(Request $request): Response
    {
        $ticket = new Ticket();
        $form = $this->createForm(TicketType::class, $ticket);

        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager = $this->getDoctrine()->getManager();
            $entityManager->persist($ticket);
            $entityManager->flush();

            return $this->redirectToRoute('ticket_index');
        }

        return $this->render('tickets/form.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    /**
     * @Route("/tickets/{id}", name="ticket_view")
     */
    public function view(Ticket $ticket): Response
    {
        return $this->render('tickets/view.html.twig', [
            'ticket' => $ticket,
        ]);
    }

    /**
     * @Route("/tickets/{id}/edit", name="ticket_edit")
     */
    public function edit(Request $request, Ticket $ticket): Response
    {
        $form = $this->createForm(TicketType::class, $ticket);

        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $this->getDoctrine()->getManager()->flush();

            return $this->redirectToRoute('ticket_index');
        }

        return $this->render('tickets/form.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    /**
     * @Route("/tickets/{id}/delete", name="ticket_delete")
     */
    public function delete(Request $request, Ticket $ticket): Response
    {
        if ($this->isCsrfTokenValid('delete'.$ticket->getId(), $request->request->get('_token'))) {
            $entityManager = $this->getDoctrine()->getManager();
            $entityManager->remove($ticket);
            $entityManager->flush();
        }

        return $this->redirectToRoute('ticket_index');
    }
}