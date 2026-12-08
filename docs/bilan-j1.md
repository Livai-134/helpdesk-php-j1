# Bilan du Jour 1

**1. Quelle est la différence entre une classe et un objet ?**

Une classe est un modèle, un plan qui décrit les propriétés et les méthodes. Un objet est une instance concrète créée à partir de cette classe avec `new`. Par exemple `Ticket` est la classe, et `$ticket1` est un objet.

**2. Pourquoi peut-on créer plusieurs objets à partir d'une même classe ?**

Parce que la classe décrit seulement la structure. Chaque objet créé avec `new` a ses propres valeurs : dans `test-ticket.php`, changer la priorité du ticket 1 ne change pas celle du ticket 2.

**3. Quel est le rôle du constructeur ?**

Le constructeur `__construct()` est appelé automatiquement au moment du `new`. Il initialise les propriétés de l'objet pour qu'il soit complet et cohérent dès sa création.

**4. À quoi servent les propriétés ?**

Elles stockent les données de l'objet : pour un ticket, son titre, sa description, sa priorité, son état...

**5. Quelle est la différence entre une propriété et une méthode ?**

Une propriété est une donnée (ce que l'objet connaît), une méthode est une fonction de la classe (ce que l'objet sait faire). `$title` est une propriété, `close()` est une méthode.

**6. Pourquoi utilise-t-on des propriétés privées ?**

Pour que personne ne puisse modifier les données directement depuis l'extérieur, par exemple `$ticket->priority = "n'importe quoi"`. Les données sont protégées.

**7. Quel est le rôle d'une méthode publique ?**

C'est la seule façon d'accéder à l'objet depuis l'extérieur : lire une valeur avec un getter comme `getTitle()`, ou modifier une valeur avec une méthode comme `changePriority()`.

**8. Pourquoi faut-il contrôler les valeurs reçues par une méthode ?**

Pour ne pas enregistrer de valeurs incohérentes, comme une priorité « urgente++ » ou un titre vide. Si la valeur est invalide, la méthode lance une `InvalidArgumentException` et rien n'est modifié.

**9. Quelle différence existe entre une méthode d'instance et une méthode statique ?**

Une méthode d'instance s'appelle sur un objet (`$ticket->close()`) et peut utiliser `$this`. Une méthode statique s'appelle directement sur la classe (`EmailValidator::isValid($email)`), sans créer d'objet, et n'a pas accès à `$this`.

**10. Pourquoi est-il préférable de séparer la classe Ticket du fichier qui exécute le scénario ?**

Pour pouvoir réutiliser la classe dans plusieurs fichiers (index.php et les tests) avec `require_once`, sans copier le code. C'est aussi plus lisible : la classe décrit le ticket, et le scénario l'utilise.
