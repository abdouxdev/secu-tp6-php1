<?php
// ================= Logique PHP (séparée du HTML) =================

// Tableau associatif de serveurs (slide 64) ; chaque valeur est un tableau associatif (slides 63-64)
$serveurs = array(
    "api-01"   => array("cpu" => 45, "ram" => 60, "status" => "1"),
    "api-02"   => array("cpu" => 92, "ram" => 78, "status" => "1"),
    "db-prod"  => array("cpu" => 70, "ram" => 95, "status" => "1"),
    "web-01"   => array("cpu" => 30, "ram" => 40, "status" => "1"),
    "web-02"   => array("cpu" => 55, "ram" => 65, "status" => "0"),
    "cache-01" => array("cpu" => 88, "ram" => 92, "status" => "1")
);

// Variables du résumé (slides 60-61)
$totalOnline = 0;
$sommeScores = 0;
$bestServ    = "";
$bestScore   = -1;

// Boucle foreach pour générer les lignes du tableau (slide 69)
$rows = "";
foreach ($serveurs as $nom => $s) {
    $cpu = $s["cpu"];
    $ram = $s["ram"];
    $online = ($s["status"] == "1"); // comparaison (slide 66)

    // Score = 100 - (cpu+ram)/2 : opérateurs arithmétiques (slide 66)
    $score = 100 - ($cpu + $ram) / 2;

    // Critique si cpu > 85 OU ram > 90 : opérateurs logiques (slide 66) et conditions (slide 67)
    $critique = ($cpu > 85) || ($ram > 90);

    // Détermination de l'état (slide 67)
    if ($critique) {
        $etat = "CRITIQUE";
    } elseif ($score >= 50) {
        $etat = "OK";
    } else {
        $etat = "ATTENTION";
    }

    // Couleur de fond conditionnelle de la ligne (slide 67) - CSS inline exigé par l'énoncé
    if (!$online) {
        $couleur = "rgb(200,200,200)"; // gris : serveur offline
    } elseif ($critique) {
        $couleur = "rgb(255,180,180)"; // rouge : état critique
    } elseif ($score >= 50) {
        $couleur = "rgb(180,255,180)"; // vert : score >= 50
    } else {
        $couleur = "rgb(255,220,150)"; // orange : sinon
    }

    // Mise à jour des statistiques (slides 66 et 69)
    if ($online) {
        $totalOnline++;
    }
    $sommeScores += $score;
    if ($score > $bestScore) {
        $bestScore = $score;
        $bestServ  = $nom;
    }

    $statut = $online ? "online" : "offline";

    // Construction des lignes HTML (affichage, slides 25 et 28)
    $rows .= "<tr class=\"row\" style=\"background-color:$couleur;\">";
    $rows .= "<td class=\"serveur\">$nom</td>";
    $rows .= "<td class=\"cpu\">$cpu</td>";
    $rows .= "<td class=\"ram\">$ram</td>";
    $rows .= "<td class=\"status\">$statut</td>";
    $rows .= "<td class=\"score\">$score</td>";
    $rows .= "<td class=\"etat\">$etat</td>";
    $rows .= "</tr>\n";
}

// Score moyen = somme / nombre de serveurs (slide 66)
$moyScores = $sommeScores / count($serveurs);

// Chargement du template HTML puis remplacement des placeholders (slides 25/28)
$html = file_get_contents(__DIR__ . "/index.html");
echo str_replace(
    array("{{ROWS}}", "{{TOTAL_ONLINE}}", "{{MOY_SCORES}}", "{{BEST_SERV}}", "{{BEST_SCORE}}"),
    array($rows, $totalOnline, $moyScores, $bestServ, $bestScore),
    $html
);
