var currentdate = new Date().toLocaleDateString();
var time = new Date().toLocaleTimeString();

// ── MENU OPTIONS shown to user ─────────────────────────────────────────
const MAIN_MENU = `
What would you like to do? Reply with a number:<br>
<b>1</b> — 🍱 Donate Food<br>
<b>2</b> — 📦 Track My Donation<br>
<b>3</b> — 🚚 Pickup & Delivery Info<br>
<b>4</b> — 🏢 About NGOs<br>
<b>5</b> — 📋 Donor Registration Help<br>
<b>6</b> — ❓ FAQs<br>
<b>7</b> — 📞 Contact Us
`;

const DONATE_MENU = `
Let's get your food donated! 🍱<br><br>
What type of food are you donating?<br>
<b>1</b> — 🥦 Raw Food (vegetables, fruits, grains)<br>
<b>2</b> — 🍛 Cooked Food (freshly prepared meals)<br>
<b>3</b> — 📦 Packed Food (sealed, unexpired items)<br>
<b>0</b> — 🔙 Back to Main Menu
`;

const FAQ_MENU = `
Frequently Asked Questions:<br>
<b>1</b> — What food can I donate?<br>
<b>2</b> — How does pickup work?<br>
<b>3</b> — Can I donate expired food?<br>
<b>4</b> — How is my donation used?<br>
<b>5</b> — How do I package food?<br>
<b>6</b> — Is there a minimum quantity?<br>
<b>0</b> — 🔙 Back to Main Menu
`;

// ── PROMPTS & REPLIES for keyword matching ─────────────────────────────
const prompts = [
  ["hi","hey","hello","good morning","good afternoon","good evening","hii","helo","start","menu"],
  ["bye","goodbye","good bye","see you","exit","quit","thank you","thanks","thx"],
  ["1","donate","donate food","i want to donate","how to donate","food donation"],
  ["2","track","track donation","my donation","donation status","where is my donation"],
  ["3","pickup","delivery","how pickup works","door pickup","pickup service"],
  ["4","ngo","ngos","partner ngo","which ngo","ngo list"],
  ["5","register","registration","sign up","create account","how to register","new user"],
  ["6","faq","faqs","questions","help","what can you do"],
  ["7","contact","contact us","phone","email","reach you"],
  ["raw food","raw","vegetables","fruits","grains","raw ingredients"],
  ["cooked food","cooked","freshly prepared","hot food","meals"],
  ["packed food","packed","packaged","sealed","tinned","canned"],
  ["expired","expiry","near expiry","expiration","old food"],
  ["quantity","how much","minimum","how many","amount"],
  ["package","packaging","how to pack","pack food","wrap"],
  ["safe","safety","hygiene","is it safe","food safety"],
  ["admin","ngo admin","admin role","admin module"],
  ["delivery person","become delivery","join delivery","delivery role","volunteer"],
  ["date"],
  ["time"],
];

