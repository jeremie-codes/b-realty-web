# B-Realty API

Base URL locale : `http://localhost:8000/api/v1`

Après configuration de la base : `php artisan migrate --seed`, puis `php artisan storage:link` si le lien n’existe pas. Pour créer l’administrateur Filament, définir `BREALTY_ADMIN_NAME`, `BREALTY_ADMIN_EMAIL` et `BREALTY_ADMIN_PASSWORD` dans `.env` avant `php artisan db:seed`. Le panel est disponible à `/admin`.

Toutes les réponses sont en JSON. Les endpoints authentifiés utilisent un jeton Sanctum dans l’en-tête `Authorization: Bearer <token>`. Envoyer `Accept: application/json`. Les endpoints publics prennent `Accept-Language: fr` ou `Accept-Language: en`; la langue enregistrée du compte est utilisée après connexion.

## Authentification

- `POST /auth/register` — `name`, `email`, `password`, `password_confirmation`; optionnels : `phone`, `language` (`fr|en`), `role` (`client|agent`).
- `POST /auth/login` — `email`, `password`; optionnels : `language` (`fr|en`) — enregistre le choix fait sur l’écran de connexion — et `device_name`.
- `GET /auth/me` — profil connecté et langue préférée.
- `PATCH /auth/language` — corps `{ "language": "fr" }` ou `{ "language": "en" }`.
- `POST /auth/logout` — révoque le jeton courant.

Une connexion réussie retourne `{ "user": {...}, "token": "..." }`. Les rôles d’accès sont `client`, `agent` et `admin`. Le compte administrateur du panel Filament est créé uniquement si `BREALTY_ADMIN_EMAIL` et `BREALTY_ADMIN_PASSWORD` sont configurés avant le seeding.

## Annonces

- `GET /properties` — annonces publiées ; filtres optionnels : `type`, `listing_type`, `city`, `neighborhood`, `min_price`, `max_price`, `search`, `per_page`.
- `GET /properties/{id}` — détail public d’une annonce publiée.
- `GET /agent/properties` — annonces de l’agent connecté.
- `POST /agent/properties` — crée une annonce d’agent. Envoyer les champs d’annonce en multipart/form-data. Les images sont des fichiers `images[]`; les caractéristiques utilisent les champs `features[bedrooms]`, `features[area]`, `features[equipements][]`, etc. La création d’annonce démarre non publiée et non vérifiée.
- `PUT|PATCH /agent/properties/{id}` — modifie une annonce appartenant à l’agent connecté. Les images envoyées sont ajoutées à la galerie Spatie.
- `DELETE /agent/properties/{id}` — dépublie l’annonce (ne la supprime pas).

## Favoris et demandes de financement

- `GET /favorites`, `POST /favorites` avec `{ "property_id": 1 }`, `DELETE /favorites/{property_id}`.
- `GET /financing-applications` — demandes du client connecté.
- `POST /financing-applications` — `requested_amount` requis ; champs optionnels : `property_id`, `currency`, `monthly_income`, `down_payment`, `term_years`, `message`.
- `GET /financing-applications/{id}` — détail d’une demande appartenant au client connecté.

## Annuaire

- `GET /partners?type=partner|service_provider&city=...` — partenaires et prestataires publiés.
- `GET /partners/{id}` — fiche d’un partenaire ou prestataire publié.

Les demandes de prêt sont envoyées à l’administration B-Realty. L’administrateur peut les examiner dans Filament, mettre à jour leur statut et répondre au client.
## Données de test Insomnia

En environnement local (`APP_ENV=local`), lancer `php artisan migrate --seed`. Les seeders de démonstration sont idempotents et créent des utilisateurs, annonces, caractéristiques, favoris, partenaires, demandes de prêt et images Spatie. Ils sont ignorés hors des environnements `local` et `testing`.

- Client : `client@test.com` / `ClientDemo123!`
- Agent : `agent@test.com` / `AgentDemo123!`
- Les jetons Sanctum de test sont affichés dans la sortie de `php artisan db:seed` et peuvent être utilisés comme Bearer Token.
- Les enregistrements et coordonnées sont fictifs. Une annonce publiée et une non publiée sont incluses pour vérifier les filtres.
## Demandes de visite

- `POST /properties/{property_id}/viewing-requests` — client connecté. Corps JSON : `preferred_at` (date/heure future au format ISO 8601) et `message` facultatif. La demande est automatiquement adressée à l’agent affecté au bien et démarre avec le statut `pending`.
- `GET /viewing-requests` — demandes du client connecté.
- `PATCH /viewing-requests/{id}/cancel` — annule une demande encore en attente.
- `GET /agent/viewing-requests` — demandes reçues par l’agent connecté.
- `PATCH /agent/viewing-requests/{id}` — corps JSON : `status` (`confirmed` ou `declined`) et `agent_response` facultatif.
