// Nomor WhatsApp resmi Kopi Randu (isi dengan format 628xxx setelah di-ACC pemilik)
const WHATSAPP_NUMBER = "";

const OPEN_HOUR = 9;
const CLOSE_HOUR = 22;

const SEATS = {
  S1: {
    code: "S1",
    name: "Sofa pojok 1",
    capacity: "1–2 orang",
    detail: "Sofa terracotta tunggal di dinding poster biji kopi dengan stopkontak tepat di samping—tenang untuk sendiri atau berdua."
  },
  S2: {
    code: "S2",
    name: "Sofa pojok 2",
    capacity: "1–2 orang",
    detail: "Sofa terracotta tunggal di sudut ruangan ber-AC dengan akses colokan listrik."
  },
  L1: {
    code: "L1",
    name: "Lounge tengah",
    capacity: "3–4 orang",
    detail: "Dua sofa terracotta berhadapan dengan meja kayu gelap di area tengah—paling nyaman untuk ngobrol santai."
  },
  L2: {
    code: "L2",
    name: "Lounge dekat kaca",
    capacity: "3–4 orang",
    detail: "Sofa terracotta di sisi jendela kaca berkusen hitam dengan cahaya alami paling terang."
  },
  M1: {
    code: "M1",
    name: "Meja kerja A",
    capacity: "2–4 orang",
    detail: "Meja putih lebar dengan kursi anyam hijau—tinggi meja pas untuk mengetik dan buka laptop."
  },
  M2: {
    code: "M2",
    name: "Meja kerja B",
    capacity: "2–4 orang",
    detail: "Meja putih kursi anyam hijau di area tengah ber-AC, cocok untuk diskusi atau kerja tim kecil."
  },
  G1: {
    code: "G1",
    name: "Gabung meja rombongan",
    capacity: "5–10 orang",
    detail: "Penataan gabungan meja dan sofa di ruang dalam ber-AC untuk arisan, komunitas, atau rapat santai."
  }
};

const MENU_ITEMS = [
  {
    id: "kopi-susu-randu",
    name: "Es Kopi Susu Randu",
    category: "signature",
    flavor: "Bold · Gula aren",
    temp: "Ice",
    description: "Espresso house blend dipadukan susu segar creamy dan racikan gula aren khas Kopi Randu."
  },
  {
    id: "salted-caramel-latte",
    name: "Caramel Sea Salt Latte",
    category: "signature",
    flavor: "Creamy · Gurih manis",
    temp: "Ice / Hot",
    description: "Kopi susu lembut dengan sentuhan karamel hangat dan sea salt yang seimbang."
  },
  {
    id: "pandan-latte",
    name: "Kopi Susu Pandan Wangi",
    category: "signature",
    flavor: "Harum · Lembut",
    temp: "Ice",
    description: "Aroma daun pandan alami berpadu espresso ringan dan susu segar—wangi tanpa enek."
  },
  {
    id: "americano-randu",
    name: "Americano / Long Black",
    category: "espresso",
    flavor: "Clean · Nutty",
    temp: "Ice / Hot",
    description: "Double shot espresso house blend dengan karakter cokelat dan akhir rasa bersih."
  },
  {
    id: "v60-manual-brew",
    name: "V60 Manual Brew",
    category: "espresso",
    flavor: "Aromatic · Single origin",
    temp: "Hot / Japanese ice",
    description: "Seduhan manual pilihan biji Arabica, Liberika, atau Excelsa Nusantara."
  },
  {
    id: "cappuccino",
    name: "Cappuccino Klasik",
    category: "espresso",
    flavor: "Balanced · Silky foam",
    temp: "Hot / Ice",
    description: "Perpaduan presisi espresso, susu hangat, dan microfoam halus."
  },
  {
    id: "matcha-latte",
    name: "Matcha Creamy Latte",
    category: "non-kopi",
    flavor: "Earthy · Creamy",
    temp: "Ice / Hot",
    description: "Matcha pilihan berpadu susu lembut untuk Anda yang sedang rehat dari kafein."
  },
  {
    id: "lychee-tea-fizz",
    name: "Iced Lychee Mint Tea",
    category: "non-kopi",
    flavor: "Fresh · Fruity",
    temp: "Ice",
    description: "Seduhan teh segar dengan buah leci dan daun mint—paling pas untuk siang terik."
  },
  {
    id: "choco-hazelnut",
    name: "Dark Chocolate Hazelnut",
    category: "non-kopi",
    flavor: "Rich · Cocoa",
    temp: "Ice / Hot",
    description: "Cokelat pekat yang tidak terlalu manis dengan aroma kacang hazelnut panggang."
  },
  {
    id: "platter-randu",
    name: "Randu Sharing Platter",
    category: "camilan",
    flavor: "Crispy · Gurih",
    temp: "Hangat",
    description: "Kentang goreng, sosis, dan cireng krispi hangat lengkap dengan saus sambal dan mayones."
  },
  {
    id: "pisang-goreng-keju",
    name: "Pisang Goreng Gula Aren",
    category: "camilan",
    flavor: "Manis · Renyah",
    temp: "Hangat",
    description: "Pisang goreng renyah bertabur gula aren halus dan keju parut—jodoh paling pas untuk kopi hitam."
  },
  {
    id: "roti-bakar-cokelat",
    name: "Toast Cokelat Keju",
    category: "camilan",
    flavor: "Lembut · Hangat",
    temp: "Hangat",
    description: "Roti panggang mentega hangat dengan isian cokelat lumer dan keju parut."
  }
];

