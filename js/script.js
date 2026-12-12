const search_header = document.querySelector(".search-menu");
const search_form = document.querySelector(".form-search-page");

search_header.addEventListener("click", function () {
  search_form.classList.toggle("active");
});
document.addEventListener("click", function (event) {
  if (
    !search_header.contains(event.target) &&
    !search_form.contains(event.target)
  ) {
    search_form.classList.remove("active");
  }
});

const bar_menu = document.querySelector(".mobile-menu .icon_bar svg");
const overlay_menu = document.querySelector(".mobile-menu .overlay-menu");
const close_menu = document.querySelector(".mobile-menu .close-menu svg");

bar_menu.addEventListener("click", function () {
  const menu_mobile = this.closest(".mobile-menu");
  const setmenu = menu_mobile.querySelector(".setmenu");
  setmenu.classList.add("active_menu");
  overlay_menu.classList.add("active");
});

close_menu.addEventListener("click", function () {
  const menu_mobile = this.closest(".mobile-menu");
  const setmenu = menu_mobile.querySelector(".setmenu");
  setmenu.classList.remove("active_menu");
  overlay_menu.classList.remove("active");
});

var swiper = new Swiper(".footer-post", {
  navigation: {
    nextEl: ".footer-next",
    prevEl: ".footer-prev",
  },
  breakpoints: {
    640: {
      slidesPerView: 1,
      spaceBetween: 20,
    },
    768: {
      slidesPerView: 2,
      spaceBetween: 30,
    },
    1024: {
      slidesPerView: 3,
      spaceBetween: 30,
    },
  },
});

function SwicthPostHero(inner) {
  for (let i = 0; i < inner.length; i++) {
    const inner1 = inner[0];
    const inner2 = inner[1];

    const smallimage1 = inner1.querySelector(".small-post img");
    const smalltitle1 = inner1.querySelector(".small-post h3");

    const smallimage2 = inner2.querySelector(".small-post img");
    const smalltitle2 = inner2.querySelector(".small-post h3");

    const bigimage1 = inner1.querySelector(".big-image").src;
    const bigtitle1 = inner1.querySelector("h1").textContent;
    smalltitle2.textContent = bigtitle1;
    smallimage2.src = bigimage1;

    const bigimage2 = inner2.querySelector(".big-image").src;
    const bigtitle2 = inner2.querySelector("h1").textContent;
    smalltitle1.textContent = bigtitle2;
    smallimage1.src = bigimage2;

    const smallpost1 = inner1.querySelector(".small-post");
    const smallpost2 = inner2.querySelector(".small-post");

    smallpost1.addEventListener("click", function () {
      const itemPost = this.closest(".item-hero-post");
      const secondInner = itemPost.querySelector("#inner1");
      secondInner.classList.add("active");
      inner1.classList.remove("active");
    });

    smallpost2.addEventListener("click", function () {
      const itemPost = this.closest(".item-hero-post");
      const firstInner = itemPost.querySelector("#inner0");
      firstInner.classList.add("active");
      inner2.classList.remove("active");
    });
  }

  var currentIndex = 0;
  function toggleActive() {
    inner[currentIndex].classList.remove("active");
    currentIndex = (currentIndex + 1) % inner.length;
    inner[currentIndex].classList.add("active");
  }
  function startAnimation() {
    setInterval(toggleActive, 10000);
  }
  startAnimation();
}

