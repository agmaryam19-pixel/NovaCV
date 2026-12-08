<h2>{{ __('messages.mail_cv_created_title') }}</h2>

<p>{{ __('messages.mail_hello_name', ['nom' => $cv->nom, 'prenom' => $cv->prenom]) }}</p>

<p>{{ __('messages.mail_cv_created_body', ['id' => $cv->id]) }}</p>

<p>{{ __('messages.mail_thanks') }}</p>