const MOOD_PRESETS = {
  fokus: {
    itemId: "americano-randu",
    tag: "Rekomendasi fokus kerja",
    title: "Americano / V60",
    desc: "Kafein bersih tanpa rasa berat di perut—pas menemani sesi laptopan di meja kerja.",
    bars: [
      { label: "Bold", pct: 86 },
      { label: "Manis", pct: 15 },
      { label: "Segar", pct: 78 }
    ],
    pairing: "Toast Cokelat Keju"
  },
  creamy: {
    itemId: "kopi-susu-randu",
    tag: "Paling sering dipesan",
    title: "Es Kopi Susu Randu",
    desc: "Manis gula aren pas, kopinya tetap terasa jelas, dan teksturnya creamy lembut sampai habis.",
    bars: [
      { label: "Bold", pct: 68 },
      { label: "Manis", pct: 74 },
      { label: "Creamy", pct: 88 }
    ],
    pairing: "Pisang Goreng Gula Aren"
  },
  segar: {
    itemId: "lychee-tea-fizz",
    tag: "Pilihan non-kopi",
    title: "Iced Lychee Mint Tea",
    desc: "Ringan, dingin, dan menyegarkan untuk Anda yang sedang ingin rehat dari kafein.",
    bars: [
      { label: "Segar", pct: 95 },
      { label: "Manis", pct: 62 },
      { label: "Ringan", pct: 90 }
    ],
    pairing: "Randu Sharing Platter"
  },
  sore: {
    itemId: "salted-caramel-latte",
    tag: "Teman ngobrol sore",
    title: "Caramel Sea Salt Latte",
    desc: "Perpaduan gurih dan manis karamel yang santai untuk duduk lama di sofa lounge.",
    bars: [
      { label: "Bold", pct: 58 },
      { label: "Manis", pct: 78 },
      { label: "Creamy", pct: 84 }
    ],
    pairing: "Randu Sharing Platter"
  }
};

const cart = {};
let activeCategory = "all";
let selectedSeatKey = "L1";

// 1. Live WIB open/closed status
function updateLiveStatus() {
  const dot = document.getElementById("liveStatusDot");
  const text = document.getElementById("liveStatusText");
  if (!dot || !text) return;

  try {
    const wibHour = Number(
      new Intl.DateTimeFormat("en-GB", {
        timeZone: "Asia/Jakarta",
        hour: "2-digit",
        hour12: false
      }).format(new Date())
    );
    const isOpen = wibHour >= OPEN_HOUR && wibHour < CLOSE_HOUR;
    if (isOpen) {
      dot.classList.remove("closed");
      text.textContent = `Sedang buka · Hari ini ${String(OPEN_HOUR).padStart(2, "0")}.00–${CLOSE_HOUR}.00 WIB`;
    } else {
      dot.classList.add("closed");
      text.textContent = `Tutup sementara · Buka lagi ${String(OPEN_HOUR).padStart(2, "0")}.00 WIB`;
    }
  } catch {
    text.textContent = "Buka setiap hari · 09.00–22.00 WIB";
  }
}
updateLiveStatus();

