"""
Food Category Classifier
Predicts food category (raw-food / cooked-food / packed-food)
from food name and meal type (veg / non-veg).

Train:  python food_classifier.py
Output: model.pkl, vectorizer.pkl
"""

import pickle
from sklearn.pipeline import Pipeline
from sklearn.feature_extraction.text import TfidfVectorizer
from sklearn.linear_model import LogisticRegression

# ── Training data ──────────────────────────────────────────────────────────────
# Format: (food_name + " " + meal_type, category_label)
samples = [
    # cooked-food
    ("rice veg", "cooked-food"),
    ("sambar veg", "cooked-food"),
    ("biryani non-veg", "cooked-food"),
    ("chicken curry non-veg", "cooked-food"),
    ("dal veg", "cooked-food"),
    ("chapati veg", "cooked-food"),
    ("idli veg", "cooked-food"),
    ("dosa veg", "cooked-food"),
    ("pongal veg", "cooked-food"),
    ("fried rice veg", "cooked-food"),
    ("mutton curry non-veg", "cooked-food"),
    ("egg curry non-veg", "cooked-food"),
    ("upma veg", "cooked-food"),
    ("payasam veg", "cooked-food"),
    ("pulao veg", "cooked-food"),
    ("fish curry non-veg", "cooked-food"),
    ("rasam veg", "cooked-food"),
    ("kootu veg", "cooked-food"),
    ("parotta non-veg", "cooked-food"),
    ("noodles veg", "cooked-food"),

    # raw-food
    ("tomato veg", "raw-food"),
    ("onion veg", "raw-food"),
    ("potato veg", "raw-food"),
    ("carrot veg", "raw-food"),
    ("spinach veg", "raw-food"),
    ("cabbage veg", "raw-food"),
    ("brinjal veg", "raw-food"),
    ("raw chicken non-veg", "raw-food"),
    ("raw fish non-veg", "raw-food"),
    ("raw mutton non-veg", "raw-food"),
    ("beans veg", "raw-food"),
    ("peas veg", "raw-food"),
    ("raw rice veg", "raw-food"),
    ("wheat veg", "raw-food"),
    ("flour veg", "raw-food"),
    ("raw egg non-veg", "raw-food"),
    ("vegetables veg", "raw-food"),
    ("fruits veg", "raw-food"),
    ("banana veg", "raw-food"),
    ("mango veg", "raw-food"),

    # packed-food
    ("biscuits veg", "packed-food"),
    ("chips veg", "packed-food"),
    ("bread veg", "packed-food"),
    ("milk veg", "packed-food"),
    ("juice veg", "packed-food"),
    ("canned food veg", "packed-food"),
    ("instant noodles veg", "packed-food"),
    ("packed rice veg", "packed-food"),
    ("snacks veg", "packed-food"),
    ("chocolate veg", "packed-food"),
    ("packed biscuit veg", "packed-food"),
    ("bottled water veg", "packed-food"),
    ("energy drink veg", "packed-food"),
    ("packed dal veg", "packed-food"),
    ("namkeen veg", "packed-food"),
    ("packet soup veg", "packed-food"),
    ("tinned fish non-veg", "packed-food"),
    ("canned chicken non-veg", "packed-food"),
    ("packaged food veg", "packed-food"),
    ("sealed food veg", "packed-food"),
]

X = [s[0] for s in samples]
y = [s[1] for s in samples]

# ── Model ──────────────────────────────────────────────────────────────────────
pipeline = Pipeline([
    ("tfidf", TfidfVectorizer(ngram_range=(1, 2))),
    ("clf",   LogisticRegression(max_iter=200)),
])

pipeline.fit(X, y)

# ── Save ───────────────────────────────────────────────────────────────────────
with open("model.pkl", "wb") as f:
    pickle.dump(pipeline, f)

print("Model trained and saved to model.pkl")

# ── Quick test ─────────────────────────────────────────────────────────────────
tests = [
    ("biryani non-veg", "cooked-food"),
    ("potato veg",      "raw-food"),
    ("biscuits veg",    "packed-food"),
    ("fish curry non-veg", "cooked-food"),
    ("bread veg",       "packed-food"),
]
print("\nSample predictions:")
for text, expected in tests:
    pred = pipeline.predict([text])[0]
    proba = max(pipeline.predict_proba([text])[0])
    status = "✓" if pred == expected else "✗"
    print(f"  {status} '{text}' → {pred} ({proba:.0%} confidence)")
