<!DOCTYPE html>
<html lang="uz">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="description" content="O'zbekiston tarixi bo'yicha ta'limiy portal: tarixiy davrlar, buyuk siymolar, tarixiy obidalar va interaktiv test." />
  <meta name="theme-color" content="#1a365d" />
  <title>O'zbekiston Tarixi — Ta'lim Portali</title>

  <!-- Google Fonts: Montserrat (sarlavhalar) va Poppins (asosiy matn) -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link
    href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700;800&family=Poppins:wght@300;400;500;600&display=swap"
    rel="stylesheet"
  />

  <!-- Asosiy stil fayli -->
  <link rel="stylesheet" href="style.css" />
</head>

<body>
  <!-- Klaviatura bilan ishlovchilar uchun: to'g'ridan-to'g'ri kontentga o'tish -->
  <a class="skip-link" href="#asosiy">Asosiy kontentga o'tish</a>

  <!-- =========================================================
       HEADER — logotip va navigatsiya menyusi
       ========================================================= -->
  <header class="site-header" id="siteHeader">
    <div class="container header__inner">
      <!-- Logotip -->
      <a class="logo" href="#bosh-sahifa" aria-label="O'zbekiston Tarixi — bosh sahifa">
        <span class="logo__mark" aria-hidden="true">
          <!-- Archa (ravoq) ko'rinishidagi logotip belgisi -->
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
            <path d="M5 21V11a7 7 0 0 1 14 0v10" />
            <path d="M9 21v-6a3 3 0 0 1 6 0v6" />
            <path d="M3 21h18" />
            <path d="M12 4v3" />
          </svg>
        </span>
        <span class="logo__text">
          <strong>O'zbekiston Tarixi</strong>
          <small>Ta'lim portali</small>
        </span>
      </a>

      <!-- Navigatsiya menyusi -->
      <nav class="nav" id="primaryNav" aria-label="Asosiy navigatsiya">
        <ul class="nav__list">
          <li><a class="nav__link is-active" href="#bosh-sahifa" aria-current="location">Bosh sahifa</a></li>
          <li><a class="nav__link" href="#davrlar">Tarixiy davrlar</a></li>
          <li><a class="nav__link" href="#siymolar">Buyuk siymolar</a></li>
          <li><a class="nav__link" href="#obidalar">Tarixiy obidalar</a></li>
          <li><a class="nav__link" href="#test">Test topshirish</a></li>
          <li><a class="nav__link" href="#aloqa">Aloqa</a></li>
        </ul>
      </nav>

      <!-- Mobil menyuni ochish/yopish tugmasi -->
      <button
        class="nav-toggle"
        id="navToggle"
        type="button"
        aria-expanded="false"
        aria-controls="primaryNav"
        aria-label="Menyuni ochish"
      >
        <span class="nav-toggle__bar"></span>
        <span class="nav-toggle__bar"></span>
        <span class="nav-toggle__bar"></span>
      </button>
    </div>
  </header>

  <main id="asosiy">
    <!-- =========================================================
         HERO — asosiy banner
         ========================================================= -->
    <section class="hero" id="bosh-sahifa">
      <div class="container hero__inner">
        <div class="hero__content">
          <p class="hero__eyebrow">Ta'limiy loyiha</p>

          <h1>
            O'zbekiston tarixini
            <span>birga o'rganamiz</span>
          </h1>

          <p class="hero__lead">
            Qadimgi Sog'diyonadan buyuk Temuriylar saltanatigacha, mustaqil
            O'zbekistongacha — ming yillik merosni qulay va qiziqarli shaklda
            o'rganing. Davrlar, buyuk siymolar va obidalar haqida bilim oling,
            so'ngra bilimingizni test orqali sinab ko'ring.
          </p>

          <div class="hero__actions">
            <a class="btn btn--gold" href="#davrlar">
              Tarixni o'rganishni boshlash
              <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M5 12h14M13 6l6 6-6 6" />
              </svg>
            </a>
            <a class="btn btn--ghost" href="#test">Bilimni sinash</a>
          </div>

          <!-- Qisqa statistik ko'rsatkichlar -->
          <div class="hero__stats">
            <div class="stat">
              <strong class="stat__num"><span data-count="3000">3000</span>+</strong>
              <span class="stat__label">Yillik tarix</span>
            </div>
            <div class="stat">
              <strong class="stat__num"><span data-count="4">4</span></strong>
              <span class="stat__label">Tarixiy davr</span>
            </div>
            <div class="stat">
              <strong class="stat__num"><span data-count="4">4</span></strong>
              <span class="stat__label">Buyuk siymo</span>
            </div>
            <div class="stat">
              <strong class="stat__num"><span data-count="5">5</span></strong>
              <span class="stat__label">Test savoli</span>
            </div>
          </div>
        </div>

        <!-- Dekorativ grafik qism -->
        <div class="hero__art" aria-hidden="true">
          <div class="hero__arch">
            <div class="hero__arch-inner">
              <!-- Sharqona geometrik naqsh -->
              <svg class="hero__ornament" viewBox="0 0 200 200" fill="none" stroke="currentColor" stroke-width="1.2">
                <circle cx="100" cy="100" r="82" opacity=".35" />
                <circle cx="100" cy="100" r="62" />
                <rect x="56" y="56" width="88" height="88" />
                <rect x="56" y="56" width="88" height="88" transform="rotate(45 100 100)" />
                <circle cx="100" cy="100" r="14" fill="currentColor" fill-opacity=".25" />
                <path d="M100 18v164M18 100h164" opacity=".5" />
              </svg>
              <p class="hero__arch-caption">
                Samarqand
                <strong>2750 yil</strong>
              </p>
            </div>
          </div>

          <div class="hero__chip hero__chip--top">
            <span>Amir Temur</span>
            <small>1336–1405</small>
          </div>
          <div class="hero__chip hero__chip--bottom">
            <span>Al-Xorazmiy</span>
            <small>783–850</small>
          </div>
        </div>
      </div>
    </section>

    <!-- =========================================================
         TARIXIY DAVRLAR — kartalar
         ========================================================= -->
    <section class="section" id="davrlar">
      <div class="container">
        <div class="section-head reveal">
          <p class="section-head__eyebrow">Tarixiy davrlar</p>
          <h2>Merosimizning to'rt muhim bosqichi</h2>
          <p>
            O'zbekiston hududidagi davlatchilik va madaniyat tarixini to'rt
            asosiy davrga bo'lib o'rganish qulay. Har bir karta — alohida bir
            davrning eng muhim belgilarini ochib beradi.
          </p>
        </div>

        <div class="periods-grid">
          <!-- 1-davr -->
          <article class="period-card reveal">
            <span class="period-card__num" aria-hidden="true">01</span>
            <span class="period-card__icon" aria-hidden="true">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                <path d="M6 21h12M7 21V9h10v12M5 9h14M9 5h6M10 4h4" />
                <path d="M10 21v-4h4v4" />
              </svg>
            </span>
            <span class="period-card__years">Mil. avv. III ming yillik – VIII asr</span>
            <h3>Qadimgi davr</h3>
            <p>
              Sog'diyona va Baqtriya kabi qadimiy davlatlar, Afrosiyob va
              Qo'qon shaharlari, Buyuk Ipak yo'li savdosi hamda ilk yozma
              manbalar shakllangan davr.
            </p>
            <ul class="period-card__tags">
              <li>Sog'diyona</li>
              <li>Baqtriya</li>
              <li>Afrosiyob</li>
            </ul>
          </article>

          <!-- 2-davr -->
          <article class="period-card reveal">
            <span class="period-card__num" aria-hidden="true">02</span>
            <span class="period-card__icon" aria-hidden="true">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                <path d="M3 8l4.5 4L12 5l4.5 7L21 8v9H3z" />
                <path d="M3 20h18" />
              </svg>
            </span>
            <span class="period-card__years">XIV–XV asrlar</span>
            <h3>Amir Temur va Temuriylar davri</h3>
            <p>
              1370-yilda markazlashgan davlat tuzilib, Samarqand ilm-fan va
              madaniyat markaziga aylandi. Bu davr Sharq Uyg'onish davri
              (Renessans) sifatida tarixda qoldi.
            </p>
            <ul class="period-card__tags">
              <li>1370–1507</li>
              <li>Samarqand</li>
              <li>Renessans</li>
            </ul>
          </article>

          <!-- 3-davr -->
          <article class="period-card reveal">
            <span class="period-card__num" aria-hidden="true">03</span>
            <span class="period-card__icon" aria-hidden="true">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                <path d="M4 21V12a8 8 0 0 1 16 0v9" />
                <path d="M9 21v-6a3 3 0 0 1 6 0v6" />
                <path d="M2 21h20" />
                <path d="M12 4v2" />
              </svg>
            </span>
            <span class="period-card__years">XVI–XIX asrlar</span>
            <h3>Xonliklar davri</h3>
            <p>
              Buxoro, Xiva va Qo'qon xonliklari o'zaro savdo, hunarmandchilik
              va madaniy aloqalarni rivojlantirdi. Bu davrda me'morchilik va
              qo'lyozma san'ati yuksaldi.
            </p>
            <ul class="period-card__tags">
              <li>Buxoro</li>
              <li>Xiva</li>
              <li>Qo'qon</li>
            </ul>
          </article>

          <!-- 4-davr -->
          <article class="period-card reveal">
            <span class="period-card__num" aria-hidden="true">04</span>
            <span class="period-card__icon" aria-hidden="true">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                <path d="M6 21V4" />
                <path d="M6 5h12l-2 4 2 4H6" />
                <path d="M4 21h8" />
              </svg>
            </span>
            <span class="period-card__years">XX asr – hozirgi kun</span>
            <h3>Zamonaviy O'zbekiston tarixi</h3>
            <p>
              1991-yil 1-sentabrda mustaqillik e'lon qilindi. Yangi davrda
              davlat suvereniteti mustahkamlanib, iqtisodiy va ijtimoiy
              islohotlar amalga oshirildi.
            </p>
            <ul class="period-card__tags">
              <li>Mustaqillik</li>
              <li>1991</li>
              <li>Yangilanish</li>
            </ul>
          </article>
        </div>
      </div>
    </section>

    <!-- =========================================================
         BUYUK SIYMOLAR — interaktiv kartalar (modal bilan)
         ========================================================= -->
    <section class="section section--alt" id="siymolar">
      <div class="container">
        <div class="section-head reveal">
          <p class="section-head__eyebrow">Buyuk siymolar</p>
          <h2>Ilm va davlatchilikning yorqin namoyandalari</h2>
          <p>
            Tariximizda iz qoldirgan allomalar va hukmdorlar haqida qisqacha
            ma'lumot oling. Batafsil o'qish uchun kartadagi tugmani bosing.
          </p>
        </div>

        <div class="persons-grid">
          <!-- Amir Temur -->
          <article class="person-card reveal">
            <span class="person-card__avatar" aria-hidden="true">AT</span>
            <h3 class="person-card__name">Amir Temur</h3>
            <span class="person-card__years">1336–1405</span>
            <span class="person-card__role">Sarkarda va davlat arbobi</span>
            <p class="person-card__bio">
              Markazlashgan davlat asoschisi, Samarqandni ilm va madaniyat
              markaziga aylantirgan hukmdor.
            </p>
            <button class="person-card__more" type="button" data-person="temur">
              Batafsil ma'lumot
              <span aria-hidden="true">→</span>
            </button>
          </article>

          <!-- Al-Xorazmiy -->
          <article class="person-card reveal">
            <span class="person-card__avatar" aria-hidden="true">AX</span>
            <h3 class="person-card__name">Al-Xorazmiy</h3>
            <span class="person-card__years">783–850</span>
            <span class="person-card__role">Matematik va astronom</span>
            <p class="person-card__bio">
              Algebra asoschisi. "Algoritm" tushunchasi uning nomi bilan
              bog'liq.
            </p>
            <button class="person-card__more" type="button" data-person="xorazmiy">
              Batafsil ma'lumot
              <span aria-hidden="true">→</span>
            </button>
          </article>

          <!-- Ibn Sino -->
          <article class="person-card reveal">
            <span class="person-card__avatar" aria-hidden="true">IS</span>
            <h3 class="person-card__name">Ibn Sino</h3>
            <span class="person-card__years">980–1037</span>
            <span class="person-card__role">Qomusiy olim va tabib</span>
            <p class="person-card__bio">
              "Tib qonunlari" muallifi. Tibbiyot va falsafa rivojiga ulkan
              hissa qo'shgan.
            </p>
            <button class="person-card__more" type="button" data-person="ibnsino">
              Batafsil ma'lumot
              <span aria-hidden="true">→</span>
            </button>
          </article>

          <!-- Mirzo Ulug'bek -->
          <article class="person-card reveal">
            <span class="person-card__avatar" aria-hidden="true">MU</span>
            <h3 class="person-card__name">Mirzo Ulug'bek</h3>
            <span class="person-card__years">1394–1449</span>
            <span class="person-card__role">Astronom va hukmdor</span>
            <p class="person-card__bio">
              Samarqand rasadxonasi asoschisi, yulduzlar jadvalini tuzgan
              buyuk olim.
            </p>
            <button class="person-card__more" type="button" data-person="ulugbek">
              Batafsil ma'lumot
              <span aria-hidden="true">→</span>
            </button>
          </article>
        </div>
      </div>
    </section>

    <!-- =========================================================
         TARIXIY OBIDALAR — kartalar
         ========================================================= -->
    <section class="section" id="obidalar">
      <div class="container">
        <div class="section-head reveal">
          <p class="section-head__eyebrow">Tarixiy obidalar</p>
          <h2>Asrlar osha saqlanib qolgan me'moriy durdonalar</h2>
          <p>
            O'zbekiston hududidagi mashhur obidalar nafaqat me'morchilik
            yodgorligi, balki tariximizning jonli guvohlaridir.
          </p>
        </div>

        <div class="monuments-grid">
          <!-- Registon -->
          <article class="monument-card monument-card--1 reveal">
            <div class="monument-card__media" aria-hidden="true">
              <svg viewBox="0 0 200 200" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M40 170V90a60 60 0 0 1 120 0v80" />
                <path d="M70 170v-50a30 30 0 0 1 60 0v50" />
                <path d="M20 170h160" />
                <path d="M100 20v14" />
              </svg>
            </div>
            <div class="monument-card__body">
              <span class="monument-card__location">Samarqand</span>
              <h3>Registon majmuasi</h3>
              <p>
                Ulug'bek, Sherdor va Tillaqori madrasalaridan iborat majmua.
                Sharq me'morchiligining eng mashhur ansambllaridan biri.
              </p>
              <span class="monument-card__era">XVII asr</span>
            </div>
          </article>

          <!-- Ichan Qal'a -->
          <article class="monument-card monument-card--2 reveal">
            <div class="monument-card__media" aria-hidden="true">
              <svg viewBox="0 0 200 200" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M50 170V80l20-20v-20l20 20 20-20v20l20 20v90" />
                <path d="M85 170v-40a15 15 0 0 1 30 0v40" />
                <path d="M30 170h140" />
              </svg>
            </div>
            <div class="monument-card__body">
              <span class="monument-card__location">Xiva</span>
              <h3>Ichan Qal'a</h3>
              <p>
                Xivaning ichki shahri bo'lib, 50 dan ortiq tarixiy obyektni
                o'z ichiga oladi. UNESCO Butunjahon merosi ro'yxatiga kiritilgan.
              </p>
              <span class="monument-card__era">XVII–XIX asrlar</span>
            </div>
          </article>

          <!-- Ark qal'asi -->
          <article class="monument-card monument-card--3 reveal">
            <div class="monument-card__media" aria-hidden="true">
              <svg viewBox="0 0 200 200" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M35 170V70h130v100" />
                <path d="M35 90h130M35 120h130M65 70V50h20v20M115 70V50h20v20" />
                <path d="M90 170v-30a10 10 0 0 1 20 0v30" />
                <path d="M20 170h160" />
              </svg>
            </div>
            <div class="monument-card__body">
              <span class="monument-card__location">Buxoro</span>
              <h3>Ark qal'asi</h3>
              <p>
                Buxoro hukmdorlarining qadimiy qarorgohi. Shaharning eng
                qadimiy qismida joylashgan mustahkam qal'a.
              </p>
              <span class="monument-card__era">Mil. avv. I asr</span>
            </div>
          </article>

          <!-- Oqsaroy -->
          <article class="monument-card monument-card--4 reveal">
            <div class="monument-card__media" aria-hidden="true">
              <svg viewBox="0 0 200 200" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M45 170V85a55 55 0 0 1 110 0v85" />
                <path d="M80 170v-45a20 20 0 0 1 40 0v45" />
                <path d="M30 170h140" />
                <path d="M70 55h60" />
              </svg>
            </div>
            <div class="monument-card__body">
              <span class="monument-card__location">Shahrisabz</span>
              <h3>Oqsaroy</h3>
              <p>
                Amir Temur qurdirgan hashamatli saroy. Bugungi kunda uning
                ulug'vor peshtoq qismi saqlanib qolgan.
              </p>
              <span class="monument-card__era">XIV asr</span>
            </div>
          </article>
        </div>
      </div>
    </section>

    <!-- =========================================================
         INTERAKTIV TEST — JavaScript yordamida ishlaydi
         ========================================================= -->
    <section class="section section--test" id="test">
      <div class="container">
        <div class="section-head section-head--light reveal">
          <p class="section-head__eyebrow">Interaktiv test</p>
          <h2>Bilimingizni sinab ko'ring</h2>
          <p>
            Beshta savolga javob bering va natijangizni bilib oling. Har bir
            savol uchun faqat bitta to'g'ri javob mavjud.
          </p>
        </div>

        <div class="quiz-layout">
          <!-- Test haqida qisqacha ma'lumot -->
          <div class="quiz-intro reveal">
            <h3>Qanday ishlaydi?</h3>
            <p>
              Savollarga ketma-ket javob bering. Javobni tanlaganingizdan
              so'ng to'g'ri javob va qisqa izoh darhol ko'rsatiladi.
            </p>
            <ul class="quiz-intro__list">
              <li><span class="quiz-intro__check" aria-hidden="true">✓</span> Jami 5 ta savol</li>
              <li><span class="quiz-intro__check" aria-hidden="true">✓</span> Har bir savol uchun 1 ball</li>
              <li><span class="quiz-intro__check" aria-hidden="true">✓</span> Yakunda umumiy natija</li>
            </ul>
            <p class="quiz-intro__note">
              Eslatma: testni qayta boshlash mumkin — natija hisoblagichi
              avtomatik nolga qaytadi.
            </p>
          </div>

          <!-- Test kartasi (savollar JS orqali chiqariladi) -->
          <div class="quiz reveal" id="quizCard">
            <div class="quiz__top">
              <span class="quiz__progress-label" id="quizProgressLabel">Savol 1 / 5</span>
              <span class="quiz__score-label">Ball: <strong id="quizScore">0</strong></span>
            </div>

            <div class="quiz__bar" role="progressbar" aria-label="Test jarayoni" aria-valuemin="0" aria-valuemax="5" aria-valuenow="1" id="quizProgressBar">
              <span class="quiz__bar-fill" id="quizBar"></span>
            </div>

            <div class="quiz__name">
              <label for="quizName">Ismingiz (natija saqlanishi uchun)</label>
              <input type="text" id="quizName" name="quizName" placeholder="Ism familiyangiz" maxlength="100" autocomplete="name" />
            </div>

            <!-- Savol va javob variantlari shu yerga joylanadi -->
            <div class="quiz__body" id="quizBody"></div>

            <div class="quiz__footer">
              <button class="btn btn--gold" type="button" id="quizNext" disabled>
                Keyingi savol
              </button>
            </div>

            <noscript>
              <p class="quiz__noscript">
                Testni ishlash uchun brauzeringizda JavaScript yoqilgan
                bo'lishi kerak.
              </p>
            </noscript>
          </div>
        </div>
      </div>
    </section>

    <!-- =========================================================
         ALOQA — ma'lumotlar va murojaat formasi
         ========================================================= -->
    <section class="section section--alt" id="aloqa">
      <div class="container">
        <div class="section-head reveal">
          <p class="section-head__eyebrow">Aloqa</p>
          <h2>Savolingiz bormi? Biz bilan bog'laning</h2>
          <p>
            Taklif, savol yoki fikr-mulohazalaringizni qoldiring. Forma
            o'quv loyihasi doirasida ishlaydi.
          </p>
        </div>

        <div class="contact-layout">
          <!-- Aloqa ma'lumotlari -->
          <div class="contact-info reveal">
            <div class="contact-item">
              <span class="contact-item__icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M12 21s7-5.5 7-11a7 7 0 0 0-14 0c0 5.5 7 11 7 11z" />
                  <circle cx="12" cy="10" r="2.5" />
                </svg>
              </span>
              <div>
                <h3>Manzil</h3>
                <p>Toshkent shahri, O'zbekiston</p>
              </div>
            </div>

            <div class="contact-item">
              <span class="contact-item__icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                  <rect x="3" y="5" width="18" height="14" rx="2" />
                  <path d="M3 7l9 6 9-6" />
                </svg>
              </span>
              <div>
                <h3>Elektron pochta</h3>
                <p>info@uzbekiston-tarixi.uz</p>
              </div>
            </div>

            <div class="contact-item">
              <span class="contact-item__icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 2 .7 2.9a2 2 0 0 1-.5 2.1L8 10a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.5c.9.3 1.9.6 2.9.7a2 2 0 0 1 1.7 2z" />
                </svg>
              </span>
              <div>
                <h3>Telefon</h3>
                <p>+998 71 123 45 67</p>
              </div>
            </div>

            <div class="contact-item">
              <span class="contact-item__icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                  <circle cx="12" cy="12" r="9" />
                  <path d="M12 7v5l3 2" />
                </svg>
              </span>
              <div>
                <h3>Ish vaqti</h3>
                <p>Dushanba – Juma, 09:00 – 18:00</p>
              </div>
            </div>
          </div>

          <!-- Murojaat formasi -->
          <div class="contact-form-wrap reveal">
            <form class="contact-form" id="contactForm" novalidate>
              <div class="form-row">
                <div class="form-group">
                  <label for="ism">Ismingiz</label>
                  <input type="text" id="ism" name="full_name" placeholder="Masalan: Aziz" required />
                </div>
                <div class="form-group">
                  <label for="email">Elektron pochta</label>
                  <input type="email" id="email" name="email" placeholder="aziz@example.com" required />
                </div>
              </div>

              <div class="form-group">
                <label for="mavzu">Mavzu</label>
                <input type="text" id="mavzu" name="subject" placeholder="Xabar mavzusi" required />
              </div>

              <div class="form-group">
                <label for="xabar">Xabaringiz</label>
                <textarea id="xabar" name="message" rows="5" placeholder="Savol yoki taklifingizni yozing..." required></textarea>
              </div>

              <button class="btn btn--gold" type="submit" id="contactSubmitBtn">Xabar yuborish</button>

              <!-- Forma natijasi JS orqali shu yerga yoziladi -->
              <p class="form-status" id="formStatus" role="status" aria-live="polite"></p>
            </form>
          </div>
        </div>
      </div>
    </section>
  </main>

  <!-- =========================================================
       FOOTER — mualliflik huquqi va foydali havolalar
       ========================================================= -->
  <footer class="site-footer">
    <div class="container footer__grid">
      <div class="footer__brand">
        <a class="logo logo--footer" href="#bosh-sahifa">
          <span class="logo__mark" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
              <path d="M5 21V11a7 7 0 0 1 14 0v10" />
              <path d="M9 21v-6a3 3 0 0 1 6 0v6" />
              <path d="M3 21h18" />
              <path d="M12 4v3" />
            </svg>
          </span>
          <span class="logo__text">
            <strong>O'zbekiston Tarixi</strong>
            <small>Ta'lim portali</small>
          </span>
        </a>
        <p>
          O'zbekiston tarixini o'rganishga bag'ishlangan ta'limiy loyiha.
          Materiallar umumta'lim maqsadida tayyorlangan.
        </p>
      </div>

      <div class="footer__col">
        <h3>Bo'limlar</h3>
        <ul>
          <li><a href="#davrlar">Tarixiy davrlar</a></li>
          <li><a href="#siymolar">Buyuk siymolar</a></li>
          <li><a href="#obidalar">Tarixiy obidalar</a></li>
          <li><a href="#test">Test topshirish</a></li>
        </ul>
      </div>

      <div class="footer__col">
        <h3>Aloqa</h3>
        <ul>
          <li>Toshkent, O'zbekiston</li>
          <li><a href="mailto:info@uzbekiston-tarixi.uz">info@uzbekiston-tarixi.uz</a></li>
          <li><a href="tel:+998711234567">+998 71 123 45 67</a></li>
        </ul>
      </div>
    </div>

    <div class="container footer__bottom">
      <p>&copy; <span id="currentYear">2026</span> O'zbekiston Tarixi. Barcha huquqlar himoyalangan.</p>
      <p>Muallif: <strong>Muxtorov Ikromjon (KI-25-06)</strong> | <a href="admin/login.php" style="color:#f2d07a;">Admin panel</a></p>
    </div>
  </footer>

  <!-- Yuqoriga qaytish tugmasi -->
  <button class="back-to-top" id="backToTop" type="button" aria-label="Sahifa boshiga qaytish">
    <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
      <path d="M12 19V5M6 11l6-6 6 6" />
    </svg>
  </button>

  <!-- =========================================================
       MODAL — buyuk siymolar haqida batafsil ma'lumot
       ========================================================= -->
  <div class="modal" id="personModal" role="dialog" aria-modal="true" aria-hidden="true" aria-labelledby="modalName">
    <div class="modal__overlay" data-close-modal></div>
    <div class="modal__dialog" role="document">
      <button class="modal__close" id="modalClose" type="button" aria-label="Oynani yopish">&times;</button>
      <span class="modal__years" id="modalYears"></span>
      <h3 class="modal__name" id="modalName"></h3>
      <p class="modal__role" id="modalRole"></p>
      <p class="modal__text" id="modalText"></p>
      <ul class="modal__facts" id="modalFacts"></ul>
    </div>
  </div>
  <!-- jQuery kutubxonasi (CDN) + lokal fallback tekshiruvi -->
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script>
    // Agar CDN yuklanmasa, lokal jQuery faylidan foydalanamiz
    if (!window.jQuery) {
      document.write('<script src="assets/js/jquery.min.js"><\/script>');
    }
  </script>

  <!-- Saytning barcha interaktiv kodlari jQuery yordamida yozilgan -->
  <script src="script.js"></script>
</body>
</html>