// 2. Interactive Floorplan / Denah Pilih Meja
const seatNodes = document.querySelectorAll(".seat");
const selectedSeatBanner = document.getElementById("selectedSeatBanner");
const bookSeatDisplay = document.getElementById("bookSeatDisplay");
const traySeatHint = document.getElementById("traySeatHint");
const bookDateInput = document.getElementById("bookDate");

const todayIso = new Date().toISOString().split("T")[0];
if (bookDateInput) {
  bookDateInput.value = todayIso;
  bookDateInput.min = todayIso;
}

function selectSeat(seatKey) {
  const seat = SEATS[seatKey];
  if (!seat) return;
  selectedSeatKey = seatKey;

  seatNodes.forEach((node) => {
    const active = node.dataset.seat === seatKey;
    node.classList.toggle("active", active);
    node.setAttribute("aria-checked", active ? "true" : "false");
  });

  if (bookSeatDisplay) {
    bookSeatDisplay.value = `${seat.code} — ${seat.name} (${seat.capacity})`;
  }
  if (traySeatHint) {
    traySeatHint.textContent = `Meja ${seat.code} · ${seat.name}`;
  }
  if (selectedSeatBanner) {
    selectedSeatBanner.innerHTML = `
      <strong>${seat.code} · ${seat.name} (${seat.capacity})</strong>
      <span>${seat.detail}</span>
    `;
  }
}

seatNodes.forEach((node) => {
  node.addEventListener("click", () => selectSeat(node.dataset.seat));
});
selectSeat("L1");

const tableBookingForm = document.getElementById("tableBookingForm");
const tableWaResult = document.getElementById("tableWaResult");
const tableWaText = document.getElementById("tableWaText");
const tableWaLink = document.getElementById("tableWaLink");
const copyTableBtn = document.getElementById("copyTableBtn");
const copyTableStatus = document.getElementById("copyTableStatus");

tableBookingForm.addEventListener("submit", (e) => {
  e.preventDefault();
  const seat = SEATS[selectedSeatKey];
  const name = document.getElementById("bookName").value.trim();
  const guests = document.getElementById("bookGuests").value;
  const date = document.getElementById("bookDate").value;
  const time = document.getElementById("bookTime").value;
  const purpose = document.getElementById("bookPurpose").value;
  const notes = document.getElementById("bookNotes").value.trim();

  const preOrderLines = Object.keys(cart)
    .map((id) => {
      const item = MENU_ITEMS.find((m) => m.id === id);
      return item ? `  • ${item.name} x${cart[id]}` : null;
    })
    .filter(Boolean);

  const lines = [
    "Halo Kopi Randu Cikeas, saya ingin reservasi meja:",
    `- Nama: ${name}`,
    `- Meja: ${seat.code} (${seat.name} — ${seat.capacity})`,
    `- Jumlah tamu: ${guests} orang`,
    `- Tanggal & jam: ${date}, pukul ${time} WIB`,
    `- Keperluan: ${purpose}`,
    preOrderLines.length > 0 ? "- Pesanan menu:" : null,
    ...preOrderLines,
    notes ? `- Catatan: ${notes}` : null,
    "",
    "Mohon konfirmasi ketersediaan mejanya ya. Terima kasih!"
  ].filter((l) => l !== null);

  const message = lines.join("\n");
  tableWaText.textContent = message;

  const encoded = encodeURIComponent(message);
  tableWaLink.href = WHATSAPP_NUMBER
    ? `https://wa.me/${WHATSAPP_NUMBER}?text=${encoded}`
    : `https://wa.me/?text=${encoded}`;

  tableWaResult.hidden = false;
  copyTableStatus.textContent = WHATSAPP_NUMBER
    ? "Klik Kirim via WhatsApp."
    : "Pilih kontak Kopi Randu di WhatsApp atau salin teks.";
});

copyTableBtn.addEventListener("click", async () => {
  try {
    await navigator.clipboard.writeText(tableWaText.textContent);
    copyTableStatus.textContent = "Teks reservasi disalin!";
  } catch {
    copyTableStatus.textContent = "Silakan salin teks secara manual.";
  }
});

// 3. Mood Recommender
const moodButtons = document.querySelectorAll(".mood-btn");
const moodResult = document.getElementById("moodResult");

