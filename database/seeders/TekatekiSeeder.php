<?php

namespace Database\Seeders;

use App\Models\QuizOption;
use App\Models\QuizQuestion;
use Illuminate\Database\Seeder;

class TekatekiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            [
                'question' => 'Atap Rumah Gadang yang melengkung ke atas disebut?',
                'explanation' => 'Atap runcing melengkung pada Rumah Gadang dikenal sebagai gonjong.',
                'options' => [
                    'Gonjong' => true,
                    'Limas' => false,
                    'Joglo' => false,
                    'Pelana' => false,
                ],
            ],
            [
                'question' => 'Sistem kekerabatan masyarakat Minangkabau mengikuti garis keturunan...',
                'explanation' => 'Minangkabau menganut sistem matrilineal, yaitu garis keturunan ibu.',
                'options' => [
                    'Ibu (matrilineal)' => true,
                    'Ayah (patrilineal)' => false,
                    'Kakek' => false,
                    'Tidak ada aturan' => false,
                ],
            ],
            [
                'question' => 'Lengkapi falsafah: "Adat Basandi Syarak, Syarak Basandi ...".',
                'explanation' => 'Falsafah lengkapnya: Adat Basandi Syarak, Syarak Basandi Kitabullah.',
                'options' => [
                    'Kitabullah' => true,
                    'Alam Takambang' => false,
                    'Nagari' => false,
                    'Surau' => false,
                ],
            ],
            [
                'question' => 'Masakan daging berbumbu santan yang menjadi ikon kuliner Minang adalah?',
                'explanation' => 'Rendang adalah hidangan ikonik Minangkabau.',
                'options' => [
                    'Rendang' => true,
                    'Gudeg' => false,
                    'Rawon' => false,
                    'Papeda' => false,
                ],
            ],
            [
                'question' => 'Tarian Minangkabau yang menggunakan piring di telapak tangan disebut?',
                'explanation' => 'Tari Piring menampilkan gerak lincah dengan piring di kedua telapak tangan.',
                'options' => [
                    'Tari Piring' => true,
                    'Tari Saman' => false,
                    'Tari Kecak' => false,
                    'Tari Pendet' => false,
                ],
            ],
        ];

        foreach ($data as $item) {
            $question = QuizQuestion::query()->updateOrCreate(
                ['question' => $item['question']],
                [
                    'explanation' => $item['explanation'],
                    'is_active' => true,
                ],
            );

            foreach ($item['options'] as $text => $isCorrect) {
                QuizOption::query()->updateOrCreate(
                    [
                        'question_id' => $question->id,
                        'text' => $text,
                    ],
                    ['is_correct' => $isCorrect],
                );
            }
        }
    }
}
