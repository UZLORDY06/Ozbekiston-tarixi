/* =========================================================
   O'ZBEKISTON TARIXI — TA'LIM PORTALI
   script.js — barcha interaktiv kodlar JQUERY yordamida yozilgan

   Bo'limlar:
   1. Sozlamalar va elementlar
   2. Mobil menyu (toggle)
   3. Header, "yuqoriga qaytish", aktiv havola, reveal
   4. Statistikani jQuery animate() bilan hisoblash
   5. Buyuk siymolar modali
   6. Interaktiv test (quiz)
   7. Aloqa formasi
   8. Footer yili
   ========================================================= */

"use strict";

// DOM tayyor bo'lganda barcha kodni ishga tushuramiz
$(function () {
  /* -------------------------------------------------------
     1. SOZLAMALAR VA ELEMENTLAR
     ------------------------------------------------------- */

  // Tizimda animatsiyani kamaytirish sozlamasi yoqilganmi?
  const prefersReducedMotion = window.matchMedia(
    "(prefers-reduced-motion: reduce)"
  ).matches;

  // jQuery'ga o'z easing funksiyamizni qo'shamiz (easeOutCubic)
  $.easing.easeOutCubic = function (p) {
    return 1 - Math.pow(1 - p, 3);
  };

  // Ko'p ishlatiladigan elementlarni bir marta tanlab olamiz
  const $window = $(window);
  const $document = $(document);
  const $header = $("#siteHeader");
  const $backToTop = $("#backToTop");
  const $navToggle = $("#navToggle");
  const $nav = $("#primaryNav");
  const $navLinks = $(".nav__link");
  const $sections = $("main section[id]");
  const $revealElements = $(".reveal");
  const $counters = $("[data-count]");

  // Modal elementlari
  const $modal = $("#personModal");
  const $modalClose = $("#modalClose");
  const $modalName = $("#modalName");
  const $modalYears = $("#modalYears");
  const $modalRole = $("#modalRole");
  const $modalText = $("#modalText");
  const $modalFacts = $("#modalFacts");

  // Test elementlari
  const $quizBody = $("#quizBody");
  const $quizNext = $("#quizNext");
  const $quizBar = $("#quizBar");
  const $quizProgress = $("#quizProgressLabel");
  const $quizScore = $("#quizScore");
  const $quizProgressBar = $("#quizProgressBar");

  /* -------------------------------------------------------
     2. MOBIL MENYU — toggle funksiyasi
     ------------------------------------------------------- */

  /** Menyuni yopish va tugma holatini tiklash */
  function closeNav() {
    $nav.removeClass("is-open");
    $navToggle
      .removeClass("is-active")
      .attr("aria-expanded", "false")
      .attr("aria-label", "Menyuni ochish");
  }

  // Tugma bosilganda menyuni ochamiz/yopamiz
  $navToggle.on("click", function () {
    const isOpen = $nav.toggleClass("is-open").hasClass("is-open");

    $navToggle
      .toggleClass("is-active", isOpen)
      .attr("aria-expanded", String(isOpen))
      .attr("aria-label", isOpen ? "Menyuni yopish" : "Menyuni ochish");
  });

  // Menyudagi havola tanlanganda menyuni yopamiz
  $navLinks.on("click", closeNav);

  // Tashqariga bosilganda yopamiz
  $document.on("click", function (event) {
    if (!$nav.hasClass("is-open")) return;

    // Bosilgan joy na menyu ichida, na tugmada bo'lsa — yopamiz
    if (!$(event.target).closest("#primaryNav, #navToggle").length) {
      closeNav();
    }
  });

  // Katta ekranga o'tilganda menyuni yopamiz
  $window.on("resize", function () {
    if ($window.width() > 900) {
      closeNav();
    }
  });

  /* -------------------------------------------------------
     3. HEADER, "YUQORIGA QAYTISH", AKTIV HAVOLA VA REVEAL
     ------------------------------------------------------- */

  /** Ekranda ko'rinib turgan bo'limga mos menyu havolasini belgilash */
  function updateActiveLink() {
    // Ekran balandligining 45% chizig'ini nazorat nuqtasi qilib olamiz
    const marker = $window.scrollTop() + $window.height() * 0.45;
    let activeId = "bosh-sahifa";

    $sections.each(function () {
      if ($(this).offset().top <= marker) {
        activeId = $(this).attr("id");
      }
    });

    $navLinks.each(function () {
      const $link = $(this);
      const isActive = $link.attr("href") === "#" + activeId;

      $link.toggleClass("is-active", isActive);

      // Ekran o'quvchilar uchun joriy bo'limni belgilaymiz
      if (isActive) {
        $link.attr("aria-current", "location");
      } else {
        $link.removeAttr("aria-current");
      }
    });
  }

  /** Ekranga kirgan elementlarga is-visible klassini beramiz */
  function checkReveal() {
    if (prefersReducedMotion) return;

    const viewportBottom = $window.scrollTop() + $window.height();

    $revealElements.each(function () {
      const $element = $(this);

      if ($element.hasClass("is-visible")) return;

      if ($element.offset().top < viewportBottom - 40) {
        $element.removeClass("is-hidden").addClass("is-visible");
      } else {
        $element.addClass("is-hidden");
      }
    });
  }

  /** Aylantirish paytida barcha holatlarni bir joyda yangilaymiz */
  function handleScroll() {
    const scrollTop = $window.scrollTop();

    $header.toggleClass("is-scrolled", scrollTop > 20);
    $backToTop.toggleClass("is-visible", scrollTop > 500);

    updateActiveLink();
    checkReveal();
  }

  $window.on("scroll", handleScroll);

  // "Yuqoriga qaytish" tugmasi — jQuery animate() bilan
  $backToTop.on("click", function () {
    $("html, body").animate(
      { scrollTop: 0 },
      prefersReducedMotion ? 0 : 500
    );
  });

  // Reveal animatsiyasi uchun navbat bilan chiqish kechikishlari
  if (prefersReducedMotion) {
    $revealElements.addClass("is-visible");
  } else {
    const groupCounters = new Map();

    $revealElements.each(function (index, element) {
      const parent = element.parentElement;
      const count = groupCounters.get(parent) || 0;

      $(element).css("transition-delay", Math.min(count * 90, 360) + "ms");
      groupCounters.set(parent, count + 1);
    });
  }

  /* -------------------------------------------------------
     4. STATISTIKA — jQuery .animate() yordamida sanash
     ------------------------------------------------------- */

  $counters.each(function () {
    const $counter = $(this);
    const target = Number($counter.data("count"));

    if (prefersReducedMotion) {
      $counter.text(target);
      return;
    }

    $counter.text("0");

    // Oddiy obyektni animate qilib, sonning o'zgarishini olamiz
    $({ value: 0 }).animate(
      { value: target },
      {
        duration: 1400,
        easing: "easeOutCubic",
        step: function (now) {
          $counter.text(Math.round(now));
        },
      }
    );
  });

  /* -------------------------------------------------------
     5. BUYUK SIYMOLAR MODALI
     ------------------------------------------------------- */

  // Shaxslar haqidagi ma'lumotlar
  const people = {
    temur: {
      name: "Amir Temur",
      years: "1336–1405",
      role: "Buyuk sarkarda va davlat arbobi",
      text: "Amir Temur 1336-yilda Kesh (hozirgi Shahrisabz) yaqinida tug'ilgan. U 1370-yilda markazlashgan davlatga asos solgan va Samarqandni poytaxt qilgan. Temur o'z davlatini kuchli armiya va adolatli boshqaruv asosida mustahkamlagan. U ilm-fan va madaniyat homiysi bo'lib, Samarqandda ko'plab inshootlar qurdirgan.",
      facts: [
        "1370-yilda markazlashgan davlatga asos soldi",
        "Samarqandni davlat poytaxtiga aylantirdi",
        'Harbiy san\'at va davlat boshqaruvi haqida "Temur tuzuklari" meros qoldirdi',
        'Oqsaroy, Bibixonim masjidi kabi obidalar uning nomi bilan bog\'liq',
      ],
    },
    xorazmiy: {
      name: "Muhammad al-Xorazmiy",
      years: "783–850",
      role: "Buyuk matematik va astronom",
      text: "Al-Xorazmiy Xorazmda tug'ilgan, Bag'doddagi \"Bayt al-hikma\" (Donishmandlar uyi)da faoliyat yuritgan. U algebra faniga asos solgan va o'nlik sanoq tizimini rivojlantirgan. Uning asarlari asrlar davomida Yevropa va Sharq universitetlarida darslik sifatida qo'llanilgan.",
      facts: [
        '"Al-jabr val-muqobala" asari orqali algebra faniga asos soldi',
        '"Algoritm" atamasi uning ismi lotinchalashtirilishidan kelib chiqqan',
        "O'nlik sanoq tizimini targ'ib qilgan",
        "Astronomiya va geografiya bo'yicha ham muhim asarlar yozgan",
      ],
    },
    ibnsino: {
      name: "Abu Ali ibn Sino",
      years: "980–1037",
      role: "Qomusiy olim va tabib",
      text: "Ibn Sino Buxoro yaqinidagi Afshona qishlog'ida tug'ilgan. U tibbiyot, falsafa, matematika va tabiiy fanlar bo'yicha 400 dan ortiq asar yozgan. Uning \"Tib qonunlari\" asari 600 yildan ortiq vaqt davomida Sharq va G'arb tibbiyotida asosiy qo'llanma bo'lib xizmat qilgan.",
      facts: [
        '"Tib qonunlari" asari jahon tibbiyotining nodir yodgorligi',
        'Falsafa bo\'yicha "Kitob ash-shifo" asarini yozgan',
        "Kasalliklarni tashxislash va davolash usullarini tizimlashtirgan",
        'Yevropada "Avitsenna" nomi bilan mashhur',
      ],
    },
    ulugbek: {
      name: "Mirzo Ulug'bek",
      years: "1394–1449",
      role: "Astronom, matematik va hukmdor",
      text: "Mirzo Ulug'bek — Amir Temurning nabirasi, Temuriylar davlatining hukmdori va buyuk olimi. U Samarqandda 1420-yillarda rasadxona qurdirgan. Rasadxonada yulduzlarning joylashuvi aniqlanib, o'sha davr uchun juda aniq astronomik jadvallar tuzilgan.",
      facts: [
        "Samarqandda o'z davrining eng yirik rasadxonasini qurdirgan",
        '"Ziji jadidi Ko\'ragoniy" astronomik jadvalini tuzgan',
        "1018 ta yulduzning joylashuvini aniqlagan",
        "Registon majmuasidagi Ulug'bek madrasasi asoschisi",
      ],
    },
  };

  let lastFocusedElement = null;

  /** Modalni ma'lum bir shaxs ma'lumotlari bilan ochish */
  function openModal(personKey) {
    const person = people[personKey];
    if (!person) return;

    $modalName.text(person.name);
    $modalYears.text(person.years);
    $modalRole.text(person.role);
    $modalText.text(person.text);

    // Faktlar ro'yxatini jQuery bilan yangidan yaratamiz
    $modalFacts.empty();
    $.each(person.facts, function (index, fact) {
      $("<li>").text(fact).appendTo($modalFacts);
    });

    // Fokusni eslab qolamiz (yopilganda qaytarish uchun)
    lastFocusedElement = document.activeElement;

    $modal.addClass("is-open").attr("aria-hidden", "false");
    $("body").addClass("modal-open");

    // Modal avval ko'rinadigan bo'lishi kerak, keyin fokus beramiz
    requestAnimationFrame(function () {
      $modalClose.trigger("focus");
    });
  }

  /** Modalni yopish */
  function closeModal() {
    $modal.removeClass("is-open").attr("aria-hidden", "true");
    $("body").removeClass("modal-open");

    if (lastFocusedElement) {
      lastFocusedElement.focus();
    }
  }

  // "Batafsil ma'lumot" tugmalari
  $("[data-person]").on("click", function () {
    openModal($(this).data("person"));
  });

  // Yopish tugmasi va fon qatlami
  $modal.find("#modalClose, [data-close-modal]").on("click", closeModal);

  // Tab tugmasi bilan fokusni modal ichida ushlab turish
  $modal.on("keydown", function (event) {
    if (event.key !== "Tab") return;

    const $focusable = $modal
      .find('button, [href], input, select, textarea, [tabindex]:not([tabindex="-1"])')
      .filter(function () {
        return !this.disabled;
      });

    if (!$focusable.length) return;

    const first = $focusable[0];
    const last = $focusable[$focusable.length - 1];

    if (event.shiftKey && document.activeElement === first) {
      event.preventDefault();
      $(last).trigger("focus");
    } else if (!event.shiftKey && document.activeElement === last) {
      event.preventDefault();
      $(first).trigger("focus");
    }
  });

  // Escape: menyuni va modalni yopish
  $document.on("keydown", function (event) {
    if (event.key === "Escape") {
      closeNav();

      if ($modal.hasClass("is-open")) {
        closeModal();
      }
    }
  });

  /* -------------------------------------------------------
     6. INTERAKTIV TEST — jQuery bilan
     ------------------------------------------------------- */

  const quizData = [
    {
      question: "Amir Temur qaysi shaharda tug'ilgan?",
      options: ["Buxoro", "Shahrisabz (Kesh)", "Samarqand", "Xiva"],
      correct: 1,
      explanation:
        "Amir Temur 1336-yilda hozirgi Shahrisabz yaqinidagi Kesh qishlog'ida tug'ilgan.",
    },
    {
      question: '"Al-jabr val-muqobala" asari muallifi kim?',
      options: ["Ibn Sino", "Mirzo Ulug'bek", "Al-Xorazmiy", "Al-Beruniy"],
      correct: 2,
      explanation:
        "Bu asar Al-Xorazmiy qalamiga mansub bo'lib, algebra fanining rivojiga asos soldi.",
    },
    {
      question: "Mirzo Ulug'bek qaysi shaharda rasadxona qurdirgan?",
      options: ["Buxoro", "Samarqand", "Xiva", "Shahrisabz"],
      correct: 1,
      explanation:
        "Mirzo Ulug'bek Samarqandda o'z davrining eng yirik rasadxonalaridan birini qurdirgan.",
    },
    {
      question: '"Tib qonunlari" asari kimga tegishli?',
      options: ["Al-Xorazmiy", "Ibn Sino", "Amir Temur", "Mirzo Ulug'bek"],
      correct: 1,
      explanation:
        '"Tib qonunlari" Ibn Sino tomonidan yozilgan va asrlar davomida tibbiyotda qo\'llanma bo\'lgan.',
    },
    {
      question: "O'zbekiston qachon mustaqillikka erishgan?",
      options: [
        "1989-yil 21-oktabr",
        "1990-yil 24-mart",
        "1991-yil 1-sentabr",
        "1991-yil 8-dekabr",
      ],
      correct: 2,
      explanation:
        "1991-yil 1-sentabrda O'zbekiston Respublikasi mustaqilligi e'lon qilindi.",
    },
  ];

  let currentQuestion = 0;
  let score = 0;
  let hasAnswered = false;

  /** Joriy savolni ekranga chiqarish */
  function renderQuestion() {
    hasAnswered = false;

    const item = quizData[currentQuestion];

    $quizProgress.text(`Savol ${currentQuestion + 1} / ${quizData.length}`);
    $quizScore.text(score);
    $quizBar.css(
      "width",
      ((currentQuestion + 1) / quizData.length) * 100 + "%"
    );
    $quizProgressBar.attr("aria-valuenow", String(currentQuestion + 1));

    $quizNext.parent().prop("hidden", false);
    $quizNext
      .prop("hidden", false)
      .prop("disabled", true)
      .text(
        currentQuestion === quizData.length - 1
          ? "Natijani ko'rish"
          : "Keyingi savol"
      );

    // Javob tugmalarini jQuery bilan yaratamiz
    let optionsHtml = "";

    $.each(item.options, function (index, option) {
      optionsHtml +=
        '<button class="quiz-option" type="button" data-index="' +
        index +
        '">' +
        '<span class="quiz-option__letter">' +
        String.fromCharCode(65 + index) +
        "</span>" +
        '<span class="quiz-option__text">' +
        option +
        "</span>" +
        "</button>";
    });

    $quizBody.html(
      '<p class="quiz__question">' +
        item.question +
        "</p>" +
        '<div class="quiz__options" role="group" aria-label="Javob variantlari">' +
        optionsHtml +
        "</div>" +
        '<div class="quiz__explanation" id="quizExplanation" aria-live="polite"></div>'
    );
  }

  /** Tanlangan javobni tekshirish */
  function handleAnswer(selectedIndex) {
    if (hasAnswered) return;
    hasAnswered = true;

    const item = quizData[currentQuestion];

    $quizBody.find(".quiz-option").each(function () {
      const $button = $(this);
      const index = Number($button.data("index"));

      $button.prop("disabled", true);

      // To'g'ri javobni har doim yashil ko'rsatamiz
      if (index === item.correct) {
        $button.addClass("is-correct");
      }

      // Foydalanuvchi xato tanlasa — qizil
      if (index === selectedIndex && selectedIndex !== item.correct) {
        $button.addClass("is-wrong");
      }
    });

    if (selectedIndex === item.correct) {
      score += 1;
      $quizScore.text(score);
    }

    $quizBody
      .find("#quizExplanation")
      .text(item.explanation)
      .addClass("is-visible");

    $quizNext.prop("disabled", false);

    // Klaviatura bilan ishlash uchun fokusni keyingi tugmaga o'tkazamiz
    if ($quizNext[0]) {
      $quizNext[0].focus({ preventScroll: true });
    }
  }

  /** Yakuniy natijani ko'rsatish */
  function showResult() {
    const total = quizData.length;
    const percent = Math.round((score / total) * 100);

    let message;
    let icon;

    if (score === total) {
      icon = "🏆";
      message =
        "Ajoyib natija! Siz O'zbekiston tarixini mukammal bilasiz. Shu tarzda davom eting!";
    } else if (score >= Math.ceil(total * 0.8)) {
      icon = "🎉";
      message =
        "Yaxshi natija! Bilimingizni yanada mustahkamlash uchun davrlar bo'limini yana bir bor ko'rib chiqing.";
    } else if (score >= Math.ceil(total * 0.6)) {
      icon = "📘";
      message =
        "Qoniqarli natija. Ba'zi mavzularni qayta o'qib chiqish tavsiya etiladi.";
    } else {
      icon = "💡";
      message =
        "Tarixni o'rganishni davom ettiring! Sahifadagi bo'limlar va obidalar haqidagi ma'lumotlar sizga yordam beradi.";
    }

    $quizProgress.text("Test yakunlandi");
    $quizBar.css("width", "100%");
    $quizNext.prop("hidden", true);
    $quizNext.parent().prop("hidden", true);
    $quizProgressBar.attr("aria-valuenow", String(total));

    $quizBody.html(
      '<div class="quiz__result">' +
        '<div class="quiz__result-icon" aria-hidden="true">' + icon + "</div>" +
        '<p class="quiz__result-score"><strong>' + score + "</strong> / " + total + "</p>" +
        '<p class="quiz__result-percent">To\'g\'ri javoblar: ' + percent + "%</p>" +
        "<h3>" + (score === total ? "Mukammal natija!" : "Test yakunlandi") + "</h3>" +
        '<p class="quiz__result-message">' + message + "</p>" +
        '<button class="btn btn--gold" type="button" id="quizRestart">Testni qayta boshlash</button>' +
        "</div>"
    );

    const restartButton = $quizBody.find("#quizRestart")[0];
    if (restartButton) {
      restartButton.focus({ preventScroll: true });
    }
  }

  /** Testni qaytadan boshlash */
  function restartQuiz() {
    currentQuestion = 0;
    score = 0;
    $quizScore.text("0");
    $quizNext.parent().prop("hidden", false);
    renderQuestion();
  }

  // Delegatsiya: yangi yaratilgan tugmalar ham ishlaydi
  $quizBody.on("click", ".quiz-option", function () {
    handleAnswer(Number($(this).data("index")));
  });

  $quizBody.on("click", "#quizRestart", restartQuiz);

  $quizNext.on("click", function () {
    if (!hasAnswered) return;

    if (currentQuestion < quizData.length - 1) {
      currentQuestion += 1;
      renderQuestion();
    } else {
      showResult();
    }
  });

  // Birinchi savolni chiqaramiz
  renderQuestion();

  /* -------------------------------------------------------
     7. ALOQA FORMASI
     ------------------------------------------------------- */

  $("#contactForm").on("submit", function (event) {
    event.preventDefault();

    // Brauzerning o'z validatsiyasi
    if (!this.checkValidity()) {
      this.reportValidity();
      return;
    }

    const name = $("#ism").val().trim();

    $("#formStatus")
      .text(
        `Rahmat, ${name}! Xabaringiz muvaffaqiyatli qabul qilindi. Tez orada javob beramiz.`
      )
      .addClass("is-success");

    this.reset();
  });

  /* -------------------------------------------------------
     8. FOOTER YILI
     ------------------------------------------------------- */

  $("#currentYear").text(new Date().getFullYear());

  // Sahifa yuklanganda barcha holatlarni bir marta hisoblaymiz
  handleScroll();
});
