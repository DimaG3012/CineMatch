<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Genre;
use App\Models\Movie;
use App\Models\Cinema;
use App\Models\Hall;
use App\Models\Seat;
use App\Models\Session;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin user
        User::create([
            'name'     => 'Администратор',
            'email'    => 'admin@kinolog.ru',
            'password' => Hash::make('password'),
            'role'     => 'admin',
        ]);

        // Test user
        User::create([
            'name'     => 'Иван Иванов',
            'email'    => 'user@kinolog.ru',
            'password' => Hash::make('password'),
            'role'     => 'user',
        ]);

        // Genres
        $genres = [
            'Боевик', 'Комедия', 'Драма', 'Триллер', 'Ужасы',
            'Фантастика', 'Анимация', 'Романтика', 'Документальный', 'Приключения',
        ];

        $genreModels = [];
        foreach ($genres as $name) {
            $genreModels[$name] = Genre::create(['name' => $name, 'slug' => Str::slug($name)]);
        }

        // Movies
        $moviesData = [
            [
                'title'        => 'Интерстеллар',
                'original_title' => 'Interstellar',
                'description'  => 'Когда засуха и массовое вымирание угрожают человечеству, группа исследователей и учёных отправляется сквозь червоточину в поисках новой планеты для жизни.',
                'duration'     => 169,
                'age_rating'   => '12+',
                'country'      => 'США, Великобритания',
                'release_year' => 2014,
                'director'     => 'Кристофер Нолан',
                'status'       => 'now_showing',
                'rating'       => 8.6,
                'genres'       => ['Фантастика', 'Драма', 'Приключения'],
            ],
            [
                'title'        => 'Мстители: Финал',
                'original_title' => 'Avengers: Endgame',
                'description'  => 'После разрушительных событий «Войны бесконечности» выжившие Мстители собираются вместе, чтобы обратить действия Таноса и восстановить вселенную.',
                'duration'     => 181,
                'age_rating'   => '12+',
                'country'      => 'США',
                'release_year' => 2019,
                'director'     => 'Братья Руссо',
                'status'       => 'now_showing',
                'rating'       => 8.4,
                'genres'       => ['Боевик', 'Приключения', 'Фантастика'],
            ],
            [
                'title'        => 'Джокер',
                'original_title' => 'Joker',
                'description'  => 'История о происхождении злодея. Неудачливый комедиант Артур Флек медленно сходит с ума и превращается в Джокера.',
                'duration'     => 122,
                'age_rating'   => '18+',
                'country'      => 'США',
                'release_year' => 2019,
                'director'     => 'Тодд Филлипс',
                'status'       => 'now_showing',
                'rating'       => 8.4,
                'genres'       => ['Триллер', 'Драма'],
            ],
            [
                'title'        => 'Форрест Гамп',
                'original_title' => 'Forrest Gump',
                'description'  => 'Жизнь простого человека из Алабамы, который волею судьбы оказывался в эпицентре ключевых исторических событий Америки.',
                'duration'     => 142,
                'age_rating'   => '12+',
                'country'      => 'США',
                'release_year' => 1994,
                'director'     => 'Роберт Земекис',
                'status'       => 'now_showing',
                'rating'       => 8.8,
                'genres'       => ['Драма', 'Романтика'],
            ],
            [
                'title'        => 'Головоломка 2',
                'original_title' => 'Inside Out 2',
                'description'  => 'Рили исполнилось 13 лет, и в её голове появляются новые эмоции — Тревога, Зависть, Скука и Ностальгия.',
                'duration'     => 100,
                'age_rating'   => '0+',
                'country'      => 'США',
                'release_year' => 2024,
                'director'     => 'Келси Манн',
                'status'       => 'now_showing',
                'rating'       => 7.8,
                'genres'       => ['Анимация', 'Комедия'],
            ],
            [
                'title'        => 'Дюна: Часть вторая',
                'original_title' => 'Dune: Part Two',
                'description'  => 'Пол Атрейдес объединяется с Чани и фрименами Арракиса, чтобы отомстить заговорщикам, уничтожившим его семью.',
                'duration'     => 166,
                'age_rating'   => '12+',
                'country'      => 'США',
                'release_year' => 2024,
                'director'     => 'Дени Вильнёв',
                'status'       => 'coming_soon',
                'rating'       => 8.5,
                'genres'       => ['Фантастика', 'Приключения', 'Боевик'],
            ],
            [
                'title'        => 'Гарри Поттер и философский камень',
                'original_title' => 'Harry Potter and the Philosopher\'s Stone',
                'description'  => 'Одиннадцатилетний мальчик-сирота Гарри Поттер узнаёт, что он волшебник, и отправляется учиться в школу магии Хогвартс.',
                'duration'     => 152,
                'age_rating'   => '6+',
                'country'      => 'Великобритания, США',
                'release_year' => 2001,
                'director'     => 'Крис Коламбус',
                'status'       => 'now_showing',
                'rating'       => 7.6,
                'genres'       => ['Фантастика', 'Приключения'],
            ],
        ];

        foreach ($moviesData as $data) {
            $genreNames = $data['genres'];
            unset($data['genres']);
            $data['ratings_count'] = rand(100, 10000);
            $movie = Movie::create($data);
            $movie->genres()->attach(
                collect($genreNames)->map(fn($n) => $genreModels[$n]->id)->toArray()
            );
        }

        // Cinema
        $cinema = Cinema::create([
            'name'        => 'Кинолог Центр',
            'address'     => 'ул. Ленина, 1',
            'city'        => 'Москва',
            'phone'       => '+7 (495) 123-45-67',
            'email'       => 'center@kinolog.ru',
            'description' => 'Главный кинотеатр сети. 5 залов, включая IMAX и VIP.',
            'is_active'   => true,
        ]);

        // Hall 1 — Standard
        $hall1 = Hall::create([
            'cinema_id'     => $cinema->id,
            'name'          => 'Зал №1',
            'rows'          => 10,
            'seats_per_row' => 12,
            'capacity'      => 120,
            'type'          => 'standard',
        ]);

        // Generate seats for hall 1
        for ($row = 1; $row <= 10; $row++) {
            for ($num = 1; $num <= 12; $num++) {
                Seat::create([
                    'hall_id' => $hall1->id,
                    'row'     => $row,
                    'number'  => $num,
                    'type'    => $row <= 2 ? 'vip' : 'standard',
                ]);
            }
        }

        // Hall 2 — VIP
        $hall2 = Hall::create([
            'cinema_id'     => $cinema->id,
            'name'          => 'Зал №2 VIP',
            'rows'          => 6,
            'seats_per_row' => 8,
            'capacity'      => 48,
            'type'          => 'vip',
        ]);

        for ($row = 1; $row <= 6; $row++) {
            for ($num = 1; $num <= 8; $num++) {
                Seat::create([
                    'hall_id' => $hall2->id,
                    'row'     => $row,
                    'number'  => $num,
                    'type'    => 'vip',
                ]);
            }
        }

        // Sessions — for next 7 days
        $movies = Movie::where('status', 'now_showing')->get();
        $times  = ['10:00', '12:30', '15:00', '17:30', '20:00', '22:30'];

        foreach ($movies->take(4) as $i => $movie) {
            for ($day = 0; $day < 7; $day++) {
                $timeSlot = $times[$i % count($times)];
                $startTime = now()->addDays($day)->setTimeFromTimeString($timeSlot);
                $endTime   = (clone $startTime)->addMinutes($movie->duration + 15);

                Session::create([
                    'movie_id'       => $movie->id,
                    'hall_id'        => $i % 2 === 0 ? $hall1->id : $hall2->id,
                    'start_time'     => $startTime,
                    'end_time'       => $endTime,
                    'price_standard' => 350,
                    'price_vip'      => 700,
                    'format'         => $day % 2 === 0 ? '2D' : '3D',
                    'language'       => 'RU',
                    'is_active'      => true,
                ]);
            }
        }

        $this->command->info('Тестовые данные успешно загружены!');
        $this->command->info('Логин администратора: admin@kinolog.ru / password');
        $this->command->info('Логин пользователя:   user@kinolog.ru / password');
    }
}