const heroblock = document.querySelector(".block-hero");
if (heroblock) {
  const news = heroblock.querySelector("#news");
  const highlight = heroblock.querySelector("#highlight");
  const popular = heroblock.querySelector("#popular");
  const allitempost = heroblock.querySelectorAll(".item-hero-post");
  const plagination = heroblock.querySelector(".plagination-hero");

  if (news && highlight && popular && allitempost && plagination) {
    var inner1 = news.querySelectorAll(".inner-post");
    SwicthPostHero(inner1);

    var inner2 = highlight.querySelectorAll(".inner-post");
    SwicthPostHero(inner2);

    var inner3 = popular.querySelectorAll(".inner-post");
    SwicthPostHero(inner3);

    const itemplagination = plagination.querySelectorAll(".item-plagination");
    const lineplagination = plagination.querySelector(".plagination-line span");

    for (let i = 0; i < itemplagination.length; i++) {
      const item = itemplagination[i];

      if (window.innerWidth < 768) {
        const newContent = item.textContent.replace("Artikel", "");
        item.textContent = newContent;
      }

      item.addEventListener("click", function () {
        const datapost = this.dataset.post;
        const itempost = heroblock.querySelector("#" + datapost);

        for (let i = 0; i < allitempost.length; i++) {
          const elementPost = allitempost[i];
          elementPost.classList.remove("active_post");
        }

        itempost.classList.add("active_post");

        if (datapost == "news") {
          lineplagination.style.left = "0";
        }
        if (datapost == "highlight") {
          lineplagination.style.left = "33.3%";
        }
        if (datapost == "popular") {
          lineplagination.style.left = "66.6%";
        }
      });
    }
  }
}

const blockslider = document.querySelectorAll(".block-slider-post");
if (blockslider) {
  for (let i = 0; i < blockslider.length; i++) {
    const sliders = blockslider[i];
    const postslider = sliders.querySelector(".slide-post");

    const id = sliders.getAttribute("id");
    const next = "#" + id + " .slider-next";
    const prev = "#" + id + " .slider-prev";
    const scroll = "#" + id + " .swiper-scrollbar";

    var swiperslider = new Swiper(postslider, {
      navigation: {
        nextEl: next,
        prevEl: prev,
      },
      scrollbar: {
        el: scroll,
        hide: true,
      },
      breakpoints: {
        640: {
          slidesPerView: 1,
          spaceBetween: 20,
        },
        768: {
          slidesPerView: 2,
          spaceBetween: 30,
        },
        1024: {
          slidesPerView: 3,
          spaceBetween: 30,
        },
      },
    });
  }
}

const block_two = document.querySelector(".block-two-column");
if (block_two) {
  const videothumbnail = block_two.querySelector(".image-thumbnail");
  const videoIframe = block_two.querySelector("iframe");

  videothumbnail.addEventListener("click", function () {
    this.style.display = "none";
    videoIframe.style.display = "block";
  });
}

const block_video = document.querySelector(".block-video");
if (block_video) {
  const video = block_video.querySelector("iframe");
  const image = block_video.querySelector(".image-video");

  image.addEventListener("click", function () {
    this.classList.add("hide_active");
    video.classList.add("show_active");
  });
}

const block_accordion = document.querySelector(".block-accordion");
if (block_accordion) {
  const item = block_accordion.querySelectorAll(".item-accordion");
  for (let i = 0; i < item.length; i++) {
    const itemaccordion = item[i];
    const head = itemaccordion.querySelector(".head");

    head.addEventListener("click", function () {
      const parent = this.closest(".item-accordion");
      parent.classList.toggle("active");
    });
  }
}

const blog_slider = document.querySelector(".slider-blog");
if (blog_slider) {
  var swiperslider = new Swiper(blog_slider, {
    navigation: {
      nextEl: ".blog-next",
      prevEl: ".blog-prev",
    },
    scrollbar: {
      el: ".swiper-scrollbar",
      hide: true,
    },
    breakpoints: {
      640: {
        slidesPerView: 1,
        spaceBetween: 20,
      },
      768: {
        slidesPerView: 2,
        spaceBetween: 20,
      },
      1024: {
        slidesPerView: 3,
        spaceBetween: 20,
      },
    },
  });
}

