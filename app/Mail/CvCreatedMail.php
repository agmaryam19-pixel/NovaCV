<?php

namespace App\Mail;

use App\Models\CV;
use Illuminate\Bus\Queueable;
//Mailable = class كتستعمل باش تصايب وترسل Email
use Illuminate\Mail\Mailable;
//يحمي CV ملي يتبعت
use Illuminate\Queue\SerializesModels;

//كيستعمل CV باش يرسل email فيه تأكيد أن CV تخلق بنجاح.
class CvCreatedMail extends Mailable
{
    use Queueable, SerializesModels;

    public CV $cv;

    public function __construct(CV $cv)
    {
        //✔ ملي نصايبو email
//✔ كنمررو CV ليه
//✔ وهو كيخزنو فـ $this->cv
        $this->cv = $cv;
    }

    //هنا كيتصايب email الحقيقي
    public function build()
    {
        return $this->subject('Votre CV a ete cree avec succes')
            ->view('emails.cv_created');
    }
}
