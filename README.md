# Knowledge Learning

Plateforme e-learning / e-commerce développée avec **Symfony 7**, **MySQL** et **Stripe (mode test)**.

---

## Prérequis

- PHP 8.2+
- Composer
- Symfony CLI
- MySQL 8
- Un compte Mailtrap (gratuit) pour recevoir les emails d'activation
- Un compte Stripe en mode Test (gratuit)

---

## Installation

```bash
git clone https://github.com/moncompte/knowledge-learning.git
cd knowledge-learning
composer install

## Configuration

1. Copier `.env.local` (fourni) — il contient des clés Stripe et Mailtrap de test.
2. Adapter `DATABASE_URL` à votre MySQL local :
   - port : 3306 (défaut)
   - utilisateur : fat-htc
   - mot de passe : Admin567Admin

# Base de données
# Créer la base, appliquer les migrations et charger les fixtures :

php bin/console doctrine:database:create
php bin/console doctrine:migrations:migrate --no-interaction
php bin/console doctrine:fixtures:load --append --no-interaction

# Lancer l'application
symfony server:start

# Ouvrir : 
http://127.0.0.1:8000



## Comptes de test (créés par les fixtures)

| Rôle           | Email                | Mot de passe |
|      ---       |      ---             |    ---       |
| Administrateur | admin@knowledge.com  | admin123     |
| Client         | client@knowledge.com | client123    |



## Mail (activation de compte)
⚠️ Les emails de confirmation sont envoyés vers la boîte Mailtrap fournie dans .env.local.
- Pour les consulter : https://mailtrap.io (compte de test)

- Si vous préférez votre propre compte Mailtrap :

- Créez un compte gratuit sur https://mailtrap.io

- Inbox → SMTP Settings → copiez le DSN dans .env.local :

- ⚠️ Les emails de confirmation sont envoyés vers la boîte Mailtrap fournie dans .env.local.
- Pour les consulter : https://mailtrap.io (compte de test)

- Créez un compte gratuit sur https://mailtrap.io
--→ Inbox → SMTP Settings → copier le DSN dans .env.local :

MAILER_DSN="smtp://USER:PASS@sandbox.smtp.mailtrap.io:2525"

## Paiement test Stripe
Carte : 4242 4242 4242 4242
Date : future
CVC : 123

# Tests unitaires
- Tapez cette commande pour lancer le test :
 php bin/phpunit