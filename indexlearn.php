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
3. Génère un document HTMl(sans php) qui contiendra autant de lignes <tr> que de données récupérées de la BD*/
/* THING TO GO BACK TO:
Intégration existent */
/* Echo > chaine de caractere*/
echo "<h1>Just free me !</h1>";
echo "Nooo worries about it, works just fine!";
?>
<!--en gros le code HTML se génerera automatiquement aprés la lecture du code php du coté serveur-->
   <!--Toutes les instructions doivent finir avec un point virgule-->
<table border="1">
<?php
   $i=1;
   while($i<=3){
    echo"<tr>
         <td>ligne n $i</td>
          </tr>";
          $i++;
   }
   ?>
</table>
   <!--Variables+ constantes:
   $variable= tout ce qu'on veut comme type va etre interprété, un peu comme dans python 
   pour Appeller une variable: $var.la balise
   -->
<?php
   //initialisation des variables
   $nom='Acherfouche';
   $prenom= 'Rania';
   $age= 19;
   echo $nom."<br/>";
   echo $prenom."<br/>";
   echo "Nom = ".$nom ;
   //Vardump -> afficher valeur + type de variable 
   $var ="HELLOOOO <br/>";
  echo $var;
  //tableau d'entier 
  $monTableau= array(1, 2, 3, 4, 5);
  print_r($monTableau);
  echo "<br/>";
  //tableau de chaines de caracteres
  $Stringtab = array('coucou', 'la', 'vie', 'roule');
  print_r($Stringtab);
  echo "<br/>";
  //Tableau qui a finalement tout
  $tabTout = array('wassup', 'number', 3, true);
  print_r($tabTout);
  echo "<br/>";
  //AJOUT DANS UN TABLEAU :
  // $vartab[] = the thing we want to add
  $tabTout[] = 'EXACTLY';
  print_r($tabTout);
  echo "<br/>";
   ?>
  <!--MORE FUNCTIONS-->
  <?php
  $nbres=[3, 7, 8, 9, 2, 1, 2];
  $personnes= array("Rick" =>30, "Carl"=> 17);
  //Informations
  //size
  count($nbres);
  print_r($nbres);
  echo "<br/>";
  //in_array-> test if the number is present
  in_array(5, $nbres);
  print_r($nbres);
  echo "<br/>";
  //array_search -> Search the number
  array_search(9, $nbres);
  print_r($nbres);
  echo "<br/>";
  //mnt question manipulation 
  //sort -> Tri croissant 
  sort($nbres);
  print_r($nbres);
  echo "<br/>";
  //resort -> tri décroissant 
  rsort($nbres);
  print_r($nbres);
  echo "<br/>";
  //array_reverse -> reverse the order
  array_reverse($nbres);
  print_r($nbres);
  echo "<br/>";
  //array_unique -> supprimer les doublons 
  array_unique($nbres);
  print_r($nbres);
  echo "<br/>";
  //array_merge -> fusionner 2 arrays 
  //array_slice -> extraire portion 
  array_slice($nbres, 2, 9);
  print_r($nbres);
  echo "<br/>";
  //array_splice -> supprime/remplace
  array_splice($nbres, 2, 9, 'a');
  print_r($nbres);
  echo "<br/>";
  ?>
