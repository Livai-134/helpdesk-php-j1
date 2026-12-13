# Recette fonctionnelle - Jour 5

## Conditions de la recette

- Date : 13/12/2026
- Branche : `j5`, version de départ = fin du Jour 4 (commit `262e88a`)
- Environnement : WampServer, PHP 8.4.28, MySQL 9.7.4, Apache
- Adresse : `http://localhost/helpdesk/public/`
- Données : base remise à zéro avec `php database/seed.php` (comptes et tickets fictifs)
- Comptes utilisés : `livai.ackerman@helpdesk.test` (client) et `erwin.smith@helpdesk.test` (technicien), mot de passe `Helpdesk123!`

Statuts possibles : PASS (conforme), FAIL (anomalie), BLOCKED (impossible à tester), N/A (non applicable).

## Résultats

| ID | Scénario | Résultat attendu | Résultat observé | Statut |
|---|---|---|---|---|
| REC-01 | Ouverture de l'application (`/helpdesk/public/`) | La page d'accueil de l'application s'affiche | Affiche le texte brut du scénario du Jour 3 (« ===== Scenario Helpdesk - Jour 3 ===== ») au lieu de l'application | FAIL (AN-01) |
| REC-02 | Affichage de la liste (connecté en Livai) | Les tickets existants sont affichés | Les 2 tickets de Livai sont listés (« Accès à la messagerie impossible », « Ordinateur ne démarre plus ») | PASS |
| REC-03 | Création valide (titre « Recette J5 imprimante », priorité haute) | Le ticket est enregistré et identifiable | Redirection vers le détail du nouveau ticket. Vérifié dans MySQL : titre, priorité `haute`, statut `ouvert`, `user_id` de Livai | PASS |
| REC-04 | Création invalide : titre vide, description de 3 caractères, priorité `urgente` envoyée à la main | Les erreurs sont signalées et aucun ticket n'est créé | Messages « Le titre du ticket est obligatoire. », « La description doit contenir au moins 10 caracteres. », « Priorite invalide. ». Nombre de tickets en base identique avant et après (4) | PASS |
| REC-05 | Détail d'un ticket | Les données du ticket sélectionné sont affichées | Titre, description, priorité, statut et demandeur (« Livai Ackerman (Client) ») du bon ticket | PASS |
| REC-06 | Identifiant inexistant (`id=99999`, `id=abc`, `id=-3`) | Une réponse contrôlée est présentée | Code HTTP 404 et message « Ticket introuvable. » dans la page, sans erreur PHP | PASS |
| REC-07 | Changement de statut | Le statut évolue selon les règles prévues | Livai (client) : refusé avec « Seul un technicien ou un administrateur peut changer le statut. ». Erwin (technicien) : ouvert vers en cours, puis fermé, enregistré en base. Ticket fermé repassé en cours : refusé | PASS |
| REC-08 | Accès non autorisé | Une page protégée n'est pas accessible sans autorisation | Sans session, `tickets.php` redirige vers `login.php`. Livai sur le ticket d'Hange : code 403 | PASS |
| REC-09 | Base de données indisponible (MySQL arrêté) | Un message compréhensible, sans détail technique | Erreur PHP brute « Fatal error: Uncaught RuntimeException » avec les chemins complets des fichiers et la pile d'appels | FAIL (AN-02) |
| REC-10 | Base réinitialisée (`seed.php`) alors qu'un utilisateur est connecté, puis création d'un ticket | Retour à la connexion, sans erreur | « Fatal error: Uncaught TypeError ... ($requester) must be of type App\Entities\User, null given » avec les chemins des fichiers | FAIL (AN-03) |

## Anomalies

### AN-01 - La page d'accueil affiche le scénario du Jour 3

- **Reproduction** : ouvrir `http://localhost/helpdesk/public/`.
- **Observé** : le fichier `public/index.php` est encore le scénario en ligne de commande du Jour 3, il affiche du texte brut.
- **Attendu** : arriver sur l'application (connexion ou liste des tickets).
- **Couche responsable** : point d'entrée (`public/`).
- **Priorité** : haute, c'est la première page vue par un utilisateur.

