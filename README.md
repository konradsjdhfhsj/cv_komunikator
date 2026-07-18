# System Zarządzania Zgłoszeniami i Analizy Danych

Projekt stworzony w celach prezentacji umiejętności programistycznych oraz dobrych praktyk inżynierii oprogramowania. Aplikacja demonstruje znajomość zarządzania relacyjnymi bazami danych SQL, konfiguracji środowiskowej, bezpiecznego przechowywania sekretów oraz integracji z serwerem SMTP do obsługi powiadomień.

## Kluczowe Funkcjonalności
* Moduł powiadomień e-mail oparty na protokole SMTP
* Relacyjna baza danych zoptymalizowana pod kątem wydajności
* Bezpieczna architektura oparta o zmienne środowiskowe

## Spis Treści
- [Wymagania wstępne](#wymagania-wstępne)
- [Baza danych SQL](#baza-danych-sql)
- [Konfiguracja pliku .env](#konfiguracja-pliku-env)
- [Instrukcja uruchomienia](#instrukcja-uruchomienia)

---

## Wymagania wstępne
Przed uruchomieniem projektu upewnij się, że posiadasz zainstalowane w swoim środowisku lokalnym:
* System zarządzania bazą danych (np. MySQL / PostgreSQL)
* Narzędzie do importu baz danych (np. phpMyAdmin, DBeaver lub terminal SQL)
* Środowisko wykonawcze zgodne z technologią projektu

---

## Baza danych SQL
W katalogu `public/` znajduje się struktura wraz z testowymi danymi, niezbędna do prawidłowego działania aplikacji.

1. Pobierz plik bazy danych bezpośrednio z projektu: `public/szt.sql`
2. Utwórz nową, czystą bazę danych w swoim systemie.
3. Zaimportuj plik `szt.sql` do nowo utworzonej bazy. Jeśli preferujesz pracę w terminalu, użyj polecenia:
   ```bash
   mysql -u twoj_login -p nazwa_bazy < public/szt.sql
   ```

---

## Konfiguracja pliku `.env`
Projekt wykorzystuje architekturę zmiennych środowiskowych `.env` do bezpiecznego zarządzania konfiguracją. Stwórz plik o nazwie `.env` w głównym katalogu projektu i uzupełnij go swoimi danymi dostępowymi:

### 1. Połączenie z bazą danych
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nazwa_twojej_bazy
DB_USERNAME=twoj_login_bazy
DB_PASSWORD=twoje_haslo_bazy
```

### 2. Konfiguracja skrzynki e-mail (SMTP)
Wprowadź dane swojego serwera pocztowego (np. Mailtrap do testów lub Gmail), aby aplikacja mogła wysyłać powiadomienia:
```env
MAIL_MAILER=smtp
MAIL_HOST=://example.com
MAIL_PORT=587
MAIL_USERNAME=twoj_email@example.com
MAIL_PASSWORD=twoje_haslo_poczty
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=twoj_email@example.com
MAIL_FROM_NAME="System Monitoringu"
```

> ⚠️ **Bezpieczeństwo:** Plik `.env` zawiera poufne dane i dane dostępowe do skrzynki. Zgodnie z dobrymi praktykami, został on wykluczony z systemu kontroli wersji i znajduje się w pliku `.gitignore`.

---

## Instrukcja uruchomienia
Po poprawnym zaimportowaniu bazy danych `szt.sql` oraz konfiguracji pliku `.env`, zainstaluj wymagane zależności menedżerem pakietów i uruchom lokalny serwer deweloperski.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
