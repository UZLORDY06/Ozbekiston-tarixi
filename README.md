# O'zbekiston tarixi — ta'limiy web loyiha

**Muallif:** Muxtorov Ikromjon (KI-25-06)  
**Mavzu:** O'zbekiston tarixi bo'yicha interaktiv ta'limiy sayt

## Loyiha imkoniyatlari

- Tarixiy davrlar, buyuk siymolar, obidalar bo'limlari
- Buyuk siymolar uchun modal oyna
- 5 savolli interaktiv test (ball hisoblash, qayta boshlash)
- Test savollari MySQL bazadan yuklanadi (`api/quiz_questions.php`)
- Test natijasi serverga saqlanadi va admin panelda tarix ko'rinadi
- Aloqa formasi AJAX orqali yuboriladi va bazaga yoziladi (`api/contact_submit.php`)
- Server tomonida validatsiya (PHP)
- Admin panel (PHP OOP): tarixiy materiallar CRUD, test savollari CRUD, murojaatlar, test natijalari
- jQuery CDN + lokal fallback (`assets/js/jquery.min.js`), jQuery yuklanmaganini tekshirish

## Texnologiyalar

- Frontend: HTML5, CSS3, JavaScript, jQuery
- Backend: PHP 8+ (OOP)
- Ma'lumotlar bazasi: MySQL
- Server: Apache (XAMPP)

## Papka tuzilmasi

```text
MT/
├── admin/                  # Admin panel
│   ├── includes/           # auth, header, footer
│   ├── index.php           # Dashboard
│   ├── login.php           # Admin kirish
│   ├── logout.php          # Chiqish
│   ├── materials.php       # Tarixiy materiallar CRUD
│   ├── questions.php       # Test savollari CRUD
│   ├── messages.php        # Murojaatlar ro'yxati
│   └── results.php         # Test natijalari tarixi
├── api/
│   ├── contact_submit.php  # Aloqa formasini qabul qilish (AJAX, POST)
│   ├── quiz_questions.php  # Test savollarini berish (GET)
│   └── quiz_result.php     # Test natijasini saqlash (POST)
├── assets/js/
│   └── jquery.min.js       # Lokal jQuery fallback
├── classes/                # PHP OOP klasslar
│   ├── Admin.php
│   ├── ContactMessage.php
│   ├── Database.php
│   ├── HistoricalMaterial.php
│   └── Quiz.php
├── config/
│   └── database.php        # DB sozlamalari
├── database.sql            # MySQL baza va boshlang'ich ma'lumotlar
├── index.php               # Asosiy sayt sahifasi
├── script.js               # Frontend jQuery logika
├── style.css               # Stillar
└── README.md
```

## XAMPP da ishga tushirish yo'riqnomasi

1. **XAMPP** ni o'rnating va ishga tushiring.
2. XAMPP Control Panel da **Apache** va **MySQL** ni `Start` qiling.
3. Loyiha papkasini XAMPP `htdocs` ichiga joylang:
   - Masalan: `C:\xampp\htdocs\MT\`
4. Brauzerda phpMyAdmin ni oching:
   - `http://localhost/phpmyadmin`
5. `database.sql` faylini import qiling:
   - phpMyAdmin → **Import** → `database.sql` faylini tanlang → **Go**.
   - Yoki SQL oynasiga `database.sql` mazmunini joylab ishga tushiring.
6. Agar kerak bo'lsa, DB sozlamasini tekshiring:
   - `config/database.php`
   - Standart XAMPP: host=`localhost`, user=`root`, password=`""`, db=`uzbekiston_tarixi`
7. Saytni oching:
   - `http://localhost/MT/index.php`
8. Admin panel:
   - `http://localhost/MT/admin/login.php`
   - Login: `admin`
   - Parol: `admin123`

## API endpointlar

- `GET api/quiz_questions.php` — faol test savollarini JSON ko'rinishida qaytaradi.
- `POST api/quiz_result.php` — test javoblarini qabul qiladi, serverda hisoblaydi, natijani bazaga saqlaydi.
- `POST api/contact_submit.php` — aloqa formasini tekshiradi va bazaga yozadi.

## Eslatma

- jQuery avval CDN dan yuklanadi; agar CDN ishlamasa lokal `assets/js/jquery.min.js` yuklanadi.
- Agar ikkala manba ham yuklanmasa, sahifada ogohlantirish chiqadi.
- Admin parolini production muhitda albatta o'zgartiring.
