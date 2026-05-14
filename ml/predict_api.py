"""
Flask API — Food Category Prediction
Run: python predict_api.py
Endpoint: POST /predict  { "food": "biryani", "type": "non-veg" }
"""

import pickle
from flask import Flask, request, jsonify
from flask_cors import CORS

app = Flask(__name__)
CORS(app)

with open("model.pkl", "rb") as f:
    model = pickle.load(f)


@app.route("/predict", methods=["POST"])
def predict():
    data = request.get_json()
    food = data.get("food", "").strip().lower()
    meal_type = data.get("type", "veg").strip().lower()

    if not food:
        return jsonify({"error": "food field is required"}), 400

    text = f"{food} {meal_type}"
    category = model.predict([text])[0]
    confidence = round(max(model.predict_proba([text])[0]) * 100, 1)

    return jsonify({
        "food": food,
        "type": meal_type,
        "predicted_category": category,
        "confidence": f"{confidence}%"
    })


@app.route("/health", methods=["GET"])
def health():
    return jsonify({"status": "ok"})


if __name__ == "__main__":
    app.run(port=5000, debug=False)
