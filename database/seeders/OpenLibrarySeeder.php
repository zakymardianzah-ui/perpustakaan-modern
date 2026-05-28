<?php

namespace Database\Seeders;

use App\Models\Book;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class OpenLibrarySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Book::truncate();

        $subjects = [
            'indonesian_literature',
            'programming',
            'history',
            'fiction',
            'biography',
            'science'
        ];

        $booksFound = 0;
        $targetCount = 100;

        foreach ($subjects as $subject) {
            if ($booksFound >= $targetCount) break;

            $this->command->info("Mengambil subjek: {$subject}...");
            
            $limit = 50;
            $response = Http::get("https://openlibrary.org/subjects/{$subject}.json", [
                'limit' => $limit
            ]);

            if ($response->successful()) {
                $works = $response->json()['works'] ?? [];
                $this->command->info("Ditemukan " . count($works) . " karya.");

                foreach ($works as $work) {
                    if ($booksFound >= $targetCount) break;

                    $title = $work['title'];
                    $author = $work['authors'][0]['name'] ?? 'Unknown Author';
                    $publishedYear = $work['first_publish_year'] ?? rand(2000, 2024);
                    
                    $coverId = $work['cover_id'] ?? null;
                    $imageUrl = $coverId ? "https://covers.openlibrary.org/b/id/{$coverId}-L.jpg" : null;

                    // If no image, we can try to find one using a placeholder or skip
                    // but OpenLibrary usually has covers for works in subjects
                    if (!$imageUrl) continue;

                    $isbn = '978-' . rand(100, 999) . '-' . rand(1000, 9999) . '-' . rand(0, 9);
                    $description = "Buku berjudul '{$title}' karya {$author}. Merupakan bagian dari koleksi subjek " . str_replace('_', ' ', $subject) . ".";
                    $content = "PENGANTAR\n\n{$description}\n\n" . 
                              "--- ISI BUKU ---\n" . 
                              Str::repeat("Ini adalah simulasi konten buku untuk keperluan demonstrasi. ", 20);

                    Book::create([
                        'title' => Str::limit($title, 255),
                        'author' => Str::limit($author, 255),
                        'isbn' => $isbn,
                        'published_year' => $publishedYear,
                        'stock' => rand(3, 15),
                        'image_url' => $imageUrl,
                        'content' => $content,
                    ]);

                    $booksFound++;
                }
            } else {
                $this->command->error("Gagal mengambil data untuk subjek {$subject}");
            }
        }
        
        $this->command->info("Berhasil mengimpor {$booksFound} buku dari Open Library API.");
    }
}
