<?php

declare(strict_types=1);

return [
    'daemon_connection_failed' => 'Wystąpił wyjątek podczas komunikacji z demonem, który zwrócił kod odpowiedzi HTTP/:code. Wyjątek został zapisany w logach.',
    'node' => [
        'servers_attached' => 'Aby usunąć węzeł, nie może być z nim powiązanych żadnych serwerów.',
        'daemon_off_config_updated' => 'Konfiguracja demona została zaktualizowana, ale wystąpił błąd podczas automatycznej aktualizacji pliku konfiguracyjnego na demonie. Musisz ręcznie zaktualizować plik konfiguracyjny (config.yml) demona, aby zastosować te zmiany.',
    ],
    'allocations' => [
        'server_using' => 'Do tej alokacji jest obecnie przypisany serwer. Alokację można usunąć tylko wtedy, gdy nie jest do niej przypisany żaden serwer.',
        'too_many_ports' => 'Dodawanie więcej niż 1000 portów w jednym zakresie naraz nie jest obsługiwane.',
        'invalid_mapping' => 'Mapowanie podane dla :port jest nieprawidłowe i nie można go przetworzyć.',
        'cidr_out_of_range' => 'Notacja CIDR dopuszcza tylko maski od /25 do /32.',
        'port_out_of_range' => 'Porty w alokacji muszą być większe niż 1024 i nie większe niż 65535.',
    ],
    'egg' => [
        'delete_has_servers' => 'Nie można usunąć z panelu egga, do którego są przypisane aktywne serwery.',
        'invalid_copy_id' => 'Egg wybrany do skopiowania skryptu nie istnieje albo sam kopiuje skrypt.',
        'has_children' => 'Ten egg jest nadrzędny wobec jednego lub więcej innych eggów. Usuń je przed usunięciem tego egga.',
        'variables' => [
            'reserved_name' => 'Zmienna środowiskowa :name jest zastrzeżona i nie może zostać przypisana do zmiennej.',
            'bad_validation_rule' => 'Reguła walidacji „:rule” nie jest poprawną regułą dla tej aplikacji.',
        ],
        'importer' => [
            'json_error' => 'Wystąpił błąd podczas parsowania pliku JSON: :error.',
            'file_error' => 'Podany plik JSON jest nieprawidłowy.',
            'invalid_json_provided' => 'Podany plik JSON ma format, którego nie można rozpoznać.',
        ],
    ],
    'subusers' => [
        'editing_self' => 'Edytowanie własnego konta podużytkownika jest niedozwolone.',
        'user_is_owner' => 'Nie możesz dodać właściciela serwera jako podużytkownika tego serwera.',
        'subuser_exists' => 'Użytkownik o tym adresie e-mail jest już przypisany jako podużytkownik tego serwera.',
    ],
    'databases' => [
        'delete_has_databases' => 'Nie można usunąć hosta baz danych, do którego są przypisane aktywne bazy danych.',
    ],
    'tasks' => [
        'chain_interval_too_long' => 'Maksymalny odstęp czasu dla zadania w łańcuchu to 15 minut.',
    ],
    'locations' => [
        'has_nodes' => 'Nie można usunąć lokalizacji, do której są przypisane aktywne węzły.',
    ],
    'users' => [
        'node_revocation_failed' => 'Nie udało się unieważnić kluczy na <a href=":link">węźle #:node</a>. :error',
    ],
    'deployment' => [
        'no_viable_nodes' => 'Nie znaleziono węzłów spełniających wymagania automatycznego wdrożenia.',
        'no_viable_allocations' => 'Nie znaleziono alokacji spełniających wymagania automatycznego wdrożenia.',
    ],
    'api' => [
        'resource_not_found' => 'Żądany zasób nie istnieje na tym serwerze.',
    ],
];
