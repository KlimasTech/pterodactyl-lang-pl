<?php

declare(strict_types=1);

return [
    'sign_in' => 'Zaloguj się',
    'go_to_login' => 'Przejdź do logowania',
    'failed' => 'Nie znaleziono konta pasującego do podanych danych logowania.',
    'forgot_password' => [
        'label' => 'Nie pamiętasz hasła?',
        'label_help' => 'Podaj adres e-mail swojego konta, aby otrzymać instrukcję resetowania hasła.',
        'button' => 'Odzyskaj konto',
    ],
    'reset_password' => [
        'button' => 'Zresetuj i zaloguj',
    ],
    'two_factor' => [
        'label' => 'Token 2FA',
        'label_help' => 'To konto wymaga dodatkowego uwierzytelnienia. Wpisz kod wygenerowany przez Twoje urządzenie, aby dokończyć logowanie.',
        'checkpoint_failed' => 'Token uwierzytelniania dwuskładnikowego jest nieprawidłowy.',
    ],
    'throttle' => 'Zbyt wiele prób logowania. Spróbuj ponownie za :seconds s.',
    'password_requirements' => 'Hasło musi mieć co najmniej 8 znaków i powinno być unikalne dla tej strony.',
];
