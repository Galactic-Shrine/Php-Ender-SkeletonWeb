# Contribuer à Ender Skeleton Web

La [présentation du projet](README.md) précise le rôle de Ender Skeleton Web. Si une évolution concerne plusieurs dépôts, proposez chaque modification dans le dépôt concerné et reliez les demandes entre elles.

## Signaler une anomalie

Vérifiez si un signalement décrit déjà le problème. Pour une nouvelle anomalie, utilisez le [modèle de signalement](.github/ISSUE_TEMPLATE/bug_report.md). Précisez si le problème apparaît dans un squelette neuf ou dans une application existante. Indiquez la route concernée, la méthode HTTP et le type de stockage de test.

Utilisez des données fictives. Retirez les identifiants, les jetons, les cookies et les données personnelles des journaux et des captures. En cas de faille présumée, prévenez les responsables du projet en privé et gardez les détails sensibles hors des échanges publics.

## Préparer une modification

Limitez la proposition à un comportement précis et suivez les conventions des fichiers voisins. Préservez la compatibilité avec PHP 8.4. Pour une correction, ajoutez si possible un test qui reproduit l’anomalie.

Vérifiez le parcours dans une copie neuve du squelette. Si le changement touche une route, contrôlez la découverte du contrôleur et le rendu de la vue attendue.

## Soumettre une demande de fusion

Décrivez le problème, le résultat attendu et les conséquences éventuelles sur la compatibilité. Reliez la demande au signalement concerné. Indiquez les contrôles exécutés, les versions de PHP utilisées et les vérifications impossibles. Actualisez les guides concernés et synchronisez les deux langues du README si une information commune change.
