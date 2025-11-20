# OneClickVirt PHP Backend

## Installation

1.  Install dependencies:
    ```bash
    composer install
    ```

2.  Setup Environment:
    ```bash
    cp .env.example .env
    # Edit .env to configure DB_DATABASE, DB_USERNAME, DB_PASSWORD
    php artisan key:generate
    ```

3.  Migrate & Seed:
    ```bash
    php artisan migrate
    php artisan db:seed
    ```

## Running

You need to run three processes for the full system:

1.  **API Server** (HTTP):
    ```bash
    php artisan serve --port=8888
    ```

2.  **SSH Server** (WebSocket):
    ```bash
    php artisan ssh:server --port=8889
    ```

3.  **Task Queue** (Async Jobs):
    ```bash
    php artisan queue:work
    ```

## Frontend

The frontend is pre-configured to connect to port 8888 for API and 8889 for WebSocket (via auto-detection).
