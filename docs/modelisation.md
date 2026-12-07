# Modélisation du Helpdesk

## Objets métier

Dans le Helpdesk, un collaborateur signale un problème et un ticket est créé pour le service informatique. J'ai donc retenu deux objets : **Ticket** et **Utilisateur**.

|Objet|Propriétés|Comportements|
|-|-|-|
|Ticket|id, titre, description, priorité, état, créateur|Afficher, modifier le titre, changer la priorité, fermer|
|Utilisateur|id, nom, prénom, e-mail|Afficher le nom complet, modifier l'e-mail|

## Détail des propriétés

### Ticket

|Propriété|Type|Exemple|
|-|-|-|
|id|int|1|
|title|string|Ordinateur ne démarre plus|
|description|string|Le PC du bureau 12 reste sur écran noir|
|priority|string|basse, normale, haute ou critique|
|status|string|ouvert, en\_cours ou ferme|
|creator|Utilisateur|l'utilisateur qui a créé le ticket|

### Utilisateur

|Propriété|Type|Exemple|
|-|-|-|
|id|int|1|
|firstName|string|Livai|
|lastName|string|Ackerman|
|email|string|Livai.ackerman@helpdesk.test|

## Données et comportements

* Les **données** sont ce que l'objet connaît : le titre, la priorité, l'état...
* Les **comportements** sont ce que l'objet sait faire : fermer le ticket, changer sa priorité...

Un ticket et un utilisateur sont deux choses différentes : le ticket ne stocke pas le nom ou l'e-mail du collaborateur, il garde juste une référence vers l'objet Utilisateur qui l'a créé.

