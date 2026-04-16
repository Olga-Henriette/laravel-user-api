# User Management Service API (Laravel 11)

## Installation
1. `composer install`
2. `cp .env.example .env`
3. `php artisan key:generate`
4. Créer un fichier vide `database/database.sqlite`
5. `php artisan migrate --seed`
6. `php artisan serve`

## Endpoints
- `GET /api/clients` : Liste des clients
- `POST /api/clients` : Créer un client
- `GET /api/clients/{id}` : Détails d'un client
- `PUT /api/clients/{id}` : Modifier
- `DELETE /api/clients/{id}`