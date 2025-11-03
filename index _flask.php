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
    $litres_input = trim($_POST['litres']);
    
    // Transformer les entrées séparées par des virgules en tableau
    $litres_list = array_map('trim', explode(",", $litres_input));

    // Créer les données JSON à envoyer à Flask
    foreach ($litres_list as $litres_val) {
        $data = json_encode(['litres' => floatval($litres_val)]);

        // Initialiser curl
        $ch = curl_init("http://127.0.0.1:5000/predict");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data);

        // Exécuter la requête et récupérer la réponse
        $response = curl_exec($ch);
        curl_close($ch);

        // Décoder le JSON renvoyé par Flask
        $result = json_decode($response, true);

        if (isset($result['prix'])) {
            echo "<h3>Prix prédit :</h3>";
            echo "Litres: " . $litres_val . " → Prix: " . round($result['prix'][0], 2) . " FC<br>";
        } else {
            echo "Erreur avec Flask : " . ($result['error'] ?? $response);
        }
    }
}
?>

</body>
</html>
