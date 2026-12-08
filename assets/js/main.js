document.addEventListener("DOMContentLoaded", () => {
  // ==========================================
  // 1. TOGGLE MOBILE MENU
  // ==========================================
  const mobileBtn = document.getElementById("mobile-menu-btn");
  const mobileMenu = document.getElementById("mobile-menu");
  if (mobileBtn && mobileMenu) {
    mobileBtn.addEventListener("click", () => {
      mobileMenu.classList.toggle("hidden");
    });
  }

  // ==========================================
  // 2. TOAST NOTIFICATION HELPER
  // ==========================================
  function showToast(type, title, message) {
    const toast = document.getElementById("fc-toast");
    const icon = document.getElementById("fc-toast-icon");
    const titleEl = document.getElementById("fc-toast-title");
    const msgEl = document.getElementById("fc-toast-msg");

    if (!toast) return;

    if (type === "success") {
      icon.className =
        "w-8 h-8 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center shrink-0 font-bold";
      icon.innerHTML = "&#10003;";
    } else {
      icon.className =
        "w-8 h-8 rounded-full bg-red-100 text-red-600 flex items-center justify-center shrink-0 font-bold";
      icon.innerHTML = "!";
    }

    titleEl.textContent = title;
    msgEl.textContent = message;
    toast.classList.remove("hidden");

    setTimeout(() => {
      toast.classList.add("hidden");
    }, 5000);
  }

  // ==========================================
  // 3. FILTER & PENCARIAN KATALOG (FRONT-PAGE)
  // ==========================================
  const searchInput = document.getElementById("fc-search-input");
  const searchBtn = document.getElementById("fc-search-btn");
  const filterMetode = document.getElementById("filter-metode");
  const filterLokasi = document.getElementById("filter-lokasi");
  const filterSertifikasi = document.getElementById("filter-sertifikasi");
  const resetBtn = document.getElementById("reset-filters");

  function applyCatalogFilters() {
    const keyword = (searchInput?.value || "").toLowerCase().trim();
    const metode = (filterMetode?.value || "").toLowerCase();
    const lokasi = (filterLokasi?.value || "").toLowerCase();
    const sertifikasi = (filterSertifikasi?.value || "").toLowerCase();

    const cards = document.querySelectorAll(".pelatihan-item");
    if (!cards.length) return;

    const hasActiveFilter = keyword || metode || lokasi || sertifikasi;
    if (resetBtn) {
      resetBtn.classList.toggle("hidden", !hasActiveFilter);
    }

    cards.forEach((card) => {
      const title = card.dataset.title || "";
      const cardMetode = card.dataset.metode || "";
      const cardLokasi = card.dataset.lokasi || "";
      const cardKategori = card.dataset.kategori || "";

      const matchKeyword = !keyword || title.includes(keyword);
      const matchMetode = !metode || cardMetode.includes(metode);
      const matchLokasi = !lokasi || cardLokasi.includes(lokasi);
      const matchSertifikasi = !sertifikasi || cardKategori === sertifikasi;

      if (matchKeyword && matchMetode && matchLokasi && matchSertifikasi) {
        card.classList.remove("hidden");
      } else {
        card.classList.add("hidden");
      }
    });
  }

  if (searchInput) searchInput.addEventListener("input", applyCatalogFilters);
  if (searchBtn) searchBtn.addEventListener("click", applyCatalogFilters);
  if (filterMetode)
    filterMetode.addEventListener("change", applyCatalogFilters);
  if (filterLokasi)
    filterLokasi.addEventListener("change", applyCatalogFilters);
  if (filterSertifikasi)
    filterSertifikasi.addEventListener("change", applyCatalogFilters);
  if (resetBtn) {
    resetBtn.addEventListener("click", () => {
      if (searchInput) searchInput.value = "";
      if (filterMetode) filterMetode.value = "";
      if (filterLokasi) filterLokasi.value = "";
      if (filterSertifikasi) filterSertifikasi.value = "";
      applyCatalogFilters();
    });
  }

  // ==========================================
  // 4. ACCORDION & TAB HALAMAN DETAIL
  // ==========================================
  const accordionBtns = document.querySelectorAll(".accordion-btn");
  accordionBtns.forEach((btn) => {
    btn.addEventListener("click", () => {
      const content = btn.nextElementSibling;
      const arrow = btn.querySelector("svg");
      content.classList.toggle("hidden");
      if (arrow) arrow.classList.toggle("rotate-180");
    });
  });

  const detailTabs = document.querySelectorAll(".detail-tab");
  detailTabs.forEach((tab) => {
    tab.addEventListener("click", () => {
      detailTabs.forEach((t) => t.classList.remove("active"));
      tab.classList.add("active");
    });
  });

  // ==========================================
  // 5. MULTI-STEP FORM NAVIGATION & VALIDATION
  // ==========================================
  const step1 = document.getElementById("step-1");
  const step2 = document.getElementById("step-2");
  const step3 = document.getElementById("step-3");
  const prog2 = document.getElementById("prog-2");
  const prog3 = document.getElementById("prog-3");
  const stepCounter = document.getElementById("step-counter");
  const stepLabel = document.getElementById("step-label");

  function goToStep(stepNum) {
    if (!step1 || !step2 || !step3) return;

    step1.classList.add("hidden");
    step2.classList.add("hidden");
    step3.classList.add("hidden");

    if (stepNum === 1) {
      step1.classList.remove("hidden");
      prog2.classList.replace("bg-emerald-500", "bg-slate-200");
      prog3.classList.replace("bg-emerald-500", "bg-slate-200");
      stepCounter.textContent = "Langkah 1 dari 3";
      stepLabel.textContent = "Kebutuhan Pelatihan";
    } else if (stepNum === 2) {
      step2.classList.remove("hidden");
      prog2.classList.replace("bg-slate-200", "bg-emerald-500");
      prog3.classList.replace("bg-emerald-500", "bg-slate-200");
      stepCounter.textContent = "Langkah 2 dari 3";
      stepLabel.textContent = "Data Penanggung Jawab";
    } else if (stepNum === 3) {
      step3.classList.remove("hidden");
      prog2.classList.replace("bg-slate-200", "bg-emerald-500");
      prog3.classList.replace("bg-slate-200", "bg-emerald-500");
      stepCounter.textContent = "Langkah 3 dari 3";
      stepLabel.textContent = "Konfirmasi Data";

      // Isi Ringkasan
      document.getElementById("summary-judul").textContent =
        document.getElementById("ms-judul").value || "Pelatihan Umum / Custom";
      document.getElementById("summary-perusahaan").textContent =
        document.getElementById("ms-perusahaan").value;
      document.getElementById("summary-peserta").textContent =
        (document.getElementById("ms-peserta").value || "1") + " Peserta";
      document.getElementById("summary-pic").textContent =
        `${document.getElementById("ms-pic").value} (${document.getElementById("ms-hp").value})`;
      document.getElementById("summary-email").textContent =
        document.getElementById("ms-email").value;
    }
  }

  const btnNext1 = document.getElementById("btn-next-1");
  if (btnNext1) {
    btnNext1.addEventListener("click", () => {
      const perusahaanInput = document.getElementById("ms-perusahaan");
      const errPerusahaan = document.getElementById("err-perusahaan");
      if (!perusahaanInput.value.trim()) {
        errPerusahaan.classList.remove("hidden");
        perusahaanInput.classList.add("border-red-400");
        return;
      }
      errPerusahaan.classList.add("hidden");
      perusahaanInput.classList.remove("border-red-400");
      goToStep(2);
    });
  }

  const btnPrev2 = document.getElementById("btn-prev-2");
  if (btnPrev2) btnPrev2.addEventListener("click", () => goToStep(1));

  const btnNext2 = document.getElementById("btn-next-2");
  if (btnNext2) {
    btnNext2.addEventListener("click", () => {
      const pic = document.getElementById("ms-pic");
      const email = document.getElementById("ms-email");
      const hp = document.getElementById("ms-hp");
      const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

      let valid = true;

      if (!pic.value.trim()) {
        document.getElementById("err-pic").classList.remove("hidden");
        valid = false;
      } else {
        document.getElementById("err-pic").classList.add("hidden");
      }

      if (!emailRegex.test(email.value.trim())) {
        document.getElementById("err-email").classList.remove("hidden");
        valid = false;
      } else {
        document.getElementById("err-email").classList.add("hidden");
      }

      if (!hp.value.trim()) {
        document.getElementById("err-hp").classList.remove("hidden");
        valid = false;
      } else {
        document.getElementById("err-hp").classList.add("hidden");
      }

      if (valid) goToStep(3);
    });
  }

  const btnPrev3 = document.getElementById("btn-prev-3");
  if (btnPrev3) btnPrev3.addEventListener("click", () => goToStep(2));

  // ==========================================
  // 6. AJAX FORM SUBMISSION (SINGLE & MULTI-STEP)
  // ==========================================
  async function submitFormAjax(formElement, onSuccessCallback) {
    const submitBtn = formElement.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    submitBtn.disabled = true;
    submitBtn.innerHTML = "Mengirim...";

    const formData = new FormData(formElement);
    formData.append("action", "fc_submit_pendaftaran");
    formData.append("nonce", fc_ajax.nonce);

    try {
      const response = await fetch(fc_ajax.ajax_url, {
        method: "POST",
        body: formData,
      });
      const result = await response.json();

      if (result.success) {
        showToast("success", "Pendaftaran Berhasil!", result.data.message);
        formElement.reset();
        if (onSuccessCallback) onSuccessCallback();
      } else {
        showToast(
          "error",
          "Pendaftaran Gagal",
          result.data?.message || "Periksa kembali isian Anda.",
        );
      }
    } catch (error) {
      showToast(
        "error",
        "Kesalahan Koneksi",
        "Gagal terhubung ke server WordPress.",
      );
    } finally {
      submitBtn.disabled = false;
      submitBtn.innerHTML = originalText;
    }
  }

  // Handle Single Detail Form
  const singleForm = document.getElementById("fc-single-form");
  if (singleForm) {
    singleForm.addEventListener("submit", (e) => {
      e.preventDefault();
      const requiredInputs = singleForm.querySelectorAll("[required]");
      let valid = true;
      requiredInputs.forEach((inp) => {
        if (!inp.value.trim()) {
          inp.classList.add("border-red-400");
          valid = false;
        } else {
          inp.classList.remove("border-red-400");
        }
      });
      if (!valid) {
        showToast(
          "error",
          "Form Belum Lengkap",
          "Mohon lengkapi semua kolom bertanda bintang (*).",
        );
        return;
      }
      submitFormAjax(singleForm);
    });
  }

  // Handle Multi-Step Form
  const multiStepForm = document.getElementById("fc-multistep-form");
  if (multiStepForm) {
    multiStepForm.addEventListener("submit", (e) => {
      e.preventDefault();
      submitFormAjax(multiStepForm, () => goToStep(1));
    });
  }
});
