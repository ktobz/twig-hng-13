<?php

namespace App\Repository;

use App\Entity\Ticket;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class TicketRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Ticket::class);
    }

    public function findAllTickets()
    {
        return $this->findBy([], ['id' => 'DESC']);
    }

    public function findTicketById($id)
    {
        return $this->find($id);
    }

    public function saveTicket(Ticket $ticket)
    {
        $this->_em->persist($ticket);
        $this->_em->flush();
    }

    public function deleteTicket(Ticket $ticket)
    {
        $this->_em->remove($ticket);
        $this->_em->flush();
    }
}