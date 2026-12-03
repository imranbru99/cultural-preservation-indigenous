<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class CultureSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Waitangi Day'],
            [
                'title' => 'Waitangi Day',
                'happened_on' => '6 February',
                'place' => 'Aotearoa New Zealand',
                'summary' => 'The day of the 1840 treaty. It is a public holiday and a political day, not a costume event.',
                'practice' => 'Read a short history from a Māori and a Crown source before you write a caption.',
                'source' => 'New Zealand public holiday',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'NAIDOC Week'],
            [
                'title' => 'NAIDOC Week',
                'happened_on' => 'The week the committee sets',
                'place' => 'Australia',
                'summary' => 'A national week for Aboriginal and Torres Strait Islander peoples. The committee publishes the dates and the theme.',
                'practice' => 'Do not print a date until that poster exists.',
                'source' => 'National NAIDOC Committee',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'A Pacific constitution day'],
            [
                'title' => 'A Pacific constitution day',
                'happened_on' => 'The country publishes it',
                'place' => 'Samoa, Tonga, Cook Islands, Fiji',
                'summary' => 'Teuila, Heilala, Te Maeva Nui, and Hibiscus are different national festivals.',
                'practice' => 'One card, one country, one year\'s dates.',
                'source' => 'National tourism and government calendars',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'A story that was offered'],
            [
                'title' => 'A story that was offered',
                'happened_on' => 'Children\'s shelf',
                'place' => 'Only public tellings',
                'summary' => 'Some stories are for children and some are kept. This desk only holds tales already published for a general reader.',
                'practice' => 'If you cannot name the teller and the people, leave the card blank.',
                'source' => 'Story ethics',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Kia ora'],
            [
                'title' => 'Kia ora',
                'happened_on' => 'A greeting',
                'place' => 'Te reo Māori',
                'summary' => 'Kia ora is a greeting. Ngā mihi are thanks. A pepeha is a formal introduction and is not a game.',
                'practice' => 'Learn a greeting. Do not perform a pepeha that is not yours.',
                'source' => 'Everyday te reo',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'A Pacific hello'],
            [
                'title' => 'A Pacific hello',
                'happened_on' => 'Talofa, mālō e lelei, bula',
                'place' => 'Samoa, Tonga, Fiji',
                'summary' => 'Three countries, three words. They are not interchangeable.',
                'practice' => 'Use the word of the person in front of you.',
                'source' => 'Everyday speech',
            ]
        );
    }
}
