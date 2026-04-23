<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use App\Models\Moto;
use App\Models\Voiture;
use App\Models\Camion;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class Commande extends Mailable
{
    use Queueable, SerializesModels;

    public function build()
    {
        return $this->from('jeanpaulgnikpo@gmail.com')
                    ->subject('Garage')
                    ->view('emailservice');
    }
}
