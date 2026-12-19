# Hissa qo‘shish

NomerBot loyihasida bug tuzatishlari, hujjatlar, xavfsizlik yaxshilanishlari va kod sifatini oshiruvchi takliflar qabul qilinadi.

## Muhitni tayyorlash

```bash
git clone https://github.com/ismoillooff/NomerBot.git
cd NomerBot
php -v
php -l NomerBot.php
php -l sms.php
```

Sinovlar uchun haqiqiy token, foydalanuvchi ma’lumoti, to‘lov va jonli tashqi provayderdan foydalanmang. Tashqi HTTP javoblari va bot update’larini sintetik test ma’lumotlari bilan tekshirishni afzal ko‘ring.

## Kod qoidalari

- PHP kodida aniq nomlar, tushunarli shartlar va bir xil formatdan foydalaning.
- Telegram foydalanuvchi matnlarini o‘zbek tilida saqlang.
- Admin amali uchun harakat darajasida ruxsatni tekshiring.
- Tashqi so‘rovlar natijasini, xatoliklar va bo‘sh javoblarni tekshiring.
- Dialog holati va balans fayllarini o‘zgartirganda ma’lumot yaxlitligini hisobga oling.
- Maxfiy qiymatlarni kodga yozmang; muhit o‘zgaruvchilaridan foydalaning.
- Kutubxona yoki PHP versiyasiga yangi bog‘liqlik kiritilsa, README talablarida qayd eting.
- Tashqi xizmatlar qoidalarini buzuvchi yoki ruxsatsiz amallarni osonlashtiruvchi funksiya kiritmang.

## Tekshiruv

```bash
php -l NomerBot.php
php -l sms.php
git diff --check
```

Yangi o‘zgarishdan ta’sirlangan oqim uchun reproduksiya qadamlari yoki mos test dalillarini PR’ga qo‘shing. Repo hozircha avtomatlashtirilgan integratsiya testlarini taqdim etmaydi.

## Commit va pull request

1. Mavzuga mos issue oching yoki mavjud issue’ni tanlang.
2. Alohida branch yarating.
3. Bitta PR’ni bitta mantiqiy o‘zgarish bilan cheklang.
4. Commit xabarida aniq o‘zgarishni yozing: masalan, `docs: konfiguratsiya izohlarini yangilash`.
5. PR tavsifida sabab, o‘zgarish, tekshiruv va mavjud cheklovlarni ko‘rsating.
6. [CHANGELOG.md](CHANGELOG.md) dagi `Unreleased` bo‘limini yangilang.

## Nima qo‘shmaslik kerak

`.env`, token, to‘lov rekvizitlari, foydalanuvchi fayllari, haqiqiy SMS ma’lumotlari, runtime loglar va ishchi konfiguratsiyalar repoga tushmasin. Xavfsizlik bilan bog‘liq muammoni [SECURITY.md](SECURITY.md) dagi maxfiy usul bilan yuboring.

Hissa qo‘shishda [CODE_OF_CONDUCT.md](CODE_OF_CONDUCT.md) va [MIT litsenziyasi](LICENSE) shartlariga amal qiling.
