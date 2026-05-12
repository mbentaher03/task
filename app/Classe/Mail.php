<?php
namespace App\Classe;

use Illuminate\Support\Facades\Mail as LaravelMail;

class Mail
{
    public function send($to_email, $to_name, $subject, $content)
    {
        LaravelMail::html($content, function ($message) use ($to_email, $to_name, $subject) {
            $message->to($to_email, $to_name)
                    ->subject($subject);
        });
    }
}