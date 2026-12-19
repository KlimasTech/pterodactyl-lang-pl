<?php

declare(strict_types=1);

return [
    'permissions' => [
        'websocket_*' => 'Zapewnia dostęp do websocketu tego serwera.',
        'control_console' => 'Pozwala użytkownikowi wysyłać dane do konsoli serwera.',
        'control_start' => 'Pozwala użytkownikowi uruchomić instancję serwera.',
        'control_stop' => 'Pozwala użytkownikowi zatrzymać instancję serwera.',
        'control_restart' => 'Pozwala użytkownikowi zrestartować instancję serwera.',
        'control_kill' => 'Pozwala użytkownikowi wymusić zakończenie (kill) instancji serwera.',
        'user_create' => 'Pozwala użytkownikowi tworzyć nowe konta użytkowników dla serwera.',
        'user_read' => 'Pozwala użytkownikowi przeglądać użytkowników powiązanych z tym serwerem.',
        'user_update' => 'Pozwala użytkownikowi modyfikować innych użytkowników powiązanych z tym serwerem.',
        'user_delete' => 'Pozwala użytkownikowi usuwać innych użytkowników powiązanych z tym serwerem.',
        'file_create' => 'Pozwala użytkownikowi tworzyć nowe pliki i katalogi.',
        'file_read' => 'Pozwala użytkownikowi widzieć pliki i foldery powiązane z tą instancją serwera oraz przeglądać ich zawartość.',
        'file_update' => 'Pozwala użytkownikowi aktualizować pliki i foldery powiązane z serwerem.',
        'file_delete' => 'Pozwala użytkownikowi usuwać pliki i katalogi.',
        'file_archive' => 'Pozwala użytkownikowi tworzyć archiwa plików i rozpakowywać istniejące archiwa.',
        'file_sftp' => 'Pozwala użytkownikowi wykonywać powyższe operacje na plikach za pomocą klienta SFTP.',
        'allocation_read' => 'Zapewnia dostęp do stron zarządzania alokacjami serwera.',
        'allocation_update' => 'Pozwala użytkownikowi modyfikować alokacje serwera.',
        'database_create' => 'Pozwala użytkownikowi utworzyć nową bazę danych dla serwera.',
        'database_read' => 'Pozwala użytkownikowi przeglądać bazy danych serwera.',
        'database_update' => 'Pozwala użytkownikowi modyfikować bazę danych. Bez uprawnienia „Podgląd hasła” użytkownik nie będzie mógł zmienić hasła.',
        'database_delete' => 'Pozwala użytkownikowi usunąć instancję bazy danych.',
        'database_view_password' => 'Pozwala użytkownikowi zobaczyć w systemie hasło do bazy danych.',
        'schedule_create' => 'Pozwala użytkownikowi utworzyć nowy harmonogram dla serwera.',
        'schedule_read' => 'Pozwala użytkownikowi przeglądać harmonogramy serwera.',
        'schedule_update' => 'Pozwala użytkownikowi modyfikować istniejący harmonogram serwera.',
        'schedule_delete' => 'Pozwala użytkownikowi usunąć harmonogram serwera.',
    ],
];
