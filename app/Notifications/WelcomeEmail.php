<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class WelcomeEmail extends Notification
{
    use Queueable;

    /*este seria el constructor si paso la variable $user en RegisterController
    public function __construct(User $user)
    {
        $this->user = $user;
    }
    */
    public function __construct()
    {
        //
    }

    
    public function via($notifiable)
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return \Illuminate\Notifications\Messages\MailMessage
     */
    
    public function toMail($notifiable)
    {
        return (new MailMessage)
                    //->greeting('Hola ' . $this->user->full_name)
                    ->greeting('Hola ' . $notifiable->full_name)
                    ->line("Nos coplace darle la bienvenida a nuestro blog.\n
                    Ahora que formas parte de nosotros, puedes comentar en los artículos de otros
                    usuarios del blog y crear los tuyos propios. 
                    Para ir a nuestra pagina, puedes hacer clic en el siguiente botón.")
                    ->action('Ir al Blog', url('/'))
                    ->line('¡Gracios por ser parte de nuestra comunidad!');
    }

    /**
     * Get the array representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function toArray($notifiable)
    {
        return [
            //
        ];
    }
}
