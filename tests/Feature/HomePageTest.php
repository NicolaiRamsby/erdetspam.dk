<?php

it('shows the address to forward mails to', function () {
    config(['erdetspam.inbox_address' => 'tjek@erdetspam.dk']);
    $this->withoutVite();

    $this->get('/')
        ->assertOk()
        ->assertSee('Er du i tvivl om en mail?')
        ->assertSee('tjek@erdetspam.dk')
        ->assertSee('Kopiér adressen');
});

it('does not expose the local preview pages outside local development', function () {
    $this->get('/preview/test')->assertNotFound();
    $this->get('/preview/mail/fraud')->assertNotFound();
    $this->get('/preview/design')->assertNotFound();
});
