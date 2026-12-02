<?php

namespace Tests\Feature;

use App\Mail\ContactMail;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ContactTest extends TestCase
{
    public function test_la_pagina_contatti_si_apre(): void
    {
        $this->get(route('contacts'))->assertOk()->assertSee('...o scrivici una mail');
    }

    public function test_il_form_invia_la_mail(): void
    {
        Mail::fake();

        $this->post(route('contattaci'), [
            'user' => 'Davide',
            'email' => 'davide@example.com',
            'message' => 'Mi consigliate un anime come Frieren?',
        ])->assertRedirect(route('homepage'))->assertSessionHas('emailSent');

        Mail::assertSent(ContactMail::class, function (ContactMail $mail) {
            return $mail->hasTo('davide@example.com')
                && str_contains($mail->render(), 'Mi consigliate un anime come Frieren?');
        });
    }

    public function test_il_form_senza_dati_non_invia_nulla(): void
    {
        Mail::fake();

        $this->post(route('contattaci'), [])->assertSessionHasErrors(['user', 'email', 'message']);

        Mail::assertNothingSent();
    }
}
