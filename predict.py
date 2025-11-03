import sys
import joblib
import json

# Charger le modèle entraîné
model = joblib.load("modele_pepsi.pkl")

# Lire le nombre de litres passé en argument
# Si aucun argument, on retourne un message d'erreur
if len(sys.argv) < 2:
    print(json.dumps({"error": "Pas de valeur de litres fournie"}))
    sys.exit()

try:
    litres = float(sys.argv[1])
except ValueError:
    print(json.dumps({"error": "Valeur invalide"}))
    sys.exit()

# Faire la prédiction
prix_prevu = model.predict([[litres]])

# Retourner le résultat en JSON
print(json.dumps({"prix": prix_prevu[0]}))
