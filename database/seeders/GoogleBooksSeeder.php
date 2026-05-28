<?php

namespace Database\Seeders;

use App\Models\Book;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class GoogleBooksSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Truncate existing books to avoid duplicates and ensure clean data
        Book::truncate();

        $queries = [
            'indonesian fiction',
            'sejarah indonesia',
            'programming laravel',
            'self improvement',
            'biography indonesia',
            'novel populer'
        ];

        $booksFound = 0;
        $targetCount = 100;

        foreach ($queries as $query) {
            if ($booksFound >= $targetCount) break;

            $this->command->info("Mencari: {$query}...");
            
            $maxResults = min(40, $targetCount - $booksFound);
            $response = Http::get("https://www.googleapis.com/books/v1/volumes", [
                'q' => $query,
                'maxResults' => $maxResults,
                'printType' => 'books'
            ]);

            if (!$response->successful()) {
                $this->command->error("Gagal memanggil API: " . $response->status() . " " . $response->body());
                continue;
            }

            if ($response->successful()) {
                $items = $response->json()['items'] ?? [];
                $this->command->info("Ditemukan " . count($items) . " hasil.");

                foreach ($items as $item) {
                    if ($booksFound >= $targetCount) break;

                    $info = $item['volumeInfo'];
                    
                    // Skip if mandatory info is missing
                    if (empty($info['title']) || empty($info['authors'])) continue;

                    $title = $info['title'];
                    $author = implode(', ', $info['authors']);
                    $publishedYear = isset($info['publishedDate']) ? (int) substr($info['publishedDate'], 0, 4) : rand(2010, 2024);
                    
                    // Prefer higher resolution image if available
                    $imageUrl = $info['imageLinks']['thumbnail'] ?? null;
                    if (isset($info['imageLinks']['medium'])) {
                        $imageUrl = $info['imageLinks']['medium'];
                    } elseif (isset($info['imageLinks']['large'])) {
                        $imageUrl = $info['imageLinks']['large'];
                    }

                    // Fix http to https for images
                    if ($imageUrl) {
                        $imageUrl = str_replace('http://', 'https://', $imageUrl);
                    }

                    $isbn = null;
                    if (isset($info['industryIdentifiers'])) {
                        foreach ($info['industryIdentifiers'] as $id) {
                            if ($id['type'] === 'ISBN_13') {
                                $isbn = $id['identifier'];
                                break;
                            }
                        }
                    }

                    $description = $info['description'] ?? "Buku berjudul '{$title}' karya {$author}.";
                    $content = "PENGANTAR\n\n{$description}\n\n" . 
                              "--- ISI BUKU ---\n" . 
                              Str::repeat("Ini adalah simulasi konten buku untuk keperluan demonstrasi. ", 20);

                    Book::create([
                        'title' => Str::limit($title, 255),
                        'author' => Str::limit($author, 255),
                        'isbn' => $isbn ?? '978-' . rand(100, 999) . '-' . rand(1000, 9999) . '-' . rand(0, 9),
                        'published_year' => $publishedYear,
                        'stock' => rand(3, 15),
                        'image_url' => $imageUrl,
                        'content' => $content,
                    ]);

                    $booksFound++;
                }
            }
        }
        
        $this->command->info("Berhasil mengimpor {$booksFound} buku dari Google Books API.");
    }
}
