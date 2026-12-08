<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
//Mailable = class كتستعمل باش تصايب وترسل Email
use Illuminate\Mail\Mailable;
//يحمي CV ملي يتبعت
use Illuminate\Queue\SerializesModels;

//كيبعت email ترحيب للمستخدم الجديد فيه رسالة "Bienvenue"
class WelcomeUserMail extends Mailable
{
    //Queueable??
   //User يخلق CV
//→ التطبيق يبقى واقف حتى يتبعت email ❌
//ع Queue:

//User يخلق CV
//→ التطبيق يكمل خدمتو
//→ email يتبعت فـ background ✔
/////////////////////////// 
//SerializesModels = كيساعد باش نمررو models (CV, User) داخل email بطريقة صحيحة وآمنة
    use Queueable, SerializesModels;

    //نخزنو user داخل email
    public User $user;

    //كيستقبل user ملي ندير email
    public function __construct(User $user)
    {
        $this->user = $user;
    }

    public function build()
    {
        return $this->subject('Bienvenue sur la plateforme CV')
            ->view('emails.welcome');
    }
}

