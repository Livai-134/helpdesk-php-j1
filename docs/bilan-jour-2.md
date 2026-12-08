# Bilan du Jour 2

**1. Pourquoi un ticket ne doit-il pas hériter de User ?**

Parce qu'un ticket n'est pas un utilisateur. L'héritage sert pour une relation « est un ». Un ticket **a** un créateur : c'est une association, représentée par la propriété `$creator` de type User.

**2. Quel est l'intérêt de rendre User abstraite ?**

Dans l'application, un utilisateur est toujours soit un client, soit un technicien. Avec `abstract`, on ne peut plus faire `new User(...)`, ce qui évite de créer un utilisateur sans rôle. La méthode abstraite `getRole()` oblige aussi chaque classe enfant à définir son rôle.

**3. Quelle différence existe-t-il entre une classe abstraite et une interface ?**

Une classe abstraite peut contenir des propriétés et des méthodes déjà écrites (User contient `$name`, `$email`, `getName()`...), et une classe ne peut hériter que d'une seule classe. Une interface ne contient que des signatures de méthodes : c'est un contrat. Une classe peut implémenter plusieurs interfaces, même sans lien d'héritage entre elles (Ticket et Comment).

**4. Pourquoi utiliser une interface pour les notifications ?**

Ticket et Comment n'ont rien en commun au niveau de l'héritage, mais ils doivent tous les deux pouvoir produire un message de notification. L'interface `NotifiableInterface` leur impose la même méthode `getNotificationMessage()`, ce qui permet de les traiter de la même manière.

**5. Quel est l'intérêt du polymorphisme dans une application qui doit évoluer ?**

La fonction `displayNotification()` marche avec n'importe quel objet qui respecte l'interface. Si on ajoute une nouvelle classe notifiable plus tard, il suffit qu'elle implémente l'interface : la fonction n'a pas besoin d'être modifiée, et on évite les `if` ou `instanceof` pour chaque type.

**6. Pourquoi est-il préférable qu'un service dépende d'une interface plutôt que d'une classe concrète ?**

Parce que le service n'est pas bloqué sur une seule classe. On peut lui donner n'importe quelle classe qui respecte le contrat, en changer sans toucher au service, et c'est plus facile à tester.

**7. Dans quel cas une relation entre objets est-elle préférable à l'héritage ?**

Quand on peut dire « possède un » ou « utilise un » au lieu de « est un ». Un ticket possède un créateur, un technicien affecté et des commentaires : ce sont des relations entre objets. L'héritage est réservé aux vraies spécialisations, comme Technician qui est un User.
