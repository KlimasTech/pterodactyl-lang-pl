<?php

declare(strict_types=1);

return [
    'exceptions' => [
        'no_new_default_allocation' => 'Próbujesz usunąć domyślną alokację tego serwera, ale nie ma alokacji zastępczej.',
        'skipping_install_script' => 'Ten serwer jest skonfigurowany tak, aby pomijać skrypt instalacyjny egga. Ponowna instalacja jest niedostępna, dopóki to ustawienie nie zostanie wyłączone.',
        'marked_as_failed' => 'Ten serwer został oznaczony jako taki, w którym poprzednia instalacja się nie powiodła. W tym stanie nie można przełączać jego statusu.',
        'bad_variable' => 'Wystąpił błąd walidacji zmiennej :name.',
        'daemon_exception' => 'Wystąpił wyjątek podczas komunikacji z demonem, który zwrócił kod odpowiedzi HTTP/:code. Wyjątek został zapisany w logach. (id żądania: :request_id)',
        'default_allocation_not_found' => 'Żądanej domyślnej alokacji nie znaleziono wśród alokacji tego serwera.',
    ],
    'alerts' => [
        'startup_changed' => 'Konfiguracja uruchamiania tego serwera została zaktualizowana. Jeśli zmieniono gniazdo lub egg serwera, rozpocznie się teraz jego ponowna instalacja.',
        'server_deleted' => 'Serwer został pomyślnie usunięty z systemu.',
        'server_created' => 'Serwer został pomyślnie utworzony w panelu. Poczekaj kilka minut, aż demon go w pełni zainstaluje.',
        'build_updated' => 'Szczegóły konfiguracji zasobów tego serwera zostały zaktualizowane. Niektóre zmiany mogą wymagać restartu.',
        'suspension_toggled' => 'Status zawieszenia serwera został zmieniony na :status.',
        'rebuild_on_boot' => 'Ten serwer został oznaczony jako wymagający przebudowy kontenera Docker. Nastąpi to przy następnym uruchomieniu serwera.',
        'install_toggled' => 'Status instalacji tego serwera został przełączony.',
        'server_reinstalled' => 'Ten serwer został zakolejkowany do ponownej instalacji, która rozpocznie się teraz.',
        'details_updated' => 'Szczegóły serwera zostały pomyślnie zaktualizowane.',
        'docker_image_updated' => 'Pomyślnie zmieniono domyślny obraz Docker używany przez ten serwer. Aby zastosować zmianę, wymagany jest restart.',
        'node_required' => 'Aby dodać serwer do tego panelu, musisz mieć skonfigurowany co najmniej jeden węzeł.',
        'transfer_nodes_required' => 'Aby przenosić serwery, musisz mieć skonfigurowane co najmniej dwa węzły.',
        'transfer_started' => 'Rozpoczęto przenoszenie serwera.',
        'transfer_not_viable' => 'Wybrany węzeł nie ma wymaganego miejsca na dysku ani pamięci, aby pomieścić ten serwer.',
    ],
];
