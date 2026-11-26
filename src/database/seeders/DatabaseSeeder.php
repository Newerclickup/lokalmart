<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Admin & Pelanggan Fiktif
        User::updateOrCreate(
            ['email' => 'admin@lokalmart.test'],
            [
                'name' => 'Admin Toko LokalMart',
                'password' => Hash::make('Admin123!'),
                'role' => User::ROLE_ADMIN,
            ]
        );

        User::updateOrCreate(
            ['email' => 'budi@lokalmart.test'],
            [
                'name' => 'Budi Santoso',
                'password' => Hash::make('User123!'),
                'role' => User::ROLE_CUSTOMER,
            ]
        );

        User::updateOrCreate(
            ['email' => 'siti@lokalmart.test'],
            [
                'name' => 'Siti Rahayu',
                'password' => Hash::make('User123!'),
                'role' => User::ROLE_CUSTOMER,
            ]
        );

        // 2. 5 Kategori UMKM
        $categoriesData = [
            [
                'name' => 'Kopi & Minuman',
                'description' => 'Biji kopi sangrai nusantara, teh herbal, dan minuman tradisional racikan UMKM lokal.',
                'color' => ['#78350f', '#fef3c7', '#d97706'],
            ],
            [
                'name' => 'Kuliner & Camilan',
                'description' => 'Aneka keripik renyah, sambal kemasan, dan jajanan khas daerah tanpa pengawet.',
                'color' => ['#9a3412', '#ffedd5', '#ea580c'],
            ],
            [
                'name' => 'Fashion Lokal',
                'description' => 'Batik tulis, tenun etnik, dan busana kasual karya perajin tekstil Indonesia.',
                'color' => ['#1e3a8a', '#dbeafe', '#2563eb'],
            ],
            [
                'name' => 'Kerajinan Tangan',
                'description' => 'Anyaman bambu, tas rotan, dan dekorasi rumah buatan tangan perajin desa.',
                'color' => ['#14532d', '#dcfce7', '#16a34a'],
            ],
            [
                'name' => 'Perawatan Tubuh',
                'description' => 'Sabun herbal alami, lulur rempah, dan minyak aromaterapi bahan organik.',
                'color' => ['#831843', '#fce7f3', '#db2777'],
            ],
        ];

        $categories = [];
        foreach ($categoriesData as $cat) {
            $slug = Str::slug($cat['name']);
            $model = Category::updateOrCreate(
                ['slug' => $slug],
                [
                    'name' => $cat['name'],
                    'description' => $cat['description'],
                ]
            );
            $categories[$cat['name']] = [
                'model' => $model,
                'color' => $cat['color'],
            ];
        }

        // 3. 12 Produk UMKM Fiktif
        $productsData = [
            [
                'category' => 'Kopi & Minuman',
                'name' => 'Kopi Arabika Gayo Sangrai 250g',
                'price' => 75000,
                'stock' => 28,
                'description' => 'Biji kopi Arabika pilihan dari dataran tinggi Gayo Aceh. Diproses medium roast dengan aroma cokelat, karamel, dan keasaman buah yang seimbang. Cocok untuk seduh manual V60 maupun tubruk.',
            ],
            [
                'category' => 'Kopi & Minuman',
                'name' => 'Wedang Jahe Merah Instan 200g',
                'price' => 38000,
                'stock' => 40,
                'description' => 'Minuman serbuk jahe merah murni yang dipadukan dengan gula aren organik dan serai wangi. Menghangatkan tubuh dan praktis diseduh air panas kapan saja.',
            ],
            [
                'category' => 'Kopi & Minuman',
                'name' => 'Teh Hijau Pegunungan Kemuning 100g',
                'price' => 45000,
                'stock' => 5,
                'description' => 'Daun teh hijau utuh petikan pagi dari lereng Gunung Lawu. Kaya antioksidan dengan rasa segar lembut tanpa rasa sepat berlebih.',
            ],
            [
                'category' => 'Kuliner & Camilan',
                'name' => 'Keripik Tempe Sagu Renyah 250g',
                'price' => 24000,
                'stock' => 55,
                'description' => 'Keripik tempe tipis berbalut tepung sagu dan bumbu ketumbar bawang putih asli. Digoreng dengan minyak sekali pakai sehingga renyah tahan lama.',
            ],
            [
                'category' => 'Kuliner & Camilan',
                'name' => 'Sambal Roa Asap Manado 180g',
                'price' => 42000,
                'stock' => 19,
                'description' => 'Sambal ikan roa asap suwir halus dengan cabai rawit pilihan dan rempah segar. Nikmat disantap bersama nasi hangat atau gorengan.',
            ],
            [
                'category' => 'Kuliner & Camilan',
                'name' => 'Kacang Mete Panggang Madu Wonogiri 250g',
                'price' => 68000,
                'stock' => 12,
                'description' => 'Kacang mete utuh kualitas super asal Wonogiri yang dipanggang perlahan dengan lapisan madu hutan murni. Gurih, manis pas, dan tanpa goreng minyak.',
            ],
            [
                'category' => 'Fashion Lokal',
                'name' => 'Kemeja Batik Cap Motif Parang',
                'price' => 185000,
                'stock' => 14,
                'description' => 'Kemeja lengan pendek berbahan katun primisima adem dengan motif batik cap klasik Solo. Jahitan rapi, nyaman dipakai untuk acara formal maupun santai.',
            ],
            [
                'category' => 'Fashion Lokal',
                'name' => 'Syal Tenun Ikat Troso Jepara',
                'price' => 125000,
                'stock' => 9,
                'description' => 'Kain tenun ikat tradisional hasil alat tenun bukan mesin (ATBM) dari Desa Troso. Tekstur lembut dengan pewarnaan benang yang tahan pudar.',
            ],
            [
                'category' => 'Kerajinan Tangan',
                'name' => 'Tas Selempang Rotan Anyaman Bali',
                'price' => 210000,
                'stock' => 4,
                'description' => 'Tas bulat etnik berdiameter 20 cm dari anyaman rotan alami yang dikeringkan dan dilapisi kain batik pada bagian dalam. Dilengkapi tali kulit sintetis kuat.',
            ],
            [
                'category' => 'Kerajinan Tangan',
                'name' => 'Set Cangkir Bambu Ukir Alami (2 Pcs)',
                'price' => 89000,
                'stock' => 16,
                'description' => 'Sepasang cangkir unik dari bambu petung pilihan yang telah diawetkan secara alami dan dilapisi vernis food-grade aman untuk minuman hangat maupun dingin.',
            ],
            [
                'category' => 'Perawatan Tubuh',
                'name' => 'Sabun Mandi Herbal Sereh & Madu 100g',
                'price' => 28000,
                'stock' => 35,
                'description' => 'Sabun batang cold-process berbahan minyak kelapa murni, ekstrak sereh wangi, dan madu alami. Membersihkan kulit secara lembut tanpa membuat kering.',
            ],
            [
                'category' => 'Perawatan Tubuh',
                'name' => 'Lulur Tradisional Bengkoang & Kunyit 200g',
                'price' => 36000,
                'stock' => 22,
                'description' => 'Lulur rempah warisan nusantara dengan butiran beras halus, sari bengkoang, dan kunyit putih untuk membantu mengangkat sel kulit mati dan mencerahkan.',
            ],
        ];

        foreach ($productsData as $index => $item) {
            $slug = Str::slug($item['name']);
            $imagePath = 'products/seed-' . $slug . '.svg';
            $catInfo = $categories[$item['category']];

            $this->generatePlaceholderSvg(
                $imagePath,
                $item['name'],
                $item['category'],
                $item['price'],
                $catInfo['color'],
                $index + 1
            );

            Product::updateOrCreate(
                ['slug' => $slug],
                [
                    'category_id' => $catInfo['model']->id,
                    'name' => $item['name'],
                    'description' => $item['description'],
                    'price' => $item['price'],
                    'stock' => $item['stock'],
                    'image_path' => $imagePath,
                ]
            );
        }
    }

    private function generatePlaceholderSvg(
        string $path,
        string $productName,
        string $categoryName,
        int $price,
        array $palette,
        int $num
    ): void {
        [$darkColor, $bgColor, $accentColor] = $palette;

        $escapedCat = htmlspecialchars($categoryName, ENT_XML1 | ENT_QUOTES, 'UTF-8');
        $wrappedLines = explode("\n", wordwrap($productName, 22, "\n", true));
        $line1 = htmlspecialchars($wrappedLines[0] ?? '', ENT_XML1 | ENT_QUOTES, 'UTF-8');
        $line2 = htmlspecialchars($wrappedLines[1] ?? '', ENT_XML1 | ENT_QUOTES, 'UTF-8');
        $priceText = 'Rp ' . number_format($price, 0, ',', '.');

        $svg = <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" width="600" height="600" viewBox="0 0 600 600">
  <defs>
    <linearGradient id="bg{$num}" x1="0%" y1="0%" x2="100%" y2="100%">
      <stop offset="0%" stop-color="{$bgColor}"/>
      <stop offset="100%" stop-color="#ffffff"/>
    </linearGradient>
  </defs>
  <rect width="600" height="600" fill="url(#bg{$num})"/>
  <circle cx="520" cy="80" r="110" fill="{$accentColor}" fill-opacity="0.12"/>
  <circle cx="80" cy="520" r="130" fill="{$accentColor}" fill-opacity="0.10"/>
  <rect x="44" y="44" width="512" height="512" rx="32" fill="#ffffff" fill-opacity="0.82" stroke="{$accentColor}" stroke-opacity="0.25" stroke-width="3"/>
  <rect x="78" y="84" width="220" height="38" rx="19" fill="{$accentColor}"/>
  <text x="188" y="109" text-anchor="middle" fill="#ffffff" font-family="system-ui, -apple-system, sans-serif" font-size="16" font-weight="700">{$escapedCat}</text>
  <g transform="translate(220, 175)">
    <rect x="0" y="0" width="160" height="160" rx="28" fill="{$bgColor}" stroke="{$accentColor}" stroke-width="4"/>
    <path d="M46 66 L114 66 L106 122 L54 122 Z" fill="{$accentColor}" fill-opacity="0.22" stroke="{$darkColor}" stroke-width="4" stroke-linejoin="round"/>
    <path d="M64 66 C64 46, 96 46, 96 66" fill="none" stroke="{$darkColor}" stroke-width="4" stroke-linecap="round"/>
    <circle cx="80" cy="94" r="10" fill="{$accentColor}"/>
  </g>
  <text x="300" y="395" text-anchor="middle" fill="#1f2937" font-family="system-ui, -apple-system, sans-serif" font-size="28" font-weight="800">{$line1}</text>
  <text x="300" y="432" text-anchor="middle" fill="#1f2937" font-family="system-ui, -apple-system, sans-serif" font-size="28" font-weight="800">{$line2}</text>
  <rect x="170" y="468" width="260" height="50" rx="25" fill="{$darkColor}"/>
  <text x="300" y="500" text-anchor="middle" fill="#ffffff" font-family="system-ui, -apple-system, sans-serif" font-size="22" font-weight="700">{$priceText}</text>
</svg>
SVG;

        Storage::disk('public')->put($path, $svg);
    }
}
