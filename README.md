# L.Achraf SHOP — Boutique e-commerce Laravel

![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20?logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.4-777BB4?logo=php&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-7952B3?logo=bootstrap&logoColor=white)

Application e-commerce d’articles de sport réalisée avec **Laravel** pour le module *Programmation Full Stack* (Licence Dév. Info. et Méthodes DevOps, FP Larache, Université Abdelmalek Essaâdi, 2026/2027, encadrant : Pr. KOUISSI Mohamed).

## Fonctionnalités

- Catalogue de produits avec filtre par catégorie
- Inscription, connexion, panier et historique des commandes
- Paiement par carte, PayPal ou à la livraison (mode démonstration)
- Espace administrateur : gestion des produits et des commandes
- Autorisations avec Gate et Policy, API REST protégée par Sanctum

## Aperçu

<table>
  <tr>
    <td><img src="docs/images/catalogue-client.jpg" alt="Catalogue" width="400"></td>
    <td><img src="docs/images/panier.jpg" alt="Panier" width="400"></td>
  </tr>
  <tr>
    <td><img src="docs/images/paiement.jpg" alt="Paiement" width="400"></td>
    <td><img src="docs/images/catalogue-admin.jpg" alt="Espace administrateur" width="400"></td>
  </tr>
</table>

## Installation

```bash
git clone https://github.com/lamsiahachraf99-prog/ecommerce-laravel.git
cd ecommerce-laravel
composer install
cp .env.example .env
php artisan key:generate
```

Configurez la base de données dans `.env` et ajoutez `PAYMENT_DRIVER=simulated`, puis :

```bash
php artisan migrate:fresh --seed
php artisan serve
```

## Comptes de test

| Rôle | Email | Mot de passe |
|---|---|---|
| Client | `client@test.com` | `password123` |
| Administrateur | `admin@test.com` | `password123` |

Carte de test : `4242 4242 4242 4242` (acceptée), `4000 0000 0000 0002` (refusée).

## Documentation

Le détail de la conception (UML, base de données, sécurité, API, tests Postman) est dans le [rapport de projet](docs/Rapport_Projet_Laravel_LAchraf_SHOP.pdf).

## Auteur

**Achraf Lamsiah** (smi0137/24)