function renderMood(key) {
  const data = MOOD_PRESETS[key];
  if (!data) return;

  moodResult.innerHTML = `
    <p class="mood-tag">${data.tag}</p>
    <h3>${data.title}</h3>
    <p>${data.desc}</p>
    <div class="taste">
      ${data.bars
        .map(
          (b) => `
        <div class="taste-row">
          <span>${b.label}</span>
          <div class="taste-track"><div class="taste-fill" data-pct="${b.pct}" style="width:0%"></div></div>
          <span>${b.pct}%</span>
        </div>
      `
        )
        .join("")}
    </div>
    <div class="mood-foot">
      <span>Cocok dengan <strong>${data.pairing}</strong></span>
      <button type="button" class="btn btn-terra btn-sm" id="addMoodItemBtn">+ Tambah ke pesanan</button>
    </div>
  `;

  requestAnimationFrame(() => {
    moodResult.querySelectorAll(".taste-fill").forEach((bar) => {
      bar.style.width = `${bar.dataset.pct}%`;
    });
  });

  const addMoodBtn = document.getElementById("addMoodItemBtn");
  addMoodBtn.addEventListener("click", () => {
    adjustCart(data.itemId, 1, true);
    addMoodBtn.textContent = "Ditambahkan!";
    setTimeout(() => {
      addMoodBtn.textContent = "+ Tambah ke pesanan";
    }, 1100);
  });
}

moodButtons.forEach((btn) => {
  btn.addEventListener("click", () => {
    moodButtons.forEach((b) => {
      b.classList.remove("active");
      b.setAttribute("aria-selected", "false");
    });
    btn.classList.add("active");
    btn.setAttribute("aria-selected", "true");
    renderMood(btn.dataset.mood);
  });
});
renderMood("fokus");

// 4. Menu List & Cart
const menuGrid = document.getElementById("menuGrid");
const menuTabs = document.querySelectorAll(".tab");
const headerCartCount = document.getElementById("headerCartCount");
const orderTrayBar = document.getElementById("orderTrayBar");
const trayCountText = document.getElementById("trayCountText");

function getTotalCount() {
  return Object.values(cart).reduce((sum, n) => sum + n, 0);
}

function syncCartUI() {
  const total = getTotalCount();
  headerCartCount.textContent = String(total);
  trayCountText.textContent = `${total} item dipilih`;
  if (total > 0) {
    orderTrayBar.removeAttribute("hidden");
  } else {
    orderTrayBar.setAttribute("hidden", "");
  }
  renderMenu(activeCategory);
  renderDrawerItems();
}

const toastEl = document.getElementById("toast");
let toastTimer = null;

function showToast(msg) {
  if (!toastEl) return;
  toastEl.textContent = msg;
  toastEl.removeAttribute("hidden");
  clearTimeout(toastTimer);
  toastTimer = setTimeout(() => {
    toastEl.setAttribute("hidden", "");
  }, 1800);
}

function adjustCart(itemId, delta, notify = false) {
  const next = (cart[itemId] || 0) + delta;
  if (next <= 0) {
    delete cart[itemId];
  } else {
    cart[itemId] = next;
  }
  if (notify && delta > 0) {
    const item = MENU_ITEMS.find((m) => m.id === itemId);
    if (item) showToast(`+ ${item.name} masuk ke pesanan`);
  }
  syncCartUI();
}

function renderMenu(cat = "all") {
  activeCategory = cat;
  const list = cat === "all" ? MENU_ITEMS : MENU_ITEMS.filter((i) => i.category === cat);

  menuGrid.innerHTML = list
    .map((item) => {
      const qty = cart[item.id] || 0;
      const actionHtml =
        qty > 0
          ? `<div class="qty">
               <button type="button" data-action="dec" data-id="${item.id}" aria-label="Kurangi ${item.name}">−</button>
               <b>${qty}</b>
               <button type="button" data-action="inc" data-id="${item.id}" aria-label="Tambah ${item.name}">+</button>
             </div>`
          : `<button type="button" class="add-btn" data-action="inc" data-id="${item.id}" aria-label="Tambah ${item.name}">+</button>`;

      return `
        <article class="menu-row">
          <div>
            <div class="menu-meta">${item.flavor}<span>${item.temp}</span></div>
            <h3>${item.name}</h3>
            <p>${item.description}</p>
          </div>
          ${actionHtml}
        </article>
      `;
    })
    .join("");

  menuGrid.querySelectorAll("[data-action]").forEach((btn) => {
    btn.addEventListener("click", () => {
      const delta = btn.dataset.action === "inc" ? 1 : -1;
      adjustCart(btn.dataset.id, delta, delta > 0);
    });
  });
}

