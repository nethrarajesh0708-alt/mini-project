<?php
include("login.php");
if ($_SESSION['name'] == '') { header("location: signup.php"); exit; }

// ── Fetch donation count ───────────────────────────────────────────────
$email       = $_SESSION['email'];
$q_donations = "SELECT * FROM food_donations WHERE email='$email' ORDER BY date DESC";
$r_donations = mysqli_query($connection, $q_donations);
$total_donations = mysqli_num_rows($r_donations);

// ── Simulated reviews for this donor (in real app, store in DB) ────────
// Points: 5-star=50pts, 4-star=30pts, 3-star=15pts, 2-star=5pts, 1-star=0pts
$reviews = [
  ["reviewer"=>"NGO Admin - Sriperumbudur", "role"=>"NGO", "stars"=>5, "comment"=>"Excellent quality food! Delivered on time and well packed. Thank you so much!", "date"=>"2026-01-10"],
  ["reviewer"=>"Robin Hood Army",           "role"=>"NGO", "stars"=>5, "comment"=>"The cooked food was fresh and enough for 20 people. Great donor!", "date"=>"2026-01-08"],
  ["reviewer"=>"Feeding India - Pennalur",  "role"=>"NGO", "stars"=>4, "comment"=>"Good quantity and well packed. Would love more donations!", "date"=>"2025-12-28"],
  ["reviewer"=>"Akshaya Patra Foundation",  "role"=>"NGO", "stars"=>5, "comment"=>"Wonderful initiative. The food was hygienic and nutritious.", "date"=>"2025-12-20"],
];

// ── Calculate points ───────────────────────────────────────────────────
$pts_map   = [5=>50, 4=>30, 3=>15, 2=>5, 1=>0];
$total_pts = 0;
$avg_stars = 0;
foreach ($reviews as $r) {
  $total_pts += $pts_map[$r['stars']];
  $avg_stars  += $r['stars'];
}
$avg_stars    = count($reviews) > 0 ? round($avg_stars / count($reviews), 1) : 0;
$donate_pts   = $total_donations * 20; // 20 pts per donation
$total_pts   += $donate_pts;

