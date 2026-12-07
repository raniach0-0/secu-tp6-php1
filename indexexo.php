<?php

// Début d'un bloc de script PHP avec la balise ouvrante (vu dans le slide 58)

// Déclaration d'un tableau associatif : clé = nom, valeur = moyenne (vu dans le slide 64)
$servers = array(
     "api-01"   => array("cpu" => 45, "ram" => 60, "status" => "1"),
      "api-02"   => array("cpu" => 92, "ram" => 70, "status" => "1"),
       "db-prod"   => array("cpu" => 70, "ram" => 95, "status" => "1"),
        "web-01"   => array("cpu" => 30, "ram" => 65, "status" => "0"),
        "web-02"   => array("cpu" => 55, "ram" => 40, "status" => "1"), 
        "cache-01"   => array("cpu" => 88, "ram" => 92, "status" => "1"),
);

// Fonction avec paramètres et valeur de retour : score = 100 - (cpu + ram) / 2 (vu dans le slide 71)
function calculerScore($cpu, $ram) {
    return 100 - ($cpu + $ram) / 2;
}

// Fonction qui retourne true si le serveur est critique : cpu > 85 OU ram > 90 (vu dans le slide 71)
function estCritique($cpu, $ram) {
    // Opérateurs de comparaison et opérateur logique OU (vu dans le slide 66)
    return $cpu > 85 || $ram > 90;
}

// Variables pour le résumé (vu dans le slide 60)
$totalOnline = 0;       // nombre de serveurs online
$sommeScores = 0;       // somme des scores, pour calculer la moyenne
$meilleurScore = -1;    // meilleur score trouvé jusqu'ici
$meilleurNom = "";      // nom du serveur ayant le meilleur score
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Monitoring de serveurs</title>
</head>
<body>
    <!-- PHP mélangé avec du HTML (vu dans le slide 27) -->
    <table id="table1" border="1">
        <tr>
            <th>Serveur</th>
            <th>CPU%</th>
            <th>RAM%</th>
            <th>Status</th>
            <th>Score</th>
            <th>État</th>
        </tr>
        <?php
        // Boucle foreach sur un tableau associatif : $nom = clé, $infos = tableau de valeurs (vu dans le slide 69)
        foreach ($servers as $nom => $infos) {

            // Accès aux cases du tableau interne par leur clé (vu dans le slide 64)
            $cpu = $infos["cpu"];
            $ram = $infos["ram"];
            $status = $infos["status"];

            // Appel des fonctions définies plus haut (vu dans le slide 71)
            $score = calculerScore($cpu, $ram);
            $critique = estCritique($cpu, $ram);

            // Texte de l'état : if / elseif / else (vu dans le slide 67)
            if ($critique) {
                $etat = "CRITIQUE";
            } elseif ($score >= 50) {
                $etat = "OK";
            } else {
                $etat = "ATTENTION";
            }

            // Texte du status : 1 = online, 0 = offline (vu dans le slide 67)
            if ($status == "1") {
                $texteStatus = "online";
            } else {
                $texteStatus = "offline";
            }

            // Couleur de fond : l'ordre des tests est important, offline est testé en premier (vu dans le slide 67)
            if ($status == "0") {
                $couleur = "rgb(200,200,200)";      // gris
            } elseif ($critique) {
                $couleur = "rgb(255,180,180)";      // rouge
            } elseif ($score >= 50) {
                $couleur = "rgb(180,255,180)";      // vert
            } else {
                $couleur = "rgb(255,220,150)";      // orange
            }

            // Mise à jour du résumé pendant la boucle (vu dans le slide 66)
            if ($status == "1") {
                $totalOnline++;
            }
            $sommeScores += $score;
            if ($score > $meilleurScore) {
                $meilleurScore = $score;
                $meilleurNom = $nom;
            }

            // Affichage de la ligne avec echo, CSS inline sur le tr (vu dans le slide 61)
            echo '<tr class="row" style="background-color:' . $couleur . ';">';
            echo '<td class="serveur">' . $nom . '</td>';
            echo '<td class="cpu">' . $cpu . '</td>';
            echo '<td class="ram">' . $ram . '</td>';
            echo '<td class="status">' . $texteStatus . '</td>';
            echo '<td class="score">' . $score . '</td>';
            echo '<td class="etat">' . $etat . '</td>';
            echo '</tr>';
        }

        // Moyenne des scores sur tous les serveurs : fonction count (vu dans le slide 65)
        $moyenne = $sommeScores / count($servers);
        ?>
    </table>

    <h3>Résumé</h3>
    <!-- Affichage des valeurs PHP dans des éléments avec les ids imposés (vu dans le slide 61) -->
    <p>Serveurs online: <span id="total_online_servers"><?php echo $totalOnline; ?></span></p>
    <p>Score moyen: <span id="moy_scores"><?php echo $moyenne; ?></span></p>
    <p>Meilleur serveur: <span id="best_serv"><?php echo $meilleurNom . " (" . $meilleurScore . ")"; ?></span></p>
</body>
</html>
