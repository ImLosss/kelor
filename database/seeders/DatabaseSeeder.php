<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Certification;
use App\Models\ContentItem;
use App\Models\Faq;
use App\Models\Product;
use App\Models\Section;
use App\Models\SiteSetting;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedAdmin();
        $this->seedSettings();
        $this->seedSections();
        $this->seedCategories();
        $this->seedProducts();
        $this->seedAdvantages();
        $this->seedNutrition();
        $this->seedServingSteps();
        $this->seedGallery();
        $this->seedTestimonials();
        $this->seedCertifications();
        $this->seedFaqs();
    }

    private function seedAdmin(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'admin@kelortabur.com'],
            [
                'name' => 'Admin Kelor Tabur',
                'password' => Hash::make('KelorTabur2025!'),
                'is_admin' => true,
                'email_verified_at' => now(),
            ],
        );
    }

    private function seedSettings(): void
    {
        $settings = SiteSetting::query()->firstOrNew([]);

        $settings->fill([
            'brand_name' => 'Kelor Tabur Madina',
            'tagline' => 'Nutrisi Super dalam Kemasan Praktis',
            'short_description' => 'Kelor Tabur Madina (KeTaMa) adalah bubuk daun kelor alami yang praktis ditaburkan pada makanan dan minuman sehari-hari.',
            'logo_path' => null,
            'favicon_path' => null,
            'og_image_path' => null,
            'whatsapp_number' => '6282189981423',
            'whatsapp_message' => 'Halo Kelor Tabur Madina, saya ingin bertanya tentang produk Kelor Tabur.',
            'phone' => '0821-8998-1423',
            'email' => 'madinas.km20@gmail.com',
            'address' => 'Madina, Sumatera Utara, Indonesia',
            'operational_hours' => 'Senin – Sabtu, 08.00 – 17.00 WIB',
            'instagram_url' => null,
            'facebook_url' => null,
            'shopee_url' => null,
            'tokopedia_url' => null,
            'tiktok_url' => null,
            'map_embed' => null,
            'accent_color' => '#059669',
            'meta_title' => 'Kelor Tabur Madina (KeTaMa) — Nutrisi Super dalam Kemasan Praktis',
            'meta_description' => 'Kelor Tabur Madina (KeTaMa): bubuk daun kelor 100% alami, tanpa pengawet, praktis ditabur pada makanan dan minuman. Tersedia ukuran 25 gr, 120 gr, dan 250 gr.',
            'copyright_text' => 'Kelor Tabur Madina. Semua hak dilindungi.',
        ])->save();
    }

    private function seedSections(): void
    {
        $sections = [
            [
                'key' => 'hero',
                'eyebrow' => '100% Daun Kelor Alami',
                'title' => 'Nutrisi Super dalam Kemasan Praktis',
                'subtitle' => 'Kelor Tabur Madina (KeTaMa) menghadirkan kebaikan daun kelor pilihan dalam taburan halus yang siap menemani menu harian keluarga. Alami, praktis, dan kaya nutrisi.',
                'body' => 'Dari Madina untuk keluarga Indonesia.',
                'image' => 'assets/legacy/logo.webp',
                'image_width' => 600,
                'image_height' => 600,
                'button_text' => 'Lihat Katalog',
                'button_url' => '#katalog',
                'sort_order' => 1,
            ],
            [
                'key' => 'about',
                'eyebrow' => 'Tentang KeTaMa',
                'title' => 'Dari Daun Kelor Pilihan, untuk Keluarga Sehat',
                'subtitle' => 'Kelor Tabur Madina lahir dari keyakinan sederhana: sayuran terbaik seharusnya mudah dinikmati setiap hari.',
                'body' => "Kelor Tabur Madina (KeTaMa) adalah produk olahan daun kelor (Moringa oleifera) yang dipanen dari kebun mitra, dipilih daun muda berkualitas, lalu dikeringkan dan digiling dengan proses yang bersih dan higienis. Hasilnya adalah bubuk kelor halus berwarna hijau alami yang mudah ditaburkan pada makanan maupun minuman.\n\nVisi kami: menghadirkan sumber gizi alami yang praktis dan terjangkau bagi setiap keluarga.\n\nMisi kami: menjaga kualitas bahan baku, mengedukasi manfaat kelor, serta menghadirkan produk yang aman dan ramah untuk kebutuhan harian.",
                'image' => 'assets/legacy/logo3.webp',
                'image_width' => 848,
                'image_height' => 1200,
                'button_text' => 'Kenali Produk Kami',
                'button_url' => '#katalog',
                'sort_order' => 2,
            ],
            [
                'key' => 'advantages',
                'eyebrow' => 'Mengapa KeTaMa',
                'title' => 'Keunggulan yang Bisa Anda Rasakan',
                'subtitle' => 'Dirancang untuk masuk ke rutinitas harian tanpa repot: cukup buka, tabur, dan nikmati.',
                'body' => '100% daun kelor alami · tanpa pengawet · praktis ditabur · kaya nutrisi.',
                'image' => null,
                'button_text' => null,
                'button_url' => null,
                'sort_order' => 3,
            ],
            [
                'key' => 'nutrition',
                'eyebrow' => 'Kandungan Nutrisi',
                'title' => 'Kecil Bentuknya, Padat Nutrisinya',
                'subtitle' => 'Daun kelor dikenal sebagai salah satu sumber gizi paling padat di dunia. Berikut perbandingannya dengan bahan makanan lain.',
                'body' => 'Sumber: Fugle LJ (1999), The Miracle Tree: Moringa oleifera: Natural Nutrition for the Tropics.',
                'image' => 'assets/legacy/kandungan.webp',
                'image_width' => 1115,
                'image_height' => 619,
                'button_text' => null,
                'button_url' => null,
                'sort_order' => 4,
            ],
            [
                'key' => 'how_to_use',
                'eyebrow' => 'Inspirasi Menu',
                'title' => 'Cara Menikmati Kelor Tabur',
                'subtitle' => 'Empat cara sederhana untuk menambahkan nutrisi kelor ke dalam rutinitas harian Anda.',
                'body' => 'Konsumsi secukupnya: tidak lebih dari 50–70 gram daun kelor segar per hari (setara ±10–15 sendok teh bubuk). Mulailah dari ½ sendok teh lalu tingkatkan secara bertahap. Hentikan penggunaan dan konsultasikan ke tenaga kesehatan bila muncul reaksi tidak nyaman.',
                'image' => null,
                'button_text' => null,
                'button_url' => null,
                'sort_order' => 5,
            ],
            [
                'key' => 'cta',
                'eyebrow' => 'Pesan Sekarang',
                'title' => 'Siap Merasakan Manfaat Kelor Tabur Madina?',
                'subtitle' => 'Mulai dari Rp10.000 untuk nutrisi super dalam kemasan praktis. Pesan langsung via WhatsApp, kami siap membantu.',
                'body' => 'Temukan nutrisi super dalam kemasan praktis untuk seluruh keluarga Anda.',
                'image' => 'assets/legacy/logo2.webp',
                'image_width' => 1181,
                'image_height' => 1181,
                'button_text' => 'Pesan via WhatsApp',
                'button_url' => null,
                'sort_order' => 6,
            ],
        ];

        foreach ($sections as $section) {
            Section::query()->updateOrCreate(
                ['key' => $section['key']],
                [...$section, 'is_active' => true],
            );
        }
    }

    private function seedCategories(): void
    {
        Category::query()->updateOrCreate(
            ['slug' => 'kelor-tabur-bubuk'],
            [
                'name' => 'Kelor Tabur Bubuk',
                'description' => 'Bubuk daun kelor murni dalam berbagai ukuran praktis untuk kebutuhan harian.',
                'sort_order' => 1,
                'is_active' => true,
            ],
        );

        Category::query()->updateOrCreate(
            ['slug' => 'perawatan-kulit'],
            [
                'name' => 'Perawatan Kulit',
                'description' => 'Kelor tabur untuk masker dan perawatan kulit alami.',
                'sort_order' => 2,
                'is_active' => true,
            ],
        );
    }

    private function seedProducts(): void
    {
        $bubuk = Category::query()->where('slug', 'kelor-tabur-bubuk')->first();
        $kulit = Category::query()->where('slug', 'perawatan-kulit')->first();

        $description = 'Kelor Tabur Madina terbuat dari daun kelor pilihan yang dikeringkan dan digiling halus. Tanpa pengawet, tanpa pewarna, dan tanpa perasa tambahan. Cocok ditaburkan pada telur, bakso, nugget tempe, sup, maupun diseduh sebagai teh kelor.';

        $composition = '100% daun kelor (Moringa oleifera) pilihan. Tanpa pengawet, tanpa pewarna, dan tanpa perasa tambahan.';

        $serving = "Minuman: seduh ½ sendok teh dengan air panas, tambahkan madu atau susu sesuai selera.\nMakanan: taburkan pada adonan telur, bakso, nugget tempe, atau masakan lainnya.\nKulit: campur 1 sendok makan kelor tabur dengan 1 sendok makan susu/madu/kolagen, aplikasikan sebagai masker.\nTanaman & ternak: campurkan dengan air sebagai nutrisi tambahan.";

        $nutrition = "Vitamin A: 10x lebih banyak dari wortel\nKalsium: 17x lebih banyak dari susu\nPotasium: 15x lebih banyak dari pisang\nVitamin C: 12x lebih banyak dari jeruk\nZat besi: 25x lebih banyak dari bayam\nProtein: 9x lebih banyak dari yogurt";

        $gallery = [
            'assets/legacy/telur.webp',
            'assets/legacy/bakso.webp',
            'assets/legacy/nuggetTempe.webp',
            'assets/legacy/teh.webp',
        ];

        $products = [
            [
                'slug' => 'kelor-tabur-madina-25-gr',
                'name' => 'Kelor Tabur Madina 25 gr',
                'category_id' => $bubuk?->id,
                'short_description' => 'Ukuran praktis untuk mencoba dan rutinitas harian. Cukup untuk beberapa porsi.',
                'description' => $description,
                'composition' => $composition,
                'serving_suggestion' => $serving,
                'nutrition_info' => $nutrition,
                'price' => 10000,
                'weight' => '25 gr',
                'variant' => 'Original',
                'image' => 'assets/legacy/logo.webp',
                'image_width' => 600,
                'image_height' => 600,
                'image_shape' => 'circle',
                'badge' => 'Terlaris',
                'gallery' => $gallery,
                'is_featured' => true,
                'sort_order' => 1,
            ],
            [
                'slug' => 'kelor-tabur-madina-120-gr',
                'name' => 'Kelor Tabur Madina 120 gr',
                'category_id' => $bubuk?->id,
                'short_description' => 'Ukuran favorit keluarga untuk stok bulanan. Lebih hemat untuk pemakaian rutin.',
                'description' => $description,
                'composition' => $composition,
                'serving_suggestion' => $serving,
                'nutrition_info' => $nutrition,
                'price' => 50000,
                'weight' => '120 gr',
                'variant' => 'Original',
                'image' => 'assets/legacy/logo3.webp',
                'image_width' => 848,
                'image_height' => 1200,
                'image_shape' => 'portrait',
                'badge' => 'Favorit Keluarga',
                'gallery' => null,
                'is_featured' => true,
                'sort_order' => 2,
            ],
            [
                'slug' => 'kelor-tabur-madina-250-gr',
                'name' => 'Kelor Tabur Madina 250 gr',
                'category_id' => $bubuk?->id,
                'short_description' => 'Paket hemat untuk keluarga besar, mitra, dan reseller.',
                'description' => $description,
                'composition' => $composition,
                'serving_suggestion' => $serving,
                'nutrition_info' => $nutrition,
                'price' => 100000,
                'weight' => '250 gr',
                'variant' => 'Original',
                'image' => 'assets/legacy/logo2.webp',
                'image_width' => 1181,
                'image_height' => 1181,
                'image_shape' => 'square',
                'badge' => 'Hemat',
                'gallery' => null,
                'is_featured' => false,
                'sort_order' => 3,
            ],
            [
                'slug' => 'kelor-tabur-untuk-kulit-25-gr',
                'name' => 'Kelor Tabur untuk Kulit 25 gr',
                'category_id' => $kulit?->id,
                'short_description' => 'Kelor tabur halus untuk campuran masker alami. Membantu merawat kulit dari luar.',
                'description' => 'Kelor Tabur untuk Kulit adalah bubuk daun kelor halus yang dapat dicampur dengan susu, madu, atau kolagen untuk dijadikan masker wajah alami. Gunakan secara rutin 2–3 kali seminggu untuk membantu kulit terasa lebih halus dan segar.',
                'composition' => '100% daun kelor (Moringa oleifera) pilihan yang digiling halus.',
                'serving_suggestion' => "Campurkan 1 sendok makan Kelor Tabur dengan 1 sendok makan susu/madu/kolagen hingga membentuk pasta kental.\nBersihkan wajah, lalu oleskan merata dan hindari area mata.\nDiamkan 15–20 menit, kemudian bilas dengan air hangat.\nGunakan 2–3 kali seminggu untuk hasil maksimal.",
                'nutrition_info' => 'Mengandung vitamin E, antioksidan alami, dan nutrisi lain yang bermanfaat untuk kesehatan kulit.',
                'price' => 10000,
                'weight' => '25 gr',
                'variant' => 'Untuk Kulit',
                'image' => 'assets/legacy/masker.webp',
                'image_width' => 123,
                'image_height' => 127,
                'image_shape' => 'square',
                'badge' => 'Baru',
                'gallery' => ['assets/legacy/masker.webp'],
                'is_featured' => false,
                'sort_order' => 4,
            ],
        ];

        foreach ($products as $product) {
            Product::query()->updateOrCreate(
                ['slug' => $product['slug']],
                [...$product, 'is_active' => true],
            );
        }
    }

    private function seedAdvantages(): void
    {
        $items = [
            ['Meningkatkan Daya Tahan Tubuh', 'Kandungan vitamin C dan antioksidan dalam kelor membantu memperkuat sistem imun tubuh.', 'shield'],
            ['Mencegah Stunting', 'Kaya nutrisi penting untuk pertumbuhan anak, membantu mencegah gangguan pertumbuhan.', 'sprout'],
            ['Mengatasi Alergi pada Telur', 'Kandungan alaminya membantu mengurangi reaksi alergi terhadap protein telur.', 'heart'],
            ['Memperkaya Zat Gizi pada Makanan', 'Menambahkan nilai gizi pada makanan sehari-hari dengan mudah.', 'sparkles'],
            ['Sumber Vitamin Alami', 'Solusi bagi yang tidak suka sayur berkuah tetapi tetap ingin mendapatkan manfaat sayuran.', 'sun'],
            ['Sayuran Simpel untuk Orang Sibuk', 'Praktis digunakan tanpa perlu mengolah sayuran segar.', 'clock'],
            ['Menstabilkan Tekanan Darah & Gula', 'Membantu mengontrol tekanan darah, kadar gula darah, dan menurunkan kolesterol.', 'activity'],
            ['Melembutkan Kulit', 'Kandungan vitamin E dan nutrisi lainnya bermanfaat untuk kesehatan kulit.', 'droplet'],
            ['Vitamin untuk Tanaman dan Ternak', 'Bisa digunakan sebagai suplemen alami untuk tanaman dan hewan ternak.', 'plant'],
            ['Membantu Penyembuhan Flu dan Batuk', 'Kandungan antiinflamasinya membantu meredakan gejala flu dan batuk.', 'wind'],
            ['Mengatasi Sulit Tidur', 'Minum teh kelor di malam hari membantu tidur lebih nyenyak dan berkualitas.', 'moon'],
        ];

        foreach ($items as $index => [$title, $description, $icon]) {
            ContentItem::query()->updateOrCreate(
                ['group' => 'advantages', 'title' => $title],
                [
                    'description' => $description,
                    'icon' => $icon,
                    'sort_order' => $index + 1,
                    'is_active' => true,
                ],
            );
        }
    }

    private function seedNutrition(): void
    {
        $facts = [
            ['Vitamin A', '10x lebih banyak dari wortel'],
            ['Kalsium', '17x lebih banyak dari susu'],
            ['Potasium', '15x lebih banyak dari pisang'],
            ['Vitamin C', '12x lebih banyak dari jeruk'],
            ['Zat Besi', '25x lebih banyak dari bayam'],
            ['Protein', '9x lebih banyak dari yogurt'],
        ];

        foreach ($facts as $index => [$title, $value]) {
            ContentItem::query()->updateOrCreate(
                ['group' => 'nutrition', 'title' => $title],
                ['value' => $value, 'sort_order' => $index + 1, 'is_active' => true],
            );
        }
    }

    private function seedServingSteps(): void
    {
        $steps = [
            ['Untuk Minuman', 'Seduh ½ sendok teh Kelor Tabur Madina dengan air panas. Tambahkan madu atau susu sesuai selera.', 'cup'],
            ['Untuk Makanan', 'Taburkan pada adonan telur, bakso, nugget tempe, atau masakan lainnya sebagai sayur praktis.', 'bowl'],
            ['Untuk Kulit', 'Campur 1 sendok makan Kelor Tabur dengan 1 sendok makan susu, madu, atau kolagen. Aplikasikan sebagai masker.', 'sparkles'],
            ['Untuk Tanaman & Ternak', 'Campurkan dengan air sebagai nutrisi tambahan untuk tanaman dan hewan ternak.', 'plant'],
        ];

        foreach ($steps as $index => [$title, $description, $icon]) {
            ContentItem::query()->updateOrCreate(
                ['group' => 'steps', 'title' => $title],
                [
                    'description' => $description,
                    'icon' => $icon,
                    'sort_order' => $index + 1,
                    'is_active' => true,
                ],
            );
        }
    }

    private function seedGallery(): void
    {
        $items = [
            ['Telur Dadar Kelor', 'Taburkan pada adonan telur sebelum digoreng.', 'assets/legacy/telur.webp', 413, 226],
            ['Bakso Kelor', 'Campurkan dalam adonan bakso.', 'assets/legacy/bakso.webp', 473, 255],
            ['Nugget Tempe Kelor', 'Tambahkan ke adonan nugget tempe.', 'assets/legacy/nuggetTempe.webp', 534, 328],
            ['Teh Kelor', 'Diseduh dengan air panas sebagai teh.', 'assets/legacy/teh.webp', 588, 397],
        ];

        foreach ($items as $index => [$title, $description, $image, $width, $height]) {
            ContentItem::query()->updateOrCreate(
                ['group' => 'gallery', 'title' => $title],
                [
                    'description' => $description,
                    'image' => $image,
                    'image_width' => $width,
                    'image_height' => $height,
                    'sort_order' => $index + 1,
                    'is_active' => true,
                ],
            );
        }
    }

    private function seedTestimonials(): void
    {
        $items = [
            ['Ibu Sari', 'Ibu Rumah Tangga', 'Praktis sekali untuk menu anak. Tinggal tabur di telur dadar, anak tidak sadar sedang makan sayur.', 5],
            ['Bapak Andi', 'Pekerja Kantoran', 'Saya bawa ke kantor dan seduh sebagai teh kelor. Badan terasa lebih ringan dan tidak repot.', 5],
            ['Ibu Rina', 'Pelanggan Setia', 'Ukuran 120 gr paling pas untuk stok sebulan. Harganya terjangkau dan kualitasnya konsisten.', 5],
            ['Komunitas DWP', 'Mitra Reseller', 'Produk mudah dijual karena kemasannya rapi dan manfaatnya mudah dijelaskan. Pelanggan banyak yang repeat order.', 5],
        ];

        foreach ($items as $index => [$name, $role, $content, $rating]) {
            Testimonial::query()->updateOrCreate(
                ['name' => $name],
                [
                    'role' => $role,
                    'content' => $content,
                    'rating' => $rating,
                    'sort_order' => $index + 1,
                    'is_active' => true,
                ],
            );
        }
    }

    private function seedCertifications(): void
    {
        $items = [
            ['P-IRT', 'Sertifikasi P-IRT sedang dalam proses pelengkapan.', 1],
            ['Halal', 'Sertifikasi halal sedang dalam proses pengajuan.', 2],
            ['UMKM Terdaftar', 'Usaha Kelor Tabur Madina terdaftar sebagai UMKM binaan.', 3],
        ];

        foreach ($items as [$name, $description, $sort]) {
            Certification::query()->updateOrCreate(
                ['name' => $name],
                [
                    'description' => $description,
                    'is_active' => false,
                    'sort_order' => $sort,
                ],
            );
        }
    }

    private function seedFaqs(): void
    {
        $items = [
            ['Apa itu Kelor Tabur Madina?', 'Kelor Tabur Madina (KeTaMa) adalah bubuk daun kelor alami yang diproses secara higienis sehingga praktis ditaburkan pada makanan dan minuman.', 1],
            ['Bagaimana cara mengonsumsi Kelor Tabur?', 'Untuk minuman, seduh ½ sendok teh dengan air panas. Untuk makanan, taburkan pada telur, bakso, nugget, atau masakan lain. Dapat juga dijadikan masker dengan campuran susu atau madu.', 2],
            ['Apakah aman untuk anak-anak?', 'Kelor adalah bahan pangan alami. Untuk anak-anak, gunakan dosis kecil terlebih dahulu dan konsultasikan dengan tenaga kesehatan bila anak memiliki kondisi khusus.', 3],
            ['Berapa lama produk dapat disimpan?', 'Simpan di tempat kering, sejuk, dan terhindar dari sinar matahari langsung. Tutup rapat kemasan setelah digunakan agar kualitas dan aroma tetap terjaga.', 4],
            ['Apakah ada efek samping?', 'Konsumsi daun kelor disarankan secukupnya, tidak lebih dari 50–70 gram daun segar per hari (setara ±10–15 sendok teh bubuk). Mulai dari dosis kecil dan hentikan bila muncul reaksi tidak nyaman. Produk ini bukan pengganti obat.', 5],
            ['Bagaimana cara memesan produk?', 'Pemesanan dapat dilakukan langsung melalui tombol WhatsApp di website. Sertakan nama produk, varian, dan jumlah yang ingin dipesan.', 6],
        ];

        foreach ($items as [$question, $answer, $sort]) {
            Faq::query()->updateOrCreate(
                ['question' => $question],
                [
                    'answer' => $answer,
                    'sort_order' => $sort,
                    'is_active' => true,
                ],
            );
        }
    }
}