// ── Reward tiers ──────────────────────────────────────────────────────
$tiers = [
  ["name"=>"🌱 Seedling",   "min"=>0,   "max"=>99,  "color"=>"#8bc34a"],
  ["name"=>"🥉 Bronze",     "min"=>100, "max"=>249, "color"=>"#cd7f32"],
  ["name"=>"🥈 Silver",     "min"=>250, "max"=>499, "color"=>"#9e9e9e"],
  ["name"=>"🥇 Gold",       "min"=>500, "max"=>999, "color"=>"#f59e0b"],
  ["name"=>"💎 Diamond",    "min"=>1000,"max"=>9999,"color"=>"#06C167"],
];
$current_tier = $tiers[0];
$next_tier    = $tiers[1];
foreach ($tiers as $i => $t) {
  if ($total_pts >= $t['min'] && $total_pts <= $t['max']) {
    $current_tier = $t;
    $next_tier    = isset($tiers[$i+1]) ? $tiers[$i+1] : null;
    break;
  }
}
$progress = $next_tier
  ? min(100, round(($total_pts - $current_tier['min']) / ($next_tier['min'] - $current_tier['min']) * 100))
  : 100;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Profile — Food Donate</title>
  <link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.3.0/css/all.min.css">
  <style>
    .profile-hero {
      background: linear-gradient(135deg, #0a0a0a 0%, #1a1a1a 100%);
      padding: 60px 80px 90px;
    }
    .profile-hero-inner { display:flex; align-items:center; gap:28px; }
    .avatar {
      width:80px; height:80px; background:var(--green);
      border-radius:50%; display:flex; align-items:center;
      justify-content:center; font-size:32px; color:white;
      font-weight:700; flex-shrink:0;
      border:3px solid rgba(255,255,255,0.2);
    }
    .profile-hero h1 { font-size:28px; font-weight:700; color:white; }
    .profile-hero p  { color:#aaa; font-size:14px; margin-top:4px; }
    .logout-btn {
      display:inline-flex; align-items:center; gap:8px;
      padding:8px 20px; background:rgba(255,255,255,0.1);
      color:white; border-radius:50px; font-size:13px;
      font-weight:600; margin-top:12px; transition:0.2s;
      border:1px solid rgba(255,255,255,0.2); text-decoration:none;
    }
    .logout-btn:hover { background:rgba(255,255,255,0.2); }

    .profile-body {
      max-width:960px; margin:-50px auto 0;
      padding:0 40px 60px;
    }

    /* INFO CARDS */
    .info-grid {
      display:grid; grid-template-columns:repeat(3,1fr);
      gap:16px; margin-bottom:24px;
    }
    .info-card {
      background:white; border-radius:16px; padding:20px;
      box-shadow:var(--shadow); display:flex; align-items:center; gap:14px;
    }
    .info-card-icon {
      width:44px; height:44px; background:var(--green-light);
      border-radius:12px; display:flex; align-items:center;
      justify-content:center; font-size:18px; color:var(--green); flex-shrink:0;
    }
    .info-card h4 { font-size:11px; color:var(--gray); font-weight:500; margin-bottom:3px; }
    .info-card p  { font-size:14px; font-weight:600; color:var(--black); word-break:break-all; }

    /* STATS ROW */
    .stats-row {
      display:grid; grid-template-columns:repeat(3,1fr);
      gap:16px; margin-bottom:24px;
    }
    .stat-box {
      background:white; border-radius:16px; padding:20px 24px;
      box-shadow:var(--shadow); text-align:center;
    }
    .stat-box strong { display:block; font-size:32px; font-weight:800; color:var(--green); }
    .stat-box span   { font-size:13px; color:var(--gray); }

    /* REWARD CARD */
    .reward-card {
      background:white; border-radius:16px;
      box-shadow:var(--shadow); overflow:hidden; margin-bottom:24px;
    }
    .reward-header {
      background:linear-gradient(135deg,#0a0a0a,#1a1a1a);
      padding:20px 24px; display:flex; align-items:center;
      justify-content:space-between; flex-wrap:wrap; gap:12px;
    }
    .reward-header h3 { font-size:18px; font-weight:700; color:white; }
    .tier-badge {
      padding:6px 18px; border-radius:50px;
      font-size:14px; font-weight:700; color:white;
    }
    .reward-body { padding:24px; }
    .points-display {
      display:flex; align-items:center; gap:20px; margin-bottom:20px;
    }
    .points-circle {
      width:80px; height:80px; border-radius:50%;
      background:var(--green-light); display:flex;
      flex-direction:column; align-items:center;
      justify-content:center; flex-shrink:0;
    }
    .points-circle strong { font-size:22px; font-weight:800; color:var(--green); line-height:1; }
    .points-circle span   { font-size:10px; color:var(--green-dark); font-weight:600; }
    .points-info h4 { font-size:16px; font-weight:700; color:var(--black); margin-bottom:4px; }
    .points-info p  { font-size:13px; color:var(--gray); }
    .progress-wrap { margin-bottom:20px; }
    .progress-label {
      display:flex; justify-content:space-between;
      font-size:12px; color:var(--gray); margin-bottom:6px;
    }
    .progress-bar {
      height:10px; background:#f0f0f0; border-radius:5px; overflow:hidden;
    }
    .progress-fill {
      height:100%; border-radius:5px;
      background:linear-gradient(90deg,var(--green),#05a857);
      transition:width 1s ease;
    }
    .perks-grid {
      display:grid; grid-template-columns:repeat(3,1fr); gap:12px;
    }
    .perk {
      background:var(--gray-light); border-radius:12px;
      padding:14px; text-align:center;
    }
    .perk i   { font-size:22px; color:var(--green); margin-bottom:6px; display:block; }
    .perk b   { font-size:13px; color:var(--black); display:block; margin-bottom:2px; }
    .perk span{ font-size:11px; color:var(--gray); }
    .perk.locked { opacity:0.4; }

    /* REVIEWS CARD */
    .reviews-card {
      background:white; border-radius:16px;
      box-shadow:var(--shadow); overflow:hidden; margin-bottom:24px;
    }
    .reviews-header {
      padding:20px 24px; border-bottom:1px solid #f0f0f0;
      display:flex; align-items:center; justify-content:space-between;
    }
    .reviews-header h3 { font-size:18px; font-weight:700; color:var(--black); }
    .avg-stars { display:flex; align-items:center; gap:8px; }
    .avg-num   { font-size:28px; font-weight:800; color:var(--black); }
    .stars-row { color:#f59e0b; font-size:16px; }
    .reviews-list { padding:16px 24px; display:flex; flex-direction:column; gap:14px; }
    .review-item {
      background:var(--gray-light); border-radius:12px; padding:16px 18px;
    }
    .review-top {
      display:flex; align-items:center; gap:10px; margin-bottom:8px;
    }
    .rev-avatar {
      width:36px; height:36px; border-radius:50%;
      background:var(--green); color:white;
      display:flex; align-items:center; justify-content:center;
      font-size:14px; font-weight:700; flex-shrink:0;
    }
    .rev-name  { font-size:14px; font-weight:600; color:var(--black); }
    .rev-role  {
      font-size:11px; padding:2px 10px; border-radius:50px;
      background:#e3f2fd; color:#1976d2; font-weight:600;
    }
    .rev-date  { font-size:11px; color:var(--gray); margin-left:auto; }
    .rev-stars { color:#f59e0b; font-size:13px; margin-bottom:6px; }
    .rev-text  { font-size:13px; color:#444; line-height:1.6; }

    /* DONATIONS */
    .donations-card {
      background:white; border-radius:16px;
      box-shadow:var(--shadow); overflow:hidden;
    }
    .donations-header {
      padding:20px 24px; border-bottom:1px solid #f0f0f0;
      display:flex; align-items:center; justify-content:space-between;
    }
    .donations-header h3 { font-size:18px; font-weight:700; color:var(--black); }
    .donations-header a  { font-size:14px; color:var(--green); font-weight:600; text-decoration:none; }
    .empty-state { text-align:center; padding:48px 24px; color:var(--gray); }
    .empty-state i { font-size:40px; color:#ddd; margin-bottom:12px; display:block; }

    @media (max-width:768px) {
      .profile-hero { padding:50px 20px 70px; }
      .profile-body { padding:0 16px 40px; }
      .info-grid, .stats-row, .perks-grid { grid-template-columns:1fr; }
    }
  </style>
</head>
<body>

  <nav class="navbar">
    <div class="nav-logo">Food <span>Donate</span></div>
    <div class="hamburger" onclick="toggleNav()">
      <span></span><span></span><span></span>
    </div>
    <div class="nav-links" id="navLinks">
      <a href="home.html">Home</a>
      <a href="about.html">About</a>
      <a href="contact.html">Contact</a>
      <a href="profile.php" class="active">Profile</a>
    </div>
  </nav>

  <!-- HERO -->
  <div class="profile-hero">
    <div class="profile-hero-inner">
      <div class="avatar"><?php echo strtoupper(substr($_SESSION['name'],0,1)); ?></div>
      <div>
        <h1><?php echo $_SESSION['name']; ?></h1>
        <p><?php echo $_SESSION['email']; ?></p>
        <p style="color:var(--green);font-size:13px;font-weight:600;margin-top:6px">
          <?php echo $current_tier['name']; ?> Donor &nbsp;·&nbsp; <?php echo $total_pts; ?> pts
        </p>
        <a href="logout.php" class="logout-btn">
          <i class="fa-solid fa-right-from-bracket"></i> Logout
        </a>
      </div>
    </div>
  </div>

  <div class="profile-body">

    <!-- INFO CARDS -->
    <div class="info-grid">
      <div class="info-card">
        <div class="info-card-icon"><i class="fa-solid fa-user"></i></div>
        <div><h4>Full Name</h4><p><?php echo $_SESSION['name']; ?></p></div>
      </div>
      <div class="info-card">
        <div class="info-card-icon"><i class="fa-solid fa-envelope"></i></div>
        <div><h4>Email</h4><p><?php echo $_SESSION['email']; ?></p></div>
      </div>
      <div class="info-card">
        <div class="info-card-icon"><i class="fa-solid fa-venus-mars"></i></div>
        <div><h4>Gender</h4><p><?php echo ucfirst($_SESSION['gender']); ?></p></div>
      </div>
    </div>

    <!-- STATS ROW -->
    <div class="stats-row">
      <div class="stat-box">
        <strong><?php echo $total_donations; ?></strong>
        <span>Total Donations</span>
      </div>
      <div class="stat-box">
        <strong><?php echo $total_pts; ?></strong>
        <span>Reward Points</span>
      </div>
      <div class="stat-box">
        <strong><?php echo $avg_stars > 0 ? $avg_stars : '—'; ?></strong>
        <span>Avg. Rating ⭐</span>
      </div>
    </div>

    <!-- REWARD CARD -->
    <div class="reward-card">
      <div class="reward-header">
        <h3><i class="fa-solid fa-trophy" style="color:#f59e0b;margin-right:8px"></i>Reward Status</h3>
        <span class="tier-badge" style="background:<?php echo $current_tier['color']; ?>">
          <?php echo $current_tier['name']; ?>
        </span>
      </div>
      <div class="reward-body">
        <div class="points-display">
          <div class="points-circle">
            <strong><?php echo $total_pts; ?></strong>
            <span>POINTS</span>
          </div>
          <div class="points-info">
            <h4>You are a <?php echo $current_tier['name']; ?> Donor!</h4>
            <p>
              <?php if ($next_tier): ?>
                <?php echo $next_tier['min'] - $total_pts; ?> more points to reach <b><?php echo $next_tier['name']; ?></b>
              <?php else: ?>
                🎉 You've reached the highest tier — Diamond Donor!
              <?php endif; ?>
            </p>
            <p style="margin-top:6px;font-size:12px;color:var(--gray)">
              📦 +20 pts per donation &nbsp;|&nbsp; ⭐ +50 pts per 5-star review
            </p>
          </div>
        </div>

        <?php if ($next_tier): ?>
        <div class="progress-wrap">
          <div class="progress-label">
            <span><?php echo $current_tier['name']; ?> (<?php echo $current_tier['min']; ?> pts)</span>
            <span><?php echo $next_tier['name']; ?> (<?php echo $next_tier['min']; ?> pts)</span>
          </div>
          <div class="progress-bar">
            <div class="progress-fill" style="width:<?php echo $progress; ?>%"></div>
          </div>
        </div>
        <?php endif; ?>

        <p style="font-size:13px;font-weight:600;color:var(--black);margin-bottom:12px">🎁 Your Perks</p>
        <div class="perks-grid">
          <div class="perk <?php echo $total_pts < 0 ? 'locked' : ''; ?>">
            <i class="fa-solid fa-certificate"></i>
            <b>Donor Badge</b>
            <span>Profile badge</span>
          </div>
          <div class="perk <?php echo $total_pts < 100 ? 'locked' : ''; ?>">
            <i class="fa-solid fa-star"></i>
            <b>Priority Pickup</b>
            <span>Bronze+ only</span>
          </div>
          <div class="perk <?php echo $total_pts < 250 ? 'locked' : ''; ?>">
            <i class="fa-solid fa-award"></i>
            <b>Featured Donor</b>
            <span>Silver+ only</span>
          </div>
          <div class="perk <?php echo $total_pts < 500 ? 'locked' : ''; ?>">
            <i class="fa-solid fa-crown"></i>
            <b>Gold Certificate</b>
            <span>Gold+ only</span>
          </div>
          <div class="perk <?php echo $total_pts < 1000 ? 'locked' : ''; ?>">
            <i class="fa-solid fa-gem"></i>
            <b>Diamond Status</b>
            <span>1000+ pts</span>
          </div>
          <div class="perk <?php echo $total_pts < 50 ? 'locked' : ''; ?>">
            <i class="fa-solid fa-handshake"></i>
            <b>NGO Partner</b>
            <span>50+ pts</span>
          </div>
        </div>
      </div>
    </div>

    <!-- REVIEWS CARD -->
    <div class="reviews-card">
      <div class="reviews-header">
        <h3><i class="fa-solid fa-star" style="color:#f59e0b;margin-right:8px"></i>Reviews You Received</h3>
        <div class="avg-stars">
          <span class="avg-num"><?php echo $avg_stars; ?></span>
          <div>
            <div class="stars-row">
              <?php for($i=1;$i<=5;$i++) echo $i<=$avg_stars ? '★' : '☆'; ?>
            </div>
            <div style="font-size:11px;color:var(--gray)"><?php echo count($reviews); ?> reviews</div>
          </div>
        </div>
      </div>
      <div class="reviews-list">
        <?php foreach($reviews as $rev): ?>
        <div class="review-item">
          <div class="review-top">
            <div class="rev-avatar"><?php echo strtoupper(substr($rev['reviewer'],0,1)); ?></div>
            <div>
              <div class="rev-name"><?php echo $rev['reviewer']; ?></div>
              <span class="rev-role"><?php echo $rev['role']; ?></span>
            </div>
            <span class="rev-date"><?php echo $rev['date']; ?></span>
          </div>
          <div class="rev-stars">
            <?php for($i=1;$i<=5;$i++) echo $i<=$rev['stars'] ? '★' : '☆'; ?>
            <span style="font-size:12px;color:var(--gray);margin-left:4px">+<?php echo $pts_map[$rev['stars']]; ?> pts</span>
          </div>
          <div class="rev-text">"<?php echo $rev['comment']; ?>"</div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>

    <!-- DONATIONS TABLE -->
    <div class="donations-card">
      <div class="donations-header">
        <h3><i class="fa-solid fa-heart" style="color:var(--green);margin-right:8px"></i>Your Donations</h3>
        <a href="fooddonateform.php">+ Donate More</a>
      </div>
      <?php if ($total_donations == 0): ?>
        <div class="empty-state">
          <i class="fa-solid fa-bowl-food"></i>
          <p>No donations yet. <a href="fooddonateform.php" style="color:var(--green);font-weight:600">Make your first donation →</a></p>
        </div>
      <?php else: ?>
        <div class="table-wrap" style="border-radius:0;box-shadow:none">
          <table>
            <thead>
              <tr>
                <th>Food</th><th>Type</th><th>Category</th><th>Quantity</th><th>Date</th>
              </tr>
            </thead>
            <tbody>
              <?php
              mysqli_data_seek($r_donations, 0);
              while ($row = mysqli_fetch_assoc($r_donations)):
              ?>
                <tr>
                  <td><?php echo $row['food']; ?></td>
                  <td><?php echo $row['type']; ?></td>
                  <td><span class="badge badge-green"><?php echo $row['category']; ?></span></td>
                  <td><?php echo $row['quantity']; ?></td>
                  <td><?php echo $row['date']; ?></td>
                </tr>
              <?php endwhile; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    </div>

  </div>

  <script>
    function toggleNav() {
      document.getElementById('navLinks').classList.toggle('open');
    }
  </script>
</body>
</html>
