<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ApproveNotifications extends Mailable
{
    use Queueable, SerializesModels;

    public $form;
    public $name;
    public $notification;
    public $messageBody;

    /**
     * Create a new message instance.
     *
     * @param string $form
     * @param string $name
     * @param string $messageBody
     * @param string $notification
     */
    public function __construct($form, $name, $messageBody, $notification)
    {
        $this->form = $form;
        $this->name = $name;
        $this->messageBody = $messageBody;
        $this->notification = $notification;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $form = $this->form;
        $name = $this->name;

        return $this->view('backend.agent.notifcation') // Ensure this view exists
                    ->from($form, $name)
                    ->subject($this->notification);
    }
}
