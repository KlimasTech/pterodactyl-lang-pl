# pterodactyl-lang-pl

Polski pakiet językowy (`pl`) dla panelu Pterodactyl 2.x: komunikaty serwera, walidacja formularzy, dziennik aktywności, uprawnienia podużytkowników i polecenia `artisan`. Powstał, bo oficjalnie panel ma tylko język `en`, a ten katalog wystarczy wrzucić do `resources/lang/`, żeby `pl` pojawił się na liście języków.

*English: a Polish (`pl`) language pack for Pterodactyl Panel 2.x. It mirrors every file in `resources/lang/en` (14 files, 0 missing keys) and adds Polish plural forms (`_few`, `_many`) for i18next. Offered upstream for inclusion.*

## Szybki start

Docker (kontener `panel`), katalog z repo obok `docker-compose.yml`:

```yaml
    volumes:
      - ./resources/lang/pl:/app/resources/lang/pl:ro
```

Instalacja natywna:

```bash
cp -r resources/lang/pl /var/www/pterodactyl/resources/lang/pl
cd /var/www/pterodactyl && php artisan optimize:clear
```

Potem w panelu: Konto → język → Polski.

## Co jest przetłumaczone

| Plik | Zawartość |
|---|---|
| `strings.php`, `auth.php`, `dashboard/*` | podstawowe napisy, logowanie, konto |
| `validation.php`, `passwords.php`, `pagination.php` | walidacja i hasła |
| `activity.php` | dziennik aktywności (z polskimi formami liczby mnogiej) |
| `exceptions.php`, `admin/*`, `server/users.php` | błędy, komunikaty administratora, uprawnienia |
| `command/messages.php` | komunikaty poleceń `artisan` |

## Ograniczenia

Interfejs Pterodactyla 2.0 ma część napisów wpisaną na sztywno w skompilowanym JS i nie czyta ich z `resources/lang`. Te ekrany zostają po angielsku. Pakiet obejmuje wszystko, co panel faktycznie ładuje z plików językowych.

Sprawdzone: komplet kluczy względem `en` (14/14 plików), panel 2.0.0 wyświetla „Polski" na liście języków i serwuje tłumaczenia przez `/locales/locale.json`.

## Licencja

MIT, tak jak Pterodactyl.
