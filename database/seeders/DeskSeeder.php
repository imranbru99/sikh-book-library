<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\GurbaniBook::query()->updateOrCreate(
            ['book_title' => 'Title 1'],
            [
                'book_title' => 'Title 1',
                'language_name' => 'punjabi',
                'borrowed_on' => '2026-12-02',
                'borrower' => 'Borrower 1',
                'returned' => true,
                'shelf_code' => 'Shelf 1',
                'note' => 'Notes for note on record 1.'
            ]
        );
        \App\Models\GurbaniBook::query()->updateOrCreate(
            ['book_title' => 'Title 2'],
            [
                'book_title' => 'Title 2',
                'language_name' => 'english',
                'borrowed_on' => '2026-12-03',
                'borrower' => 'Borrower 2',
                'returned' => false,
                'shelf_code' => 'Shelf 2',
                'note' => 'Notes for note on record 2.'
            ]
        );
        \App\Models\GurbaniBook::query()->updateOrCreate(
            ['book_title' => 'Title 3'],
            [
                'book_title' => 'Title 3',
                'language_name' => 'hindi',
                'borrowed_on' => '2026-12-04',
                'borrower' => 'Borrower 3',
                'returned' => true,
                'shelf_code' => 'Shelf 3',
                'note' => 'Notes for note on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'member',
                'place_name' => 'Gurbanilib Gurdwara',
                'reach' => 'desk1@sikh-book-library.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Sikhism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'granthi',
                'place_name' => 'Gurbanilib Gurdwara',
                'reach' => 'desk2@sikh-book-library.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Sikhism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'sevadar',
                'place_name' => 'Gurbanilib Gurdwara',
                'reach' => 'desk3@sikh-book-library.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Sikhism desk.',
            ]
        );
    }
}
