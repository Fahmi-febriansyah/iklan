// Filter Sentra Belajar
const filterButtons = document.querySelectorAll(".filter-btn");
const sentraCards = document.querySelectorAll(".sentra-card");

filterButtons.forEach((btn) => {
  btn.addEventListener("click", () => {
    const target = btn.dataset.target;

    filterButtons.forEach((b) => {
      b.classList.remove("active");
      b.setAttribute("aria-selected", "false");
    });
    btn.classList.add("active");
    btn.setAttribute("aria-selected", "true");

    sentraCards.forEach((card) => {
      const match = target === "all" || card.dataset.audience === target;
      card.style.display = match ? "" : "none";
    });
  });
});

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

// Participation / Volunteer message builder
const joinForm = document.getElementById("joinForm");
const msgPreview = document.getElementById("msgPreview");
const previewText = document.getElementById("previewText");
const emailLink = document.getElementById("emailLink");
const copyBtn = document.getElementById("copyBtn");
const copyNote = document.getElementById("copyNote");

joinForm.addEventListener("submit", (event) => {
  event.preventDefault();

  const name = document.getElementById("senderName").value.trim();
  const phone = document.getElementById("senderPhone").value.trim();
  const purpose = document.getElementById("purposeSelect").value;
  const notes = document.getElementById("senderNotes").value.trim();

  const lines = [
    "Halo Pengelola Rumah Pintar Cikeas / Yayasan Tunggadewi,",
    `- Nama: ${name}`,
    `- No. HP / WA: ${phone}`,
    `- Keperluan: ${purpose}`,
    notes ? `- Keterangan: ${notes}` : null,
    "",
    "Mohon informasinya lebih lanjut. Terima kasih!"
  ].filter((line) => line !== null);

  const fullMessage = lines.join("\n");
  previewText.textContent = fullMessage;

  const subject = encodeURIComponent(`[Rumah Pintar Cikeas] ${purpose} - ${name}`);
  const body = encodeURIComponent(fullMessage);
  emailLink.href = `mailto:yayasantunggadewi@yahoo.com?subject=${subject}&body=${body}`;

  msgPreview.hidden = false;
  copyNote.textContent = "Bisa dikirim lewat Email Yayasan atau disalin ke DM @rumahpintarcikeas.";
});

copyBtn.addEventListener("click", async () => {
  try {
    await navigator.clipboard.writeText(previewText.textContent);
    copyNote.textContent = "Teks berhasil disalin!";
  } catch {
    copyNote.textContent = "Silakan blok dan salin teks di atas secara manual.";
  }
});

// Footer year
document.getElementById("yearNow").textContent = new Date().getFullYear();