menuTabs.forEach((tab) => {
  tab.addEventListener("click", () => {
    menuTabs.forEach((t) => {
      t.classList.remove("active");
      t.setAttribute("aria-selected", "false");
    });
    tab.classList.add("active");
    tab.setAttribute("aria-selected", "true");
    renderMenu(tab.dataset.cat);
  });
});

// 5. Slide-over Order Drawer
const orderDrawer = document.getElementById("orderDrawer");
const drawerItems = document.getElementById("drawerItems");
const headerOrderBtn = document.getElementById("headerOrderBtn");
const openOrderDrawerBtn = document.getElementById("openOrderDrawerBtn");
const closeDrawerBtn = document.getElementById("closeDrawerBtn");
const orderForm = document.getElementById("orderForm");
const waResult = document.getElementById("waResult");
const orderMessageOutput = document.getElementById("orderMessageOutput");
const waSendLink = document.getElementById("waSendLink");
const copyOrderBtn = document.getElementById("copyOrderBtn");
const copyOrderStatus = document.getElementById("copyOrderStatus");

function openDrawer() {
  renderDrawerItems();
  orderDrawer.removeAttribute("hidden");
}

function closeDrawer() {
  orderDrawer.setAttribute("hidden", "");
}

function renderDrawerItems() {
  const ids = Object.keys(cart);
  const seat = SEATS[selectedSeatKey];
  if (ids.length === 0) {
    drawerItems.innerHTML = `<div class="drawer-empty">Belum ada menu dipilih. Meja aktif saat ini: <strong>${seat.code} · ${seat.name}</strong>.</div>`;
    return;
  }

  drawerItems.innerHTML = ids
    .map((id) => {
      const item = MENU_ITEMS.find((m) => m.id === id);
      if (!item) return "";
      return `
        <div class="drawer-row">
          <span>${item.name}</span>
          <div class="qty">
            <button type="button" data-drawer-act="dec" data-id="${id}" aria-label="Kurangi ${item.name}">−</button>
            <b>${cart[id]}</b>
            <button type="button" data-drawer-act="inc" data-id="${id}" aria-label="Tambah ${item.name}">+</button>
          </div>
        </div>
      `;
    })
    .join("");

  drawerItems.querySelectorAll("[data-drawer-act]").forEach((btn) => {
    btn.addEventListener("click", () => {
      adjustCart(btn.dataset.id, btn.dataset.drawerAct === "inc" ? 1 : -1);
    });
  });
}

headerOrderBtn.addEventListener("click", openDrawer);
openOrderDrawerBtn.addEventListener("click", openDrawer);
closeDrawerBtn.addEventListener("click", closeDrawer);
orderDrawer.addEventListener("click", (e) => {
  if (e.target === orderDrawer) closeDrawer();
});

orderForm.addEventListener("submit", (e) => {
  e.preventDefault();
  const seat = SEATS[selectedSeatKey];
  const name = document.getElementById("customerName").value.trim();
  const orderType = document.getElementById("orderType").value;
  const sugar = document.getElementById("sugarLevel").value;
  const ice = document.getElementById("iceLevel").value;
  const notes = document.getElementById("orderNotes").value.trim();

  const selectedLines = Object.keys(cart)
    .map((id) => {
      const item = MENU_ITEMS.find((m) => m.id === id);
      return item ? `  • ${item.name} x${cart[id]}` : null;
    })
    .filter(Boolean);

  const lines = [
    "Halo Kopi Randu Cikeas, saya ingin pesan:",
    `- Nama: ${name}`,
    `- Layanan: ${orderType}`,
    orderType === "Dine-in" ? `- Meja: ${seat.code} (${seat.name})` : null,
    selectedLines.length > 0 ? "- Pesanan:" : "- Pesanan: (Tanya menu / pesan di tempat)",
    ...selectedLines,
    selectedLines.length > 0 ? `- Preferensi: ${sugar}, ${ice}` : null,
    notes ? `- Catatan: ${notes}` : null,
    "",
    "Terima kasih!"
  ].filter((l) => l !== null);

  const fullText = lines.join("\n");
  orderMessageOutput.textContent = fullText;

  const encoded = encodeURIComponent(fullText);
  waSendLink.href = WHATSAPP_NUMBER
    ? `https://wa.me/${WHATSAPP_NUMBER}?text=${encoded}`
    : `https://wa.me/?text=${encoded}`;

  waResult.hidden = false;
  copyOrderStatus.textContent = WHATSAPP_NUMBER
    ? "Klik Kirim via WhatsApp."
    : "Pilih kontak di WhatsApp atau salin teks.";
});

