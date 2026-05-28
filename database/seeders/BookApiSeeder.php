<?php

namespace Database\Seeders;

use App\Models\Book;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Http;

class BookApiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $response = Http::get('https://openlibrary.org/subjects/programming.json?limit=60');

        if ($response->successful()) {
            $booksData = $response->json()['works'] ?? [];
            $count = 0;

            foreach ($booksData as $work) {
                if ($count >= 50) break;

                $title = $work['title'] ?? 'Untitled';
                $author = $work['authors'][0]['name'] ?? 'Unknown Author';
                $isbn = $work['availability']['isbn'] ?? null;
                $coverId = $work['cover_id'] ?? null;
                $imageUrl = $coverId ? "https://covers.openlibrary.org/b/id/{$coverId}-L.jpg" : null;
                
                // Random stock and year since API might not provide it directly in this endpoint
                $publishedYear = $work['first_publish_year'] ?? rand(2000, 2025);
                $stock = rand(1, 20);

                Book::create([
                    'title' => $title,
                    'author' => $author,
                    'isbn' => $isbn,
                    'image_url' => $imageUrl,
                    'published_year' => $publishedYear,
                    'stock' => $stock,
                ]);

                $count++;
            }
        }
    }
}