const block_surve = document.querySelector(".block-surve");
if (block_surve) {
  const surveyData = {
    step1: {},
    step2: {},
    step3: {},
  };

  const step1NextBtn = block_surve.querySelector(".btn-step-1-next");
  const step2NextBtn = block_surve.querySelector(".btn-step-2-next");
  const step2PrevBtn = block_surve.querySelector(".btn-step-2-prev");
  const categorySelect = block_surve.querySelector("#kategori");

  if (categorySelect) {
    categorySelect.addEventListener("change", function () {
      if (this.value) {
        const group = this.closest(".form-group");
        if (group) group.classList.remove("has-error");
      }
    });
  }

  // Clear radio group error on selection
  const step2Form = block_surve.querySelector(".step-2-form");
  if (step2Form) {
    step2Form.addEventListener("change", function (e) {
      if (e.target && e.target.type === "radio") {
        const item = e.target.closest(".surve-question-item");
        if (item) item.classList.remove("has-error");
      }
    });
  }

  if (step1NextBtn) {
    step1NextBtn.addEventListener("click", function (e) {
      e.preventDefault();
      const step1 = document.querySelector(".step-1-form");
      const fields = step1.querySelectorAll(".form-group");

      let isValid = true;
      const formDataObj = {};

      fields.forEach((group) => {
        // const label = group.querySelector("label");
        const input = group.querySelector("input, select, textarea");
        const errorDiv = group.querySelector(".error-message");

        if (!input) return;

        if (errorDiv) errorDiv.textContent = "";
        group.classList.remove("has-error");

        const isRequired =
          input.hasAttribute("required") ||
          group.classList.contains("isRequired");

        const value = input.value.trim();
        // const labelName = label
        //   ? label.textContent.replace("*", "").trim()
        //   : input.name;

        if (isRequired && (value === "" || value === "0")) {
          isValid = false;
          group.classList.add("has-error");

          if (errorDiv) {
            errorDiv.textContent = `Wajib diisi.`;
          }
        } else {
          const fieldKey = input.name || input.id;
          formDataObj[fieldKey] = value;
        }
      });

      if (isValid) {
        surveyData.step1 = formDataObj;
        window.surveyData = surveyData;
        localStorage.setItem(
          "data_satisfaction_survey",
          JSON.stringify(surveyData),
        );
        goToStep(2);
      } else {
        console.log("Form valid");
      }
    });
  }

  if (step2NextBtn) {
    step2NextBtn.addEventListener("click", function (e) {
      e.preventDefault();

      let isValid = true;
      const step2DataObj = {};
      let firstErrorItem = null;

      const checkLabels = {
        1: "Sangat Tidak Puas",
        2: "Tidak Puas",
        3: "cukup puas",
        4: "puas",
        5: "Sangat Puas",
      };

      // Validate questions 1 to 19
      for (let i = 1; i <= 19; i++) {
        const qName = "q" + i;
        const qItem = block_surve.querySelector(
          `.surve-question-item[data-question="${qName}"]`,
        );

        const titleElement = qItem
          ? qItem.querySelector(".question-title")
          : null;
        const title = titleElement ? titleElement.textContent.trim() : qName;

        const checkedRadio = block_surve.querySelector(
          `input[name="${qName}"]:checked`,
        );

        if (qItem) {
          qItem.classList.remove("has-error");
        }

        if (!checkedRadio) {
          isValid = false;
          if (qItem) {
            qItem.classList.add("has-error");
            if (!firstErrorItem) {
              firstErrorItem = qItem;
            }
          }
        } else {
          const checkedValue =
            checkLabels[checkedRadio.value] || checkedRadio.value;
          step2DataObj[title] = checkedValue;
        }
      }

      if (!isValid) {
        if (firstErrorItem) {
          firstErrorItem.scrollIntoView({
            behavior: "smooth",
            block: "center",
          });
        }
        console.log("fill in all Step 2.");
        return;
      }

      surveyData.step2 = step2DataObj;
      window.surveyData = surveyData;
      localStorage.setItem(
        "data_satisfaction_survey",
        JSON.stringify(surveyData),
      );
      goToStep(3);
    });
  }

  if (step2PrevBtn) {
    step2PrevBtn.addEventListener("click", function (e) {
      e.preventDefault();
      goToStep(1);
    });
  }

  const step3Form = block_surve.querySelector(".step-3-form");
  const step3PrevBtn = block_surve.querySelector(".btn-step-3-prev");

  if (step3Form) {
    step3Form.querySelectorAll("textarea, input").forEach((input) => {
      const clearError = () => {
        const group = input.closest(".form-group");
        if (group) group.classList.remove("has-error");
      };
      input.addEventListener("input", clearError);
      input.addEventListener("change", clearError);
    });

    step3Form.addEventListener("submit", function (e) {
      e.preventDefault();

      let isValid = true;
      const keunggulanInput = block_surve.querySelector("#keunggulan");
      const perbaikanInput = block_surve.querySelector("#perbaikan");
      const rekomendasiRadio = block_surve.querySelector(
        'input[name="rekomendasi"]:checked',
      );

      // Validate keunggulan
      const keunggulanGroup = keunggulanInput
        ? keunggulanInput.closest(".form-group")
        : null;
      if (!keunggulanInput || !keunggulanInput.value.trim()) {
        isValid = false;
        if (keunggulanGroup) keunggulanGroup.classList.add("has-error");
      } else {
        if (keunggulanGroup) keunggulanGroup.classList.remove("has-error");
      }

      const perbaikanGroup = perbaikanInput
        ? perbaikanInput.closest(".form-group")
        : null;
      if (!perbaikanInput || !perbaikanInput.value.trim()) {
        isValid = false;
        if (perbaikanGroup) perbaikanGroup.classList.add("has-error");
      } else {
        if (perbaikanGroup) perbaikanGroup.classList.remove("has-error");
      }

      const rekomendasiGroup = block_surve
        .querySelector('input[name="rekomendasi"]')
        ?.closest(".form-group");
      if (!rekomendasiRadio) {
        isValid = false;
        if (rekomendasiGroup) rekomendasiGroup.classList.add("has-error");
      } else {
        if (rekomendasiGroup) rekomendasiGroup.classList.remove("has-error");
      }

      if (!isValid) {
        const firstError = block_surve.querySelector(".step-3-form .has-error");
        if (firstError) {
          firstError.scrollIntoView({ behavior: "smooth", block: "center" });
        }
        console.log("fill in all Step 3.");
        return;
      }

      surveyData.step3 = {
        keunggulan: keunggulanInput.value.trim(),
        perbaikan: perbaikanInput.value.trim(),
        rekomendasi: rekomendasiRadio.value,
        submittedAt: new Date().toISOString(),
      };

      window.surveyData = surveyData;
      localStorage.setItem(
        "data_satisfaction_survey_final",
        JSON.stringify(surveyData),
      );

      const submitBtn = step3Form.querySelector(".btn-step-3-submit");
      if (submitBtn) {
        submitBtn.disabled = true;
        const btnText = submitBtn.querySelector("span");
        if (btnText) btnText.textContent = "Mengirim...";
      }

      const formData = new FormData();
      formData.append("action", "kirim_survei_layanan");

      formData.append("step1", JSON.stringify(surveyData.step1 || {}));
      formData.append("step2", JSON.stringify(surveyData.step2 || {}));
      formData.append("step3", JSON.stringify(surveyData.step3 || {}));

      const ajaxUrl = window.ajaxurl || "/wp-admin/admin-ajax.php";
      fetch(ajaxUrl, {
        method: "POST",
        body: formData,
      })
        .then((response) => response.json())
        .then((result) => {
          if (result.success) {
            console.log("send");
            goToStep(4);
          } else {
            alert(
              "Gagal mengirim survei: " + (result.data || "Terjadi kesalahan."),
            );
            if (submitBtn) submitBtn.disabled = false;
          }
        })
        .catch((error) => {
          console.error("AJAX Error:", error);
          alert("Terjadi kesalahan koneksi saat mengirim survei.");
          if (submitBtn) submitBtn.disabled = false;
        });
    });
  }

  if (step3PrevBtn) {
    step3PrevBtn.addEventListener("click", function (e) {
      e.preventDefault();
      goToStep(2);
    });
  }

  function goToStep(stepNumber) {
    const steps = block_surve.querySelectorAll(".surve-step-nav .step");
    steps.forEach(function (stepEl) {
      const num = parseInt(stepEl.dataset.step, 10);
      if (num < stepNumber || stepNumber === 4) {
        stepEl.classList.remove("active");
        stepEl.classList.add("completed");
      } else if (num === stepNumber) {
        stepEl.classList.add("active");
        stepEl.classList.remove("completed");
      } else {
        stepEl.classList.remove("active", "completed");
      }
    });

    const contents = block_surve.querySelectorAll(".surve-step-content");
    contents.forEach(function (contentEl) {
      const contentStep = parseInt(contentEl.dataset.step, 10);
      if (contentStep === stepNumber) {
        contentEl.classList.add("active");
      } else {
        contentEl.classList.remove("active");
      }
    });

    // Scroll otomatis ke bagian atas form
    block_surve.scrollIntoView({ behavior: "smooth" });
  }
}