copyOrderBtn.addEventListener("click", async () => {
  try {
    await navigator.clipboard.writeText(orderMessageOutput.textContent);
    copyOrderStatus.textContent = "Pesanan berhasil disalin!";
  } catch {
    copyOrderStatus.textContent = "Silakan salin teks secara manual.";
  }
});

// 6. Mobile Navigation
const navToggle = document.getElementById("navToggle");
const mobileNav = document.getElementById("mobileNav");

navToggle.addEventListener("click", () => {
  const isOpen = !mobileNav.hasAttribute("hidden");
  if (isOpen) {
    mobileNav.setAttribute("hidden", "");
    navToggle.setAttribute("aria-expanded", "false");
  } else {
    mobileNav.removeAttribute("hidden");
    navToggle.setAttribute("aria-expanded", "true");
  }
});

document.querySelectorAll(".mobile-link").forEach((link) => {
  link.addEventListener("click", () => {
    mobileNav.setAttribute("hidden", "");
    navToggle.setAttribute("aria-expanded", "false");
  });
});

// 7. Scroll Reveal
if ("IntersectionObserver" in window) {
  const revealEls = document.querySelectorAll(".reveal");
  const io = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.remove("is-hidden");
          io.unobserve(entry.target);
        }
      });
    },
    { threshold: 0.08 }
  );
  revealEls.forEach((el) => {
    el.classList.add("is-hidden");
    io.observe(el);
  });
}

// 8. Glasshouse Photo Lightbox
const lightbox = document.getElementById("lightbox");
const lightboxImg = document.getElementById("lightboxImg");
const lightboxCap = document.getElementById("lightboxCap");
const lightboxClose = document.getElementById("lightboxClose");

function closeLightbox() {
  if (lightbox) lightbox.setAttribute("hidden", "");
}

document.querySelectorAll(".pane").forEach((pane) => {
  pane.addEventListener("click", () => {
    const img = pane.querySelector("img");
    const cap = pane.querySelector("figcaption");
    if (!img || !lightbox) return;
    lightboxImg.src = img.src;
    lightboxImg.alt = img.alt;
    lightboxCap.textContent = cap ? cap.textContent : img.alt;
    lightbox.removeAttribute("hidden");
  });
});

if (lightboxClose) lightboxClose.addEventListener("click", closeLightbox);
if (lightbox) {
  lightbox.addEventListener("click", (e) => {
    if (e.target === lightbox) closeLightbox();
  });
}

// Escape key closes drawer & lightbox
document.addEventListener("keydown", (e) => {
  if (e.key === "Escape") {
    closeDrawer();
    closeLightbox();
  }
});

// 9. Sticky header elevation + active section scrollspy
const siteHeader = document.getElementById("top");
const navLinks = document.querySelectorAll(".nav a");
const trackedSections = [...navLinks]
  .map((a) => document.querySelector(a.getAttribute("href")))
  .filter(Boolean);

window.addEventListener(
  "scroll",
  () => {
    if (siteHeader) {
      siteHeader.classList.toggle("scrolled", window.scrollY > 18);
    }
    const y = window.scrollY + 160;
    let currentId = "";
    trackedSections.forEach((sec) => {
      if (sec.offsetTop <= y) currentId = sec.id;
    });
    navLinks.forEach((a) => {
      a.classList.toggle("is-current", a.getAttribute("href") === `#${currentId}`);
    });
  },
  { passive: true }
);

renderMenu("all");
document.getElementById("yearNow").textContent = new Date().getFullYear();
