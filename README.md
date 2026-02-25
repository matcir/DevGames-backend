# DevGames - Backend Laravel

## 📌 Descrizione

Il backend della piattaforma **DevGames**, sviluppato con **Laravel 10**, si occupa della gestione delle API e della logica lato server. Questo repository è destinato all'ambiente di sviluppo locale e funziona tramite **XAMPP**; non è distribuito su un server pubblico.

## 🛠️ Tecnologie usate

- PHP 8.x
- Laravel 10.x
- MySQL
- Composer
- Frontend: _link da aggiornare_ (interfaccia separata)

## ✅ Funzionalità principali

- Gestione utenti (registrazione, profilo, autorizzazioni)
- Autenticazione e protezione delle rotte API
- Rotte RESTful per interazione con il frontend
- Pannello di backoffice per gli amministratori

---

## 🚀 Avvio rapido (setup locale)

Questa sezione guida alla configurazione dell'ambiente di sviluppo:

1. **Prerequisiti**
    - XAMPP con PHP 8.x e MySQL attivi
    - Composer installato globalmente
    - Git (facoltativo per il clone del repository)

2. **Clonare il progetto**

    ```bash
    git clone <url-repo> DevGames-backend
    cd DevGames-backend
    ```

3. **Installare le dipendenze PHP**

    ```bash
    composer install
    ```

4. **Configurazione ambiente**
    - Copiare `.env.example` in `.env`
    - Impostare le variabili di connessione al database (DB_HOST, DB_DATABASE, DB_USERNAME, DB_PASSWORD)
    - Generare la chiave dell'applicazione:
        ```bash
        php artisan key:generate
        ```

5. **Creare e popolare il database**

    ```bash
    php artisan migrate
    php artisan db:seed   # opzionale, crea dati di esempio
    ```

6. **Avviare il server**

    ```bash
    php artisan serve
    ```

    Il backend sarà disponibile su `http://127.0.0.1:8000`.

7. **Frontend**
    - Collegare le richieste API all'indirizzo sopra (configurare cors se necessario).
