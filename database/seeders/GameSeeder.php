<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Game;
use App\Models\Platform;
use Illuminate\Database\Seeder;

class GameSeeder extends Seeder
{
    /**
     * Run the database seeds with authentic games and official Steam artwork.
     */
    public function run(): void
    {
        // Nettoyage strict pour éviter tout doublon dans le catalogue
        \Illuminate\Support\Facades\Schema::disableForeignKeyConstraints();
        \Illuminate\Support\Facades\DB::table('game_platform')->truncate();
        Game::truncate();
        \Illuminate\Support\Facades\Schema::enableForeignKeyConstraints();

        $categories = Category::all()->keyBy('name');
        $platforms = Platform::all()->keyBy('name');

        $steamGames = [
            [
                'title' => 'The Witcher 3: Wild Hunt',
                'app_id' => 292030,
                'synopsis' => "Incarnez Geralt de Riv, mercenaire et tueur de monstres légendaire, dans un continent déchiré par la guerre à la recherche de l'Enfant de la Prophétie, une arme vivante capable de changer la face du monde.",
                'release_year' => 2015,
                'rating' => 4.9,
                'playtime_hours' => 100,
                'featured' => true,
                'status' => 'Disponible',
                'category' => 'RPG',
                'platforms' => ['PC', 'PS5', 'Xbox', 'Nintendo Switch'],
            ],
            [
                'title' => 'Cyberpunk 2077',
                'app_id' => 1091500,
                'synopsis' => "Night City, une mégalopole californienne obsédée par le pouvoir, le glamour et les modifications corporelles. Incarnez V, mercenaire hors-la-loi, à la recherche d'un implant unique détenant la clé de l'immortalité.",
                'release_year' => 2020,
                'rating' => 4.7,
                'playtime_hours' => 60,
                'featured' => true,
                'status' => 'Disponible',
                'category' => 'RPG',
                'platforms' => ['PC', 'PS5', 'Xbox'],
            ],
            [
                'title' => 'Elden Ring',
                'app_id' => 1245620,
                'synopsis' => "L'Ordre d'or a été brisé. Dans l'Entre-terre régi par la reine Marika l'Éternelle, brandissez la puissance du Cercle d'Elden et devenez le Seigneur d'Elden dans un monde immense et mystérieux.",
                'release_year' => 2022,
                'rating' => 4.9,
                'playtime_hours' => 90,
                'featured' => true,
                'status' => 'Disponible',
                'category' => 'Action',
                'platforms' => ['PC', 'PS5', 'Xbox'],
            ],
            [
                'title' => 'Red Dead Redemption 2',
                'app_id' => 1174180,
                'synopsis' => "Amérique, 1899. L'ère de l'Ouest sauvage touche à sa fin. Après un braquage qui a mal tourné dans la ville de Blackwater, Arthur Morgan et la bande de Dutch van der Linde sont contraints de fuir à travers le pays.",
                'release_year' => 2018,
                'rating' => 4.9,
                'playtime_hours' => 85,
                'featured' => true,
                'status' => 'Disponible',
                'category' => 'Aventure',
                'platforms' => ['PC', 'PS5', 'Xbox'],
            ],
            [
                'title' => "Baldur's Gate 3",
                'app_id' => 1086940,
                'synopsis' => "Rassemblez votre groupe et retournez dans les Royaumes Oubliés. Une histoire d'amitié, de trahison, de sacrifice et de survie, où l'attrait du pouvoir absolu ne cessera de vous tenter.",
                'release_year' => 2023,
                'rating' => 4.9,
                'playtime_hours' => 120,
                'featured' => true,
                'status' => 'Disponible',
                'category' => 'RPG',
                'platforms' => ['PC', 'PS5', 'Xbox'],
            ],
            [
                'title' => 'Black Myth: Wukong',
                'app_id' => 2358720,
                'synopsis' => "Inspiré de la mythologie chinoise et du roman classique La Pérégrination vers l'Ouest. Incarnez le Prédestiné et partez explorer les merveilles et les secrets d'un monde fantastique époustouflant.",
                'release_year' => 2024,
                'rating' => 4.8,
                'playtime_hours' => 45,
                'featured' => true,
                'status' => 'Disponible',
                'category' => 'Action',
                'platforms' => ['PC', 'PS5'],
            ],
            [
                'title' => 'Ghost of Tsushima DIRECTOR\'S CUT',
                'app_id' => 2215430,
                'synopsis' => "À la fin du XIIIe siècle, l'empire mongol ravage des nations entières. L'île de Tsushima est le seul rempart entre le Japon et l'invasion. Le samouraï Jin Sakai doit briser ses traditions pour devenir le Fantôme.",
                'release_year' => 2024,
                'rating' => 4.8,
                'playtime_hours' => 50,
                'featured' => false,
                'status' => 'Disponible',
                'category' => 'Action',
                'platforms' => ['PC', 'PS5'],
            ],
            [
                'title' => 'God of War',
                'app_id' => 1593500,
                'synopsis' => "Sa vengeance contre les dieux de l'Olympe bien derrière lui, Kratos vit désormais dans le royaume des divinités et des monstres nordiques. Avec son fils Atreus, il s'engage dans un périple initiatique périlleux.",
                'release_year' => 2022,
                'rating' => 4.9,
                'playtime_hours' => 35,
                'featured' => false,
                'status' => 'Disponible',
                'category' => 'Action',
                'platforms' => ['PC', 'PS5'],
            ],
            [
                'title' => 'Marvel\'s Spider-Man Remastered',
                'app_id' => 1817070,
                'synopsis' => "Les mondes de Peter Parker et de Spider-Man se heurtent dans une histoire originale bourrée d'action. Traversez New York en voltigeant de toile en toile avec une fluidité spectaculaire.",
                'release_year' => 2022,
                'rating' => 4.8,
                'playtime_hours' => 30,
                'featured' => false,
                'status' => 'Disponible',
                'category' => 'Action',
                'platforms' => ['PC', 'PS5'],
            ],
            [
                'title' => 'Hollow Knight',
                'app_id' => 367520,
                'synopsis' => "Forgez votre propre chemin dans Hallownest ! Une aventure d'action épique à travers un vaste royaume en ruines d'insectes et de héros, dessiné à la main dans un style 2D envoûtant.",
                'release_year' => 2017,
                'rating' => 4.9,
                'playtime_hours' => 40,
                'featured' => false,
                'status' => 'Disponible',
                'category' => 'Aventure',
                'platforms' => ['PC', 'Nintendo Switch', 'PS5', 'Xbox'],
            ],
            [
                'title' => 'Horizon Zero Dawn Complete Edition',
                'app_id' => 1151640,
                'synopsis' => "Découvrez la quête légendaire d'Aloy pour percer les mystères d'un monde dominé par de redoutables machines. Rejetée par sa tribu, la jeune chasseresse lutte pour dévoiler son passé et sauver l'avenir.",
                'release_year' => 2020,
                'rating' => 4.7,
                'playtime_hours' => 55,
                'featured' => false,
                'status' => 'Disponible',
                'category' => 'Aventure',
                'platforms' => ['PC', 'PS5'],
            ],
            [
                'title' => 'Grand Theft Auto V',
                'app_id' => 271590,
                'synopsis' => "Quand un jeune arnaqueur, un braqueur de banque à la retraite et un psychopathe terrifiant se retrouvent empêtrés dans le grand banditisme, ils doivent combiner leurs forces pour réussir une série de casses audacieux.",
                'release_year' => 2015,
                'rating' => 4.7,
                'playtime_hours' => 70,
                'featured' => false,
                'status' => 'Disponible',
                'category' => 'Action',
                'platforms' => ['PC', 'PS5', 'Xbox'],
            ],
            [
                'title' => 'Resident Evil 4',
                'app_id' => 2050650,
                'synopsis' => "La survie n'est que le début. Six ans se sont écoulés depuis la catastrophe biologique de Raccoon City. L'agent Leon S. Kennedy est envoyé dans un village européen isolé pour secourir la fille du président.",
                'release_year' => 2023,
                'rating' => 4.9,
                'playtime_hours' => 25,
                'featured' => false,
                'status' => 'Disponible',
                'category' => 'Action',
                'platforms' => ['PC', 'PS5', 'Xbox'],
            ],
            [
                'title' => 'Hades',
                'app_id' => 1145360,
                'synopsis' => "Défiez le dieu des morts en vous frayant un chemin hors des Enfers dans ce rogue-like dungeon crawler nerveux signé Supergiant Games, acclamé par la critique internationale.",
                'release_year' => 2020,
                'rating' => 4.9,
                'playtime_hours' => 50,
                'featured' => false,
                'status' => 'Disponible',
                'category' => 'Action',
                'platforms' => ['PC', 'Nintendo Switch', 'PS5', 'Xbox'],
            ],
            [
                'title' => 'Forza Horizon 5',
                'app_id' => 1551360,
                'synopsis' => "Votre aventure Horizon ultime vous attend ! Explorez les paysages vibrants et en constante évolution du Mexique au volant de centaines des plus belles voitures de course au monde.",
                'release_year' => 2021,
                'rating' => 4.7,
                'playtime_hours' => 40,
                'featured' => false,
                'status' => 'Disponible',
                'category' => 'Course',
                'platforms' => ['PC', 'Xbox'],
            ],
            [
                'title' => 'Star Wars Jedi: Survivor',
                'app_id' => 1774580,
                'synopsis' => "L'histoire de Cal Kestis continue dans Star Wars Jedi: Survivor, un jeu d'action-aventure galactique à la troisième personne qui explore les heures les plus sombres de la galaxie.",
                'release_year' => 2023,
                'rating' => 4.6,
                'playtime_hours' => 35,
                'featured' => false,
                'status' => 'Disponible',
                'category' => 'Aventure',
                'platforms' => ['PC', 'PS5', 'Xbox'],
            ],
            [
                'title' => 'Death Stranding DIRECTOR\'S CUT',
                'app_id' => 1850570,
                'synopsis' => "Par le créateur légendaire Hideo Kojima. Dans un futur dévasté, Sam Bridges doit braver un monde transformé par le Death Stranding pour reconnecter les derniers vestiges de l'humanité.",
                'release_year' => 2022,
                'rating' => 4.7,
                'playtime_hours' => 60,
                'featured' => false,
                'status' => 'Disponible',
                'category' => 'Aventure',
                'platforms' => ['PC', 'PS5'],
            ],
            [
                'title' => 'Final Fantasy VII Remake Intergrade',
                'app_id' => 1462040,
                'synopsis' => "À Midgar, ville contrôlée par la Shinra Electric Power Company, Cloud Strife, ancien SOLDAT devenu mercenaire, prête main-forte au groupe de résistance éco-terroriste Avalanche.",
                'release_year' => 2022,
                'rating' => 4.8,
                'playtime_hours' => 45,
                'featured' => false,
                'status' => 'Disponible',
                'category' => 'RPG',
                'platforms' => ['PC', 'PS5'],
            ],
            [
                'title' => 'Monster Hunter: World',
                'app_id' => 582010,
                'synopsis' => "Bienvenue dans le Nouveau Monde ! Chassez des monstres féroces dans un écosystème vivant et utilisez leurs matériaux pour forger des armes et des armures toujours plus puissantes.",
                'release_year' => 2018,
                'rating' => 4.7,
                'playtime_hours' => 80,
                'featured' => false,
                'status' => 'Disponible',
                'category' => 'Action',
                'platforms' => ['PC', 'PS5', 'Xbox'],
            ],
            [
                'title' => 'Sekiro: Shadows Die Twice',
                'app_id' => 814380,
                'synopsis' => "Jeu de l'Année aux Game Awards. Dans le Japon de l'ère Sengoku de la fin du XVIe siècle, incarnez le 'loup à un bras' et vengez votre maître déchu dans un monde brutal et sanglant.",
                'release_year' => 2019,
                'rating' => 4.9,
                'playtime_hours' => 45,
                'featured' => false,
                'status' => 'Disponible',
                'category' => 'Action',
                'platforms' => ['PC', 'PS5', 'Xbox'],
            ],
        ];

        foreach ($steamGames as $item) {
            $cat = $categories[$item['category']] ?? Category::firstOrCreate(['name' => $item['category']]);
            $platformNames = $item['platforms'];

            $appId = $item['app_id'];
            $coverUrl = "https://shared.fastly.steamstatic.com/store_item_assets/steam/apps/{$appId}/library_600x900.jpg";
            $backdropUrl = "https://shared.fastly.steamstatic.com/store_item_assets/steam/apps/{$appId}/library_hero.jpg";

            $game = Game::create([
                'title' => $item['title'],
                'synopsis' => $item['synopsis'],
                'release_year' => $item['release_year'],
                'rating' => $item['rating'],
                'playtime_hours' => $item['playtime_hours'],
                'cover_url' => $coverUrl,
                'backdrop_url' => $backdropUrl,
                'featured' => $item['featured'],
                'status' => $item['status'],
                'category_id' => $cat->id,
            ]);

            $pIds = [];
            foreach ($platformNames as $pName) {
                if (isset($platforms[$pName])) {
                    $pIds[] = $platforms[$pName]->id;
                }
            }
            if (!empty($pIds)) {
                $game->platforms()->attach($pIds);
            }
        }
    }
}