### AN-02 - Erreur technique affichée quand MySQL est arrêté

- **Reproduction** : arrêter MySQL dans WampServer, puis ouvrir `login.php`.
- **Observé** : l'exception lancée par `Database` n'est attrapée nulle part. Avec `display_errors = On` (réglage de Wamp), PHP affiche l'erreur, les chemins des fichiers et la pile d'appels.
- **Attendu** : une page d'erreur simple (« service indisponible »), le détail restant dans le journal du serveur.
- **Couche responsable** : initialisation de l'application (`config/bootstrap.php`). La classe `Database` fait déjà son travail (message générique, détail dans `error_log`).
- **Priorité** : haute (divulgation d'informations techniques).

### AN-03 - Session d'un utilisateur qui n'existe plus

- **Reproduction** : se connecter, lancer `php database/seed.php` (qui recrée les utilisateurs avec de nouveaux identifiants), puis créer un ticket.
- **Observé** : `ticket-create.php` cherche l'utilisateur de la session dans la base, reçoit `null` et le passe au contrôleur, ce qui provoque une `TypeError`.
- **Attendu** : la session est fermée et l'utilisateur revient à la page de connexion.
- **Couche responsable** : page `ticket-create.php` (coordination de la requête).
- **Priorité** : moyenne (cas rare, mais erreur brute affichée).

## Corrections

| Anomalie | Correction | Commit |
|---|---|---|
| AN-01 | `public/index.php` devient la page d'accueil : redirection vers `tickets.php` si l'utilisateur est connecté, sinon vers `login.php`. L'ancien scénario du Jour 3 est conservé dans `examples/demo_jour3.php`. | `5403e13` |
| AN-02 | Dans `config/bootstrap.php` : `display_errors` désactivé et gestionnaire d'exceptions global (`set_exception_handler`). Le détail part dans le journal avec `error_log()`, l'utilisateur voit la page `templates/error.php` (« Service momentanément indisponible », code HTTP 500). | `9d82364` |
| AN-03 | Dans `ticket-create.php` : si l'utilisateur de la session n'existe plus en base, la session est fermée et l'utilisateur est renvoyé vers `login.php`. | `97aa77e` |

## Recette après corrections (non-régression)

Rejouée sur la version qui contient les corrections et la nouvelle interface (commit `afd2350`), base remise à zéro avec `seed.php`.

| ID | Résultat observé | Statut |
|---|---|---|
| REC-01 | `/helpdesk/public/` redirige vers `login.php` (non connecté) ou `tickets.php` (connecté) | PASS |
| REC-02 | Les 2 tickets de Livai sont affichés, avec badges de priorité et de statut | PASS |
| REC-03 | Ticket « Recette finale clavier » créé, message « Ticket créé avec succès. », vérifié en base (priorité `haute`, statut `ouvert`) | PASS |
| REC-04 | Les 3 cas invalides sont refusés avec leur message, 4 tickets en base avant et après. Les valeurs saisies restent dans le formulaire | PASS |
| REC-05 | Le détail affiche le bon ticket | PASS |
| REC-06 | `id=99999` et `id=abc` : code 404 et message « Ticket introuvable. » | PASS |
| REC-07 | Client refusé, technicien : en cours puis fermé, statut `ferme` en base | PASS |
| REC-08 | Sans session : redirection vers la connexion. Livai sur le ticket d'Hange : 403 | PASS |
| REC-09 | Testé en mettant un port fermé (`DB_PORT=3399`) dans le `.env` d'une copie du projet : page « Service momentanément indisponible », code 500, aucun chemin ni détail technique | PASS |
| REC-10 | Après `seed.php`, la création renvoie vers `login.php` sans erreur | PASS |

Bilan : 10 scénarios sur 10 en PASS. Les tests en ligne de commande (`tests/`) passent aussi tous.
