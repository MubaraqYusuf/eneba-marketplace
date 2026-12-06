<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
class MarketplaceSeeder extends Seeder
{
    public function run(): void
    {
        // Why bulk writes: this seeder used to write row by row through the
        // models, roughly 2,700 saves and about 5,000 queries. Against a
        // remote database every query is a network round trip, so seeding
        // at deploy time crawled. The data below is unchanged, only the
        // write path changed: rows are built as arrays and written with
        // chunked upsert and insertOrIgnore calls, and ids are read back
        // with bulk selects keyed by the unique columns. Still idempotent:
        // a second run writes the same values and adds no rows.
        //
        // One timestamp for every row this run writes. Bulk writes do not
        // manage timestamps the way model saves do, so they are set here.
        $now = now()->format('Y-m-d H:i:s');

        // Sellers first: offers need their ids. One upsert for all eight,
        // keyed on the unique name.
        $sellerNames = ['KeyForge','PixelKeys','GameVault LT','Nordic Keys','InstantPlay','KeyNest','PlayDirect','MegaKey Store'];
        $sellerRows = [];
        foreach ($sellerNames as $i => $name) {
            $sellerRows[] = [
                'name' => $name,
                'rating' => 4.5 + (($i % 5) * 0.1),
                'sales_count' => 1000 + ($i * 1373),
                'is_verified' => $i % 3 !== 2,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }
        DB::table('sellers')->upsert($sellerRows, ['name'], ['rating', 'sales_count', 'is_verified', 'updated_at']);
        $sellerIds = DB::table('sellers')->pluck('id', 'name');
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
        // Search aliases: the short names people actually type.
        $aliases = [
            'Elden Ring' => 'elden ring, souls game',
            'Baldur\'s Gate 3' => 'bg3, baldurs gate',
            'The Witcher 3: Wild Hunt' => 'witcher, witcher 3, tw3',
            'Cyberpunk 2077' => 'cyberpunk, cp2077',
            'Red Dead Redemption 2' => 'rdr2, rdr 2, red dead',
            'Grand Theft Auto V' => 'gta, gta v, gta 5, grand theft auto',
            'God of War Ragnarok' => 'gow, god of war, gow ragnarok',
            'Hogwarts Legacy' => 'hogwarts, harry potter game',
            'Minecraft' => 'mc, minecraft java',
            'The Legend of Zelda: Tears of the Kingdom' => 'zelda, totk, zelda totk',
            'EA Sports FC 25' => 'fifa, fifa 25, fc 25, ea fc',
            'Call of Duty: Modern Warfare III' => 'cod, mw3, call of duty, modern warfare 3',
            'Palworld' => 'pal world',
            'Helldivers 2' => 'helldivers, hd2',
            'Stardew Valley' => 'stardew',
            'Hades' => 'hades 1',
            'Hades II' => 'hades 2',
            'Hollow Knight' => 'hk, hollow knight silksong predecessor',
            'Elden Ring Nightreign' => 'nightreign, elden ring co op',
            'Black Myth: Wukong' => 'wukong, black myth',
            'Stellar Blade' => 'stellarblade',
            'Spider-Man 2' => 'spiderman, spider man, marvels spider man, spiderman 2',
            'Ghost of Tsushima Director\'s Cut' => 'ghost of tsushima, got, tsushima',
            'Sekiro: Shadows Die Twice' => 'sekiro',
            'Dark Souls III' => 'dark souls 3, ds3, dark souls',
            'Persona 5 Royal' => 'persona 5, p5r',
            'Final Fantasy XIV Online' => 'ff14, ffxiv, final fantasy 14',
            'Final Fantasy VII Rebirth' => 'ff7 rebirth, ffvii, final fantasy 7',
            'Dragon\'s Dogma 2' => 'dragons dogma, dd2',
            'Tekken 8' => 'tekken',
            'Street Fighter 6' => 'sf6, street fighter',
            'Mortal Kombat 1' => 'mk1, mortal kombat',
            'Forza Horizon 5' => 'forza, fh5',
            'Gran Turismo 7' => 'gt7, gran turismo',
            'F1 24' => 'f1, formula 1 game',
            'Cities: Skylines II' => 'cities skylines 2, cs2 city builder',
            'The Sims 4' => 'sims, sims 4',
            'Planet Zoo' => 'zoo tycoon style',
            'Factorio' => 'factory builder',
            'Terraria' => '2d minecraft style',
            'Valheim' => 'viking survival',
            'Rust' => 'rust survival',
            'ARK: Survival Ascended' => 'ark, ark ascended, dinosaur survival',
            'Dead by Daylight' => 'dbd, dead by daylight horror',
            'Resident Evil 4 Remake' => 're4, resident evil 4, re4 remake',
            'Silent Hill 2 Remake' => 'sh2, silent hill 2, silent hill',
            'It Takes Two' => 'it takes 2, co op game',
            'A Way Out' => 'prison escape co op',
            'Portal 2' => 'portal, portal two',
            'The Talos Principle 2' => 'talos principle',
            'Civilization VI' => 'civ 6, civ vi, civilization',
            'Age of Empires IV' => 'aoe4, age of empires 4, aoe',
            'Total War: Warhammer III' => 'warhammer 3, total war warhammer, tww3',
            'XCOM 2' => 'xcom, x com 2',
        ];
        // Descriptions written for this project, in our own words.
        // Two or three plain sentences per game: what it is, what you do.
        $descriptions = [
            'Elden Ring' => 'A huge open world action RPG set in the Lands Between, a broken kingdom of castles, swamps and demigods. You explore on foot and on horseback, fight bosses that punish every mistake, and build your character around almost any weapon or spell you find. Hard, strange and full of secrets.',
            'Baldur\'s Gate 3' => 'A story heavy RPG where your choices drive almost everything. You build a party of companions, talk, sneak or fight your way through a long campaign, and roll dice on the big moments. Combat is turn based, so you win fights by thinking, not by reflexes.',
            'The Witcher 3: Wild Hunt' => 'You play Geralt, a monster hunter for hire, searching for his adopted daughter across a war torn open world. The main story is strong, and the side quests are famously just as good, full of hard choices and grey outcomes. Add monster contracts, two big expansions and a card game people sink hours into.',
            'Cyberpunk 2077' => 'A first person RPG set in Night City, a bright, violent future city that never sleeps. You play V, a mercenary with a ticking clock in their head, taking jobs for gangs, corpos and fixers. Gunplay, hacking and blades all work, so you build the fighter you want.',
            'Red Dead Redemption 2' => 'A slow, detailed western about the end of the outlaw era. You ride with the Van der Linde gang as Arthur Morgan, hunting, robbing and running from the law across mountains, swamps and dusty towns. The world reacts to how you behave, for better or worse.',
            'Grand Theft Auto V' => 'Three criminals, one city. You switch between Michael, Franklin and Trevor as they pull off bigger and riskier heists across Los Santos and the desert beyond it. When the story pauses, the open world is yours: races, robberies, chaos, or just a drive up the coast.',
            'God of War Ragnarok' => 'Kratos and his son Atreus face Fimbulwinter, the long winter before Ragnarok. The combat is heavy and close up, axe throws, shield blocks and brutal finishers, and the story keeps the focus on a father and son who see the coming war very differently.',
            'Hogwarts Legacy' => 'An open world RPG set at Hogwarts in the 1800s, long before the books. You attend classes, learn spells, brew potions and explore the castle, Hogsmeade and the wild lands around them on a broom. A goblin rebellion and dark wizards give the school year real stakes.',
            'Minecraft' => 'The block building game with no fixed goal. Mine, craft and build whatever you can picture, alone or with friends, in a world generated fresh for you. Survive the nights, dig deep for diamonds, or switch to creative mode and just build.',
            'The Legend of Zelda: Tears of the Kingdom' => 'Link returns to a Hyrule that now stretches from floating sky islands down to a dark underground. The big new trick is building: stick parts together and make vehicles, bridges and machines that should not work but do. Shrines, bosses and a long rescue story fill the map.',
            'EA Sports FC 25' => 'The football game with the real leagues, clubs and players. Play quick matches, build a career, or put together your dream squad in Ultimate Team and take it online. Updated squads and the Rush mode, a fast five a side game, headline this year.',
            'Call of Duty: Modern Warfare III' => 'A fast military shooter with a short, punchy campaign and the full multiplayer package: team modes, big maps and the round based Zombies mode. Gunsmith lets you tune every weapon part by part. Built for quick matches and quicker reactions.',
            'Palworld' => 'A survival game where the creatures you catch, called Pals, do more than fight. They farm, build, carry and work your base while you explore, craft and take on bosses. Part monster collecting, part base building, all slightly unhinged.',
            'Helldivers 2' => 'A co op shooter where up to four players drop onto hostile planets to spread managed democracy, one bug and robot at a time. Teamwork is the whole game: call in strikes, share ammo, and try not to land on your friends. Friendly fire is always on, which is half the fun.',
            'Stardew Valley' => 'You inherit a run down farm and a quieter life. Grow crops, raise animals, fish, mine and get to know the people of Pelican Town across the seasons. There is no way to lose, just a farm that gets better the more care you give it.',
            'Hades' => 'A fast roguelike where you play Zagreus, son of Hades, fighting your way out of the underworld one run at a time. Every death sends you home, where the story moves on and the gods hand you new powers for the next attempt. Runs are short, sharp and hard to put down.',
            'Hades II' => 'The sequel puts you in control of Melinoe, princess of the dead, hunting the Titan Chronos. The combat adds magic and new weapons to the fast run based loop, and every failed attempt still moves the story and your powers forward. Death is progress here too.',
            'Hollow Knight' => 'A hand drawn action adventure in Hallownest, a ruined kingdom of bugs far underground. You explore a huge connected map, learn new moves that open old paths, and face bosses that demand patience. Quiet, sad and beautiful, with secrets in every corner.',
            'Elden Ring Nightreign' => 'A co op spin on Elden Ring built for three players and short, intense runs. Each session you cross a shrinking map, gear up fast, and face a Nightlord boss at the end. It keeps the hard FromSoftware fights and speeds everything else up.',
            'Black Myth: Wukong' => 'An action RPG drawn from Journey to the West. You play the Destined One, a monkey warrior with a transforming staff, fighting through Chinese myths, forests, deserts and a long line of inventive bosses. Every chapter feels like a painting you fight through.',
            'Stellar Blade' => 'A stylish action game set on a ruined future Earth. Eve, a soldier dropped from an orbital colony, fights the creatures that took the planet with fast sword combos, parries and big finishers. Between fights you explore the last human city and the wasteland around it.',
            'Spider-Man 2' => 'Peter Parker and Miles Morales share one open world New York. You swing between the two heroes as a new symbiote threat and Kraven the Hunter hit the city at the same time. Faster traversal, new powers and two full story lines in one game.',
            'Ghost of Tsushima Director\'s Cut' => 'A samurai open world set on Tsushima island during the Mongol invasion. Jin Sakai must choose between the honourable way he was raised and the ghost tactics that actually win. Sword duels, wind guided exploring and a very beautiful island. This cut adds the Iki Island expansion.',
            'Sekiro: Shadows Die Twice' => 'A precise action game about one swordsman and his prosthetic arm. There are no builds to hide behind: you learn each boss, parry their rhythm and break their posture. Set in a warped Sengoku era Japan of castles, monks and monsters.',
            'Dark Souls III' => 'The last entry in the Dark Souls series, set in a dying kingdom of ash and old lords. Combat is faster than the earlier games but just as unforgiving, and the world loops back on itself in ways that reward exploring. Every boss is a lesson.',
            'Persona 5 Royal' => 'By day you are a Tokyo school student. By night you and your friends enter the twisted palaces of corrupt adults and steal their hearts to change them. Part life sim, part dungeon crawler, all style. Royal adds a whole extra semester to the story.',
            'Final Fantasy XIV Online' => 'A long running MMO with a main story people praise like a single player RPG. You create a character, pick a job, and play through years of expansions, dungeons and raids, solo friendly or with a full party. One character can learn every job.',
            'Final Fantasy VII Rebirth' => 'The middle chapter of the FFVII remake trilogy. Cloud and the party leave Midgar and cross a wide open world of grasslands, deserts and theme parks, hunting Sephiroth. Combat mixes real time action with command based spells and abilities.',
            'Dragon\'s Dogma 2' => 'An open world RPG where you travel with Pawns, companions who learn from how you play and get hired by other players when you rest. Fights are physical: climb a griffin, topple an ogre, flood a valley. The world does not wait for you, and that is the point.',
            'Tekken 8' => 'The long running 3D fighting series at its most aggressive. A big roster of fighters, each with deep move lists, plus the new Heat system that rewards pressing the attack. Strong training tools make it a fair place to start, and the story mode goes fully over the top.',
            'Street Fighter 6' => 'Street fighting rebuilt for new players as much as veterans. Classic controls are there, and a modern control scheme lets beginners land specials with simple inputs. World Tour mode turns it into a globe trotting RPG between the ranked matches.',
            'Mortal Kombat 1' => 'A rebooted Mortal Kombat timeline with the series trademark: fast fights and very graphic finishers. Kameo fighters jump in to extend your combos, and the story mode plays like a martial arts film. Not one for the squeamish.',
            'Forza Horizon 5' => 'An open world racing festival across Mexico: volcanoes, jungles, deserts and cities, in hundreds of real cars. Race, drift, jump and explore at your own pace, alone or in convoys with friends. It is as much a car playground as a racing game.',
            'Gran Turismo 7' => 'A serious driving simulator built around car culture. Hundreds of cars to collect and tune, real tracks, licence tests that teach real technique, and races from Sunday cups to endurance events. For people who love cars, not just racing.',
            'F1 24' => 'The official Formula 1 game for the 2024 season: all the teams, drivers and tracks. Career mode lets you race as a real driver or your own rookie, and the handling model rewards smooth inputs. Quick races, time trials and full seasons are all here.',
            'Cities: Skylines II' => 'A deep city builder. Zone homes, shops and industry, then solve the traffic, power, water and budget problems your own layout creates. The simulation goes down to single citizens living their lives. Easy to start, endless to master.',
            'The Sims 4' => 'A life simulator with no win condition. Create people, build their homes, and steer their jobs, loves and disasters, or let them get on with it and watch. A huge catalogue of expansion packs adds seasons, pets, careers and more.',
            'Planet Zoo' => 'Build and run a zoo animal by animal. Design habitats that meet each species needs, keep guests happy, and breed and trade animals with other players. The building tools are deep enough to recreate real zoo architecture, fence by fence.',
            'Factorio' => 'An automation game. You crash land on an alien planet and build a factory that builds everything for you: miners, belts, trains, robots and finally a rocket to get home. The fun is watching a mess you designed turn into a machine that runs itself.',
            'Terraria' => 'A 2D sandbox adventure. Dig, build, craft and fight across a generated world that goes deep underground and up into the sky. Bosses mark your progress, and every new ore tier unlocks better gear for the next one. Small price, enormous game.',
            'Valheim' => 'A Viking survival game in a procedurally generated tenth world. Chop, build, sail and fight your way through bosses drawn from Norse myth, alone or with up to ten friends. Co op base building on a stormy sea is where it shines.',
            'Rust' => 'A hard multiplayer survival game where other players are the real danger. Gather, build a base, raid and be raided, on servers that wipe and restart on a cycle. Trust is a resource and it is always in short supply.',
            'ARK: Survival Ascended' => 'Survival on an island of dinosaurs, remade in a new engine. Punch trees, tame a T Rex, build from huts to fortresses, and explore caves and boss arenas, solo or on big multiplayer servers. The dinosaurs are the draw and they deliver.',
            'Dead by Daylight' => 'An asymmetric horror game: four survivors repair generators and escape, one killer hunts them. The roster is a horror hall of fame, original monsters and licensed icons. Every match is a short, tense story of hiding, chasing and near misses.',
            'Resident Evil 4 Remake' => 'Leon Kennedy goes to a remote Spanish village to rescue the president daughter and finds a cult, a parasite and a very bad day. The remake keeps the famous set pieces, modernises the combat and gives the knife a starring role. Action horror at its most polished.',
            'Silent Hill 2 Remake' => 'James Sunderland comes to the foggy town of Silent Hill after a letter from his dead wife. The remake keeps the slow psychological horror: empty streets, radio static and monsters that mean something. A story about guilt that stays with you.',
            'It Takes Two' => 'A co op only adventure built for two players. A divorcing couple are turned into dolls and must work together through a house and garden turned huge, with every level inventing a new mechanic. You cannot play it alone, and that is the design.',
            'A Way Out' => 'A co op prison break story for two players, split screen the whole way. Leo and Vincent plan, fight and drive their way out and across the country, and the story takes the partnership somewhere you will not expect. Built to be played on one couch.',
            'Portal 2' => 'A first person puzzle game with a gun that makes portals. You test, you escape, you test again, guided by the funniest robot villains in games. The single player campaign is a masterclass in teaching mechanics, and there is a full co op campaign on top.',
            'The Talos Principle 2' => 'A first person puzzle game about robots, philosophy and the end of humanity. You solve laser and logic puzzles across a huge island while the story asks what people were and what should come next. Beautiful, calm and quietly devastating.',
            'Civilization VI' => 'Build an empire from one settler to the space age, one turn at a time. Cities spread across the map district by district, and you can win by science, culture, religion, diplomacy or conquest. Famous for the one more turn problem.',
            'Age of Empires IV' => 'Real time strategy across the medieval world: Normans, Mongols, Abbasids and more, each playing differently. Build an economy, raise an army and win battles with counters and terrain. Documentary style campaign films sit between the missions.',
            'Total War: Warhammer III' => 'Grand strategy meets real time battles in the Warhammer fantasy world. Grow an empire on the campaign map, then fight the battles yourself with thousands of soldiers, monsters and magic on the field. The biggest and strangest Total War.',
            'XCOM 2' => 'Earth has already lost. You lead the resistance, a small team of soldiers fighting an alien occupation, mission by mission, with permadeath when they fall. Between missions you build your base and make hard calls with too few resources. Every loss has a name.',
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
        // Products: every row built in memory, then one upsert keyed on the
        // unique slug. Ids are read back in one query, keyed by slug.
        $productRows = [];
        foreach ($games as $i => $game) {
            $productRows[] = [
                'slug' => Str::slug($game['title']),
                'title' => $game['title'],
                'description' => $descriptions[$game['title']] ?? ($game['title'] . ' digital key. Instant delivery after checkout.'),
                'aliases' => $aliases[$game['title']] ?? null,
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
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }
        DB::table('products')->upsert($productRows, ['slug'], [
            'title', 'description', 'aliases', 'genre', 'release_date', 'base_price',
            'cover_label', 'cover_gradient', 'cover_image_url', 'sales_count', 'is_active', 'updated_at',
        ]);
        $productIds = DB::table('products')->pluck('id', 'slug');

        // Product platforms: chunked insertOrIgnore on the unique
        // (product_id, platform) pair.
        $platformRows = [];
        foreach ($games as $game) {
            $productId = $productIds[Str::slug($game['title'])];
            foreach ($game['platforms'] as $platform) {
                $platformRows[] = [
                    'product_id' => $productId,
                    'platform' => $platform,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
        }
        foreach (array_chunk($platformRows, 500) as $chunk) {
            DB::table('product_platforms')->insertOrIgnore($chunk);
        }

        // Offers have no unique constraint on (product_id, seller_id, region),
        // so there is no database conflict target to upsert against. Their
        // upsert is done by hand instead: build the wanted rows, read the
        // existing ones in one query, insert the missing ones in chunks and
        // update the changed ones with one UPDATE per chunk joined on a
        // VALUES list. Same end state as updateOrCreate, a handful of queries.
        $wantedOffers = [];
        foreach ($games as $i => $game) {
            $productId = $productIds[Str::slug($game['title'])];
            $offerCount = 2 + ($i % 4);
            for ($j = 0; $j < $offerCount; $j++) {
                $sellerId = $sellerIds[$sellerNames[($i + $j) % count($sellerNames)]];
                $factor = 0.82 + ((($i * 7) + ($j * 13)) % 25) / 100;
                $keyCount = 5 + ((($i + $j) % 16));
                $wantedOffers[] = [
                    'product_id' => $productId,
                    'seller_id' => $sellerId,
                    'region' => ($j % 3 === 2) ? 'Europe' : 'Global',
                    'price' => round($game['base_price'] * $factor, 2),
                    'stock_count' => $keyCount,
                    'delivery_type' => 'instant',
                    'key_count' => $keyCount,
                ];
            }
        }
        $existingOffers = [];
        foreach (DB::table('offers')->get(['id', 'product_id', 'seller_id', 'region', 'price', 'stock_count', 'delivery_type']) as $offer) {
            $existingOffers[$offer->product_id . '|' . $offer->seller_id . '|' . $offer->region] = $offer;
        }
        $offerInserts = [];
        $offerUpdates = [];
        foreach ($wantedOffers as $wanted) {
            $key = $wanted['product_id'] . '|' . $wanted['seller_id'] . '|' . $wanted['region'];
            $existing = $existingOffers[$key] ?? null;
            if ($existing === null) {
                $offerInserts[] = $wanted;
            } elseif ((float) $existing->price !== $wanted['price']
                || (int) $existing->stock_count !== $wanted['stock_count']
                || $existing->delivery_type !== $wanted['delivery_type']) {
                $offerUpdates[] = $wanted;
            }
        }
        foreach (array_chunk($offerInserts, 500) as $chunk) {
            $rows = [];
            foreach ($chunk as $offer) {
                $rows[] = [
                    'product_id' => $offer['product_id'],
                    'seller_id' => $offer['seller_id'],
                    'region' => $offer['region'],
                    'price' => $offer['price'],
                    'stock_count' => $offer['stock_count'],
                    'delivery_type' => $offer['delivery_type'],
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
            DB::table('offers')->insert($rows);
        }
        foreach (array_chunk($offerUpdates, 500) as $chunk) {
            $tuples = implode(', ', array_fill(0, count($chunk), '(?::bigint, ?::bigint, ?, ?::numeric, ?::integer, ?, ?::timestamp)'));
            $bindings = [];
            foreach ($chunk as $offer) {
                array_push($bindings, $offer['product_id'], $offer['seller_id'], $offer['region'],
                    number_format($offer['price'], 2, '.', ''), $offer['stock_count'], $offer['delivery_type'], $now);
            }
            DB::statement(
                'UPDATE offers AS o SET price = v.price, stock_count = v.stock_count, delivery_type = v.delivery_type, updated_at = v.updated_at '
                . "FROM (VALUES {$tuples}) AS v(product_id, seller_id, region, price, stock_count, delivery_type, updated_at) "
                . 'WHERE o.product_id = v.product_id AND o.seller_id = v.seller_id AND o.region = v.region',
                $bindings
            );
        }
        $offerIds = [];
        foreach (DB::table('offers')->get(['id', 'product_id', 'seller_id', 'region']) as $offer) {
            $offerIds[$offer->product_id . '|' . $offer->seller_id . '|' . $offer->region] = $offer->id;
        }

        // Digital keys: every key row built in memory, then chunked
        // insertOrIgnore on the unique key_value instead of one firstOrCreate
        // per key. Existing keys keep their status, so a key that was sold
        // stays sold on a reseed, same as before.
        $keyRows = [];
        foreach ($wantedOffers as $offer) {
            $offerId = $offerIds[$offer['product_id'] . '|' . $offer['seller_id'] . '|' . $offer['region']];
            for ($k = 1; $k <= $offer['key_count']; $k++) {
                $keyRows[] = [
                    'offer_id' => $offerId,
                    'key_value' => sprintf('ENEBA-%05d-%05d-%05d', $offer['product_id'], $offerId, $k),
                    'status' => 'available',
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
        }
        foreach (array_chunk($keyRows, 1000) as $chunk) {
            DB::table('digital_keys')->insertOrIgnore($chunk);
        }

        // Homepage blocks: one upsert keyed on the unique block_key. The
        // config column is json, so it is encoded by hand for the query
        // builder.
        $blocks = [
            ['block_key' => 'hero', 'title' => 'Top deals, instant delivery', 'position' => 1, 'config' => ['limit' => 3]],
            ['block_key' => 'best-sellers', 'title' => 'Best sellers', 'position' => 2, 'config' => ['limit' => 10, 'sort' => 'sales']],
            ['block_key' => 'deals', 'title' => 'Deals of the day', 'position' => 3, 'config' => ['limit' => 10, 'sort' => 'discount']],
            ['block_key' => 'trending', 'title' => 'Trending now', 'position' => 4, 'config' => ['limit' => 10, 'sort' => 'views']],
            ['block_key' => 'new-releases', 'title' => 'New releases', 'position' => 5, 'config' => ['limit' => 10, 'sort' => 'release_date']],
        ];
        $blockRows = [];
        foreach ($blocks as $block) {
            $blockRows[] = [
                'block_key' => $block['block_key'],
                'title' => $block['title'],
                'position' => $block['position'],
                'config' => json_encode($block['config']),
                'is_enabled' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }
        DB::table('homepage_blocks')->upsert($blockRows, ['block_key'], ['title', 'position', 'config', 'is_enabled', 'updated_at']);

        // Demo user: one upsert keyed on the unique email.
        DB::table('users')->upsert([[
            'name' => 'Demo User',
            'email' => 'demo@eneba.local',
            'password' => Hash::make('demo1234'),
            'created_at' => $now,
            'updated_at' => $now,
        ]], ['email'], ['name', 'password', 'updated_at']);
    }
}
