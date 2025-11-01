<?php

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class TicketControllerTest extends WebTestCase
{
    public function testIndex()
    {
        $client = static::createClient();
        $client->request('GET', '/tickets');

        $this->assertResponseIsSuccessful();
        $this->assertSelectorTextContains('h1', 'Ticket List');
    }

    public function testView()
    {
        $client = static::createClient();
        $client->request('GET', '/tickets/1');

        $this->assertResponseIsSuccessful();
        $this->assertSelectorTextContains('h1', 'Ticket Details');
    }

    public function testCreate()
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/tickets/create');

        $form = $crawler->selectButton('Create')->form();
        $form['ticket[title]'] = 'Test Ticket';
        $form['ticket[description]'] = 'This is a test ticket.';
        $client->submit($form);

        $this->assertResponseRedirects('/tickets');
        $client->followRedirect();

        $this->assertSelectorTextContains('h1', 'Ticket List');
    }

    public function testEdit()
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/tickets/edit/1');

        $form = $crawler->selectButton('Save')->form();
        $form['ticket[title]'] = 'Updated Ticket';
        $form['ticket[description]'] = 'This is an updated test ticket.';
        $client->submit($form);

        $this->assertResponseRedirects('/tickets');
        $client->followRedirect();

        $this->assertSelectorTextContains('h1', 'Ticket List');
    }

    public function testDelete()
    {
        $client = static::createClient();
        $client->request('GET', '/tickets/delete/1');

        $this->assertResponseIsSuccessful();
        $client->submitForm('Confirm');

        $this->assertResponseRedirects('/tickets');
        $client->followRedirect();

        $this->assertSelectorTextContains('h1', 'Ticket List');
    }
}