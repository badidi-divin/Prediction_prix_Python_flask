<!DOCTYPE html>
<html>
<head>
    <title>Prédiction de prix</title>
</head>
<body>

<h2>Prédiction du prix de jus</h2>

<form method="post">
    Litres: <input type="text" name="litres" placeholder="Ex: 4 ou 2,5">
    <button type="submit">Prédire</button>
</form>

<?php
if (isset($_POST['litres'])) {
    $litres = trim($_POST['litres']);
    
    // Transformer les entrées séparées par des virgules en liste
    $litres_args = implode(" ", explode(",", $litres));
    
    // Exécuter le script Python
    $commande = escapeshellcmd("python predict.py " . $litres_args);
    $resultat = shell_exec($commande);
    
    // Décoder le JSON renvoyé par Python
    $data = json_decode($resultat, true);

    if (isset($data['prix'])) {
        $prix_array = (array) $data['prix']; // Convertir en tableau si float
        echo "<h3>Prix prédit :</h3>";
        $litres_list = explode(" ", $litres_args);
        foreach ($prix_array as $i => $prix) {
            $litres_val = isset($litres_list[$i]) ? $litres_list[$i] : $litres_list[0];
            echo "Litres: " . $litres_val . " → Prix: " . round($prix, 2) . " FC<br>";
        }
    } else {
        echo "Erreur : " . ($data['error'] ?? "Problème avec le script Python");
    }
}
?>

</body>
</html>
