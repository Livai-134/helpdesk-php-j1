# Bilan du Jour 5 - Questions de recul

**1. Quel scénario de recette vous a permis de détecter le défaut le plus important ?**

Le scénario REC-09 (base de données indisponible). En arrêtant MySQL, la page de connexion affichait une erreur PHP brute avec les chemins complets des fichiers du projet et la pile d'appels (anomalie AN-02). C'est le plus grave car il donne des informations techniques à n'importe quel visiteur.

**2. Quelle couche était responsable de ce défaut et pourquoi ?**

Ce n'était pas la classe `Database` : elle faisait déjà son travail (détail dans `error_log()`, message générique dans l'exception). Le problème venait de l'initialisation de l'application (`config/bootstrap.php`) : personne n'attrapait l'exception, et le réglage `display_errors = On` de WampServer l'affichait. La correction a donc été faite à cet endroit, avec un gestionnaire d'exceptions global.

**3. Quelle différence faites-vous entre validation côté navigateur et validation côté serveur ?**

La validation côté navigateur (`required`, `minlength`) aide l'utilisateur à corriger tout de suite, mais elle peut être contournée : pendant la recette, j'ai envoyé un titre vide et une priorité inventée directement au serveur. La validation côté serveur (dans `TicketService`) est la seule qui protège vraiment les données, elle est obligatoire.

**4. Pourquoi une requête préparée ne remplace-t-elle pas une validation métier ?**

La requête préparée empêche seulement qu'une valeur modifie la requête SQL (injection). Elle enregistrerait sans problème un titre vide ou une description de 3 lettres. Vérifier que les données ont du sens pour l'application est le rôle de la validation métier.

**5. Pourquoi faut-il échapper les données au moment de leur affichage ?**

Parce que c'est au moment de l'affichage qu'on sait dans quel contexte la donnée est utilisée (ici du HTML). On garde la donnée telle quelle en base, et on l'échappe avec `htmlspecialchars()` juste avant de l'afficher. Ainsi un `<script>` enregistré dans un titre s'affiche comme du texte et n'est jamais exécuté par le navigateur.

**6. Quelles informations doivent figurer dans le README pour qu'un autre développeur puisse démarrer le projet ?**

Les prérequis (PHP 8.4, extensions PDO MySQL, MySQL, Composer), l'installation (cloner, `dump-autoload`), la création de la base et l'import de `schema.sql`, la configuration du `.env` à partir de `.env.example`, la commande pour remplir la base, l'adresse pour lancer l'application, les comptes de test fictifs, les tests disponibles et les limites connues.

**7. Quelles fonctionnalités sont terminées, partielles ou non réalisées ?**

- **Terminées** : connexion et déconnexion, liste des tickets selon le rôle, création avec validation, détail d'un ticket, changement de statut (technicien et administrateur), priorités, contrôle des droits, persistance MySQL.
- **Partielles** : l'affectation à un technicien et les commentaires existent dans le modèle objet (Jour 2) mais ne sont pas enregistrés en base ni disponibles dans l'interface.
- **Non réalisées** : modification du titre et de la description depuis l'interface, recherche, filtres et pagination, gestion des utilisateurs depuis l'interface.

**8. Quelle amélioration prioritaire proposeriez-vous pour une prochaine version ?**

Enregistrer l'affectation d'un ticket à un technicien en base (colonne `technician_id` dans `tickets`) et l'afficher dans l'interface. C'est le cœur du travail d'un service informatique, et le modèle objet le permet déjà depuis le Jour 2 (`assignTo()`, `getAssignedTechnician()`).
