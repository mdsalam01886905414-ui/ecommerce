# ইউজার প্যানেল – ইন্সটল গাইড

1. এই zip-এর ফাইলগুলো আপনার Laravel প্রজেক্টের রুটে কপি করুন (একই ফোল্ডার স্ট্রাকচার, "Replace" দিন)।
   বদলানো পুরোনো ফাইল মাত্র ৩টি: `routes/web.php`, `app/Models/User.php`, `database/seeders/DatabaseSeeder.php`।
2. টার্মিনালে:
   ```
   php artisan migrate
   php artisan db:seed --class=ShopSeeder
   php artisan serve
   ```
   (পুরোনো ডাটাবেস ফাঁকা হলে `php artisan migrate --seed` দিলে টেস্ট ইউজারসহ সবই হবে: test@example.com / password)
3. `.env` এ চাইলে যোগ করুন:
   ```
   SHOP_NAME=বাজারঘর
   SHOP_BKASH=01XXXXXXXXX
   SHOP_NAGAD=01XXXXXXXXX
   ```
   ডেলিভারি চার্জ বদলাতে `config/shop.php` দেখুন।
4. পণ্যের ছবি পরে অ্যাডমিন প্যানেল থেকে আসবে: `php artisan storage:link` দিয়ে রাখুন, `products.image` এ পাথ থাকলে ছবি দেখাবে।

CSS পুরোটা `public/css/app.css` এ – npm/Vite বিল্ড লাগে না।
