<?php
// ================= Logique PHP (séparée du HTML) =================

// Tableau associatif : clé = nom de l'étudiant, valeur = sa moyenne (slide 64)
$etudiantsNote = array(
    "JOHN"   => 9,
    "BOB"    => 15.5,
    "RAYANE" => 7,
    "ROSIE"  => 13
);

// Fonction d'admissibilité : note supérieure ou égale à 10 (fonction slide 71, condition slide 67)
function estAdmissible($note) {
    return $note >= 10;
}

// Boucle foreach pour générer les lignes du tableau (slide 69)
$rows = "";
foreach ($etudiantsNote as $etudiant => $note) {
    // Appel de la fonction (slide 71)
    $admissible = estAdmissible($note);

    // Couleur de fond conditionnelle (slide 67) - CSS inline exigé par l'énoncé
    if ($admissible) {
        $couleur = "rgb(136,248,136)"; // vert si admissible
    } else {
        $couleur = "rgb(251,173,173)"; // rouge sinon
    }

    // Construction des lignes HTML (affichage, slides 25 et 28)
    $rows .= "<tr class=\"row\" style=\"background-color:$couleur;\">";
    $rows .= "<td class=\"etud\" style=\"background-color:#ffffff;\">$etudiant</td>";
    $rows .= "<td class=\"note\">$note</td>";
    $rows .= "</tr>\n";
}

// Chargement du template HTML puis remplacement du placeholder (slides 25/28)
$html = file_get_contents(__DIR__ . "/index.html");
echo str_replace("{{ROWS}}", $rows, $html);