const formBook = document.querySelector(".books-form");
if (formBook) {
  const blockBookForm = formBook.closest(".block-book-form");
  const btnSendBook = formBook.querySelector(".btn-send-book");
  const successContent = blockBookForm
    ? blockBookForm.querySelector(".success-content")
    : null;

  // Clear error on input/change
  const inputs = formBook.querySelectorAll("input, select, textarea");
  inputs.forEach((input) => {
    const clearError = () => {
      const group = input.closest(".form-group");
      if (group) {
        group.classList.remove("has-error");
        const errorDiv = group.querySelector(".error-message");
        if (errorDiv) errorDiv.textContent = "";
      }
    };
    input.addEventListener("input", clearError);
    input.addEventListener("change", clearError);
  });

  const handleSubmit = (e) => {
    if (e) e.preventDefault();

    let isValid = true;
    const formDataObj = {};
    let firstErrorInput = null;

    const groups = formBook.querySelectorAll(".form-group");
    groups.forEach((group) => {
      const input = group.querySelector("input, select, textarea");
      const errorDiv = group.querySelector(".error-message");

      if (!input) return;

      group.classList.remove("has-error");
      if (errorDiv) errorDiv.textContent = "";

      const isRequired =
        input.hasAttribute("required") ||
        group.classList.contains("isRequired");
      const val = input.value.trim();

      if (isRequired && val === "") {
        isValid = false;
        group.classList.add("has-error");
        if (errorDiv) {
          errorDiv.textContent = "Wajib diisi.";
        }
        if (!firstErrorInput) {
          firstErrorInput = input;
        }
      } else {
        const fieldName = input.name || input.id;
        formDataObj[fieldName] = val;
      }
    });

    if (!isValid) {
      if (firstErrorInput) {
        firstErrorInput.focus();
        firstErrorInput.scrollIntoView({ behavior: "smooth", block: "center" });
      }
      return;
    }

    console.log("Data Buku Tamu Tersimpan:", formDataObj);
    localStorage.setItem("data_buku_tamu", JSON.stringify(formDataObj));

    if (btnSendBook) {
      btnSendBook.disabled = true;
      const btnText = btnSendBook.querySelector("span");
      if (btnText) btnText.textContent = "Mencatat...";
    }

    const formData = new FormData();
    formData.append("action", "kirim_tamu");
    formData.append("bukuTamu", JSON.stringify(formDataObj || {}));

    const ajaxUrl = window.ajaxurl || "/wp-admin/admin-ajax.php";
    fetch(ajaxUrl, {
      method: "POST",
      body: formData,
    })
      .then((response) => response.json())
      .then((result) => {
        if (result.success) {
          // console.log("Catat kunjungan sukses:", result.data);
          formBook.style.display = "none";
          if (successContent) {
            successContent.style.display = "block";
          }
        } else {
          alert(
            "Gagal mencatat kunjungan: " +
              (result.data?.message || result.data || "Terjadi kesalahan."),
          );
          if (btnSendBook) {
            btnSendBook.disabled = false;
            const btnText = btnSendBook.querySelector("span");
            if (btnText) btnText.textContent = "Catat Kunjungan";
          }
        }
      })
      .catch((error) => {
        console.error("AJAX Error:", error);
        alert("Terjadi kesalahan koneksi saat mencatat kunjungan.");
        if (btnSendBook) {
          btnSendBook.disabled = false;
          const btnText = btnSendBook.querySelector("span");
          if (btnText) btnText.textContent = "Catat Kunjungan";
        }
      });
  };

  if (btnSendBook) {
    btnSendBook.addEventListener("click", handleSubmit);
  }

  formBook.addEventListener("submit", handleSubmit);
}

