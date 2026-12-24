<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class RemainderMail extends Mailable
{
    use Queueable, SerializesModels;
	public $mailData;
    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($mailData)
    {
        $this->mailData = $mailData;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
		$falgLabel = isset($this->mailData['for']) ? $this->mailData['for'] : 'queue';
		$url = isset($this->mailData['url']) ? $this->mailData['url'] : url('/dashboard');
		$subject = isset($this->mailData['subject']) ? $this->mailData['subject'] : 'Mail subject';
		return $this->from(env('MAIL_FROM_ADDRESS'), env('MAIL_FROM_NAME'))
		->subject($subject)
		->markdown('emails.'.$falgLabel)
		->with([
			'link' => $url,
		]);
		// return $this->view('view.name');
    }
}
