# Helpdesk

Projet POO avec PHP 8 - IPSSI Montpellier - TP Jour 1

## Présentation

Le Helpdesk est une application interne de gestion des incidents informatiques. Un collaborateur signale un problème (ordinateur en panne, Wi-Fi, messagerie...), un ticket est créé, puis le service informatique le suit jusqu'à sa fermeture.

Pour ce premier jour, il n'y a ni base de données ni interface web : les tickets et les utilisateurs sont des objets PHP manipulés en mémoire.

## Prérequis

- PHP 8.4 (version utilisée : PHP 8.4.28, celle de WampServer)
- Un terminal (PowerShell)
- Git

## Lancer le projet

Depuis le dossier du projet :

```
php index.php
```

Lancer les tests :

```
php tests/test-ticket.php
php tests/test-methods.php
php tests/test-encapsulation.php
```

## Arborescence

```
helpdesk/
|-- src/
|   |-- Ticket.php
|   |-- Utilisateur.php
|-- tests/
|   |-- test-ticket.php
|   |-- test-methods.php
|   |-- test-encapsulation.php
|-- docs/
|   |-- modelisation.md
|   |-- diagramme-classes.md
|   |-- bilan-j1.md
|-- index.php
|-- README.md
```

## Fonctionnalités

- Créer un ticket (id, titre, description, priorité, état)
- Associer un ticket à l'utilisateur qui l'a créé
- Afficher les informations d'un ticket
- Modifier le titre (refusé s'il est vide)
- Changer la priorité (basse, normale, haute ou critique uniquement)
- Fermer un ticket
- Propriétés privées : les modifications passent par les méthodes de la classe
- Une valeur invalide déclenche une `InvalidArgumentException`

## Difficultés rencontrées

- La commande `php` n'était pas reconnue dans le terminal : PHP était installé avec Wamp mais pas dans le PATH. J'ai ajouté le dossier `C:\wamp64\bin\php\php8.4.28` au PATH.
- Après le passage des propriétés en `private`, le premier fichier de test ne marchait plus car il modifiait `$ticket->priority` directement. Je l'ai adapté pour utiliser les getters et `changePriority()`.
- Les messages "LF will be replaced by CRLF" de Git au moment du `git add` : ce ne sont pas des erreurs, Git adapte juste les fins de ligne à Windows.

## Avancement du module

- [x] Jour 1 : classes, objets, propriétés et méthodes
- [ ] Jour 2 : encapsulation, héritage, interfaces et polymorphisme
- [ ] Jour 3 : namespaces, autoloading et Composer
- [ ] Jour 4 : MySQL, PDO, repositories et sécurisation
- [ ] Jour 5 : tests, livraison et soutenance

## Auteur

Nassim Khial
