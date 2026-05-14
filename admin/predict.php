<?php
include("connect.php");
if ($_SESSION['name'] == '') {
    header("location:signin.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Food Category Predictor</title>
    <link rel="stylesheet" href="admin.css">
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.0/css/line.css">
    <style>
        .predict-box {
            background: white;
            border-radius: 10px;
            padding: 30px;
            max-width: 500px;
            margin: 30px auto;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .predict-box input,
        .predict-box select {
            width: 100%;
            padding: 10px;
            margin: 8px 0 16px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 15px;
            box-sizing: border-box;
        }
        .predict-box button {
            width: 100%;
            padding: 12px;
            background: #06C167;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
        }
        .predict-box button:hover { background: #05a857; }
        #result {
            margin-top: 20px;
            padding: 15px;
            border-radius: 8px;
            display: none;
            font-size: 16px;
        }
        .result-cooked  { background: #fff3cd; border-left: 4px solid #ffc107; }
        .result-raw     { background: #d4edda; border-left: 4px solid #28a745; }
        .result-packed  { background: #cce5ff; border-left: 4px solid #007bff; }
        .badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-weight: bold;
            font-size: 14px;
            margin-left: 8px;
        }
        .badge-cooked { background:#ffc107; color:#333; }
        .badge-raw    { background:#28a745; color:#fff; }
        .badge-packed { background:#007bff; color:#fff; }
        #loading { display:none; color:#888; margin-top:10px; }
    </style>
</head>
<body>
    <nav>
        <div class="logo-name">
            <span class="logo_name">ADMIN</span>
        </div>
        <div class="menu-items">
            <ul class="nav-links">
                <li><a href="admin.php"><i class="uil uil-estate"></i><span class="link-name">Dashboard</span></a></li>
                <li><a href="analytics.php"><i class="uil uil-chart"></i><span class="link-name">Analytics</span></a></li>
                <li><a href="donate.php"><i class="uil uil-heart"></i><span class="link-name">Donates</span></a></li>
                <li><a href="feedback.php"><i class="uil uil-comments"></i><span class="link-name">Feedbacks</span></a></li>
                <li><a href="adminprofile.php"><i class="uil uil-user"></i><span class="link-name">Profile</span></a></li>
                <li><a href="#"><i class="uil uil-robot"></i><span class="link-name">ML Predict</span></a></li>
            </ul>
            <ul class="logout-mode">
                <li><a href="../logout.php"><i class="uil uil-signout"></i><span class="link-name">Logout</span></a></li>
                <li class="mode">
                    <a href="#"><i class="uil uil-moon"></i><span class="link-name">Dark Mode</span></a>
                    <div class="mode-toggle"><span class="switch"></span></div>
                </li>
            </ul>
        </div>
    </nav>

    <section class="dashboard">
        <div class="top">
            <i class="uil uil-bars sidebar-toggle"></i>
            <p class="logo">Food <b style="color:#06C167">Donate</b></p>
        </div>

        <div class="dash-content">
            <div class="overview">
                <div class="title">
                    <i class="uil uil-robot"></i>
                    <span class="text">ML — Food Category Predictor</span>
                </div>

                <div class="predict-box">
                    <p style="color:#555; margin-bottom:16px;">
                        Enter a food name and meal type to predict its category using the trained ML model.
                    </p>

                    <label><b>Food Name</b></label>
                    <input type="text" id="foodInput" placeholder="e.g. biryani, potato, biscuits" />

                    <label><b>Meal Type</b></label>
                    <select id="typeInput">
                        <option value="veg">Veg</option>
                        <option value="non-veg">Non-Veg</option>
                    </select>

                    <button onclick="predict()">Predict Category</button>
                    <p id="loading">⏳ Predicting...</p>

                    <div id="result"></div>
                </div>
            </div>
        </div>
    </section>

    <script src="admin.js"></script>
    <script>
        const icons = {
            "cooked-food": "🍛",
            "raw-food":    "🥦",
            "packed-food": "📦"
        };
        const colorClass = {
            "cooked-food": "result-cooked",
            "raw-food":    "result-raw",
            "packed-food": "result-packed"
        };
        const badgeClass = {
            "cooked-food": "badge-cooked",
            "raw-food":    "badge-raw",
            "packed-food": "badge-packed"
        };

        async function predict() {
            const food = document.getElementById("foodInput").value.trim();
            const type = document.getElementById("typeInput").value;
            const resultDiv = document.getElementById("result");
            const loading = document.getElementById("loading");

            if (!food) {
                resultDiv.style.display = "block";
                resultDiv.className = "result-cooked";
                resultDiv.innerHTML = "⚠️ Please enter a food name.";
                return;
            }

            resultDiv.style.display = "none";
            loading.style.display = "block";

            try {
                const res = await fetch("http://localhost:5000/predict", {
                    method: "POST",
                    headers: { "Content-Type": "application/json" },
                    body: JSON.stringify({ food, type })
                });
                const data = await res.json();
                loading.style.display = "none";

                const cat = data.predicted_category;
                resultDiv.className = colorClass[cat];
                resultDiv.style.display = "block";
                resultDiv.innerHTML = `
                    <strong>${icons[cat]} Predicted Category:</strong>
                    <span class="badge ${badgeClass[cat]}">${cat}</span>
                    <br><br>
                    <small>Food: <b>${data.food}</b> &nbsp;|&nbsp; Type: <b>${data.type}</b> &nbsp;|&nbsp; Confidence: <b>${data.confidence}</b></small>
                `;
            } catch (e) {
                loading.style.display = "none";
                resultDiv.style.display = "block";
                resultDiv.className = "result-cooked";
                resultDiv.innerHTML = "❌ Could not connect to ML server. Make sure <code>predict_api.py</code> is running on port 5000.";
            }
        }

        document.getElementById("foodInput").addEventListener("keydown", e => {
            if (e.key === "Enter") predict();
        });
    </script>
</body>
</html>
