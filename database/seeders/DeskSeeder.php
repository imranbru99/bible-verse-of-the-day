<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\VerseDay::query()->updateOrCreate(
            ['verse_ref' => 'Verse 1'],
            [
                'verse_ref' => 'Verse 1',
                'shown_on' => '2026-12-02',
                'translation' => 'niv',
                'carried' => true,
                'audience' => 'personal',
                'gloss' => 'Notes for why this verse on record 1.'
            ]
        );
        \App\Models\VerseDay::query()->updateOrCreate(
            ['verse_ref' => 'Verse 2'],
            [
                'verse_ref' => 'Verse 2',
                'shown_on' => '2026-12-03',
                'translation' => 'esv',
                'carried' => false,
                'audience' => 'pulpit',
                'gloss' => 'Notes for why this verse on record 2.'
            ]
        );
        \App\Models\VerseDay::query()->updateOrCreate(
            ['verse_ref' => 'Verse 3'],
            [
                'verse_ref' => 'Verse 3',
                'shown_on' => '2026-12-04',
                'translation' => 'nab',
                'carried' => true,
                'audience' => 'class',
                'gloss' => 'Notes for why this verse on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'member',
                'place_name' => 'Versebell Ministry',
                'reach' => 'desk1@bible-verse-of-the-day.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Christianity desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'deacon',
                'place_name' => 'Versebell Ministry',
                'reach' => 'desk2@bible-verse-of-the-day.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Christianity desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'elder',
                'place_name' => 'Versebell Ministry',
                'reach' => 'desk3@bible-verse-of-the-day.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Christianity desk.',
            ]
        );
    }
}
