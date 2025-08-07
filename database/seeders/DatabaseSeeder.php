<?php

namespace Database\Seeders;

use App\Models\Author;
use App\Models\Book;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create sample authors
        $authors = [
            [
                'name' => 'J.K. Rowling',
                'biography' => 'British author best known for the Harry Potter fantasy series.'
            ],
            [
                'name' => 'George Orwell',
                'biography' => 'English novelist and essayist, journalist and critic.'
            ],
            [
                'name' => 'Jane Austen',
                'biography' => 'English novelist known primarily for her six major novels.'
            ],
        ];

        foreach ($authors as $authorData) {
            $author = Author::create($authorData);

            // Create sample books for each author
            if ($author->name === 'J.K. Rowling') {
                Book::create([
                    'title' => 'Harry Potter and the Philosopher\'s Stone',
                    'description' => 'The first novel in the Harry Potter series.',
                    'author_id' => $author->id,
                ]);
                Book::create([
                    'title' => 'Harry Potter and the Chamber of Secrets',
                    'description' => 'The second novel in the Harry Potter series.',
                    'author_id' => $author->id,
                ]);
            } elseif ($author->name === 'George Orwell') {
                Book::create([
                    'title' => '1984',
                    'description' => 'A dystopian social science fiction novel.',
                    'author_id' => $author->id,
                ]);
                Book::create([
                    'title' => 'Animal Farm',
                    'description' => 'An allegorical novella about farm animals.',
                    'author_id' => $author->id,
                ]);
            } elseif ($author->name === 'Jane Austen') {
                Book::create([
                    'title' => 'Pride and Prejudice',
                    'description' => 'A romantic novel of manners.',
                    'author_id' => $author->id,
                ]);
            }
        }
    }
}
