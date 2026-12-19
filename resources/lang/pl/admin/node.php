<?php

declare(strict_types=1);

return [
    'validation' => [
        'fqdn_not_resolvable' => 'Podana nazwa FQDN lub adres IP nie wskazuje na poprawny adres IP.',
        'fqdn_required_for_ssl' => 'Aby używać SSL na tym węźle, wymagana jest pełna nazwa domeny wskazująca na publiczny adres IP.',
    ],
    'notices' => [
        'allocations_added' => 'Alokacje zostały pomyślnie dodane do tego węzła.',
        'node_deleted' => 'Węzeł został pomyślnie usunięty z panelu.',
        'location_required' => 'Aby dodać węzeł do tego panelu, musisz mieć skonfigurowaną co najmniej jedną lokalizację.',
        'node_created' => 'Pomyślnie utworzono nowy węzeł. Możesz automatycznie skonfigurować demona na tej maszynie w zakładce „Konfiguracja”. Zanim dodasz jakiekolwiek serwery, musisz przydzielić co najmniej jeden adres IP i port.',
        'node_updated' => 'Informacje o węźle zostały zaktualizowane. Jeśli zmieniono jakiekolwiek ustawienia demona, musisz go zrestartować, aby zmiany zaczęły działać.',
        'unallocated_deleted' => 'Usunięto wszystkie nieprzydzielone porty dla <code>:ip</code>.',
    ],
];
