<?php
namespace Database\Seeders;
use App\Models\DigitalKey;
use App\Models\HomepageBlock;
use App\Models\Offer;
use App\Models\Product;
use App\Models\ProductPlatform;
use App\Models\Seller;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
class MarketplaceSeeder extends Seeder
{
    public function run(): void
    {
        $sellerNames = ['KeyForge','PixelKeys','GameVault LT','Nordic Keys','InstantPlay','KeyNest','PlayDirect','MegaKey Store'];
        $sellers = [];
        foreach ($sellerNames as $i => $name) {
            $sellers[] = Seller::updateOrCreate(['name' => $name], [
                'rating' => 4.5 + (($i % 5) * 0.1),
                'sales_count' => 1000 + ($i * 1373),
                'is_verified' => $i % 3 !== 2,
            ]);
        }
        $gradients = [
            'linear-gradient(135deg,#1a0533,#6d28d9)',
            'linear-gradient(135deg,#0f172a,#7c3aed)',
            'linear-gradient(135deg,#312e81,#db2777)',
            'linear-gradient(135deg,#111827,#f59e0b)',
            'linear-gradient(135deg,#052e16,#16a34a)',
            'linear-gradient(135deg,#1e1b4b,#06b6d4)',
        ];
        // Steam app ids, checked against the Steam store API on 2026-12-06.
        // Cover art comes from the Steam CDN at 600x900 (2:3, see DESIGN.md).
        // Null means the game is not sold on Steam (Minecraft, Zelda, Gran Turismo 7),
        // those products use the designed fallback tile in the frontend.
        $steamIds = [
            'Elden Ring' => 1245620,
            'Baldur\'s Gate 3' => 1086940,
            'The Witcher 3: Wild Hunt' => 292030,
            'Cyberpunk 2077' => 1091500,
            'Red Dead Redemption 2' => 1174180,
            'Grand Theft Auto V' => 3240220,
            'God of War Ragnarok' => 2322010,
            'Hogwarts Legacy' => 990080,
            'Minecraft' => null,
            'The Legend of Zelda: Tears of the Kingdom' => null,
            'EA Sports FC 25' => 2669320,
            'Call of Duty: Modern Warfare III' => 2519060,
            'Palworld' => 1623730,
            'Helldivers 2' => 553850,
            'Stardew Valley' => 413150,
            'Hades' => 1145360,
            'Hades II' => 1145350,
            'Hollow Knight' => 367520,
            'Elden Ring Nightreign' => 2622380,
            'Black Myth: Wukong' => 2358720,
            'Stellar Blade' => 3489700,
            'Spider-Man 2' => 2651280,
            'Ghost of Tsushima Director\'s Cut' => 2215430,
            'Sekiro: Shadows Die Twice' => 814380,
            'Dark Souls III' => 374320,
            'Persona 5 Royal' => 1687950,
            'Final Fantasy XIV Online' => 39210,
            'Final Fantasy VII Rebirth' => 2909400,
            'Dragon\'s Dogma 2' => 2054970,
            'Tekken 8' => 1778820,
            'Street Fighter 6' => 1364780,
            'Mortal Kombat 1' => 1971870,
            'Forza Horizon 5' => 1551360,
            'Gran Turismo 7' => null,
            'F1 24' => 2488620,
            'Cities: Skylines II' => 949230,
            'The Sims 4' => 1222670,
            'Planet Zoo' => 703080,
            'Factorio' => 427520,
            'Terraria' => 105600,
            'Valheim' => 892970,
            'Rust' => 252490,
            'ARK: Survival Ascended' => 2399830,
            'Dead by Daylight' => 381210,
            'Resident Evil 4 Remake' => 2050650,
            'Silent Hill 2 Remake' => 2124490,
            'It Takes Two' => 1426210,
            'A Way Out' => 1222700,
            'Portal 2' => 620,
            'The Talos Principle 2' => 835960,
            'Civilization VI' => 289070,
            'Age of Empires IV' => 1466860,
            'Total War: Warhammer III' => 1142710,
            'XCOM 2' => 268500
        ];
        $games = [
            ['title' => "Elden Ring", 'genre' => "RPG", 'platforms' => ["Steam", "Xbox", "PlayStation"], 'base_price' => 59.99, 'release_date' => '2022-02-25'],
            ['title' => "Baldur's Gate 3", 'genre' => "RPG", 'platforms' => ["Steam", "PlayStation", "Xbox"], 'base_price' => 59.99, 'release_date' => '2023-08-03'],
            ['title' => "The Witcher 3: Wild Hunt", 'genre' => "RPG", 'platforms' => ["Steam", "PlayStation", "Xbox", "Nintendo Switch"], 'base_price' => 39.99, 'release_date' => '2015-05-18'],
            ['title' => "Cyberpunk 2077", 'genre' => "RPG", 'platforms' => ["Steam", "PlayStation", "Xbox"], 'base_price' => 59.99, 'release_date' => '2020-12-10'],
            ['title' => "Red Dead Redemption 2", 'genre' => "Action Adventure", 'platforms' => ["Steam", "PlayStation", "Xbox"], 'base_price' => 59.99, 'release_date' => '2019-12-05'],
            ['title' => "Grand Theft Auto V", 'genre' => "Action Adventure", 'platforms' => ["Steam", "PlayStation", "Xbox"], 'base_price' => 29.99, 'release_date' => '2015-04-14'],
            ['title' => "God of War Ragnarok", 'genre' => "Action Adventure", 'platforms' => ["PlayStation", "Steam"], 'base_price' => 69.99, 'release_date' => '2022-11-09'],
            ['title' => "Hogwarts Legacy", 'genre' => "RPG", 'platforms' => ["Steam", "PlayStation", "Xbox", "Nintendo Switch"], 'base_price' => 59.99, 'release_date' => '2023-02-10'],
            ['title' => "Minecraft", 'genre' => "Sandbox", 'platforms' => ["PC", "Xbox", "Nintendo Switch"], 'base_price' => 29.99, 'release_date' => '2011-11-18'],
            ['title' => "The Legend of Zelda: Tears of the Kingdom", 'genre' => "Action Adventure", 'platforms' => ["Nintendo Switch"], 'base_price' => 69.99, 'release_date' => '2023-05-12'],
            ['title' => "EA Sports FC 25", 'genre' => "Sports", 'platforms' => ["Steam", "PlayStation", "Xbox", "Nintendo Switch"], 'base_price' => 69.99, 'release_date' => '2024-09-27'],
            ['title' => "Call of Duty: Modern Warfare III", 'genre' => "Shooter", 'platforms' => ["Steam", "PlayStation", "Xbox"], 'base_price' => 69.99, 'release_date' => '2023-11-10'],
            ['title' => "Palworld", 'genre' => "Survival", 'platforms' => ["Steam", "Xbox"], 'base_price' => 29.99, 'release_date' => '2024-01-19'],
            ['title' => "Helldivers 2", 'genre' => "Shooter", 'platforms' => ["Steam", "PlayStation"], 'base_price' => 39.99, 'release_date' => '2024-02-08'],
            ['title' => "Stardew Valley", 'genre' => "Simulation", 'platforms' => ["Steam", "Nintendo Switch", "PlayStation", "Xbox"], 'base_price' => 14.99, 'release_date' => '2016-02-26'],
            ['title' => "Hades", 'genre' => "Roguelike", 'platforms' => ["Steam", "Nintendo Switch", "PlayStation", "Xbox"], 'base_price' => 24.99, 'release_date' => '2020-09-17'],
            ['title' => "Hades II", 'genre' => "Roguelike", 'platforms' => ["Steam"], 'base_price' => 29.99, 'release_date' => '2024-05-06'],
            ['title' => "Hollow Knight", 'genre' => "Metroidvania", 'platforms' => ["Steam", "Nintendo Switch", "PlayStation", "Xbox"], 'base_price' => 14.99, 'release_date' => '2017-02-24'],
            ['title' => "Elden Ring Nightreign", 'genre' => "RPG", 'platforms' => ["Steam", "PlayStation", "Xbox"], 'base_price' => 39.99, 'release_date' => '2025-05-30'],
            ['title' => "Black Myth: Wukong", 'genre' => "Action RPG", 'platforms' => ["Steam", "PlayStation"], 'base_price' => 59.99, 'release_date' => '2024-08-20'],
            ['title' => "Stellar Blade", 'genre' => "Action Adventure", 'platforms' => ["PlayStation", "Steam"], 'base_price' => 69.99, 'release_date' => '2024-04-26'],
            ['title' => "Spider-Man 2", 'genre' => "Action Adventure", 'platforms' => ["PlayStation", "Steam"], 'base_price' => 69.99, 'release_date' => '2023-10-20'],
            ['title' => "Ghost of Tsushima Director's Cut", 'genre' => "Action Adventure", 'platforms' => ["PlayStation", "Steam"], 'base_price' => 59.99, 'release_date' => '2024-05-16'],
            ['title' => "Sekiro: Shadows Die Twice", 'genre' => "Action Adventure", 'platforms' => ["Steam", "PlayStation", "Xbox"], 'base_price' => 59.99, 'release_date' => '2019-03-22'],
            ['title' => "Dark Souls III", 'genre' => "RPG", 'platforms' => ["Steam", "PlayStation", "Xbox"], 'base_price' => 59.99, 'release_date' => '2016-04-12'],
            ['title' => "Persona 5 Royal", 'genre' => "JRPG", 'platforms' => ["Steam", "PlayStation", "Xbox", "Nintendo Switch"], 'base_price' => 59.99, 'release_date' => '2022-10-21'],
            ['title' => "Final Fantasy XIV Online", 'genre' => "MMO", 'platforms' => ["Steam", "PlayStation", "PC"], 'base_price' => 19.99, 'release_date' => '2013-08-27'],
            ['title' => "Final Fantasy VII Rebirth", 'genre' => "JRPG", 'platforms' => ["PlayStation", "Steam"], 'base_price' => 69.99, 'release_date' => '2024-02-29'],
            ['title' => "Dragon's Dogma 2", 'genre' => "RPG", 'platforms' => ["Steam", "PlayStation", "Xbox"], 'base_price' => 69.99, 'release_date' => '2024-03-22'],
            ['title' => "Tekken 8", 'genre' => "Fighting", 'platforms' => ["Steam", "PlayStation", "Xbox"], 'base_price' => 69.99, 'release_date' => '2024-01-26'],
            ['title' => "Street Fighter 6", 'genre' => "Fighting", 'platforms' => ["Steam", "PlayStation", "Xbox"], 'base_price' => 59.99, 'release_date' => '2023-06-02'],
            ['title' => "Mortal Kombat 1", 'genre' => "Fighting", 'platforms' => ["Steam", "PlayStation", "Xbox", "Nintendo Switch"], 'base_price' => 69.99, 'release_date' => '2023-09-19'],
            ['title' => "Forza Horizon 5", 'genre' => "Racing", 'platforms' => ["Steam", "Xbox"], 'base_price' => 59.99, 'release_date' => '2021-11-09'],
            ['title' => "Gran Turismo 7", 'genre' => "Racing", 'platforms' => ["PlayStation"], 'base_price' => 69.99, 'release_date' => '2022-03-04'],
            ['title' => "F1 24", 'genre' => "Racing", 'platforms' => ["Steam", "PlayStation", "Xbox"], 'base_price' => 69.99, 'release_date' => '2024-05-31'],
            ['title' => "Cities: Skylines II", 'genre' => "Simulation", 'platforms' => ["Steam", "Xbox"], 'base_price' => 49.99, 'release_date' => '2023-10-24'],
            ['title' => "The Sims 4", 'genre' => "Simulation", 'platforms' => ["Steam", "PlayStation", "Xbox"], 'base_price' => 39.99, 'release_date' => '2014-09-02'],
            ['title' => "Planet Zoo", 'genre' => "Simulation", 'platforms' => ["Steam", "PlayStation", "Xbox"], 'base_price' => 44.99, 'release_date' => '2019-11-05'],
            ['title' => "Factorio", 'genre' => "Simulation", 'platforms' => ["Steam"], 'base_price' => 35.0, 'release_date' => '2020-08-14'],
            ['title' => "Terraria", 'genre' => "Sandbox", 'platforms' => ["Steam", "Nintendo Switch", "PlayStation", "Xbox"], 'base_price' => 9.99, 'release_date' => '2011-05-16'],
            ['title' => "Valheim", 'genre' => "Survival", 'platforms' => ["Steam", "Xbox"], 'base_price' => 19.99, 'release_date' => '2021-02-02'],
            ['title' => "Rust", 'genre' => "Survival", 'platforms' => ["Steam", "PlayStation", "Xbox"], 'base_price' => 39.99, 'release_date' => '2018-02-08'],
            ['title' => "ARK: Survival Ascended", 'genre' => "Survival", 'platforms' => ["Steam", "PlayStation", "Xbox"], 'base_price' => 44.99, 'release_date' => '2023-10-25'],
            ['title' => "Dead by Daylight", 'genre' => "Horror", 'platforms' => ["Steam", "PlayStation", "Xbox", "Nintendo Switch"], 'base_price' => 19.99, 'release_date' => '2016-06-14'],
            ['title' => "Resident Evil 4 Remake", 'genre' => "Horror", 'platforms' => ["Steam", "PlayStation", "Xbox"], 'base_price' => 39.99, 'release_date' => '2023-03-24'],
            ['title' => "Silent Hill 2 Remake", 'genre' => "Horror", 'platforms' => ["Steam", "PlayStation"], 'base_price' => 69.99, 'release_date' => '2024-10-08'],
            ['title' => "It Takes Two", 'genre' => "Co-op Adventure", 'platforms' => ["Steam", "PlayStation", "Xbox", "Nintendo Switch"], 'base_price' => 39.99, 'release_date' => '2021-03-26'],
            ['title' => "A Way Out", 'genre' => "Co-op Adventure", 'platforms' => ["Steam", "PlayStation", "Xbox"], 'base_price' => 29.99, 'release_date' => '2018-03-23'],
            ['title' => "Portal 2", 'genre' => "Puzzle", 'platforms' => ["Steam", "Xbox", "Nintendo Switch"], 'base_price' => 9.99, 'release_date' => '2011-04-18'],
            ['title' => "The Talos Principle 2", 'genre' => "Puzzle", 'platforms' => ["Steam", "PlayStation", "Xbox"], 'base_price' => 29.99, 'release_date' => '2023-11-02'],
            ['title' => "Civilization VI", 'genre' => "Strategy", 'platforms' => ["Steam", "Nintendo Switch", "PlayStation", "Xbox"], 'base_price' => 59.99, 'release_date' => '2016-10-21'],
            ['title' => "Age of Empires IV", 'genre' => "Strategy", 'platforms' => ["Steam", "Xbox"], 'base_price' => 39.99, 'release_date' => '2021-10-28'],
            ['title' => "Total War: Warhammer III", 'genre' => "Strategy", 'platforms' => ["Steam"], 'base_price' => 59.99, 'release_date' => '2022-02-17'],
            ['title' => "XCOM 2", 'genre' => "Strategy", 'platforms' => ["Steam", "PlayStation", "Xbox"], 'base_price' => 59.99, 'release_date' => '2016-02-05'],        ];
        foreach ($games as $i => $game) {
            $product = Product::updateOrCreate(['slug' => Str::slug($game['title'])], [
                'title' => $game['title'],
                'description' => $game['title'] . ' digital key. Instant delivery after checkout. This is seeded demo data for the marketplace, written for this project.',
                'genre' => $game['genre'],
                'release_date' => $game['release_date'],
                'base_price' => $game['base_price'],
                'cover_label' => Str::upper(Str::substr($game['title'], 0, 2)),
                'cover_gradient' => $gradients[$i % count($gradients)],
                'cover_image_url' => isset($steamIds[$game['title']]) && $steamIds[$game['title']]
                    ? 'https://cdn.cloudflare.steamstatic.com/steam/apps/' . $steamIds[$game['title']] . '/library_600x900.jpg'
                    : null,
                'sales_count' => (53 - $i) * 173 + (($i * 37) % 90),
                'is_active' => true,
            ]);
            foreach ($game['platforms'] as $platform) {
                ProductPlatform::firstOrCreate(['product_id' => $product->id, 'platform' => $platform]);
            }
            $offerCount = 2 + ($i % 4);
            for ($j = 0; $j < $offerCount; $j++) {
                $seller = $sellers[($i + $j) % count($sellers)];
                $factor = 0.82 + ((($i * 7) + ($j * 13)) % 25) / 100;
                $price = round($game['base_price'] * $factor, 2);
                $region = ($j % 3 === 2) ? 'Europe' : 'Global';
                $keyCount = 5 + ((($i + $j) % 16));
                $offer = Offer::updateOrCreate(
                    ['product_id' => $product->id, 'seller_id' => $seller->id, 'region' => $region],
                    ['price' => $price, 'stock_count' => $keyCount, 'delivery_type' => 'instant']
                );
                for ($k = 1; $k <= $keyCount; $k++) {
                    $code = sprintf('ENEBA-%05d-%05d-%05d', $product->id, $offer->id, $k);
                    DigitalKey::firstOrCreate(['key_value' => $code], [
                        'offer_id' => $offer->id, 'status' => 'available',
                    ]);
                }
            }
        }
        $blocks = [
            ['block_key' => 'hero', 'title' => 'Top deals, instant delivery', 'position' => 1, 'config' => ['limit' => 3]],
            ['block_key' => 'best-sellers', 'title' => 'Best sellers', 'position' => 2, 'config' => ['limit' => 10, 'sort' => 'sales']],
            ['block_key' => 'deals', 'title' => 'Deals of the day', 'position' => 3, 'config' => ['limit' => 10, 'sort' => 'discount']],
            ['block_key' => 'trending', 'title' => 'Trending now', 'position' => 4, 'config' => ['limit' => 10, 'sort' => 'views']],
            ['block_key' => 'new-releases', 'title' => 'New releases', 'position' => 5, 'config' => ['limit' => 10, 'sort' => 'release_date']],
        ];
        foreach ($blocks as $block) {
            HomepageBlock::updateOrCreate(['block_key' => $block['block_key']], $block + ['is_enabled' => true]);
        }
        User::updateOrCreate(['email' => 'demo@eneba.local'], [
            'name' => 'Demo User', 'password' => Hash::make('demo1234'),
        ]);
    }
}
