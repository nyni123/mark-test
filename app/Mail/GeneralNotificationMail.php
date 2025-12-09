<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class GeneralNotificationMail extends Mailable
{
    use Queueable, SerializesModels;

    public $data;
    public $template;
    public $subjectLine;

    public function __construct($subjectLine, $template, $data = [])
    {
        $this->subjectLine = $subjectLine;
        $this->template = $template;
        $this->data = $data;
    }

    public function build()
    {
        return $this->subject($this->subjectLine)
            ->view($this->template)
            ->with($this->data);
    }
}
