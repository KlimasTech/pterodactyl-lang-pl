<?php

declare(strict_types=1);

return [
    'email' => [
        'title' => 'Zmień adres e-mail',
        'updated' => 'Twój adres e-mail został zaktualizowany.',
    ],
    'password' => [
        'title' => 'Zmień hasło',
        'requirements' => 'Nowe hasło powinno mieć co najmniej 8 znaków.',
        'updated' => 'Twoje hasło zostało zaktualizowane.',
    ],
    'two_factor' => [
        'button' => 'Skonfiguruj uwierzytelnianie dwuskładnikowe',
        'disabled' => 'Uwierzytelnianie dwuskładnikowe zostało wyłączone na Twoim koncie. Podczas logowania nie będziesz już proszony o token.',
        'enabled' => 'Uwierzytelnianie dwuskładnikowe zostało włączone na Twoim koncie! Od teraz przy logowaniu będziesz musiał podać kod wygenerowany przez swoje urządzenie.',
        'invalid' => 'Podany token jest nieprawidłowy.',
        'setup' => [
            'title' => 'Konfiguracja uwierzytelniania dwuskładnikowego',
            'help' => 'Nie możesz zeskanować kodu? Wpisz poniższy kod w swojej aplikacji:',
            'field' => 'Wpisz token',
        ],
        'disable' => [
            'title' => 'Wyłącz uwierzytelnianie dwuskładnikowe',
            'field' => 'Wpisz token',
        ],
    ],
];
