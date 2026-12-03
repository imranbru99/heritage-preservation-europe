<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class CultureSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Midsommar'],
            [
                'title' => 'Midsommar',
                'happened_on' => 'The Friday near 24 June',
                'place' => 'Sweden',
                'summary' => 'A pole, flowers, and herring. The public Friday is set each year.',
                'practice' => 'Do not import the film. The meal is potatoes and fish in many families.',
                'source' => 'Swedish custom',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Oktoberfest'],
            [
                'title' => 'Oktoberfest',
                'happened_on' => 'From the Saturday after 15 September',
                'place' => 'Munich',
                'summary' => 'The fair opens that Saturday and runs to the first Sunday in October. Confirm the year\'s poster before you print a ticket page.',
                'practice' => 'Dirndl and lederhosen are Bavarian festival dress, not German daily dress.',
                'source' => 'City of Munich fair dates',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'St Lucia'],
            [
                'title' => 'St Lucia',
                'happened_on' => '13 December',
                'place' => 'Sweden',
                'summary' => 'A procession of white gowns and candles, often a school event, saffron buns after.',
                'practice' => 'Candles and children\'s hair need an adult. Battery candles are what many schools now use.',
                'source' => 'Swedish custom',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Befana'],
            [
                'title' => 'Befana',
                'happened_on' => '6 January',
                'place' => 'Italy',
                'summary' => 'An old woman brings sweets to children on Epiphany.',
                'practice' => 'This is Italian. It is not Santa Claus with a new name.',
                'source' => 'Italian custom',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Día de Reyes'],
            [
                'title' => 'Día de Reyes',
                'happened_on' => '6 January',
                'place' => 'Spain and parts of Latin America',
                'summary' => 'The Three Kings bring the gifts. A rosca cake is shared.',
                'practice' => 'In Spain the parade is on the 5th in many cities.',
                'source' => 'Spanish custom',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Twelve grapes'],
            [
                'title' => 'Twelve grapes',
                'happened_on' => 'Midnight, 31 December',
                'place' => 'Spain',
                'summary' => 'One grape on each bell. A missed grape is a joke, not a sin.',
                'practice' => 'Have the grapes peeled if children are eating.',
                'source' => 'Spanish New Year',
            ]
        );
    }
}
