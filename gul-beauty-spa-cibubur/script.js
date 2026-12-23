// Nomor WhatsApp Gul Beauty Spa Cibubur (0812-2345-6546)
const WHATSAPP_NUMBER = "6281223456546";

const SERVICES = [
  {
    name: "Body Massage Relaksasi",
    category: "massage",
    categoryLabel: "Massage",
    duration: "60 – 90 Menit",
    selectValue: "Body Massage Relaksasi",
    description: "Pijat seluruh tubuh dengan teknik lembut hingga sedang untuk melancarkan peredaran darah, meredakan pegal, dan mengembalikan kebugaran."
  },
  {
    name: "Refleksi Kaki & Punggung",
    category: "massage",
    categoryLabel: "Refleksi",
    duration: "45 – 60 Menit",
    selectValue: "Refleksi Kaki & Punggung",
    description: "Fokus pada titik-titik refleksi kaki, bahu, dan punggung yang sering tegang akibat aktivitas harian."
  },
  {
    name: "Traditional Javanese Massage",
    category: "massage",
    categoryLabel: "Massage",
    duration: "90 Menit",
    selectValue: "Body Massage Relaksasi",
    description: "Pijat tradisional dengan minyak aromaterapi hangat untuk membantu tubuh melepas lelah secara menyeluruh."
  },
  {
    name: "Body Scrub & Lulur Tradisional",
    category: "body-care",
    categoryLabel: "Body Spa",
    duration: "60 Menit",
    selectValue: "Paket Massage + Lulur / Body Scrub",
    description: "Perawatan eksfoliasi lembut untuk mengangkat sel kulit mati sehingga kulit terasa lebih halus, cerah, dan segar."
  },
  {
    name: "Paket Spa Lengkap (Massage + Lulur)",
    category: "body-care",
    categoryLabel: "Paket Favorit",
    duration: "90 – 120 Menit",
    selectValue: "Paket Massage + Lulur / Body Scrub",
    description: "Kombinasi pijat relaksasi dan lulur tubuh dalam satu sesi perawatan menyeluruh untuk memanjakan diri."
  },
  {
    name: "Facial & Perawatan Wajah",
    category: "beauty",
    categoryLabel: "Kecantikan",
    duration: "60 Menit",
    selectValue: "Facial & Perawatan Wajah",
    description: "Pembersihan wajah mendalam disertai pijat relaksasi area wajah agar kulit tampak lebih bersih, lembap, dan segar."
  }
];

const servicesGrid = document.getElementById("servicesGrid");
const serviceTabs = document.querySelectorAll(".service-tab");

function renderServices(filterCategory = "all") {
  const filtered =
    filterCategory === "all"
      ? SERVICES
      : SERVICES.filter((item) => item.category === filterCategory);

  servicesGrid.innerHTML = filtered
    .map(
      (item) => `
      <article class="service-card">
        <div>
          <div class="service-card-head">
            <h3>${item.name}</h3>
            <span class="service-tag">${item.categoryLabel}</span>
          </div>
          <p>${item.description}</p>
        </div>
        <div class="service-card-foot">
          <span class="service-duration">Durasi ${item.duration}</span>
          <button type="button" class="service-book-btn" data-select="${item.selectValue}">
            Pilih Sesi &rarr;
          </button>
        </div>
      </article>
    `
    )
    .join("");

  servicesGrid.querySelectorAll(".service-book-btn").forEach((btn) => {
    btn.addEventListener("click", () => {
      const choice = document.getElementById("treatmentChoice");
      if (choice) {
        choice.value = btn.dataset.select;
      }
      document.getElementById("reservasi").scrollIntoView({ behavior: "smooth" });
    });
  });
}

serviceTabs.forEach((tab) => {
  tab.addEventListener("click", () => {
    serviceTabs.forEach((t) => {
      t.classList.remove("active");
      t.setAttribute("aria-selected", "false");
    });
    tab.classList.add("active");
    tab.setAttribute("aria-selected", "true");
    renderServices(tab.dataset.category);
  });
});

renderServices();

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
  const treatment = document.getElementById("treatmentChoice").value;
  const notes = document.getElementById("guestNotes").value.trim();

  const messageLines = [
    "Halo Gul Beauty Spa Cibubur, saya ingin reservasi jadwal perawatan:",
    `- Nama: ${name}`,
    `- Jumlah Orang: ${count} orang`,
    `- Tanggal: ${date}`,
    `- Jam: ${time} WIB`,
    `- Perawatan: ${treatment}`,
    notes ? `- Catatan: ${notes}` : null,
    "",
    "Mohon info ketersediaan slotnya ya. Terima kasih!"
  ].filter((line) => line !== null);

  const fullMessage = messageLines.join("\n");
  waMessageText.textContent = fullMessage;

  const encoded = encodeURIComponent(fullMessage);
  waDirectLink.href = `https://wa.me/${WHATSAPP_NUMBER}?text=${encoded}`;
  waPreview.hidden = false;
  copyStatus.textContent = "Klik Kirim ke WhatsApp untuk langsung terhubung.";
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
