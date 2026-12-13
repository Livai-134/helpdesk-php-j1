# Revue de sécurité - Jour 5

Revue faite le 13/12/2026 sur la branche `j5`, en relisant le code et en testant l'application dans le navigateur (Apache de WampServer).

## Checklist

| # | Point vérifié | Résultat | Preuve |
|---|---|---|---|
| 1 | Les requêtes PDO qui utilisent des données saisies sont préparées | OK | Toutes les requêtes avec une valeur variable utilisent `prepare()` puis `execute([...])` (`TicketRepository`, `UserRepository`). Les seuls `query()` / `exec()` restants n'ont aucune donnée utilisateur : `findAll()` (requête fixe) et les `DELETE` de `database/seed.php` |
| 2 | Les données affichées dans les vues sont échappées | OK | Chaque valeur passe par `e()` (`htmlspecialchars` avec `ENT_QUOTES` et `UTF-8`), y compris dans les badges. Aucune sortie `<?= ... ?>` sans échappement dans `public/` et `templates/`, à part les identifiants numériques (`getId()` renvoie un `int`) |
| 3 | Les champs obligatoires sont contrôlés côté serveur | OK | `required` dans le HTML pour le confort, mais le vrai contrôle est dans `TicketService::createTicket()` : titre non vide, description d'au moins 10 caractères. Testé en envoyant le formulaire sans passer par le navigateur |
| 4 | Le statut et la priorité appartiennent à une liste autorisée | OK | Priorité : liste `basse, normale, haute, critique` dans le service et dans l'entité. Statut : `TicketStatus::tryFrom()` refuse toute valeur inconnue. En base, les colonnes sont des `ENUM` |
| 5 | Les erreurs techniques ne sont pas affichées à l'utilisateur | OK (corrigé, AN-02) | `display_errors` désactivé et gestionnaire d'exceptions dans `config/bootstrap.php` : détail dans le journal, page simple pour l'utilisateur |
| 6 | Les identifiants MySQL ne sont pas dans le dépôt | OK | Les identifiants sont dans `.env`, ignoré par Git. Le dépôt contient seulement `.env.example` sans vrai mot de passe. `git ls-files` ne liste ni `.env`, ni `vendor/`, ni journaux |
| 7 | Mots de passe hachés et pages réservées protégées | OK | `password_hash()` dans `seed.php`, `password_verify()` dans `AuthService`. Hash commençant par `$2y$` en base. `Auth::requireLogin()` en haut de chaque page privée, `session_regenerate_id(true)` après la connexion |
| 8 | Modifications en POST avec protection CSRF | OK | `ticket-create.php`, `ticket-status.php` et `logout.php` refusent le GET (code 405) et vérifient le jeton CSRF avec `hash_equals()` (code 403 si absent ou faux). Le formulaire de connexion a aussi un jeton |

Contrôle des droits en plus : un client ne voit que ses tickets (403 sur le ticket d'un autre), seuls les techniciens et les administrateurs changent un statut. Les règles sont dans `TicketService` (`canAccess()`, `canChangeStatus()`) et vérifiées côté serveur.

## Tests réalisés

| Test du TP | Résultat observé |
|---|---|
| Apostrophes dans un champ texte (`L'onglet ...`) | Enregistré et affiché correctement : `L&#039;onglet` dans le code HTML, « L'onglet » à l'écran |
| Caractères HTML dans le titre et la description (`<b>gras</b>`, `<i>italique</i>`) | Affichés comme du texte (`&lt;b&gt;gras&lt;/b&gt;`), jamais interprétés |
| Priorité non prévue (`urgente`) envoyée à la main | Refusée : « Priorite invalide. », aucun ticket créé |
| Statut non prévu (`pirate`) envoyé à la main | Refusé : « Statut invalide. », statut inchangé |
| Erreur de base de données (port MySQL fermé) | Page « Service momentanément indisponible » sans mot de passe, sans requête, sans chemin de fichier |
| Injection SQL dans un titre (`x' OR '1'='1'; DROP TABLE tickets; --`) | Enregistrée comme du simple texte, la table existe toujours (`tests/security.php`) |
| Formulaire sans jeton ou avec un faux jeton CSRF | Refusé, code 403 |

## Corrections effectuées pendant la revue

- AN-02 : les erreurs techniques (chemins, pile d'appels) n'apparaissent plus à l'écran (commit `9d82364`).
- AN-03 : une session dont l'utilisateur n'existe plus ne provoque plus d'erreur PHP (commit `97aa77e`).

## Limites connues

- `display_errors` est coupé par l'application, mais le réglage de WampServer reste à `On` : les erreurs qui arriveraient avant le chargement de `config/bootstrap.php` (par exemple une erreur de syntaxe) seraient encore affichées. En production, il faut aussi le couper dans `php.ini`.
- Le cookie de session n'a pas l'option `Secure`, car le projet tourne en HTTP local. Elle serait à ajouter avec HTTPS.
- Pas de limite du nombre de tentatives de connexion (protection contre la force brute non réalisée).
- Le mot de passe de démonstration `Helpdesk123!` est public dans le README : il ne doit servir que pour les comptes fictifs de test.
