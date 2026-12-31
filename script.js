/* =========================================================
   O'ZBEKISTON TARIXI — TA'LIM PORTALI
   script.js — interaktiv kodlar (jQuery)

   Yangilanishlar (mustaqil ta'lim talablari):
   - jQuery ulanishi tekshiriladi (CDN + lokal fallback)
   - Aloqa formasi AJAX orqali serverga yuboriladi va bazaga yoziladi
   - Test savollari bazadan (API) yuklanadi
   - Test natijasi serverga saqlanadi (natijalar tarixi)
   ========================================================= */

"use strict";

// jQuery kutubxonasi yuklanganini tekshirish
if (!window.jQuery) {
  document.addEventListener("DOMContentLoaded", function () {
    var warning = document.createElement("div");
    warning.style.cssText =
      "background:#fff3cd;color:#7a5b00;padding:14px 16px;margin:12px;border:1px solid #ffe69c;border-radius:8px;font:16px/1.5 Arial,sans-serif;";
    warning.textContent =
      "Xatolik: jQuery kutubxonasi yuklanmadi. Internetni tekshiring yoki assets/js/jquery.min.js faylini joylang.";
    document.body.insertBefore(warning, document.body.firstChild);

    var yearEl = document.getElementById("currentYear");
    if (yearEl) yearEl.textContent = new Date().getFullYear();
  });
} else {
  $(function () {
    /* -------------------------------------------------------
       1. SOZLAMALAR
       ------------------------------------------------------- */
    var prefersReducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

    $.easing.easeOutCubic = function (p) {
      return 1 - Math.pow(1 - p, 3);
    };

    var $window = $(window);
    var $document = $(document);
    var $header = $("#siteHeader");
    var $backToTop = $("#backToTop");
    var $navToggle = $("#navToggle");
    var $nav = $("#primaryNav");
    var $navLinks = $(".nav__link");
    var $sections = $("main section[id]");
    var $revealElements = $(".reveal");
    var $counters = $("[data-count]");

    // Modal
    var $modal = $("#personModal");
    var $modalClose = $("#modalClose");
    var $modalName = $("#modalName");
    var $modalYears = $("#modalYears");
    var $modalRole = $("#modalRole");
    var $modalText = $("#modalText");
    var $modalFacts = $("#modalFacts");

    // Quiz
    var $quizBody = $("#quizBody");
    var $quizNext = $("#quizNext");
    var $quizBar = $("#quizBar");
    var $quizProgress = $("#quizProgressLabel");
    var $quizScore = $("#quizScore");
    var $quizProgressBar = $("#quizProgressBar");
    var $quizName = $("#quizName");

    /* -------------------------------------------------------
       2. MOBIL MENYU
       ------------------------------------------------------- */
    function closeNav() {
      $nav.removeClass("is-open");
      $navToggle.removeClass("is-active").attr("aria-expanded", "false").attr("aria-label", "Menyuni ochish");
    }

    $navToggle.on("click", function () {
      var isOpen = $nav.toggleClass("is-open").hasClass("is-open");
      $navToggle.toggleClass("is-active", isOpen)
        .attr("aria-expanded", String(isOpen))
        .attr("aria-label", isOpen ? "Menyuni yopish" : "Menyuni ochish");
    });

    $navLinks.on("click", closeNav);

    $document.on("click", function (event) {
      if (!$nav.hasClass("is-open")) return;
      if (!$(event.target).closest("#primaryNav, #navToggle").length) closeNav();
    });

    $window.on("resize", function () {
      if ($window.width() > 900) closeNav();
    });

    /* -------------------------------------------------------
       3. SCROLL: header, aktiv havola, reveal
       ------------------------------------------------------- */
    function updateActiveLink() {
      var marker = $window.scrollTop() + $window.height() * 0.45;
      var activeId = "bosh-sahifa";
      $sections.each(function () {
        if ($(this).offset().top <= marker) activeId = $(this).attr("id");
      });
      $navLinks.each(function () {
        var $link = $(this);
        var isActive = $link.attr("href") === "#" + activeId;
        $link.toggleClass("is-active", isActive);
        if (isActive) $link.attr("aria-current", "location");
        else $link.removeAttr("aria-current");
      });
    }

    function checkReveal() {
      if (prefersReducedMotion) return;
      var viewportBottom = $window.scrollTop() + $window.height();
      $revealElements.each(function () {
        var $element = $(this);
        if ($element.hasClass("is-visible")) return;
        if ($element.offset().top < viewportBottom - 40) {
          $element.removeClass("is-hidden").addClass("is-visible");
        } else {
          $element.addClass("is-hidden");
        }
      });
    }

    function handleScroll() {
      var scrollTop = $window.scrollTop();
      $header.toggleClass("is-scrolled", scrollTop > 20);
      $backToTop.toggleClass("is-visible", scrollTop > 500);
      updateActiveLink();
      checkReveal();
    }

    $window.on("scroll", handleScroll);

    $backToTop.on("click", function () {
      $("html, body").animate({ scrollTop: 0 }, prefersReducedMotion ? 0 : 500);
    });

    if (prefersReducedMotion) {
      $revealElements.addClass("is-visible");
    } else {
      var groupCounters = new Map();
      $revealElements.each(function (index, element) {
        var parent = element.parentElement;
        var count = groupCounters.get(parent) || 0;
        $(element).css("transition-delay", Math.min(count * 90, 360) + "ms");
        groupCounters.set(parent, count + 1);
      });
    }

    /* -------------------------------------------------------
       4. STATISTIKA
       ------------------------------------------------------- */
    $counters.each(function () {
      var $counter = $(this);
      var target = Number($counter.data("count"));
      if (prefersReducedMotion) { $counter.text(target); return; }
      $counter.text("0");
      $({ value: 0 }).animate({ value: target }, {
        duration: 1400,
        easing: "easeOutCubic",
        step: function (now) { $counter.text(Math.round(now)); }
      });
    });

    /* -------------------------------------------------------
       5. MODAL (buyuk siymolar)
       ------------------------------------------------------- */
    var people = {
      temur: {
        name: "Amir Temur", years: "1336–1405", role: "Buyuk sarkarda va davlat arbobi",
        text: "Amir Temur 1336-yilda Kesh (hozirgi Shahrisabz) yaqinida tug'ilgan. U 1370-yilda markazlashgan davlatga asos solgan va Samarqandni poytaxt qilgan. Temur o'z davlatini kuchli armiya va adolatli boshqaruv asosida mustahkamlagan. U ilm-fan va madaniyat homiysi bo'lib, Samarqandda ko'plab inshootlar qurdirgan.",
        facts: ["1370-yilda markazlashgan davlatga asos soldi", "Samarqandni davlat poytaxtiga aylantirdi", "Harbiy san'at va davlat boshqaruvi haqida \"Temur tuzuklari\" meros qoldirdi", "Oqsaroy, Bibixonim masjidi kabi obidalar uning nomi bilan bog'liq"]
      },
      xorazmiy: {
        name: "Muhammad al-Xorazmiy", years: "783–850", role: "Buyuk matematik va astronom",
        text: "Al-Xorazmiy Xorazmda tug'ilgan, Bag'doddagi \"Bayt al-hikma\" (Donishmandlar uyi)da faoliyat yuritgan. U algebra faniga asos solgan va o'nlik sanoq tizimini rivojlantirgan. Uning asarlari asrlar davomida Yevropa va Sharq universitetlarida darslik sifatida qo'llanilgan.",
        facts: ["\"Al-jabr val-muqobala\" asari orqali algebra faniga asos soldi", "\"Algoritm\" atamasi uning ismi lotinchalashtirilishidan kelib chiqqan", "O'nlik sanoq tizimini targ'ib qilgan", "Astronomiya va geografiya bo'yicha ham muhim asarlar yozgan"]
      },
      ibnsino: {
        name: "Abu Ali ibn Sino", years: "980–1037", role: "Qomusiy olim va tabib",
        text: "Ibn Sino Buxoro yaqinidagi Afshona qishlog'ida tug'ilgan. U tibbiyot, falsafa, matematika va tabiiy fanlar bo'yicha 400 dan ortiq asar yozgan. Uning \"Tib qonunlari\" asari 600 yildan ortiq vaqt davomida Sharq va G'arb tibbiyotida asosiy qo'llanma bo'lib xizmat qilgan.",
        facts: ["\"Tib qonunlari\" asari jahon tibbiyotining nodir yodgorligi", "Falsafa bo'yicha \"Kitob ash-shifo\" asarini yozgan", "Kasalliklarni tashxislash va davolash usullarini tizimlashtirgan", "Yevropada \"Avitsenna\" nomi bilan mashhur"]
      },
      ulugbek: {
        name: "Mirzo Ulug'bek", years: "1394–1449", role: "Astronom, matematik va hukmdor",
        text: "Mirzo Ulug'bek — Amir Temurning nabirasi, Temuriylar davlatining hukmdori va buyuk olimi. U Samarqandda 1420-yillarda rasadxona qurdirgan. Rasadxonada yulduzlarning joylashuvi aniqlanib, o'sha davr uchun juda aniq astronomik jadvallar tuzilgan.",
        facts: ["Samarqandda o'z davrining eng yirik rasadxonasini qurdirgan", "\"Ziji jadidi Ko'ragoniy\" astronomik jadvalini tuzgan", "1018 ta yulduzning joylashuvini aniqlagan", "Registon majmuasidagi Ulug'bek madrasasi asoschisi"]
      }
    };

    var lastFocusedElement = null;

    function openModal(personKey) {
      var person = people[personKey];
      if (!person) return;
      $modalName.text(person.name);
      $modalYears.text(person.years);
      $modalRole.text(person.role);
      $modalText.text(person.text);
      $modalFacts.empty();
      $.each(person.facts, function (index, fact) { $("<li>").text(fact).appendTo($modalFacts); });
      lastFocusedElement = document.activeElement;
      $modal.addClass("is-open").attr("aria-hidden", "false");
      $("body").addClass("modal-open");
      requestAnimationFrame(function () { $modalClose.trigger("focus"); });
    }

    function closeModal() {
      $modal.removeClass("is-open").attr("aria-hidden", "true");
      $("body").removeClass("modal-open");
      if (lastFocusedElement) lastFocusedElement.focus();
    }

    $("[data-person]").on("click", function () { openModal($(this).data("person")); });
    $modal.find("#modalClose, [data-close-modal]").on("click", closeModal);

    $modal.on("keydown", function (event) {
      if (event.key !== "Tab") return;
      var $focusable = $modal.find('button, [href], input, select, textarea, [tabindex]:not([tabindex="-1"])')
        .filter(function () { return !this.disabled; });
      if (!$focusable.length) return;
      var first = $focusable[0];
      var last = $focusable[$focusable.length - 1];
      if (event.shiftKey && document.activeElement === first) { event.preventDefault(); $(last).trigger("focus"); }
      else if (!event.shiftKey && document.activeElement === last) { event.preventDefault(); $(first).trigger("focus"); }
    });

    $document.on("keydown", function (event) {
      if (event.key === "Escape") { closeNav(); if ($modal.hasClass("is-open")) closeModal(); }
    });

    /* -------------------------------------------------------
       6. TEST (quiz) — savollar API dan, natija API ga saqlanadi
       ------------------------------------------------------- */
    var defaultQuizData = [
      { id: 1, question: "Amir Temur qaysi shaharda tug'ilgan?", options: [{id:1,text:"Buxoro"},{id:2,text:"Shahrisabz (Kesh)"},{id:3,text:"Samarqand"},{id:4,text:"Xiva"}], correctId: 2, explanation: "Amir Temur 1336-yilda hozirgi Shahrisabz yaqinidagi Kesh qishlog'ida tug'ilgan." },
      { id: 2, question: '"Al-jabr val-muqobala" asari muallifi kim?', options: [{id:5,text:"Ibn Sino"},{id:6,text:"Mirzo Ulug'bek"},{id:7,text:"Al-Xorazmiy"},{id:8,text:"Al-Beruniy"}], correctId: 7, explanation: "Bu asar Al-Xorazmiy qalamiga mansub bo'lib, algebra fanining rivojiga asos soldi." },
      { id: 3, question: "Mirzo Ulug'bek qaysi shaharda rasadxona qurdirgan?", options: [{id:9,text:"Buxoro"},{id:10,text:"Samarqand"},{id:11,text:"Xiva"},{id:12,text:"Shahrisabz"}], correctId: 10, explanation: "Mirzo Ulug'bek Samarqandda o'z davrining eng yirik rasadxonalaridan birini qurdirgan." },
      { id: 4, question: '"Tib qonunlari" asari kimga tegishli?', options: [{id:13,text:"Al-Xorazmiy"},{id:14,text:"Ibn Sino"},{id:15,text:"Amir Temur"},{id:16,text:"Mirzo Ulug'bek"}], correctId: 14, explanation: '"Tib qonunlari" Ibn Sino tomonidan yozilgan va asrlar davomida tibbiyotda qo\'llanma bo\'lgan.' },
      { id: 5, question: "O'zbekiston qachon mustaqillikka erishgan?", options: [{id:17,text:"1989-yil 21-oktabr"},{id:18,text:"1990-yil 24-mart"},{id:19,text:"1991-yil 1-sentabr"},{id:20,text:"1991-yil 8-dekabr"}], correctId: 19, explanation: "1991-yil 1-sentabrda O'zbekiston Respublikasi mustaqilligi e'lon qilindi." }
    ];

    var quizData = [];
    var currentQuestion = 0;
    var score = 0;
    var hasAnswered = false;
    var userAnswers = {}; // question_id => option_id
    var resultSaved = false;

    function normalizeQuestions(raw) {
      // API format: {id, question, explanation, options:[{id,text}]}
      return $.map(raw, function (q) {
        return {
          id: q.id,
          question: q.question,
          explanation: q.explanation || "",
          options: $.map(q.options || [], function (o) { return { id: o.id, text: o.text }; }),
          correctId: q.correct_option_id || null // server javobni bermaydi; tekshiruv serverda
        };
      });
    }

    function renderQuestion() {
      hasAnswered = false;
      var item = quizData[currentQuestion];
      if (!item) return;

      $quizProgress.text("Savol " + (currentQuestion + 1) + " / " + quizData.length);
      $quizScore.text(score);
      $quizBar.css("width", (((currentQuestion + 1) / quizData.length) * 100) + "%");
      $quizProgressBar.attr("aria-valuenow", String(currentQuestion + 1));
      $quizProgressBar.attr("aria-valuemax", String(quizData.length));

      $quizNext.parent().prop("hidden", false);
      $quizNext.prop("hidden", false).prop("disabled", true)
        .text(currentQuestion === quizData.length - 1 ? "Natijani ko'rish" : "Keyingi savol");

      var optionsHtml = "";
      $.each(item.options, function (index, option) {
        optionsHtml +=
          '<button class="quiz-option" type="button" data-option-id="' + option.id + '">' +
            '<span class="quiz-option__letter">' + String.fromCharCode(65 + index) + "</span>" +
            '<span class="quiz-option__text">' + $("<div>").text(option.text).html() + "</span>" +
          "</button>";
      });

      $quizBody.html(
        '<p class="quiz__question">' + $("<div>").text(item.question).html() + "</p>" +
        '<div class="quiz__options" role="group" aria-label="Javob variantlari">' + optionsHtml + "</div>" +
        '<div class="quiz__explanation" id="quizExplanation" aria-live="polite"></div>'
      );
    }

    function handleAnswer(selectedOptionId) {
      if (hasAnswered) return;
      hasAnswered = true;

      var item = quizData[currentQuestion];
      userAnswers[item.id] = selectedOptionId;

      // To'g'ri javobni bilish: agar API dan kelgan bo'lsa server tekshiradi, lekin UI uchun
      // default ma'lumotda correctId bor. API rejimida correctId yo'q - shunda server javobidan foydalanamiz.
      var correctId = item.correctId;

      // Agar correctId yo'q (serverdan kelgan savollar), javobni serverga yuborib aniqlaymiz (yakunda)
      // Lekin foydalanuvchi tajribasi uchun: server tekshiruvini bitta so'rovda yakunda qilamiz.
      // Shu yerda lokal tekshiruv faqat defaultQuizData uchun ishlaydi.
      if (correctId) {
        markOptions(selectedOptionId, correctId);
        if (selectedOptionId === correctId) {
          score += 1;
          $quizScore.text(score);
        }
        showExplanation(item.explanation);
      } else {
        // Server rejimi: javobni darhol tekshirish uchun mini-so'rov yuborish o'rniga,
        // yakunda server hisoblaydi. Hozir tanlovni belgilaymiz va izohni ko'rsatamiz.
        $quizBody.find(".quiz-option").each(function () {
          var $btn = $(this);
          $btn.prop("disabled", true);
          if (Number($btn.data("option-id")) === selectedOptionId) {
            $btn.addClass("is-selected");
          }
        });
        showExplanation(item.explanation + " (Yakuniy ball server tomonidan hisoblanadi.)");
      }

      $quizNext.prop("disabled", false);
      if ($quizNext[0]) $quizNext[0].focus({ preventScroll: true });
    }

    function markOptions(selectedOptionId, correctId) {
      $quizBody.find(".quiz-option").each(function () {
        var $button = $(this);
        var optionId = Number($button.data("option-id"));
        $button.prop("disabled", true);
        if (optionId === correctId) $button.addClass("is-correct");
        if (optionId === selectedOptionId && selectedOptionId !== correctId) $button.addClass("is-wrong");
      });
    }

    function showExplanation(text) {
      $quizBody.find("#quizExplanation").text(text).addClass("is-visible");
    }

    function showResult(finalScore, total, percent, fromServer) {
      var icon, message;
      if (finalScore === total) { icon = "🏆"; message = "Ajoyib natija! Siz O'zbekiston tarixini mukammal bilasiz."; }
      else if (finalScore >= Math.ceil(total * 0.8)) { icon = "🎉"; message = "Yaxshi natija! Bilimingizni yanada mustahkamlash uchun bo'limlarni qayta ko'ring."; }
      else if (finalScore >= Math.ceil(total * 0.6)) { icon = "📘"; message = "Qoniqarli natija. Ba'zi mavzularni qayta o'qib chiqish tavsiya etiladi."; }
      else { icon = "💡"; message = "Tarixni o'rganishni davom ettiring! Sahifadagi bo'limlar sizga yordam beradi."; }

      var savedNote = fromServer
        ? '<p class="muted" style="margin-top:10px;color:#2f855a;">Natija bazaga saqlandi.</p>'
        : '<p class="muted" style="margin-top:10px;color:#b45309;">Natija faqat shu sahifada ko\'rsatildi (serverga ulanilmadi).</p>';

      $quizProgress.text("Test yakunlandi");
      $quizBar.css("width", "100%");
      $quizNext.prop("hidden", true);
      $quizNext.parent().prop("hidden", true);
      $quizProgressBar.attr("aria-valuenow", String(total));

      $quizBody.html(
        '<div class="quiz__result">' +
          '<div class="quiz__result-icon" aria-hidden="true">' + icon + "</div>" +
          '<p class="quiz__result-score"><strong>' + finalScore + "</strong> / " + total + "</p>" +
          '<p class="quiz__result-percent">To\'g\'ri javoblar: ' + percent + "%</p>" +
          "<h3>" + (finalScore === total ? "Mukammal natija!" : "Test yakunlandi") + "</h3>" +
          '<p class="quiz__result-message">' + message + "</p>" +
          savedNote +
          '<button class="btn btn--gold" type="button" id="quizRestart" style="margin-top:14px;">Testni qayta boshlash</button>' +
        "</div>"
      );
      var restartButton = $quizBody.find("#quizRestart")[0];
      if (restartButton) restartButton.focus({ preventScroll: true });
    }

    function finishQuiz() {
      var total = quizData.length;
      var fullName = $.trim($quizName.val()) || "Anonim foydalanuvchi";

      // Agar default (lokal) savollar bo'lsa - lokal hisoblangan score
      var isLocal = quizData.length && quizData[0].correctId;
      if (isLocal) {
        var percent = Math.round((score / total) * 100);
        // Baribir serverga saqlashga urinib ko'ramiz
        saveResultToServer(fullName, userAnswers, score, total, percent);
        return;
      }

      // Server rejimi: javoblarni serverga yuboramiz, server hisoblaydi
      $quizBody.html('<p class="quiz__question">Natija hisoblanmoqda...</p>');
      $.ajax({
        url: "api/quiz_result.php",
        method: "POST",
        contentType: "application/json; charset=utf-8",
        data: JSON.stringify({ full_name: fullName, answers: userAnswers }),
        dataType: "json"
      }).done(function (res) {
        if (res && res.ok) {
          score = res.score;
          $quizScore.text(score);
          // Agar server correct_option_id qaytargan bo'lsa, oxirgi ko'rsatishda ishlatish mumkin
          showResult(res.score, res.total, res.percent, true);
        } else {
          var msg = (res && res.errors && res.errors.join(" ")) || "Natijani saqlashda xatolik.";
          $quizBody.html('<p class="quiz__question" style="color:#b91c1c;">' + $("<div>").text(msg).html() + '</p><button class="btn btn--gold" type="button" id="quizRestart">Qayta urinish</button>');
        }
      }).fail(function () {
        // Server yo'q (masalan statik ochilgan) - lokal hisoblab ko'rsatamiz
        var localScore = 0;
        // local hisoblash imkonsiz (correctId yo'q), shuning uchun userAnswers sonini ko'rsatmaymiz
        showResult(score, total, total ? Math.round((score / total) * 100) : 0, false);
      });
    }

    function saveResultToServer(fullName, answers, localScore, total, percent) {
      $.ajax({
        url: "api/quiz_result.php",
        method: "POST",
        contentType: "application/json; charset=utf-8",
        data: JSON.stringify({ full_name: fullName, answers: answers }),
        dataType: "json"
      }).done(function (res) {
        if (res && res.ok) {
          showResult(res.score, res.total, res.percent, true);
        } else {
          showResult(localScore, total, percent, false);
        }
      }).fail(function () {
        showResult(localScore, total, percent, false);
      });
    }

    function restartQuiz() {
      currentQuestion = 0;
      score = 0;
      hasAnswered = false;
      userAnswers = {};
      resultSaved = false;
      $quizScore.text("0");
      $quizNext.parent().prop("hidden", false);
      renderQuestion();
    }

    $quizBody.on("click", ".quiz-option", function () {
      handleAnswer(Number($(this).data("option-id")));
    });
    $quizBody.on("click", "#quizRestart", restartQuiz);

    $quizNext.on("click", function () {
      if (!hasAnswered) return;
      if (currentQuestion < quizData.length - 1) {
        currentQuestion += 1;
        renderQuestion();
      } else {
        finishQuiz();
      }
    });

    function loadQuiz() {
      // Avval API dan yuklaymiz; xato bo'lsa default (lokal) savollarga o'tamiz
      $.ajax({
        url: "api/quiz_questions.php",
        method: "GET",
        dataType: "json",
        timeout: 5000
      }).done(function (res) {
        if (res && res.ok && Array.isArray(res.questions) && res.questions.length > 0) {
          // Server savollari: correctId yo'q (server tekshiradi)
          quizData = normalizeQuestions(res.questions);
          // Server rejimida ham UX uchun: to'g'ri javobni ko'rsatish uchun
          // alohida tekshiruv qilmaymiz, lekin izoh bor.
          // Yaxshiroq UX: serverdan correct_option_id olinmaydi (xavfsizlik). 
          // Shuning uchun bu rejimda "javob qabul qilindi" ko'rsatiladi, ball yakunda.
          currentQuestion = 0; score = 0; userAnswers = {};
          renderQuestion();
        } else {
          useDefaultQuiz();
        }
      }).fail(function () {
        useDefaultQuiz();
      });
    }

    function useDefaultQuiz() {
      quizData = defaultQuizData.slice();
      currentQuestion = 0;
      score = 0;
      userAnswers = {};
      renderQuestion();
    }

    // Testni boshlash
    loadQuiz();

    /* -------------------------------------------------------
       7. ALOQA FORMASI — AJAX orqali serverga yuborish
       ------------------------------------------------------- */
    $("#contactForm").on("submit", function (event) {
      event.preventDefault();

      var form = this;
      if (!form.checkValidity()) {
        form.reportValidity();
        return;
      }

      var $status = $("#formStatus");
      var $btn = $("#contactSubmitBtn");
      var payload = {
        full_name: $.trim($("#ism").val()),
        email: $.trim($("#email").val()),
        subject: $.trim($("#mavzu").val()),
        message: $.trim($("#xabar").val())
      };

      // Klient tomonida qo'shimcha tekshiruv
      var errors = [];
      if (payload.full_name.length < 2) errors.push("Ism kamida 2 ta belgidan iborat bo'lsin.");
      if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(payload.email)) errors.push("Email noto'g'ri.");
      if (payload.subject.length < 3) errors.push("Mavzu kamida 3 ta belgidan iborat bo'lsin.");
      if (payload.message.length < 5) errors.push("Xabar kamida 5 ta belgidan iborat bo'lsin.");
      if (errors.length) {
        $status.removeClass("is-success").addClass("is-error").text(errors.join(" "));
        return;
      }

      $btn.prop("disabled", true).text("Yuborilmoqda...");
      $status.removeClass("is-success is-error").text("");

      $.ajax({
        url: "api/contact_submit.php",
        method: "POST",
        contentType: "application/json; charset=utf-8",
        data: JSON.stringify(payload),
        dataType: "json"
      }).done(function (res) {
        if (res && res.ok) {
          $status.removeClass("is-error").addClass("is-success").text(res.message || "Xabaringiz yuborildi.");
          form.reset();
        } else {
          var msg = (res && res.errors && res.errors.join(" ")) || "Xatolik yuz berdi.";
          $status.removeClass("is-success").addClass("is-error").text(msg);
        }
      }).fail(function (xhr) {
        var msg = "Serverga ulanib bo'lmadi. XAMPP/Apache ishga tushganini tekshiring.";
        if (xhr.responseJSON && xhr.responseJSON.errors) {
          msg = xhr.responseJSON.errors.join(" ");
        }
        $status.removeClass("is-success").addClass("is-error").text(msg);
      }).always(function () {
        $btn.prop("disabled", false).text("Xabar yuborish");
      });
    });

    /* -------------------------------------------------------
       8. FOOTER YILI
       ------------------------------------------------------- */
    $("#currentYear").text(new Date().getFullYear());

    // Dastlabki holat
    handleScroll();
  });
}
