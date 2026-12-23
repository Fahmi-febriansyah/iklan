// Konfigurasi nomor WhatsApp cabang (dapat langsung diganti nomor resmi Dapoer Langganan Cikeas)
const WHATSAPP_NUMBER = ""; // Contoh format: "6281234567890"

const MENU_ITEMS = [
  {
    name: "Ayam Goreng / Bakar Langganan",
    category: "ayam-bebek",
    categoryLabel: "Ayam & Bebek",
    badge: "Favorit Keluarga",
    description: "Ayam bumbu ungkep meresap hingga ke tulang, digoreng renyah atau dibakar dengan olesan manis gurih khas, disajikan dengan sambal dan lalapan."
  },
  {
    name: "Bebek Goreng / Bakar Empuk",
    category: "ayam-bebek",
    categoryLabel: "Ayam & Bebek",
    badge: "Best Seller",
    description: "Olahan bebek pilihan yang empuk tanpa bau amis, berpadu dengan sambal pedas mantap yang menggugah selera."
  },
  {
    name: "Gurame Bakar / Goreng Terbang",
    category: "seafood",
    categoryLabel: "Seafood & Ikan",
    badge: "Cocok Sharing",
    description: "Ikan gurame segar ukuran keluarga dengan pilihan bumbu bakar kecap rempah atau goreng garing, cocok dinikmati bersama nasi hangat."
  },
  {
    name: "Nila & Aneka Seafood Segar",
    category: "seafood",
    categoryLabel: "Seafood & Ikan",
    badge: "Pilihan Segar",
    description: "Tersedia olahan ikan nila dan hidangan laut pilihan dengan bumbu Nusantara yang kaya rasa."
  },
  {
    name: "Tongseng Daging / Kambing / Ayam",
    category: "tongseng-sop",
    categoryLabel: "Tongseng & Sop",
    badge: "Hangat & Gurih",
    description: "Kuah rempah gurih manis dengan potongan daging empuk, kol segar, dan tomat. Pas dinikmati siang maupun malam hari."
  },
  {
    name: "Aneka Sop & Olahan Iga",
    category: "tongseng-sop",
    categoryLabel: "Tongseng & Sop",
    badge: "Menu Hangat",
    description: "Sup bening berkaldu kaya rasa dengan isian melimpah, favorit untuk semua usia termasuk anak-anak."
  },
  {
    name: "Sapo Tahu & Cah Brokoli Ayam Jamur",
    category: "tumisan-steak",
    categoryLabel: "Tumisan, Sate & Steak",
    badge: "Menu Rumahan",
    description: "Tumisan sayur segar dengan ayam, jamur, atau seafood dalam siraman saus gurih yang seimbang sebagai pelengkap lauk."
  },
  {
    name: "Sate, Steak & Nasi Goreng Spesial",
    category: "tumisan-steak",
    categoryLabel: "Tumisan, Sate & Steak",
    badge: "Variatif",
    description: "Pilihan menu fleksibel dari sate bakar bumbu kacang, steak ala keluarga, hingga nasi goreng hangat berbumbu mantap."
  },
  {
    name: "Aneka Minuman Segar & Es Nusantara",
    category: "minuman",
    categoryLabel: "Minuman Segar",
    badge: "Penyejuk",
    description: "Mulai dari es teh manis, jeruk segar, hingga pilihan minuman dingin dan hangat pendamping santap bersama."
  }
];

const menuGrid = document.getElementById("menuGrid");
const menuTabs = document.querySelectorAll(".menu-tab");

function renderMenu(filterCategory = "all") {
  const filtered =
    filterCategory === "all"
      ? MENU_ITEMS
      : MENU_ITEMS.filter((item) => item.category === filterCategory);

  menuGrid.innerHTML = filtered
    .map(
      (item) => `
      <article class="menu-entry">
        <div class="menu-entry-head">
          <h3>${item.name}</h3>
          <span class="menu-entry-tag">${item.categoryLabel}</span>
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
    renderMenu(tab.dataset.category);
  });
});

renderMenu();

// Mobile navigation drawer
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

// Reservation message builder (tanpa database, siap kirim ke WhatsApp)
const visitDateInput = document.getElementById("visitDate");
const today = new Date().toISOString().split("T")[0];
visitDateInput.value = today;
visitDateInput.min = today;

const reservationForm = document.getElementById("reservationForm");
const waPreview = document.getElementById("waPreview");
const waMessageText = document.getElementById("waMessageText");
const waDirectLink = document.getElementById("waDirectLink");
const copyMsgBtn = document.getElementById("copyMsgBtn");
const copyStatus = document.getElementById("copyStatus");

reservationForm.addEventListener("submit", (event) => {
  event.preventDefault();

  const name = document.getElementById("guestName").value.trim();
  const count = document.getElementById("guestCount").value;
  const date = document.getElementById("visitDate").value;
  const time = document.getElementById("visitTime").value;
  const area = document.getElementById("seatingArea").value;
  const notes = document.getElementById("guestNotes").value.trim();

  const messageLines = [
    "Halo Dapoer Langganan Cikeas, saya ingin melakukan reservasi / pemesanan:",
    `- Nama: ${name}`,
    `- Jumlah Tamu: ${count} orang`,
    `- Tanggal: ${date}`,
    `- Jam Kedatangan: ${time} WIB`,
    `- Pilihan Area: ${area}`,
    notes ? `- Catatan: ${notes}` : null,
    "",
    "Mohon konfirmasinya ya. Terima kasih!"
  ].filter((line) => line !== null);

  const fullMessage = messageLines.join("\n");
  waMessageText.textContent = fullMessage;

  const encoded = encodeURIComponent(fullMessage);
  const waBase = WHATSAPP_NUMBER
    ? `https://wa.me/${WHATSAPP_NUMBER}?text=${encoded}`
    : `https://wa.me/?text=${encoded}`;

  waDirectLink.href = waBase;
  waPreview.hidden = false;
  copyStatus.textContent = WHATSAPP_NUMBER
    ? "Klik Kirim via WhatsApp untuk langsung terhubung."
    : "Pesan siap dikirim — pilih kontak atau salin teks di atas.";
});

copyMsgBtn.addEventListener("click", async () => {
  try {
    await navigator.clipboard.writeText(waMessageText.textContent);
    copyStatus.textContent = "Teks reservasi berhasil disalin!";
  } catch {
    copyStatus.textContent = "Silakan blok dan salin teks di atas secara manual.";
  }
});

// Footer year
document.getElementById("yearNow").textContent = new Date().getFullYear();