const replies = [
  // hi/hello
  [`👋 Hello! Welcome to <b>Food Donate</b>!<br>I'm <b>Foodie Bot</b> — here to help you donate food and reduce waste. 💚<br><br>${MAIN_MENU}`],

  // bye/thanks
  ["Thank you for using Food Donate! 💚 Every donation makes a difference. Goodbye! 👋"],

  // 1 - donate
  [DONATE_MENU],

  // 2 - track
  ["To track your donation: 📦<br><br>1️⃣ Login to your account<br>2️⃣ Click on <b>Profile</b> in the navbar<br>3️⃣ Scroll down to <b>'Your Donations'</b> table<br>4️⃣ You'll see food name, category, quantity & date<br><br>Need more help? Type <b>menu</b> to go back."],

  // 3 - pickup
  ["🚚 <b>How Pickup Works:</b><br><br>1️⃣ You submit a donation form with your address<br>2️⃣ An Admin (NGO) reviews and accepts your donation<br>3️⃣ A delivery person is assigned to your order<br>4️⃣ They pick up from your doorstep 🏠<br>5️⃣ Food is delivered to the nearest NGO/charity<br><br>✅ Completely <b>FREE</b> door-to-door service!<br><br>Type <b>menu</b> to go back."],

  // 4 - NGOs
  ["🏢 <b>Our NGO Partners:</b><br><br>• Akshaya Patra Foundation<br>• Robin Hood Army<br>• Feeding India<br>• Local old age homes & orphanages<br>• Sriperumbudur area charities<br><br>All NGOs are <b>verified</b> before onboarding. Your food goes directly to those in need! 💚<br><br>Type <b>menu</b> to go back."],

  // 5 - register
  ["📋 <b>How to Register as a Donor:</b><br><br>1️⃣ Go to the <b>home page</b><br>2️⃣ Click <b>'User'</b> on the landing page<br>3️⃣ Fill in: Name, Email, Password, Gender<br>4️⃣ Click <b>'Create Account'</b><br>5️⃣ Login and click <b>'Donate Food'</b> to start! 🎉<br><br>Registration is <b>100% free</b>!<br><br>Type <b>menu</b> to go back."],

  // 6 - FAQ
  [FAQ_MENU],

  // 7 - contact
  ["📞 <b>Contact Us:</b><br><br>📧 Email: fooddonate@gmail.com<br>📞 Phone: (+00) 0000 000 000<br>📍 Address: SVCE, Pennalur, Sriperumbudur, Chennai 602117<br><br>Or use the <b>contact form</b> on this page to send us a message directly!<br><br>Type <b>menu</b> to go back."],

  // raw food
  ["🥦 <b>Donating Raw Food:</b><br><br>✅ Accepted: vegetables, fruits, grains, pulses, dairy<br>❌ Not accepted: expired or spoiled items<br><br><b>Tips:</b><br>• Ensure items are fresh and unopened<br>• Pack in clean bags or containers<br>• Label with food name and date<br><br>Ready to donate? <a href='fooddonateform.php' style='color:#06C167;font-weight:600'>Click here to fill the form →</a><br><br>Type <b>menu</b> to go back."],

  // cooked food
  ["🍛 <b>Donating Cooked Food:</b><br><br>✅ Accepted if:<br>• Freshly prepared (same day)<br>• Packed in airtight containers<br>• Kept at safe temperature<br>• Labelled with food name & date<br><br>❌ Not accepted: day-old or reheated food<br><br>Ready to donate? <a href='fooddonateform.php' style='color:#06C167;font-weight:600'>Click here to fill the form →</a><br><br>Type <b>menu</b> to go back."],

  // packed food
  ["📦 <b>Donating Packed Food:</b><br><br>✅ Accepted: sealed, unexpired packaged items<br>• Biscuits, chips, bread, milk, juice, instant noodles<br>• Canned/tinned food with valid expiry<br><br>❌ Not accepted: opened or damaged packaging<br><br>Ready to donate? <a href='fooddonateform.php' style='color:#06C167;font-weight:600'>Click here to fill the form →</a><br><br>Type <b>menu</b> to go back."],

  // expired
  ["❌ <b>Expired food cannot be accepted.</b><br><br>To ensure the safety of recipients, we strictly do not accept food that is near or past its expiry date.<br><br>Please check expiry dates before donating. <b>Fresh is best!</b> 🌿<br><br>Type <b>menu</b> to go back."],

  // quantity
  ["📏 <b>Minimum Quantity:</b><br><br>There is <b>no strict minimum!</b> Even a small amount helps. 💚<br><br>You can donate food for:<br>• As few as <b>1 person</b><br>• Or as many as <b>hundreds</b><br><br>Just mention the quantity (in persons or kg) in the donation form.<br><br>Type <b>menu</b> to go back."],

  // packaging
  ["📦 <b>How to Package Your Donation:</b><br><br>🍱 <b>Cooked food:</b> Airtight containers, foil trays, zip-lock bags<br>🥦 <b>Raw food:</b> Clean bags or boxes<br>📦 <b>Packed food:</b> Keep original sealed packaging<br><br>Always <b>label</b> with:<br>• Food name<br>• Date prepared<br>• Any allergens<br><br>Type <b>menu</b> to go back."],

  // safety
  ["✅ <b>Food Safety Standards:</b><br><br>We follow strict hygiene guidelines:<br>• All donations are checked before distribution<br>• Cooked food must be freshly prepared<br>• Packed food must be sealed & unexpired<br>• Delivery is contactless and hygienic<br><br>Your donation is in safe hands! 💚<br><br>Type <b>menu</b> to go back."],

  // admin
  ["🏢 <b>Admin / NGO Module:</b><br><br>Admins are verified NGOs/charities who:<br>• View donations in their district<br>• Accept & assign donations to delivery persons<br>• Track food distribution<br>• View analytics & user feedback<br><br>To register as Admin: Go to home page → Click <b>'Admin'</b><br><br>Type <b>menu</b> to go back."],

  // delivery person
  ["🚴 <b>Join as a Delivery Volunteer:</b><br><br>1️⃣ Go to home page → Click <b>'Delivery'</b><br>2️⃣ Register with name, email & city<br>3️⃣ Login to see available orders<br>4️⃣ Accept orders and view pickup/drop locations on the map 📍<br><br>It's free to join and you help feed people in need! 💚<br><br>Type <b>menu</b> to go back."],

  // date
  [currentdate],

  // time
  [time],
];

const alternative = [
  `I didn't quite understand that. 🤔<br>Type <b>menu</b> to see what I can help with, or try asking:<br>• "how to donate"<br>• "pickup info"<br>• "register"`,
  `Hmm, I'm not sure about that. 😅<br>Type <b>menu</b> to see all options!`,
  `I'm still learning! 🤖 For complex queries, use the <b>contact form</b> on this page or type <b>menu</b>.`,
];

const coronavirus = [
  "Please stay safe! 😷 We take extra precautions for contactless food handling.",
  "During COVID, all our pickups are contactless and hygienic. 💚",
];
