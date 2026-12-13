# Bilan du Jour 4 - Questions de recul

**1. Quelle est la différence entre une entité et un repository ?**

Une entité (`Ticket`, `User`) représente un objet métier avec ses données et ses règles, par exemple un titre qui ne peut pas être vide. Un repository (`TicketRepository`) s'occupe uniquement de l'accès aux données : il enregistre et relit les entités dans MySQL. L'entité ne contient aucun SQL.

**2. Pourquoi les requêtes SQL ne doivent-elles pas être placées directement dans les contrôleurs ?**

Le contrôleur reçoit la demande et renvoie une réponse. Si le SQL était dedans, il serait mélangé avec le reste, recopié dans plusieurs pages et difficile à tester. En le gardant dans le repository, il n'y a qu'un seul endroit à modifier si la base change.

**3. Quel est le rôle de PDO dans l'application ?**

PDO est la classe de PHP qui permet de se connecter à MySQL, d'exécuter des requêtes préparées et de récupérer les résultats. Dans le projet, la connexion est créée une seule fois par la classe `Database` et transmise aux repositories.

**4. Quelle différence existe entre une requête préparée et une requête SQL construite par concaténation ?**

Avec la concaténation, la valeur de l'utilisateur est collée dans le texte SQL : une valeur comme `' OR '1'='1` peut changer le sens de la requête (injection SQL). Avec une requête préparée, le SQL contient des emplacements (`:email`) et les valeurs sont envoyées à part : MySQL les traite toujours comme des données, jamais comme du code.

**5. Pourquoi utiliser une clé étrangère entre users et tickets ?**

Pour garantir que chaque ticket appartient à un utilisateur qui existe vraiment. MySQL refuse un ticket avec un `user_id` inconnu, et `ON DELETE RESTRICT` empêche de supprimer un utilisateur qui a encore des tickets.

**6. Quelle différence existe entre un mot de passe en clair et un mot de passe haché ?**

Un mot de passe en clair est lisible tel quel dans la base : en cas de fuite, tous les comptes sont exposés. Un hash est le résultat d'un calcul à sens unique, on ne peut pas retrouver le mot de passe à partir de lui.

**7. À quoi servent password_hash() et password_verify() ?**

`password_hash()` transforme le mot de passe en hash (avec un sel aléatoire) avant de l'enregistrer. `password_verify()` vérifie à la connexion que le mot de passe tapé correspond au hash stocké, sans jamais avoir besoin de connaître le mot de passe d'origine.

**8. Pourquoi régénérer l'identifiant de session après connexion ?**

Pour qu'un identifiant de session connu avant la connexion (par exemple récupéré par un attaquant) ne devienne pas valable une fois l'utilisateur connecté. `session_regenerate_id(true)` crée un nouvel identifiant et supprime l'ancien (protection contre la fixation de session).

**9. Pourquoi un utilisateur ne doit-il pas pouvoir modifier librement le ticket d'un autre utilisateur ?**

Les tickets peuvent contenir des informations personnelles ou internes. Il suffirait de changer l'id dans l'URL pour accéder au ticket d'un collègue. Le service vérifie donc côté serveur que l'utilisateur est le créateur du ticket, ou qu'il est technicien ou administrateur (`canAccess()`), sinon la page renvoie une erreur 403.

**10. À quoi sert un jeton CSRF ?**

C'est une valeur secrète et aléatoire enregistrée dans la session et ajoutée dans chaque formulaire. À l'envoi, on vérifie que les deux sont identiques. Un site malveillant ne connaît pas ce jeton, il ne peut donc pas faire envoyer un formulaire à la place de l'utilisateur connecté.

**11. Quelle différence existe entre validation métier et validation des données reçues du navigateur ?**

La validation des données reçues vérifie la forme : un champ est bien du texte, il n'est pas vide (`required` dans le HTML, `postValue()` côté PHP). La validation métier vérifie les règles de l'application dans le service : description d'au moins 10 caractères, priorité autorisée, auteur existant, ticket fermé qui ne peut plus changer de statut. La validation HTML peut être contournée, les contrôles côté serveur sont obligatoires.

**12. Quel est l'intérêt d'une transaction SQL ?**

Elle regroupe plusieurs requêtes qui doivent réussir ensemble : si l'une échoue, `rollBack()` annule tout, sinon `commit()` valide tout. Par exemple, créer un ticket et son historique : on évite d'avoir un ticket sans historique en cas d'erreur.
