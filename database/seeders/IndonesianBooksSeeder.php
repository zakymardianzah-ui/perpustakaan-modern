<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Book;
use Illuminate\Support\Facades\DB;

class IndonesianBooksSeeder extends Seeder
{
    public function run(): void
    {
        Book::truncate();

        $books = [
            ['Laskar Pelangi', 'Andrea Hirata', 2005, 'rainbow'],
            ['Bumi Manusia', 'Pramoedya Ananta Toer', 1980, 'earth'],
            ['Negeri 5 Menara', 'Ahmad Fuadi', 2009, 'tower'],
            ['Ayat-Ayat Cinta', 'Habiburrahman El Shirazy', 2004, 'love'],
            ['Perahu Kertas', 'Dee Lestari', 2009, 'paper-boat'],
            ['Sang Pemimpi', 'Andrea Hirata', 2006, 'dreamer'],
            ['Anak Semua Bangsa', 'Pramoedya Ananta Toer', 1981, 'people'],
            ['Ronggeng Dukuh Paruk', 'Ahmad Tohari', 1982, 'dance'],
            ['Cantik itu Luka', 'Eka Kurniawan', 2002, 'beauty'],
            ['Pulang', 'Leila S. Chudori', 2012, 'home'],
            ['Tenggelamnya Kapal Van der Wijck', 'Hamka', 1938, 'ship'],
            ['Saman', 'Ayu Utami', 1998, 'forest'],
            ['Supernova', 'Dee Lestari', 2001, 'galaxy'],
            ['Gadis Kretek', 'Ratih Kumala', 2012, 'tobacco'],
            ['Hujan Bulan Juni', 'Sapardi Djoko Damono', 1994, 'rain'],
            ['Dilan 1990', 'Pidi Baiq', 2014, 'motorcycle'],
            ['5 cm', 'Donny Dhirgantoro', 2005, 'mountain'],
            ['Filosofi Kopi', 'Dee Lestari', 2006, 'coffee'],
            ['Madre', 'Dee Lestari', 2011, 'bread'],
            ['Edensor', 'Andrea Hirata', 2007, 'village'],
            ['Maryam', 'Okky Madasari', 2012, 'woman'],
            ['Entrok', 'Okky Madasari', 2010, 'culture'],
            ['Amba', 'Laksmi Pamuntjak', 2012, 'history'],
            ['Laut Bercerita', 'Leila S. Chudori', 2017, 'sea'],
            ['Lelaki Harimau', 'Eka Kurniawan', 2004, 'tiger'],
            ['Seperti Dendam', 'Eka Kurniawan', 2014, 'vengeance'],
            ['O', 'Eka Kurniawan', 2016, 'monkey'],
            ['Raden Mandasia', 'Yusi Avianto Pareanom', 2016, 'beef'],
            ['Manusia Bugis', 'Christian Pelras', 2006, 'bugis'],
            ['Atheis', 'Achdiat K. Mihardja', 1949, 'philosophy'],
            ['Belenggu', 'Armijn Pane', 1940, 'chain'],
            ['Salah Asuhan', 'Abdoel Moeis', 1928, 'classic'],
            ['Sitti Nurbaya', 'Marah Rusli', 1922, 'traditional'],
            ['Azab dan Sengsara', 'Merari Siregar', 1920, 'suffering'],
            ['Layar Terkembang', 'Sutan Takdir Alisjahbana', 1936, 'sailing'],
            ['Para Priyayi', 'Umar Kayam', 1991, 'java'],
            ['Jalan Tak Ada Ujung', 'Mochtar Lubis', 1952, 'road'],
            ['Harimau! Harimau!', 'Mochtar Lubis', 1975, 'jungle'],
            ['Burung-Burung Manyar', 'Y.B. Mangunwijaya', 1981, 'bird'],
            ['Durga Umayi', 'Y.B. Mangunwijaya', 1991, 'mythology'],
            ['Khotbah di Atas Bukit', 'Kuntowijoyo', 1976, 'hill'],
            ['Pasar', 'Kuntowijoyo', 1972, 'market'],
            ['Mantra Pejinak Ular', 'Kuntowijoyo', 2000, 'snake'],
            ['Sri Sumarah', 'Umar Kayam', 1975, 'lady'],
            ['Bawuk', 'Umar Kayam', 1975, 'woman-face'],
            ['Cintaku di Kampus Biru', 'Ashadi Siregar', 1974, 'campus'],
            ['Karmila', 'Marga T', 1973, 'doctor'],
            ['Badai Pasti Berlalu', 'Marga T', 1974, 'storm'],
            ['Ali Topan', 'Teguh Esha', 1977, 'street-punk'],
            ['Lupus', 'Hilman Hariwijaya', 1986, 'teenager'],
            ['Balada Si Roy', 'Gol A Gong', 1988, 'backpacker'],
            ['Keluarga Gerilya', 'Pramoedya Ananta Toer', 1950, 'guerrilla'],
            ['Perburuan', 'Pramoedya Ananta Toer', 1950, 'hunt'],
            ['Bukan Pasar Malam', 'Pramoedya Ananta Toer', 1951, 'night'],
            ['Gadis Pantai', 'Pramoedya Ananta Toer', 1962, 'beach'],
            ['Jejak Langkah', 'Pramoedya Ananta Toer', 1985, 'footprint'],
            ['Rumah Kaca', 'Pramoedya Ananta Toer', 1988, 'glass'],
            ['Arus Balik', 'Pramoedya Ananta Toer', 1995, 'stream'],
            ['Mangir', 'Pramoedya Ananta Toer', 1975, 'kingdom'],
            ['Arok Dedes', 'Pramoedya Ananta Toer', 1999, 'legend'],
            ['Nyanyi Seorang Bisu', 'Pramoedya Ananta Toer', 1995, 'silent'],
            ['Tarian Bumi', 'Oka Rusmini', 2000, 'dance-bali'],
            ['Kenanga', 'Oka Rusmini', 2003, 'flower'],
            ['Tempurung', 'Oka Rusmini', 2010, 'coconut'],
            ['Padang Bulan', 'Andrea Hirata', 2010, 'moonlight'],
            ['Cinta di Gelas', 'Andrea Hirata', 2010, 'glass-coffee'],
            ['Sebelas Patriot', 'Andrea Hirata', 2011, 'football'],
            ['Song Book', 'Andrea Hirata', 2012, 'music'],
            ['Ayah', 'Andrea Hirata', 2015, 'father'],
            ['Sirkus Pohon', 'Andrea Hirata', 2017, 'circus'],
            ['Orang Biasa', 'Andrea Hirata', 2019, 'simple'],
            ['Guru Aini', 'Andrea Hirata', 2020, 'teacher'],
            ['Buku Besar Kopi', 'Andrea Hirata', 2020, 'espresso'],
            ['Tanah Tabu', 'Anindita S. Thayf', 2009, 'papua'],
            ['Lampuki', 'Arafat Nur', 2011, 'aceh'],
            ['Tanah Air Beta', 'Ariani Darmawan', 2010, 'timor'],
            ['Bidadari Surga', 'Tere Liye', 2008, 'angel'],
            ['Hafalan Delisa', 'Tere Liye', 2005, 'tsunami'],
            ['Moga Bunda', 'Tere Liye', 2005, 'blind'],
            ['Rembulan', 'Tere Liye', 2009, 'moon'],
            ['Daun Jatuh', 'Tere Liye', 2010, 'leaf'],
            ['Angpau Merah', 'Tere Liye', 2012, 'chinese'],
            ['Negeri Bedebah', 'Tere Liye', 2012, 'money'],
            ['Ujung Tanduk', 'Tere Liye', 2013, 'political'],
            ['Pulang (Tere Liye)', 'Tere Liye', 2015, 'reunion'],
            ['Pergi', 'Tere Liye', 2018, 'journey'],
            ['Bumi', 'Tere Liye', 2014, 'earth-portal'],
            ['Bulan', 'Tere Liye', 2015, 'moon-portal'],
            ['Matahari', 'Tere Liye', 2016, 'sun-portal'],
            ['Bintang', 'Tere Liye', 2017, 'star-portal'],
            ['Ceros Batozar', 'Tere Liye', 2018, 'beast'],
            ['Komet', 'Tere Liye', 2018, 'comet'],
            ['Komet Minor', 'Tere Liye', 2019, 'minor'],
            ['Selena', 'Tere Liye', 2020, 'magic'],
            ['Nebula', 'Tere Liye', 2020, 'space'],
            ['Si Anak Kuat', 'Tere Liye', 2018, 'boy'],
            ['Si Anak Spesial', 'Tere Liye', 2018, 'kid'],
            ['Si Anak Pintar', 'Tere Liye', 2018, 'smart'],
            ['Si Anak Pemberani', 'Tere Liye', 2018, 'brave'],
            ['Si Anak Cahaya', 'Tere Liye', 2019, 'light'],
        ];

        foreach ($books as $index => $b) {
            $content = "PENGANTAR\n\nBuku berjudul '{$b[0]}' merupakan salah satu mahakarya dari {$b[1]} yang diterbitkan pada tahun {$b[2]}.\n\n" . 
            "--- BAB 1 ---\n" . str_repeat("Ini adalah narasi awal dari kisah yang luar biasa. ", 10) . "\n\n" .
            "--- BAB 2 ---\n" . str_repeat("Perjalanan semakin mendalam dan penuh makna. ", 10) . "\n\n" .
            "--- EPILOG ---\nTerima kasih telah membaca karya {$b[1]}.";

            Book::create([
                'title' => $b[0],
                'author' => $b[1],
                'isbn' => '978-' . rand(100, 999) . '-' . rand(1000, 9999) . '-' . rand(0, 9),
                'published_year' => $b[2],
                'stock' => rand(5, 15),
                'image_url' => "https://loremflickr.com/400/600/book,{$b[3]}",
                'content' => $content,
            ]);
        }
    }
}
