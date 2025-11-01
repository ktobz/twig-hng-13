<?php

namespace App\Service;

use App\Entity\Ticket;
use App\Repository\TicketRepository;

class TicketService
{
    private $ticketRepository;

    public function __construct(TicketRepository $ticketRepository)
    {
        $this->ticketRepository = $ticketRepository;
    }

    public function createTicket(array $data): Ticket
    {
        $ticket = new Ticket();
        $ticket->setTitle($data['title']);
        $ticket->setDescription($data['description']);
        $ticket->setStatus($data['status']);
        $ticket->setCreatedAt(new \DateTime());
        $ticket->setUpdatedAt(new \DateTime());

        $this->ticketRepository->save($ticket);

        return $ticket;
    }

    public function updateTicket(Ticket $ticket, array $data): Ticket
    {
        $ticket->setTitle($data['title']);
        $ticket->setDescription($data['description']);
        $ticket->setStatus($data['status']);
        $ticket->setUpdatedAt(new \DateTime());

        $this->ticketRepository->save($ticket);

        return $ticket;
    }

    public function deleteTicket(Ticket $ticket): void
    {
        $this->ticketRepository->remove($ticket);
    }

    public function getTicketById(int $id): ?Ticket
    {
        return $this->ticketRepository->find($id);
    }

    public function getAllTickets(): array
    {
        return $this->ticketRepository->findAll();
    }
}