// Menu
const hoverMenu = function (containerClass, boxClass = ".menu-box") {
  const container = document.querySelector(containerClass);
  if (!container) return;

  const selector = boxClass.startsWith(".") ? boxClass : `.${boxClass}`;
  const firstBox = container.querySelector(selector);
  if (!firstBox) return;

  container.addEventListener(
    "mouseenter",
    function (event) {
      const hoveredBox = event.target.closest(selector);
      if (!hoveredBox || !container.contains(hoveredBox)) return;

      container.querySelectorAll(`${selector}.active`).forEach(function (el) {
        el.classList.remove("active");
      });
    },
    true,
  );

  container.addEventListener("mouseleave", function () {
    firstBox.classList.add("active");
  });
};

document.addEventListener("DOMContentLoaded", function () {
  hoverMenu(".grid-menu", ".menu-box");
  hoverMenu(".grid-second-menu", ".menu-box");
});

// Reusable SimpleForm AJAX handler (.mts-form)
(function () {
  const setGroupError = (group, message) => {
    if (!group) return;
    group.classList.add("has-error");
    let errorEl = group.querySelector(".mts-form__error");
    if (!errorEl) {
      errorEl = document.createElement("span");
      errorEl.className = "mts-form__error";
      group.appendChild(errorEl);
    }
    errorEl.textContent = message;
  };

  const clearGroupError = (group) => {
    if (!group) return;
    group.classList.remove("has-error");
    const errorEl = group.querySelector(".mts-form__error");
    if (errorEl) errorEl.remove();
  };

  const showFormNotice = (form, type, message) => {
    const notice = form.querySelector(".mts-form__notice");
    if (!notice) return;
    if (!message) {
      notice.hidden = true;
      notice.textContent = "";
      notice.className = "mts-form__notice";
      return;
    }
    notice.hidden = false;
    notice.textContent = message;
    notice.className = `mts-form__notice notice ${
      type === "success" ? "notice-success" : "notice-error"
    }`;
  };

  const validateFieldGroup = (group) => {
    const input = group.querySelector("input, textarea, select");
    if (!input) return "";

    const label = group.dataset.label || "Field";
    let rules = [];
    try {
      rules = JSON.parse(group.dataset.rules || "[]");
    } catch (err) {
      rules = [];
    }

    if (input.type === "file") {
      const file = input.files && input.files[0];
      if (rules.includes("required") && !file) {
        return `${label} wajib diunggah.`;
      }
      if (file) {
        const allowedExt = /\.(pdf|jpe?g|png|webp)$/i;
        const allowedMimes = [
          "application/pdf",
          "image/jpeg",
          "image/png",
          "image/webp",
        ];
        const mimeOk = !file.type || allowedMimes.includes(file.type);
        if (!allowedExt.test(file.name) || !mimeOk) {
          return `Format ${label.toLowerCase()} harus PDF, JPG, JPEG, PNG, atau WEBP.`;
        }
        const maxSize = parseInt(group.dataset.maxSize || "0", 10);
        if (maxSize > 0 && file.size > maxSize) {
          const maxMb = Math.round((maxSize / (1024 * 1024)) * 10) / 10;
          return `Ukuran ${label.toLowerCase()} maksimal ${maxMb} MB.`;
        }
      }
      return "";
    }

    const val = input.value.trim();

    for (const rule of rules) {
      if (rule === "required" && val === "") {
        return `${label} wajib diisi.`;
      }
      if (
        rule === "email" &&
        val !== "" &&
        !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(val)
      ) {
        return `Format ${label.toLowerCase()} tidak valid.`;
      }
      if (rule === "phone" && val !== "") {
        const digitsOnly = val.replace(/[^0-9+]/g, "");
        if (digitsOnly.length < 8 || digitsOnly.length > 15) {
          return `Format ${label.toLowerCase()} tidak valid.`;
        }
      }
      if (rule === "date" && val !== "") {
        if (!/^\d{4}-\d{2}-\d{2}$/.test(val)) {
          return `Format ${label.toLowerCase()} tidak valid.`;
        }
        const [y, m, d] = val.split("-").map(Number);
        const dt = new Date(Date.UTC(y, m - 1, d));
        if (
          dt.getUTCFullYear() !== y ||
          dt.getUTCMonth() + 1 !== m ||
          dt.getUTCDate() !== d
        ) {
          return `Format ${label.toLowerCase()} tidak valid.`;
        }
        if ((input.min && val < input.min) || (input.max && val > input.max)) {
          return `${label} di luar rentang tanggal yang diizinkan.`;
        }
      }
    }

    return "";
  };

  const initMtsForms = () => {
    const forms = document.querySelectorAll('.mts-form[data-ajax="true"]');
    forms.forEach((form) => {
      if (form.dataset.mtsBound === "true") return;
      form.dataset.mtsBound = "true";

      const submitBtn = form.querySelector(".mts-form__submit");

      form.querySelectorAll("input, textarea, select").forEach((field) => {
        const onFieldChange = () => {
          clearGroupError(field.closest(".mts-form__group"));
        };
        field.addEventListener("input", onFieldChange);
        field.addEventListener("change", onFieldChange);
      });

      form.addEventListener("submit", (e) => {
        e.preventDefault();
        showFormNotice(form, "", "");

        let isValid = true;
        let firstErrorInput = null;

        form.querySelectorAll(".mts-form__group").forEach((group) => {
          clearGroupError(group);
          const errorMessage = validateFieldGroup(group);
          if (errorMessage) {
            isValid = false;
            setGroupError(group, errorMessage);
            if (!firstErrorInput) {
              firstErrorInput = group.querySelector("input, textarea, select");
            }
          }
        });

        if (!isValid) {
          if (firstErrorInput) {
            firstErrorInput.focus();
            firstErrorInput.scrollIntoView({
              behavior: "smooth",
              block: "center",
            });
          }
          return;
        }

        if (submitBtn) {
          submitBtn.disabled = true;
          submitBtn.textContent = "Mengirim...";
        }

        const ajaxUrl =
          form.getAttribute("action") ||
          window.ajaxurl ||
          "/wp-admin/admin-ajax.php";

        const resultupload = form.querySelector(".result-upload");
        const filewrapper = form.querySelector(".file-wrapper");

        fetch(ajaxUrl, {
          method: "POST",
          body: new FormData(form),
        })
          .then((response) => response.json())
          .then((result) => {
            if (result.success) {
              form.reset();

              if (resultupload && filewrapper) {
                resultupload.style.display = "none";
                filewrapper.style.display = "flex";
              }

              form
                .querySelectorAll(".mts-form__group")
                .forEach(clearGroupError);
              showFormNotice(
                form,
                "success",
                result.data?.message || "Data berhasil dikirim.",
              );
              form.dispatchEvent(
                new CustomEvent("mtsFormSuccess", {
                  detail: result.data,
                  bubbles: true,
                }),
              );
            } else {
              const errors = result.data?.errors || {};
              Object.entries(errors).forEach(([fieldKey, message]) => {
                const escapedKey =
                  typeof CSS !== "undefined" && CSS.escape
                    ? CSS.escape(fieldKey)
                    : fieldKey;
                const group = form.querySelector(
                  `.mts-form__group[data-field="${escapedKey}"]`,
                );
                setGroupError(group, message);
              });
              showFormNotice(
                form,
                "error",
                result.data?.message || "Gagal mengirim data.",
              );
            }
          })
          .catch((error) => {
            console.error("AJAX Form Error:", error);
            showFormNotice(
              form,
              "error",
              "Terjadi kesalahan koneksi saat mengirim data.",
            );
          })
          .finally(() => {
            if (submitBtn) {
              submitBtn.disabled = false;
              submitBtn.textContent = submitBtn.dataset.label || "Kirim";
            }
          });
      });
    });
  };

  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", initMtsForms);
  } else {
    initMtsForms();
  }
})();

