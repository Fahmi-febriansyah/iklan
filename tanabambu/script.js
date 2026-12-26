// Konfigurasi nomor WhatsApp (dapat diisi nomor GRO / CS resmi Tanabambu)
const WHATSAPP_NUMBER = ""; // Contoh: "6281234567890"

const MENU_ITEMS = [
  {
    name: "Gulai Entok Signature",
    category: "lauk",
    label: "Andalan",
    description: "Potongan daging entok empuk dimasak perlahan dengan kuah santan rempah gurih—sajian paling dicari pengunjung Tanabambu."
  },
  {
    name: "Garang Asem Ayam",
    category: "lauk",
    label: "Lauk & Kuah",
    description: "Kuah segar asam gurih dengan belimbing wuluh, tomat hijau, dan cabai utuh yang menghangatkan."
  },
  {
    name: "Belut Cabe Ijo & Telor Dadar Berendo",
    category: "lauk",
    label: "Lauk & Kuah",
    description: "Belut goreng renyah berbalut sambal cabai hijau serta telur dadar keriting gurih favorit semua usia."
  },
  {
    name: "Ikan Cue Pindang & Ikan Asin",
    category: "lauk",
    label: "Lauk & Kuah",
    description: "Lauk klasik pedesaan yang nikmat dipadukan dengan nasi hangat, sayur lodeh, dan sambal terasi."
  },
  {
    name: "Sayur Lodeh Terong & Jangan Gori",
    category: "sayur",
    label: "Sayur Rumahan",
    description: "Sayur lodeh santan gurih dengan potongan terong serta sayur nangka muda (jangan gori) khas masakan Jawa."
  },
  {
    name: "Jengkol Semur & Gulai Daun Singkong",
    category: "sayur",
    label: "Sayur Rumahan",
    description: "Semur jengkol empuk berbumbu manis legit dan sayur daun singkong lembut ala dapur kampung."
  },
  {
    name: "Aneka Pepes Tradisional",
    category: "sambal",
    label: "Pepes",
    description: "Pilihan pepes ikan, tahu, hingga jamur yang dibungkus daun pisang wangi kemangi."
  },
  {
    name: "Sambal Pencok Kacang Panjang & Leunca",
    category: "sambal",
    label: "Sambal Dadak",
    description: "Racikan sambal pencok segar khas Sunda serta sambal terasi dadak yang bikin makan makin lahap."
  },
  {
    name: "Gorengan Dadakan & Jajanan Pasar",
    category: "jajanan",
    label: "Jajanan",
    description: "Tempe mendoan, bakwan, tahu isi goreng hangat serta aneka kue tradisional tempo dulu."
  },
  {
    name: "Es Cendol Durian & Minuman Tradisional",
    category: "jajanan",
    label: "Minuman",
    description: "Perpaduan cendol pandan, santan segar, gula jawa asli, dan daging durian legit."
  }
];

const menuLedger = document.getElementById("menuLedger");
const menuTabs = document.querySelectorAll(".menu-tab");

function renderMenu(category = "all") {
  const list =
    category === "all"
      ? MENU_ITEMS
      : MENU_ITEMS.filter((item) => item.category === category);

  menuLedger.innerHTML = list
    .map(
      (item) => `
      <article class="ledger-item">
        <div class="ledger-head">
          <h3>${item.name}</h3>
          <span class="ledger-tag">${item.label}</span>
        </div>
        <p>${item.description}</p>
      </article>
    `
    )
    .join("");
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

renderMenu();

// Mobile navigation
const navToggle = document.getElementById("navToggle");
const mobileNav = document.getElementById("mobileNav");
const mobileLinks = document.querySelectorAll(".mobile-link");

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

mobileLinks.forEach((link) => {
  link.addEventListener("click", () => {
    mobileNav.setAttribute("hidden", "");
    navToggle.setAttribute("aria-expanded", "false");
  });
});

// Reservation message builder
const visitDate = document.getElementById("visitDate");
const today = new Date().toISOString().split("T")[0];
visitDate.value = today;
visitDate.min = today;

const reservationForm = document.getElementById("reservationForm");
const msgBox = document.getElementById("msgBox");
const msgOutput = document.getElementById("msgOutput");
const waLink = document.getElementById("waLink");
const copyBtn = document.getElementById("copyBtn");
const copyStatus = document.getElementById("copyStatus");

reservationForm.addEventListener("submit", (e) => {
  e.preventDefault();

  const name = document.getElementById("guestName").value.trim();
  const count = document.getElementById("guestCount").value;
  const date = document.getElementById("visitDate").value;
  const slot = document.getElementById("visitSlot").value;
  const area = document.getElementById("areaChoice").value;
  const notes = document.getElementById("guestNotes").value.trim();

  const lines = [
    "Halo Tanabambu Resto, saya ingin konfirmasi reservasi tempat:",
    `- Nama: ${name}`,
    `- Jumlah Tamu: ${count} orang`,
    `- Tanggal: ${date}`,
    `- Waktu: ${slot}`,
    `- Area Duduk: ${area}`,
    notes ? `- Catatan: ${notes}` : null,
    "",
    "Mohon info ketersediaan tempatnya ya. Terima kasih!"
  ].filter((line) => line !== null);

  const message = lines.join("\n");
  msgOutput.textContent = message;

  const encoded = encodeURIComponent(message);
  waLink.href = WHATSAPP_NUMBER
    ? `https://wa.me/${WHATSAPP_NUMBER}?text=${encoded}`
    : `https://wa.me/?text=${encoded}`;

  msgBox.hidden = false;
  copyStatus.textContent = WHATSAPP_NUMBER
    ? "Klik Buka WhatsApp untuk langsung mengirim."
    : "Bisa langsung pilih kontak di WhatsApp atau salin ke DM @tanabambu.";
});

copyBtn.addEventListener("click", async () => {
  try {
    await navigator.clipboard.writeText(msgOutput.textContent);
    copyStatus.textContent = "Teks reservasi berhasil disalin!";
  } catch {
    copyStatus.textContent = "Silakan blok dan salin teks secara manual.";
  }
});

// Footer year
document.getElementById("yearNow").textContent = new Date().getFullYear();
