<h2>{{ __('messages.mail_welcome_title') }}</h2>

<p>{{ __('messages.mail_hello_name', ['nom' => $user->nom, 'prenom' => $user->prenom]) }}</p>

<p>{{ __('messages.mail_account_created') }}</p>

<p>{{ __('messages.mail_welcome_body') }}</p>
