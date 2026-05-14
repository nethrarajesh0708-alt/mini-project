document.addEventListener("DOMContentLoaded", () => {
  // Greet user on load
  setTimeout(() => {
    addBotMessage(`👋 Hi! I'm <b>Foodie Bot</b> — your Food Donate assistant! 🤖💚<br><br>${MAIN_MENU}`);
  }, 400);

  const inputField = document.getElementById("input");
  inputField.addEventListener("keydown", (e) => {
    if (e.code === "Enter" || e.keyCode === 13) {
      const input = inputField.value.trim();
      if (!input) return;
      inputField.value = "";
      addUserMessage(input);
      setTimeout(() => processInput(input), 700);
    }
  });
});

// ── State tracking ─────────────────────────────────────────────────────
let state = "main"; // tracks conversation context

function processInput(raw) {
  const input = raw.toLowerCase().trim()
    .replace(/[^\w\s]/gi, "")
    .replace(/please /g, "")
    .replace(/ please/g, "")
    .replace(/can you /g, "")
    .replace(/i want to /g, "")
    .replace(/tell me /g, "")
    .trim();

  // ── Number-based menu navigation ──────────────────────────────────
  if (state === "main" || input === "menu" || input === "0") {
    if (input === "menu" || input === "0") {
      state = "main";
      addBotMessage(`🏠 Main Menu:<br>${MAIN_MENU}`);
      return;
    }
    if (input === "1") { state = "donate"; addBotMessage(DONATE_MENU); return; }
    if (input === "2") { state = "track";  addBotMessage(replies[2][0]); return; }
    if (input === "3") { state = "pickup"; addBotMessage(replies[3][0]); return; }
    if (input === "4") { state = "ngo";    addBotMessage(replies[4][0]); return; }
    if (input === "5") { state = "reg";    addBotMessage(replies[5][0]); return; }
    if (input === "6") { state = "faq";    addBotMessage(FAQ_MENU); return; }
    if (input === "7") { state = "contact";addBotMessage(replies[7][0]); return; }
  }

  // ── Donate sub-menu ────────────────────────────────────────────────
  if (state === "donate") {
    if (input === "1") { addBotMessage(replies[9][0]);  return; }
    if (input === "2") { addBotMessage(replies[10][0]); return; }
    if (input === "3") { addBotMessage(replies[11][0]); return; }
    if (input === "0") { state = "main"; addBotMessage(`🏠 Main Menu:<br>${MAIN_MENU}`); return; }
  }

  // ── FAQ sub-menu ───────────────────────────────────────────────────
  if (state === "faq") {
    if (input === "1") { addBotMessage(replies[1][0]);  return; } // what food
    if (input === "2") { addBotMessage(replies[3][0]);  return; } // pickup
    if (input === "3") { addBotMessage(replies[12][0]); return; } // expired
    if (input === "4") { addBotMessage(`💚 <b>How Your Donation Is Used:</b><br><br>Your food goes directly to verified NGOs and charities in your district.<br><br>It helps feed:<br>• Underprivileged families<br>• Daily wage workers<br>• Children in orphanages<br>• Elderly in old age homes<br><br>Every meal you donate makes a real difference! 🌟<br><br>Type <b>menu</b> to go back.`); return; }
    if (input === "5") { addBotMessage(replies[14][0]); return; } // packaging
    if (input === "6") { addBotMessage(replies[13][0]); return; } // quantity
    if (input === "0") { state = "main"; addBotMessage(`🏠 Main Menu:<br>${MAIN_MENU}`); return; }
  }

  // ── Keyword matching (works from any state) ────────────────────────
  const reply = findReply(input);
  if (reply) {
    // Update state based on keyword
    if (input.includes("donate") || input === "1") state = "donate";
    addBotMessage(reply);
    return;
  }

  // ── Special cases ──────────────────────────────────────────────────
  if (raw.match(/thank/gi)) {
    addBotMessage("You're welcome! 😊 Type <b>menu</b> anytime to see what I can help with. 💚");
    return;
  }
  if (raw.match(/(corona|covid|virus)/gi)) {
    addBotMessage(coronavirus[Math.floor(Math.random() * coronavirus.length)]);
    return;
  }

  // ── Fallback ───────────────────────────────────────────────────────
  addBotMessage(alternative[Math.floor(Math.random() * alternative.length)]);
}

function findReply(text) {
  // Exact match first
  for (let i = 0; i < prompts.length; i++) {
    for (let j = 0; j < prompts[i].length; j++) {
      if (prompts[i][j] === text) return pickRandom(replies[i]);
    }
  }
  // Partial match
  for (let i = 0; i < prompts.length; i++) {
    for (let j = 0; j < prompts[i].length; j++) {
      if (prompts[i][j].length > 2 && text.includes(prompts[i][j])) return pickRandom(replies[i]);
    }
  }
  // Word match
  const words = text.split(" ").filter(w => w.length > 3);
  for (let i = 0; i < prompts.length; i++) {
    for (let j = 0; j < prompts[i].length; j++) {
      for (const word of words) {
        if (prompts[i][j].includes(word)) return pickRandom(replies[i]);
      }
    }
  }
  return null;
}

function pickRandom(arr) {
  return arr[Math.floor(Math.random() * arr.length)];
}

function addUserMessage(text) {
  const messages = document.getElementById("messages");
  const div = document.createElement("div");
  div.className = "response user";
  div.innerHTML = `<span>${escapeHtml(text)}</span><img src="../img/user.png" class="avatar">`;
  messages.appendChild(div);
  messages.scrollTop = messages.scrollHeight;
}

function addBotMessage(html) {
  const messages = document.getElementById("messages");

  // Typing indicator
  const typing = document.createElement("div");
  typing.className = "response bot";
  typing.innerHTML = `<img src="../img/bot-mini.png" class="avatar"><span class="typing-dots">● ● ●</span>`;
  messages.appendChild(typing);
  messages.scrollTop = messages.scrollHeight;

  setTimeout(() => {
    typing.innerHTML = `<img src="../img/bot-mini.png" class="avatar"><span>${html}</span>`;
    messages.scrollTop = messages.scrollHeight;
  }, 900);
}

function escapeHtml(str) {
  return str.replace(/&/g,"&amp;").replace(/</g,"&lt;").replace(/>/g,"&gt;");
}
