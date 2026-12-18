<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ShopSeeder extends Seeder
{
    public function run(): void
    {
        $cats = [
            'fashion'     => 'ফ্যাশন',
            'electronics' => 'ইলেকট্রনিক্স',
            'home'        => 'হোম ও কিচেন',
            'beauty'      => 'বিউটি',
            'grocery'     => 'গ্রোসারি',
        ];
        $ids = [];
        foreach ($cats as $slug => $name) {
            $ids[$slug] = Category::firstOrCreate(['slug' => $slug], ['name' => $name])->id;
        }

        // [slug, ক্যাটাগরি, নাম, দাম, পুরোনো দাম, স্টক, ফিচারড, বিবরণ]
        $rows = [
            ['cotton-panjabi', 'fashion', 'কটন পাঞ্জাবি', 1450, 1850, 25, true, 'নরম কটন কাপড়ের আরামদায়ক পাঞ্জাবি। ঈদ ও দৈনন্দিন, দুই কাজেই মানানসই।', 'images/products/panjabi.webp'],
            ['leather-wallet', 'fashion', 'চামড়ার ওয়ালেট', 650, null, 40, false, 'আসল চামড়ার স্লিম ওয়ালেট, ৬টি কার্ড স্লট।', 'images/products/wallet.jpg'],
            ['sneakers', 'fashion', 'ক্যাজুয়াল স্নিকার্স', 1890, 2290, 15, true, 'হালকা ওজন ও নরম সোল, সারাদিন হাঁটাচলার জন্য।', 'images/products/sneakers.jpg'],
            ['bt-earbuds', 'electronics', 'ওয়্যারলেস ইয়ারবাড', 1250, 1590, 30, true, 'ব্লুটুথ ৫.৩, চার্জিং কেসসহ মোট ২৪ ঘণ্টা ব্যাকআপ।', 'images/products/earbuds.jpg'],
            ['power-bank', 'electronics', 'পাওয়ার ব্যাংক ১০০০০mAh', 1450, null, 20, false, 'ডুয়াল ইউএসবি আউটপুট, ফাস্ট চার্জ সাপোর্ট।', 'images/products/powerbank.jpg'],
            ['smart-watch', 'electronics', 'স্মার্ট ওয়াচ', 2990, 3490, 8, true, 'হার্ট রেট, স্টেপ কাউন্টার ও মেসেজ নোটিফিকেশন।', 'images/products/smartwatch.jpg'],
            ['rice-cooker', 'home', 'রাইস কুকার ১.৮ লিটার', 2350, 2700, 12, false, 'অটো কুক ও কিপ-ওয়ার্ম, নন-স্টিক পাত্র।', 'images/products/ricecooker.jpg'],
            ['water-bottle', 'home', 'স্টিলের পানির বোতল', 450, null, 60, false, 'ডবল ওয়াল ইনসুলেটেড, ১২ ঘণ্টা ঠান্ডা/গরম।', 'images/products/bottle.jpg'],
            ['face-wash', 'beauty', 'নিম ফেস ওয়াশ', 280, 320, 80, true, 'প্রাকৃতিক নিমের নির্যাস, সব ত্বকের জন্য।', 'images/products/facewash.jpg'],
            ['hair-oil', 'beauty', 'নারিকেল হেয়ার অয়েল', 220, null, 70, false, '১০০% খাঁটি নারিকেল তেল, ২০০ মি.লি.।', 'images/products/hairoil.jpg'],
            ['mustard-oil', 'grocery', 'সরিষার তেল ৫ লিটার', 1150, 1250, 35, true, 'ঘানিভাঙা খাঁটি সরিষার তেল।', 'images/products/mustardoil.jpg'],
            ['basmati-rice', 'grocery', 'বাসমতি চাল ৫ কেজি', 890, null, 0, false, 'লম্বা দানার সুগন্ধি চাল। (স্টক শেষ – স্টকআউট দেখার নমুনা)', 'images/products/rice.jpg'],
        ];

        foreach ($rows as [$slug, $cat, $name, $price, $old, $stock, $featured, $desc]) {
            Product::updateOrCreate(['slug' => $slug], [
                'category_id' => $ids[$cat],
                'name'        => $name,
                'description' => $desc,
                'price'       => $price,
                'old_price'   => $old,
                'stock'       => $stock,
                'is_featured' => $featured,
            ]);
        }
    }
}
