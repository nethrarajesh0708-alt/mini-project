<?php
include("login.php");
if ($_SESSION['name'] == '') { header("location: signin.php"); exit; }
$emailid = $_SESSION['email'];
$connection = mysqli_connect("localhost", "root", "");
mysqli_select_db($connection, 'demo');

if (isset($_POST['submit'])) {
  $foodname = mysqli_real_escape_string($connection, $_POST['foodname']);
  $meal     = mysqli_real_escape_string($connection, $_POST['meal']);
  $category = $_POST['image-choice'];
  $quantity = mysqli_real_escape_string($connection, $_POST['quantity']);
  $phoneno  = mysqli_real_escape_string($connection, $_POST['phoneno']);
  $district = mysqli_real_escape_string($connection, $_POST['district']);
  $address  = mysqli_real_escape_string($connection, $_POST['address']);
  $name     = mysqli_real_escape_string($connection, $_POST['name']);

  $query = "insert into food_donations(email,food,type,category,phoneno,location,address,name,quantity)
            values('$emailid','$foodname','$meal','$category','$phoneno','$district','$address','$name','$quantity')";

  if (mysqli_query($connection, $query)) {
    header("location:profile.php");
    exit;
  } else {
    echo "<script>alert('Submission failed. Please try again.')</script>";
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Donate Food — Food Donate</title>
  <link rel="stylesheet" href="loginstyle.css">
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.3.0/css/all.min.css">
  <style>
    body { background: linear-gradient(135deg, #f0fdf7 0%, #e8faf2 100%); padding: 40px 20px; }

    /* Food Waste category card */
    .category-grid { grid-template-columns: repeat(4, 1fr); }

    .waste-banner {
      display: none;
      background: linear-gradient(135deg, #1b5e20, #2e7d32);
      border-radius: 14px;
      padding: 20px 22px;
      margin-top: 20px;
      color: white;
    }
    .waste-banner h4 {
      font-size: 15px;
      font-weight: 700;
      margin-bottom: 6px;
      display: flex;
      align-items: center;
      gap: 8px;
    }
    .waste-banner p {
      font-size: 13px;
      opacity: 0.9;
      margin-bottom: 14px;
      line-height: 1.6;
    }

    /* Farm selector */
    .farm-list {
      display: flex;
      flex-direction: column;
      gap: 10px;
      margin-bottom: 14px;
    }
    .farm-option {
      background: rgba(255,255,255,0.12);
      border: 1.5px solid rgba(255,255,255,0.25);
      border-radius: 10px;
      padding: 12px 14px;
      cursor: pointer;
      transition: 0.2s;
      display: flex;
      align-items: flex-start;
      gap: 10px;
    }
    .farm-option:hover { background: rgba(255,255,255,0.22); }
    .farm-option input[type="radio"] { margin-top: 3px; accent-color: #a5d6a7; flex-shrink: 0; }
    .farm-option label { cursor: pointer; font-size: 13px; line-height: 1.5; }
    .farm-option label b { display: block; font-size: 14px; margin-bottom: 2px; }

    /* Mini map */
    #farm-map {
      height: 220px;
      border-radius: 10px;
      overflow: hidden;
      margin-top: 14px;
      border: 2px solid rgba(255,255,255,0.2);
    }

    .waste-note {
      background: #e8f5e9;
      border-left: 4px solid #2e7d32;
      border-radius: 8px;
      padding: 12px 14px;
      font-size: 13px;
      color: #1b5e20;
      margin-top: 14px;
      display: none;
    }

    @media (max-width: 480px) {
      .category-grid { grid-template-columns: repeat(2, 1fr); }
    }
  </style>
</head>
<body>
  <div class="donate-card">
    <div class="auth-logo">Food <span>Donate</span></div>
    <p class="auth-title">Donate Food</p>
    <p class="auth-sub">Fill in the details below and we'll arrange a pickup</p>

    <form action="" method="post" id="donateForm">

      <p class="section-label">Food Details</p>

      <div class="form-group">
        <label>Food Name</label>
        <input type="text" name="foodname" id="foodname" placeholder="e.g. Biryani, Rice, Vegetable peels" required>
      </div>

      <div class="form-group">
        <label>Meal Type</label>
        <div class="radio-group">
          <label><input type="radio" name="meal" value="veg" required> 🥦 Veg</label>
          <label><input type="radio" name="meal" value="Non-veg"> 🍗 Non-Veg</label>
          <label><input type="radio" name="meal" value="organic-waste"> 🌱 Organic Waste</label>
        </div>
      </div>

      <div class="form-group">
        <label>Food Category</label>
        <div class="category-grid">
          <div class="category-option">
            <input type="radio" id="raw" name="image-choice" value="raw-food">
            <label for="raw"><img src="img/raw-food.png" alt="Raw">Raw Food</label>
          </div>
          <div class="category-option">
            <input type="radio" id="cooked" name="image-choice" value="cooked-food" checked>
            <label for="cooked"><img src="img/cooked-food.png" alt="Cooked">Cooked Food</label>
          </div>
          <div class="category-option">
            <input type="radio" id="packed" name="image-choice" value="packed-food">
            <label for="packed"><img src="img/packed-food.png" alt="Packed">Packed Food</label>
          </div>
          <div class="category-option">
            <input type="radio" id="waste" name="image-choice" value="food-waste" onchange="showWasteBanner()">
            <label for="waste" style="background:#e8f5e9;border-color:#2e7d32;">
              <span style="font-size:36px;display:block;margin-bottom:6px;">🌱</span>
              Food Waste
            </label>
          </div>
        </div>
      </div>

      <!-- ORGANIC FARM SUGGESTION — shown only when Food Waste is selected -->
      <div class="waste-banner" id="wasteBanner">
        <h4><i class="fa-solid fa-leaf"></i> Donate to a Nearby Organic Farm</h4>
        <p>Your food waste can be composted or used for vermicomposting at an organic farm near you. Select a farm below to direct your donation.</p>
        <a href="contact.html#wasteGuide" target="_blank" style="display:inline-flex;align-items:center;gap:6px;background:rgba(255,255,255,0.2);color:white;padding:7px 16px;border-radius:50px;font-size:13px;font-weight:600;text-decoration:none;margin-bottom:16px;border:1px solid rgba(255,255,255,0.3);">
          <i class="fa-solid fa-circle-info"></i> How to prepare your waste? Get Guide
        </a>

        <div class="farm-list">
          <div class="farm-option">
            <input type="radio" name="organic_farm" id="farm1" value="Green Roots Organic Farm">
            <label for="farm1">
              <b>🌿 Green Roots Organic Farm</b>
              Pennalur, Sriperumbudur &nbsp;|&nbsp; 📞 9876543210 &nbsp;|&nbsp; Mon–Sat 7AM–6PM<br>
              <small>Accepts: vegetable & fruit waste, composting</small>
            </label>
          </div>
          <div class="farm-option">
            <input type="radio" name="organic_farm" id="farm2" value="Pennalur Nature Farm">
            <label for="farm2">
              <b>🌿 Pennalur Nature Farm</b>
              Pennalur &nbsp;|&nbsp; 📞 9865432100 &nbsp;|&nbsp; Daily 6AM–7PM<br>
              <small>Accepts: kitchen waste, crop residue</small>
            </label>
          </div>
          <div class="farm-option">
            <input type="radio" name="organic_farm" id="farm3" value="Sriperumbudur Eco Farm">
            <label for="farm3">
              <b>🌿 Sriperumbudur Eco Farm</b>
              Sriperumbudur &nbsp;|&nbsp; 📞 9944332211 &nbsp;|&nbsp; Mon–Fri 8AM–5PM<br>
              <small>Accepts: organic waste for vermicomposting</small>
            </label>
          </div>
          <div class="farm-option">
            <input type="radio" name="organic_farm" id="farm4" value="Kanchipuram Organic Hub">
            <label for="farm4">
              <b>🌿 Kanchipuram Organic Hub</b>
              Kanchipuram &nbsp;|&nbsp; 📞 9788776655 &nbsp;|&nbsp; Daily 7AM–6PM<br>
              <small>Accepts: fruit/vegetable peels, garden waste</small>
            </label>
          </div>
          <div class="farm-option">
            <input type="radio" name="organic_farm" id="farm5" value="Oragadam Green Farm">
            <label for="farm5">
              <b>🌿 Oragadam Green Farm</b>
              Oragadam &nbsp;|&nbsp; 📞 9677665544 &nbsp;|&nbsp; Mon–Sat 8AM–5PM<br>
              <small>Accepts: all organic waste for composting</small>
            </label>
          </div>
        </div>

        <!-- Mini map showing farm locations -->
        <div id="farm-map"></div>

        <div class="waste-note" id="wasteNote">
          ✅ <b>Farm selected!</b> Our delivery team will pick up your organic waste and deliver it to the selected farm for composting.
        </div>
      </div>

      <div class="form-group" style="margin-top:20px;">
        <label>Quantity <span style="color:#999;font-weight:400">(kg / bags)</span></label>
        <input type="text" name="quantity" placeholder="e.g. 5 kg or 2 bags" required>
      </div>

      <p class="section-label">Contact & Pickup Details</p>

      <div class="form-group">
        <label>Your Name</label>
        <input type="text" name="name" value="<?php echo $_SESSION['name']; ?>" required>
      </div>

      <div class="form-group">
        <label>Phone Number</label>
        <input type="text" name="phoneno" placeholder="10-digit mobile number" maxlength="10" pattern="[0-9]{10}" required>
      </div>

      <div class="form-group">
        <label>District</label>
        <select name="district" id="districtSelect">
          <?php
          $districts = ["Chennai","Kancheepuram","Thiruvallur","Vellore","Tiruvannamalai","Tiruppur","Coimbatore","Erode","Salem","Namakkal","Tiruchirappalli","Thanjavur","Pudukkottai","Karur","Ariyalur","Perambalur","Madurai","Virudhunagar","Dindigul","Ramanathapuram","Sivaganga","Thoothukkudi","Tirunelveli","Tenkasi","Kanniyakumari"];
          foreach ($districts as $d) {
            $sel = $d === "Kancheepuram" ? "selected" : "";
            echo "<option value='".strtolower($d)."' $sel>$d</option>";
          }
          ?>
        </select>
      </div>

      <div class="form-group">
        <label>Pickup Address</label>
        <input type="text" name="address" placeholder="Full address for pickup" required>
      </div>

      <button type="submit" name="submit" class="auth-btn">
        <i class="fa-solid fa-hand-holding-heart"></i> Submit Donation
      </button>
    </form>
  </div>

  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
  <script>
    const farms = [
      { name: "Green Roots Organic Farm",    lat: 12.8550, lng: 79.9430, id: "farm1" },
      { name: "Pennalur Nature Farm",         lat: 12.8200, lng: 79.9700, id: "farm2" },
      { name: "Sriperumbudur Eco Farm",       lat: 12.8480, lng: 79.9800, id: "farm3" },
      { name: "Kanchipuram Organic Hub",      lat: 12.8650, lng: 79.9350, id: "farm4" },
      { name: "Oragadam Green Farm",          lat: 12.8100, lng: 79.9900, id: "farm5" },
    ];

    let farmMap = null;

    function showWasteBanner() {
      const banner = document.getElementById('wasteBanner');
      banner.style.display = 'block';

      // Init mini map once
      if (!farmMap) {
        farmMap = L.map('farm-map').setView([12.8382, 79.9573], 12);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
          attribution: '&copy; OpenStreetMap contributors', maxZoom: 18
        }).addTo(farmMap);

        // HQ marker
        L.marker([12.8382, 79.9573], {
          icon: L.divIcon({ className:'', html:'<div style="width:12px;height:12px;background:#06C167;border-radius:50%;border:3px solid white;box-shadow:0 2px 6px rgba(0,0,0,0.4)"></div>', iconSize:[12,12], iconAnchor:[6,6] })
        }).addTo(farmMap).bindPopup('<b>📍 SVCE — Food Donate HQ</b>');

        // Farm markers
        farms.forEach(f => {
          const marker = L.marker([f.lat, f.lng], {
            icon: L.divIcon({ className:'', html:'<div style="width:14px;height:14px;background:#2e7d32;border-radius:50%;border:3px solid white;box-shadow:0 2px 6px rgba(0,0,0,0.4)"></div>', iconSize:[14,14], iconAnchor:[7,7] })
          }).addTo(farmMap).bindPopup(`<b>🌱 ${f.name}</b>`);

          // Click marker → select radio
          marker.on('click', () => {
            document.getElementById(f.id).checked = true;
            showFarmNote();
          });
        });
      }

      setTimeout(() => farmMap.invalidateSize(), 200);
    }

    // Show note when farm radio selected
    document.querySelectorAll('input[name="organic_farm"]').forEach(r => {
      r.addEventListener('change', showFarmNote);
    });

    function showFarmNote() {
      document.getElementById('wasteNote').style.display = 'block';
    }

    // Hide waste banner if another category selected
    document.querySelectorAll('input[name="image-choice"]').forEach(r => {
      r.addEventListener('change', function() {
        if (this.value !== 'food-waste') {
          document.getElementById('wasteBanner').style.display = 'none';
        } else {
          showWasteBanner();
        }
      });
    });
  </script>
</body>
</html>
