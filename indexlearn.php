<?php
/*
PHP:
 - language multi-paradigmes
 - coté syntaxe: il est trés proche du language C et de Perl/ peut aussi etre mélangé avec du HTML
   Différence entre PHP et C/java:
    - Language dynamique + faiblement typé -> variable peut changer de type à tout moment 
    - Langage non compilé mais intérpéte -> l'exécution d'un programme php nécessite le fichier source php qui porte l'extension ".php" bref comme celui-çi
*/
/* pour un site statique:
1. Le navigateur demande une ressource qui se trouve dans le serveur (page.html)
2. le serveur retrouve la ressource + la renvoie au navigateur comme réponse */

/* Mnt pour un site dynamique (PHP intégration avec un serveur web) et son fonctionnement:
 1. Lire la table persons dans la base de données 
 2. Un programme coté serveur créera automatiquement autant de ligne tr que de données récupérées de la BD
 3. Envoi vers le navigateur
*/
/* SITE DYNAMIQUE (plus précisément WITH PHP):
1. le navigateur demande une ressource qui se trouve sur le serveur (page.php)
2. le serveur web (ex: Apache) détecte l'extension .php et sait qu'il doit le faire passer par l'interpréteur de PHP pour interpréter le code PHP inclus dans (page.php)
3. Génère un document HTMl(sans php) qui contiendra autant de lignes <tr> que de données récupérées de la BD
/* THING TO GO BACK TO:
Intégration existent */
echo "Just free me !";
