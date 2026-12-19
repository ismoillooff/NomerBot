<div align="center">

# NOMER BOT

### Telegram bot · SMS xizmatlari integratsiyasi · Foydalanuvchi kabineti · Admin panel

**PHP va Telegram Bot API asosidagi faylga tayanuvchi bot loyihasi**

![PHP](https://img.shields.io/badge/PHP-777BB4?logo=php&logoColor=white)
![Telegram](https://img.shields.io/badge/Telegram-Bot_API-26A5E4?logo=telegram&logoColor=white)
![cURL](https://img.shields.io/badge/cURL-HTTP-073551?logo=curl&logoColor=white)
![Storage](https://img.shields.io/badge/Storage-file_based-1EB53A)
![Mode](https://img.shields.io/badge/Mode-webhook-289CCA)
[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](LICENSE)

[Manba kodi](https://github.com/ismoillooff/NomerBot) · [Dasturchi](https://t.me/ismoillooff) · [Portfolio](https://ismoillooff.uz/uz)

</div>

---

## 📖 Loyiha haqida

**NomerBot** — Telegram ichida foydalanuvchi kabineti, kanalga obunani tekshirish, balans va xizmat so‘rovlarini boshqarish, taklif havolalari hamda administrator panelini birlashtirgan PHP bot loyihasi. Telegram Bot API bilan almashinuv cURL orqali, foydalanuvchi va sozlamalar holati esa lokal fayllar orqali amalga oshiriladi.

Repo ikki asosiy PHP faylidan iborat: `NomerBot.php` Telegram update’larini qayta ishlaydi, `sms.php` tashqi SMS xizmatiga bog‘langan tarixiy integratsiya adapterini saqlaydi. Maxfiy tokenlar, to‘lov rekvizitlari va foydalanuvchi fayllari public manba kodiga kiritilmagan.

> [!IMPORTANT]
> Bu mavjud PHP manbasining public nashri. Ishlab turgan bot, rasmiy to‘lov integratsiyasi yoki xavfsizlik auditidan o‘tgan production reliz deb hisoblanmaydi. SMS xizmatlaridan faqat qonuniy, ruxsatli maqsadlarda va xizmat provayderlari qoidalariga muvofiq foydalaning.

## 🧭 Mundarija

- [Imkoniyatlar](#-imkoniyatlar)
- [Arxitektura](#-arxitektura)
- [Tuzilma](#-tuzilma)
- [Texnologiyalar](#-texnologiyalar-va-talablar)
- [O‘rnatish](#-ornatish)
- [Muhit](#️-muhit)
- [Ma’lumotlar](#-malumotlar-va-chegaralar)
- [Production](#-production)
- [Tekshiruv](#-tekshiruv)
- [Hissa qo‘shish](#-hissa-qoshish)
- [Litsenziya](#-litsenziya)
- [Aloqa](#-dasturchi)

## ✨ Imkoniyatlar

| Qism | Vazifa |
|---|---|
| Foydalanuvchi | `/start`, menyu, shaxsiy kabinet, foydalanuvchining hisob holati va inline tugmalar |
| Majburiy obuna | Belgilangan Telegram kanallariga a’zolik holatini tekshirish va qayta tekshirish tugmasi |
| Xizmatlar | Xizmat katalogi va tashqi provayder so‘rovlarini qayta ishlovchi integratsiya qismi |
| Takliflar | Referal havolasi, takliflar soni va referal mukofot sozlamalari |
| Hisob va balans | Fayllarda saqlanadigan balans, narx, valyuta va to‘lov so‘rovlari |
| Admin panel | `/panel`, foydalanuvchilarni boshqarish, statistika, kanal va menyu sozlamalari |
| Xabarnomalar | Administrator orqali foydalanuvchilarga xabar tarqatish |
| Sozlamalar | Bot matnlari, tugmalar, narxlar va boshqa qiymatlarning faylga asoslangan boshqaruvi |

Admin panelidagi amallar kodda administrator identifikatori bilan tekshiriladi. Ayrim tarixiy handlerlar va to‘lov oqimlari qo‘shimcha test, autentifikatsiya va xavfsizlik tekshiruvini talab qiladi.

## 🏗 Arxitektura

```text
Telegram Bot API
       │
       │ HTTP update
       ▼
NomerBot.php
       ├─ Update / callback ma’lumotlarini o‘qish
       ├─ Foydalanuvchi menyusi va kanal tekshiruvi
       ├─ Kabinet, balans va referal boshqaruvi
       ├─ Administrator paneli va xabarnomalar
       ├─ Tashqi HTTP integratsiyalar
       └─ Lokal fayl holati (sozlamalar va foydalanuvchilar)

sms.php
       └─ Tashqi SMS provayder adapteri (cURL / JSON)
```

`bot()` Telegram API so‘rovlarini yuboradi, `getAdmin()` va `joinchat()` kanal bilan bog‘liq tekshiruvlarni bajaradi. Update’lar `php://input` dan o‘qiladi. Manba kodingizda alohida framework, ORM, SQL ma’lumotlar bazasi yoki polling jarayoni mavjud emas.

## 📁 Tuzilma

```text
NomerBot/
├── NomerBot.php                Telegram update’lari, menyu va boshqaruv
├── sms.php                     Tashqi SMS integratsiya adapteri
├── .env.example                Muhit o‘zgaruvchilari namunasi
├── .gitignore                  Maxfiy konfiguratsiya va runtime fayllar
├── .github/
│   ├── ISSUE_TEMPLATE/         Bug va taklif shablonlari
│   └── pull_request_template.md
├── README.md                   Loyiha hujjati
├── CONTRIBUTING.md             Hissa qo‘shish yo‘riqnomasi
├── CODE_OF_CONDUCT.md          Muomala qoidalari
├── SECURITY.md                 Xavfsizlik siyosati
├── CHANGELOG.md                O‘zgarishlar tarixi
└── LICENSE                     MIT litsenziyasi
```

Bot ishlashi vaqtida yaratiladigan `admin/`, `ban/`, `matn/`, `number/`, `odam/`, `pul/`, `raqam/`, `step/`, `tugma/` va boshqa holat fayllari kod tarkibi emas hamda repoga yuklanmaydi.

## 🧰 Texnologiyalar va talablar

| Texnologiya | Vazifasi |
|---|---|
| PHP | Asosiy bot mantiqi va HTTP ishlov beruvchi skriptlar |
| Telegram Bot API | Update, xabarlar, inline tugmalar va kanal a’zoligi |
| cURL | Tashqi HTTP so‘rovlari |
| JSON | Telegram va provayder javoblarini qayta ishlash |
| Fayl tizimi | Sozlamalar, balans va dialog qadamlari |
| Git / GitHub | Kod versiyalari va jamoaviy rivojlantirish |

Tekshiruv muhiti uchun PHP CLI va cURL kengaytmasi kerak. Manba tarixiy PHP uslublaridan foydalanadi; aniq PHP versiyasida to‘liq ishlash mosligi hali tasdiqlanmagan.

## 🚀 O‘rnatish

Manba kodini lokal tekshiruv uchun oling:

```bash
git clone https://github.com/ismoillooff/NomerBot.git
cd NomerBot

php -v
php -m
php -l NomerBot.php
php -l sms.php
```

Konfiguratsiya nomlari `.env.example` faylida keltirilgan. PHP kodi `getenv()` orqali muhit qiymatlarini o‘qiydi — `.env` faylini o‘zi avtomatik yuklamaydi. Test muhiti konfiguratsiyasini server yoki mahalliy jarayon darajasida alohida ta’minlash kerak.

PHP skriptlari tashqi tizimlarga so‘rov yuborishi va lokal holatni o‘zgartirishi mumkin. Shuning uchun jonli tokenlar bilan ishlatishdan oldin yopiqlangan, soxta javoblardan foydalanuvchi test muhiti va xavfsizlik tekshiruvi tayyor bo‘lishi lozim.

## ⚙️ Muhit

| O‘zgaruvchi | Vazifa |
|---|---|
| `TELEGRAM_BOT_TOKEN` | Telegram Bot API tokeni; repoda bo‘sh |
| `TELEGRAM_ADMIN_ID` | Administrator identifikatori |
| `SMS_API_TOKEN` | Tashqi SMS provayderining maxfiy tokeni |
| `SMS_ENDPOINT` | Tashqi integratsiya uchun konfiguratsiya manzili |
| `HUMO_WALLET` | To‘lov konfiguratsiyasi identifikatori |
| `PAYEER_SHOP_ID` | To‘lov integratsiyasining savdo nuqtasi identifikatori |
| `PAYEER_SECRET_KEY` | To‘lov integratsiyasining maxfiy imzolash qiymati |

Barcha qiymatlar `.env.example` da ataylab bo‘sh qoldirilgan. To‘lov ma’lumotlarini public log, rasm, commit yoki issue ichiga joylamang.

## 🔐 Ma’lumotlar va chegaralar

- Bot holati lokal fayllarda saqlanadi. `admin/` sozlamalari, `pul/` balans ma’lumotlari, `step/` dialog holatlari va foydalanuvchiga tegishli fayllar maxfiy hisoblanadi.
- SQL baza, tranzaksiya izolatsiyasi, parallel yozuvlarni ishonchli bloklash yoki avtomatik migratsiya tizimi mavjudligi tasdiqlanmagan.
- To‘lov bo‘limidagi tarixiy interfeys haqiqiy to‘lov tasdig‘i degani emas. To‘lov faqat vakolatli provayderning tasdiqlangan ma’lumotlari orqali tekshirilishi lozim.
- Tashqi integratsiya adapteri va webhook handleri uchun kirishni cheklash, so‘rovlarni tekshirish va xatoliklarni boshqarish production darajasida mustaqil auditdan o‘tkazilishi kerak.
- Public repoda haqiqiy tokenlar, to‘lov rekvizitlari, runtime ma’lumotlari yoki foydalanuvchi identifikatorlari saqlanmaydi.

## 🌍 Production

Loyiha HTTP update’larini qabul qiluvchi PHP skriptini o‘z ichiga oladi. Repo tasdiqlangan production server konfiguratsiyasi, ishlayotgan bot manzili, Docker image yoki avtomatlashtirilgan deploy manifestini taqdim etmaydi.

Production nashridan oldin quyidagilar alohida tekshirilsin:

- PHP versiyasi va barcha kengaytmalarga moslik;
- webhook so‘rovlarining haqiqiyligi va administrator amallarining ruxsatlari;
- maxfiy konfiguratsiya hamda runtime fayllarining veb orqali ochilmasligi;
- parallel fayl yozuvlari, balans yaxlitligi va xatoliklar nazorati;
- ruxsatli tashqi provayderlar, foydalanuvchi maxfiyligi va xizmat qoidalari.

## 🧪 Tekshiruv

```bash
php -l NomerBot.php
php -l sms.php
git diff --check
```

Ushbu buyruqlar sintaksis va Git matn formatidagi muammolarni tekshirish uchun. Sintaksis tekshiruvi muvaffaqiyatli o‘tishi botning real Telegram, SMS yoki to‘lov tizimi bilan ishlashi tasdiqlanganini anglatmaydi.

Avtomatlashtirilgan integratsiya testlari hozircha kiritilmagan. Haqiqiy tokenlar, mijoz ma’lumotlari yoki jonli to‘lovlar bilan test bajarmang.

## 🛠 Hissa qo‘shish

Issue va PR’lar ochiq. Boshlashdan oldin [CONTRIBUTING.md](CONTRIBUTING.md) va [CODE_OF_CONDUCT.md](CODE_OF_CONDUCT.md) ni o‘qing. O‘zgarishlar [CHANGELOG.md](CHANGELOG.md) da qayd etiladi.

Zaiflik topsangiz, public issue ochmang: xususiy xabar berish tartibi [SECURITY.md](SECURITY.md) da ko‘rsatilgan.

## 📄 Litsenziya

[MIT](LICENSE) © 2026 Hayotbek Ismoilov (Ismoillooff). Litsenziya matni va mualliflik qatorini saqlagan holda loyiha manbasidan litsenziya shartlari doirasida foydalanish mumkin. Tashqi xizmatlarning foydalanish shartlari alohida amal qiladi.

## 🤝 Dasturchi

**Hayotbek Ismoilov — Ismoillooff** · [Telegram](https://t.me/ismoillooff) · [Portfolio](https://ismoillooff.uz/uz) · [GitHub](https://github.com/ismoillooff) · [Instagram](https://instagram.com/ismoillooff)

Public manba uchun maxfiy konfiguratsiya, foydalanuvchi fayllari va shaxsiy to‘lov ma’lumotlari chiqarib tashlangan.