function formatFileSize(bytes) {
  if (!bytes || bytes <= 0) return "0 kb";
  if (bytes < 1024 * 1024) {
    return `${Math.max(1, Math.round(bytes / 1024))} kb`;
  }
  return `${(bytes / (1024 * 1024)).toFixed(2)} mb`;
}

// Upload file
function initFileDragAndDrop(containerSelector = ".upload-field") {
  const containers = document.querySelectorAll(containerSelector);

  containers.forEach((container) => {
    const wrapper = container.querySelector(".file-wrapper");
    const input = wrapper ? wrapper.querySelector('input[type="file"]') : null;
    const nameDisplay = wrapper ? wrapper.querySelector(".file-name") : null;

    const resultBox = container.querySelector(".result-upload");
    const previewImg = resultBox
      ? resultBox.querySelector(".type-file img")
      : null;
    const titleEl = resultBox ? resultBox.querySelector(".name-file h4") : null;
    const sizeEl = resultBox ? resultBox.querySelector(".name-file p") : null;
    const closeBtn = resultBox
      ? resultBox.querySelector(".remove-upload")
      : null;
    const progressEl = resultBox
      ? resultBox.querySelector(".loading .progress")
      : null;

    if (!wrapper || !input) return;

    const defaultIcon =
      container.dataset.iconDefault || (previewImg ? previewImg.src : "");
    const pdfIcon = container.dataset.iconPdf || defaultIcon;
    let objectUrl = null;
    let dragCounter = 0;

    const setHighlight = (active) => {
      wrapper.classList.toggle("is-dragover", active);
    };

    const setProgress = (percent) => {
      if (!progressEl) return;
      const clamped = Math.max(0, Math.min(100, percent));
      progressEl.style.width = `${clamped}%`;
    };

    const revokePreviewUrl = () => {
      if (objectUrl) {
        URL.revokeObjectURL(objectUrl);
        objectUrl = null;
      }
    };

    const renderResult = (file) => {
      revokePreviewUrl();

      if (!file) {
        if (resultBox) resultBox.style.display = "none";
        wrapper.style.display = "";
        if (nameDisplay) nameDisplay.textContent = "";
        if (previewImg && defaultIcon) previewImg.src = defaultIcon;
        setProgress(0);
        return;
      }

      if (nameDisplay) nameDisplay.textContent = file.name;
      if (titleEl) titleEl.textContent = file.name;
      if (sizeEl) sizeEl.textContent = formatFileSize(file.size);

      if (previewImg) {
        if (file.type.startsWith("image/")) {
          objectUrl = URL.createObjectURL(file);
          previewImg.src = objectUrl;
        } else if (
          file.type === "application/pdf" ||
          file.name.toLowerCase().endsWith(".pdf")
        ) {
          previewImg.src = pdfIcon;
        } else if (defaultIcon) {
          previewImg.src = defaultIcon;
        }
      }

      setProgress(100);

      wrapper.style.display = "none";
      if (resultBox) resultBox.style.display = "";
    };

    ["dragenter", "dragover", "dragleave", "drop"].forEach((eventName) => {
      wrapper.addEventListener(eventName, (e) => {
        e.preventDefault();
        e.stopPropagation();
      });
    });

    wrapper.addEventListener("dragenter", () => {
      dragCounter += 1;
      setHighlight(true);
    });

    wrapper.addEventListener("dragover", (e) => {
      if (e.dataTransfer) {
        e.dataTransfer.dropEffect = "copy";
      }
      setHighlight(true);
    });

    wrapper.addEventListener("dragleave", () => {
      dragCounter = Math.max(0, dragCounter - 1);
      if (dragCounter === 0) {
        setHighlight(false);
      }
    });

    wrapper.addEventListener("drop", (e) => {
      dragCounter = 0;
      setHighlight(false);

      const files = e.dataTransfer ? e.dataTransfer.files : null;
      if (!files || !files.length) return;

      const transfer = new DataTransfer();
      transfer.items.add(files[0]);
      input.files = transfer.files;

      renderResult(input.files[0]);
      input.dispatchEvent(new Event("change", { bubbles: true }));
    });

    input.addEventListener("change", () => {
      const selectedFile =
        input.files && input.files.length ? input.files[0] : null;
      renderResult(selectedFile);
    });

    if (closeBtn) {
      closeBtn.addEventListener("click", () => {
        input.value = "";
        renderResult(null);
        input.dispatchEvent(new Event("change", { bubbles: true }));
      });
    }
  });
}

document.addEventListener("DOMContentLoaded", () => {
  initFileDragAndDrop(".upload-field");
});
