<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class CultureSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Birbal at the court'],
            [
                'title' => 'Birbal at the court',
                'happened_on' => 'A children\'s tale',
                'place' => 'North India',
                'summary' => 'A witty minister at Akbar\'s court. The jokes are told, not archived as minutes.',
                'practice' => 'Pick one short public joke. Do not add a moral the story does not have.',
                'source' => 'Public folktale',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Panchatantra grain'],
            [
                'title' => 'Panchatantra grain',
                'happened_on' => 'For children',
                'place' => 'Sanskrit story tradition',
                'summary' => 'Animal tales used to teach judgment. The frame is a teacher and princes.',
                'practice' => 'Retell one animal in your own words.',
                'source' => 'Public tale tradition',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'A kitchen spice is not a cure'],
            [
                'title' => 'A kitchen spice is not a cure',
                'happened_on' => 'Ayurveda in the house',
                'place' => 'South Asia',
                'summary' => 'Turmeric and tulsi sit in kitchens. A vaidya\'s prescription is a different document.',
                'practice' => 'This desk stores the cultural place of a ingredient. It does not dose anyone.',
                'source' => 'Cultural note, not medical advice',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'A gotra is not a hobby'],
            [
                'title' => 'A gotra is not a hobby',
                'happened_on' => 'Clan name',
                'place' => 'Some Hindu families',
                'summary' => 'A gotra is recited at a wedding to check a marriage rule. It is not a quiz answer.',
                'practice' => 'Leave it blank unless the family wants it written.',
                'source' => 'Family record',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Holi'],
            [
                'title' => 'Holi',
                'happened_on' => '4 March 2026',
                'place' => 'India',
                'summary' => 'Rangwali Holi on Wednesday 4 March for New Delhi. Holika Dahan is the night before, 3 March.',
                'practice' => 'Colours stain. Ask before you put colour on a stranger. The date can move a day outside Delhi.',
                'source' => 'drikpanchang.com panchang for New Delhi, 2026; a local panchang can differ by a day',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Ugadi and Gudi Padwa'],
            [
                'title' => 'Ugadi and Gudi Padwa',
                'happened_on' => '19 March 2026',
                'place' => 'Deccan and Maharashtra',
                'summary' => 'The new year for several lunar calendars, listed together on 19 March and not identical in rite.',
                'practice' => 'Say which calendar the family reads.',
                'source' => 'drikpanchang.com panchang for New Delhi, 2026; a local panchang can differ by a day',
            ]
        );
    }
}
