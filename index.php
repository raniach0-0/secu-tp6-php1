<?php
// Début d'un bloc de script PHP avec la balise ouvrante (vu dans le slide 58)

// Déclaration d'un tableau associatif : clé = nom, valeur = moyenne (vu dans le slide 64)
$etudiantsNote = array(
    "JOHN"   => 9,
    "BOB"    => 15.5,
    "RAYANE" => 7,
    "ROSIE"  => 13
);

// Déclaration d'une fonction avec paramètre et valeur de retour (vu dans le slide 71)
function estAdmissible($note) {
    // Opérateur de comparaison >= : renvoie true ou false (vu dans le slide 66)
    return $note >= 10;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Etudiants-Note</title>
</head>
<body>
    <!-- PHP mélangé avec du HTML (vu dans le slide 27) -->
    <table id="table1" border="1">
        <tr>
            <th>Etudiant</th>
            <th>Note</th>
        </tr>
        <?php
        // Boucle foreach sur un tableau associatif : $nom = clé, $note = valeur (vu dans le slide 69)
        foreach ($etudiantsNote as $nom => $note) {

            // Condition if / else (vu dans le slide 67)
            if (estAdmissible($note)) {
                // Appel de la fonction (slide 71) : admissible => vert
                $couleur = "rgb(136,248,136)";
            } else {
                // Non admissible => rouge
                $couleur = "rgb(251,173,173)";
            }

            // Affichage du HTML avec echo (vu dans le slide 61)
            echo '<tr class="row">';
            echo '<td class="etud">' . $nom . '</td>';
            // CSS inline : la couleur de fond est appliquée sur la cellule de la note
            echo '<td class="note" style="background-color:' . $couleur . ';">' . $note . '</td>';
            echo '</tr>';
        }
        ?>
    </table>
</body>
</html>
