# Xavfsizlik siyosati

## Qo‘llab-quvvatlanadigan versiya

| Versiya | Holat |
|---|---|
| `main` | Xavfsizlik muammolari uchun asosiy branch |
| Oldingi public snapshotlar | Yangilanishlar faqat `main` branchda kuzatiladi |

Bu repo tarixiy PHP manbasining public nashridir; production xavfsizlik auditi va jonli integratsiya testlari tasdiqlanmagan.

## Zaiflik haqida xabar berish

Zaiflikni public issue yoki pull request izohlarida batafsil e’lon qilmang. Maintainer bilan maxfiy bog‘laning:

- Telegram: [@ismoillooff](https://t.me/ismoillooff)
- Email: **ismoillooff@gmail.com**
- GitHub Security bo‘limida maxfiy zaiflik xabari funksiyasi mavjud bo‘lsa, undan foydalaning.

Xabarda quyidagilar bo‘lsin:

1. Ta’sirlangan fayl, commit yoki mantiqiy qism.
2. Sintetik ma’lumotlar bilan takrorlashga yetarli tavsif.
3. Kutiladigan va amaldagi natija, ehtimoliy ta’sir.
4. Xavfsiz tuzatish bo‘yicha taklif (ixtiyoriy).

Haqiqiy token, shaxsiy SMS mazmuni, to‘lov rekvizitlari va foydalanuvchi ma’lumotlarini xabarga qo‘shmang. Tuzatish kelishilmaguncha maxfiy tafsilotlarni ommaga tarqatmang.

## Maxfiy konfiguratsiya

- `TELEGRAM_BOT_TOKEN`, `SMS_API_TOKEN`, `PAYEER_SECRET_KEY` va boshqa konfiguratsiyalarni muhit o‘zgaruvchilarida saqlang.
- Token yoki to‘lov kaliti fosh bo‘lsa, tegishli provayder orqali bekor qilib almashtiring.
- `.env` va runtime papkalarini public server katalogidan tashqarida saqlash yoki kirishni qat’iy cheklash kerak.
- Kod ommaga joylangani foydalanuvchi holati ham ommaga ochiq bo‘lishi kerakligini anglatmaydi.

## Production oldidan tekshirish

- Webhook update’larining haqiqiyligini tasdiqlash.
- Administrator va tashqi HTTP endpointlar uchun autentifikatsiya hamda ruxsat nazorati.
- Lokal fayllar uchun cheklangan huquqlar, xavfsiz fayl yo‘llari va parallel yozuvlar nazorati.
- Balans va to‘lov holati uchun mustaqil provayder tasdig‘i va takroriy so‘rov nazorati.
- Xatoliklar, rate limiting, loglarda maxfiy qiymatlarning chiqmasligi.
- Tashqi xizmatlardan faqat qonuniy va ruxsatli foydalanish.

Bu tavsiyalar mavjud kodda barcha himoyalar joriy qilinganini bildiradigan kafolat emas.
