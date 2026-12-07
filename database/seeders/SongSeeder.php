<?php

namespace Database\Seeders;

use App\Models\Genre;
use App\Models\Song;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

class SongSeeder extends Seeder
{
    public function run(): void
    {
        $genres = Genre::pluck('id', 'slug');

        $admin = User::where('email', 'admin@chordverse.test')->first();
        $demo = User::where('email', 'user@chordverse.test')->first();

        if (! $admin || ! $demo) {
            throw new RuntimeException('Jalankan DatabaseSeeder terlebih dahulu agar akun demo tersedia.');
        }

        foreach ($this->songs() as $item) {
            $owner = $item['owner'] === 'admin' ? $admin : $demo;
            $genreSlug = $item['genre'];

            unset($item['owner'], $item['genre']);

            $item['cover'] = $this->prepareCover($item['title']);

            Song::updateOrCreate(
                ['title' => $item['title'], 'artist' => $item['artist']],
                $item + [
                    'genre_id' => $genres[$genreSlug],
                    'user_id' => $owner->id,
                ]
            );
        }
    }

    /**
     * Buat cover SVG sederhana dari judul lagu agar tidak memakai gambar berhak cipta.
     */
    private function prepareCover(string $title): string
    {
        $slug = Str::slug($title);
        $path = "covers/{$slug}.svg";

        Storage::disk('public')->put($path, $this->placeholderCover($title));

        return $path;
    }

    private function placeholderCover(string $title): string
    {
        $initial = Str::upper(Str::substr(Str::ascii($title), 0, 1));
        $palette = ['#4f46e5', '#0e7490', '#b45309', '#be123c', '#15803d', '#6d28d9', '#0369a1', '#a16207'];
        $index = abs(crc32($title)) % count($palette);
        $from = $palette[$index];
        $to = $palette[($index + 3) % count($palette)];
        $label = htmlspecialchars($title, ENT_QUOTES, 'UTF-8');

        return <<<SVG
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 600 600" width="600" height="600" role="img" aria-label="{$label}">
          <defs>
            <linearGradient id="bg" x1="0" y1="0" x2="1" y2="1">
              <stop offset="0%" stop-color="{$from}" />
              <stop offset="100%" stop-color="{$to}" />
            </linearGradient>
          </defs>
          <rect width="600" height="600" fill="url(#bg)" />
          <circle cx="470" cy="120" r="150" fill="#ffffff" opacity="0.08" />
          <circle cx="110" cy="500" r="190" fill="#000000" opacity="0.10" />
          <text x="70" y="360" font-family="Georgia, serif" font-size="220" fill="#ffffff" opacity="0.92">{$initial}</text>
          <text x="70" y="470" font-family="Helvetica, Arial, sans-serif" font-size="32" fill="#ffffff" opacity="0.78">ChordVerse</text>
        </svg>
        SVG;
    }

    /**
     * Seluruh lagu di bawah ini adalah lagu orisinal buatan sendiri untuk keperluan
     * demonstrasi. Tidak ada judul, lirik, atau aransemen milik artis nyata.
     *
     * @return array<int, array<string, mixed>>
     */
    private function songs(): array
    {
        return [
            [
                'owner' => 'admin',
                'genre' => 'pop',
                'title' => 'Senja di Pelabuhan',
                'artist' => 'Awan Biru',
                'views' => 1280,
                'notes' => 'Kunci G, tempo 78 BPM, pola petikan 1-2-3-2. Cocok untuk latihan perpindahan G - D - Em - C.',
                'chord' => <<<'CHORD'
[Intro]
G  D  Em  C
G  D  C  D

[Verse 1]
G                 D
Kapal kecil pulang ke dermaga
Em                   C
Membawa cerita dari seberang
G                  D
Angin laut menyentuh wajahmu
Em                    C
Seperti dulu waktu kita bertemu

[Pre-Chorus]
Am              Bm
Kalau waktu bisa berhenti
C                   D
Aku ingin di sini

[Chorus]
G             D
Senja di pelabuhan
Em                C
Mewarnai langit jadi jingga
G              D
Kita duduk di batu karang
Em              C
Menghitung ombak yang datang
G          D
Tak perlu janji panjang
Em           C
Cukup kau di sampingku
G           D        C
Sampai senja jadi malam

[Interlude]
G  D  Em  C

[Verse 2]
G                    D
Lampu kapal mulai berkedip
Em                  C
Nelayan menyimpan jaringnya
G                  D
Kau bilang besok kita kembali
Em                  C
Melihat matahari tenggelam lagi

[Pre-Chorus]
Am              Bm
Kalau waktu bisa berhenti
C                   D
Aku ingin di sini

[Chorus]
G             D
Senja di pelabuhan
Em                C
Mewarnai langit jadi jingga
G              D
Kita duduk di batu karang
Em              C
Menghitung ombak yang datang
G          D
Tak perlu janji panjang
Em           C
Cukup kau di sampingku
G           D        C
Sampai senja jadi malam

[Bridge]
Am            Bm
Pasir basah di kakiku
C                 D
Angin bawa namamu
Am              Bm
Ku simpan senyum terakhir
C                    D
Di ujung dermaga ini

[Chorus]
G             D
Senja di pelabuhan
Em                C
Mewarnai langit jadi jingga
G              D
Kita duduk di batu karang
Em              C
Menghitung ombak yang datang
G          D
Tak perlu janji panjang
Em           C
Cukup kau di sampingku
G           D        C
Sampai senja jadi malam

[Outro]
G  D  Em  C
G  D  C  G
CHORD
                ,
            ],
            [
                'owner' => 'demo',
                'genre' => 'rock',
                'title' => 'Jalan Pulang',
                'artist' => 'Batu Hitam',
                'views' => 940,
                'notes' => 'Kunci Em, distorsi ringan, power chord. Palm mute pada verse, open chord pada chorus.',
                'chord' => <<<'CHORD'
[Intro]
Em  C  G  D
Em  C  G  D

[Verse 1]
Em              C
Lampu kota sudah padam
G               D
Aku masih di jalan ini
Em             C
Sepatu basah kena hujan
G                 D
Tapi aku tak berhenti

[Pre-Chorus]
Am            Bm
Semua orang punya arah
C                D
Aku cari milikku

[Chorus]
Em          C
Ini jalan pulang
G             D
Walau berliku dan panjang
Em          C
Aku takkan menyerah
G            D
Sampai melihat rumah

[Verse 2]
Em               C
Bekas luka di tanganku
G                D
Bukan alasan untuk diam
Em              C
Suara hati lebih keras
G                D
Dari badai yang menderu

[Pre-Chorus]
Am            Bm
Semua orang punya arah
C                D
Aku cari milikku

[Chorus]
Em          C
Ini jalan pulang
G             D
Walau berliku dan panjang
Em          C
Aku takkan menyerah
G            D
Sampai melihat rumah

[Guitar Solo]
Em  C  G  D
Em  C  G  D

[Bridge]
Am              Bm
Kalau langkahku goyah
C                 D
Ingatkan aku alasan
Am              Bm
Masih ada cahaya
C                 D
Di ujung perjalanan

[Chorus]
Em          C
Ini jalan pulang
G             D
Walau berliku dan panjang
Em          C
Aku takkan menyerah
G            D
Sampai melihat rumah
Em          C
Ini jalan pulang
G             D
Bukan tempat untuk berhenti
Em          C
Aku takkan menyerah
G            D          Em
Sampai melihat rumah

[Outro]
Em  C  G  D
Em  C  G  Em
CHORD
                ,
            ],
            [
                'owner' => 'demo',
                'genre' => 'k-pop',
                'title' => 'Starlight Run',
                'artist' => 'NOVA',
                'views' => 2110,
                'notes' => 'Kunci C, tempo 118 BPM, synth-pop. Chorus memakai progres C - G - Am - F.',
                'chord' => <<<'CHORD'
[Intro]
C  G  Am  F
C  G  Am  F

[Verse 1]
C                 G
Neon lights are calling out my name
Am                 F
Midnight city never feels the same
C                G
Every heartbeat syncs into the sound
Am                F
Feet don't touch the ground

[Pre-Chorus]
Dm              Em
No more looking back
F                G
We are on the right track
Dm              Em
Turn the volume high
F                G
Let the moment fly

[Chorus]
C            G
Run into the starlight
Am             F
We don't need a reason
C             G
Dancing till the sunrise
Am            F
Living in the season
C             G
Hold on to the feeling
Am            F
Never let it fade
C             G
Run into the starlight
Am            F
We are not afraid

[Verse 2]
C                  G
Silver shadows moving on the wall
Am               F
Every step we take we give it all
C                G
Voices rising like a wave tonight
Am                F
Everything feels right

[Pre-Chorus]
Dm              Em
No more looking back
F                G
We are on the right track
Dm              Em
Turn the volume high
F                G
Let the moment fly

[Chorus]
C            G
Run into the starlight
Am             F
We don't need a reason
C             G
Dancing till the sunrise
Am            F
Living in the season
C             G
Hold on to the feeling
Am            F
Never let it fade
C             G
Run into the starlight
Am            F
We are not afraid

[Bridge]
Dm                    Em
Even when the morning comes
F                  G
We will keep the spark
Dm                  Em
Write our names across the sky
F                 G
Brighter than the dark

[Final Chorus]
C            G
Run into the starlight
Am             F
We don't need a reason
C             G
Dancing till the sunrise
Am            F
Living in the season
C             G
Hold on to the feeling
Am            F
Never let it fade
C             G
Run into the starlight
Am            F        C
We are not afraid

[Outro]
C  G  Am  F
C  G  Am  C
CHORD
                ,
            ],
            [
                'owner' => 'demo',
                'genre' => 'indie',
                'title' => 'Kopi Pahit',
                'artist' => 'Rimba',
                'views' => 760,
                'notes' => 'Kunci C, fingerstyle, capo fret 2 bila ingin suara lebih tinggi. Pola bass C - A - F - G.',
                'chord' => <<<'CHORD'
[Intro]
C  Am  F  G
C  Am  F  G

[Verse 1]
C              Am
Hujan turun di jendela kaca
F              G
Uap kopi naik perlahan
C              Am
Kau bilang pagi terlalu cepat
F                 G
Aku bilang biar saja

[Pre-Chorus]
Dm             Am
Jam di dinding berdetak pelan
F              G
Dunia masih tidur

[Chorus]
C             Am
Kopi pahit di meja kayu
F                G
Cerita kita belum selesai
C             Am
Biarkan hujan jadi saksi
F               G          C
Kita pernah di sini

[Verse 2]
C                 Am
Sendok kecil berputar pelan
F                   G
Mencari gula yang tersisa
C                Am
Kau tersenyum tanpa bicara
F                 G
Aku paham artinya

[Pre-Chorus]
Dm             Am
Jam di dinding berdetak pelan
F              G
Dunia masih tidur

[Chorus]
C             Am
Kopi pahit di meja kayu
F                G
Cerita kita belum selesai
C             Am
Biarkan hujan jadi saksi
F               G          C
Kita pernah di sini

[Bridge]
Dm              G
Kalau nanti kau pergi
C              Am
Tinggalkan cangkir ini
Dm              G
Aku akan tetap di sini
F               G
Menunggu pagi

[Chorus]
C             Am
Kopi pahit di meja kayu
F                G
Cerita kita belum selesai
C             Am
Biarkan hujan jadi saksi
F               G          C
Kita pernah di sini

[Outro]
C  Am  F  G
C  Am  F  C
CHORD
                ,
            ],
            [
                'owner' => 'admin',
                'genre' => 'jazz',
                'title' => 'Blue Hour Cafe',
                'artist' => 'The Velvet Corner',
                'views' => 530,
                'notes' => 'Jazz standar dengan seventh chord, tempo 92 BPM, swing feel. Perhatikan perpindahan Cmaj7 - Am7 - Dm7 - G7.',
                'chord' => <<<'CHORD'
[Intro]
Cmaj7  Am7  Dm7  G7
Cmaj7  Am7  Dm7  G7

[Verse 1]
Cmaj7                Am7
Blue hour settles on the empty street
Dm7                  G7
A quiet table where the shadows meet
Em7                A7
Coffee cooling while the record spins
Dm7                 G7
That is where the evening begins

[Verse 2]
Cmaj7              Am7
Window lights are melting into gold
Dm7                G7
Stories that the city never told
Em7              A7
You are humming softly out of key
Dm7              G7
Still it sounds like home to me

[Bridge]
Fmaj7            Em7
Time moves slowly in this room
Dm7                G7
Candles paint the walls
Fmaj7            Em7
Let the night forget the clock
Dm7               G7
Nobody has to call

[Chorus]
Cmaj7          Am7
Stay a little longer
Dm7              G7
Let the music play
Cmaj7          Am7
Blue hour cafe
Dm7             G7
Do not fade away

[Instrumental]
Cmaj7  Am7  Dm7  G7
Em7  A7  Dm7  G7

[Verse 3]
Cmaj7               Am7
Rain is tapping on the windowpane
Dm7                G7
Soft as brushes on a canvas frame
Em7              A7
You are leaving but you turn around
Dm7                 G7
Smiling at the sound

[Chorus]
Cmaj7          Am7
Stay a little longer
Dm7              G7
Let the music play
Cmaj7          Am7
Blue hour cafe
Dm7             G7
Do not fade away

[Outro]
Cmaj7  Am7  Dm7  G7
Cmaj7  Am7  Dm7  Cmaj7
CHORD
                ,
            ],
            [
                'owner' => 'demo',
                'genre' => 'rb',
                'title' => 'Separuh Malam',
                'artist' => 'Kayla Nadine',
                'views' => 1320,
                'notes' => 'Kunci Dm, tempo 68 BPM, R&B slow jam. Gunakan Dm7 - Gm7 - Bb - A7 dengan ritme ringan.',
                'chord' => <<<'CHORD'
[Intro]
Dm7  Gm7  Bb  A7
Dm7  Gm7  Bb  A7

[Verse 1]
Dm7             Gm7
Jam dua pagi kau kirim pesan
Bb              A7
Aku masih terjaga
Dm7              Gm7
Lampu kamar temani diam
Bb               A7
Pikiran tak berhenti

[Pre-Chorus]
Gm7            A7
Kau bilang rindu
Dm7            Bb
Aku bilang tunggu
Gm7            A7
Jangan buru-buru
Dm7            Bb
Malam masih panjang

[Chorus]
Dm7            Gm7
Separuh malam ku habiskan
Bb             A7
Mendengar suaramu
Dm7            Gm7
Separuh lagi ku simpan
Bb             A7
Untuk mimpi tentangmu

[Verse 2]
Dm7              Gm7
Pesanmu singkat tapi hangat
Bb               A7
Seperti selimut di dingin
Dm7              Gm7
Kau bilang besok kita bicara
Bb               A7
Aku bilang iya

[Pre-Chorus]
Gm7            A7
Kau bilang rindu
Dm7            Bb
Aku bilang tunggu
Gm7            A7
Jangan buru-buru
Dm7            Bb
Malam masih panjang

[Chorus]
Dm7            Gm7
Separuh malam ku habiskan
Bb             A7
Mendengar suaramu
Dm7            Gm7
Separuh lagi ku simpan
Bb             A7
Untuk mimpi tentangmu

[Bridge]
Gm7          A7
Kalau pagi datang
Dm7          Bb
Tolong jangan hilang
Gm7          A7
Bawa rasa ini
Dm7          Bb
Sampai nanti

[Chorus]
Dm7            Gm7
Separuh malam ku habiskan
Bb             A7
Mendengar suaramu
Dm7            Gm7
Separuh lagi ku simpan
Bb             A7         Dm7
Untuk mimpi tentangmu

[Outro]
Dm7  Gm7  Bb  A7
Dm7  Gm7  Bb  Dm7
CHORD
                ,
            ],
            [
                'owner' => 'admin',
                'genre' => 'dangdut',
                'title' => 'Rindu di Pasar Malam',
                'artist' => 'Siti Melati',
                'views' => 890,
                'notes' => 'Kunci Am, irama dangdut koplo. Pola bass 1-5 dengan progres Am - Dm - G - C.',
                'chord' => <<<'CHORD'
[Intro]
Am  Dm  G  C
Am  Dm  E  Am

[Verse 1]
Am                Dm
Lampu warna di pasar malam
G                 C
Musik sayup dari kejauhan
Am              Dm
Aku jalan seorang diri
E               Am
Mencari wajahmu lagi

[Verse 2]
Am                Dm
Aroma kue dan jagung bakar
G                  C
Membuat ingat masa lalu
Am              Dm
Dulu kita ke sini bersama
E                 Am
Sekarang tinggal bayangan

[Chorus]
Dm                G
Rindu di pasar malam
C                 Am
Membawa namamu kembali
Dm                G
Walau lampu mulai padam
C                 E
Aku masih di sini
Dm                G
Rindu di pasar malam
C                 Am
Tak pernah selesai
Dm                G
Sampai kapan pun
E                 Am
Aku tetap menanti

[Interlude]
Am  Dm  G  C
Am  Dm  E  Am

[Verse 3]
Am                  Dm
Kembang api di ujung jalan
G                C
Mewarnai langit malam ini
Am               Dm
Aku berharap kau datang
E                 Am
Membawa senyum yang dulu

[Chorus]
Dm                G
Rindu di pasar malam
C                 Am
Membawa namamu kembali
Dm                G
Walau lampu mulai padam
C                 E
Aku masih di sini
Dm                G
Rindu di pasar malam
C                 Am
Tak pernah selesai
Dm                G
Sampai kapan pun
E                 Am
Aku tetap menanti

[Bridge]
Dm              G
Kalau nanti kita bertemu
C               Am
Di tempat yang sama
Dm              G
Aku ingin kau tahu
E               Am
Rindu ini nyata

[Outro]
Am  Dm  G  C
Am  Dm  E  Am
CHORD
                ,
            ],
            [
                'owner' => 'demo',
                'genre' => 'reggae',
                'title' => 'Pantai Tanpa Nama',
                'artist' => 'Akar Bambu',
                'views' => 1100,
                'notes' => 'Kunci A, reggae one-drop. Tekankan upbeat pada ketukan 2 dan 4, progres A - D - E.',
                'chord' => <<<'CHORD'
[Intro]
A  D  E  A
A  D  E  A

[Verse 1]
A                 D
Pasir hangat di bawah kaki
E                 A
Ombak kecil menyapa pagi
A                 D
Pohon kelapa bergoyang pelan
E                 A
Mengikuti angin laut

[Pre-Chorus]
D               E
Tidak perlu terburu
A               D
Matahari masih tinggi
D               E
Simpan semua beban
A               E
Di bibir pantai

[Chorus]
A             D
Pantai tanpa nama
E              A
Tempat kita pulang
A             D
Tanpa banyak kata
E              A
Hanya suara ombak
A             D
Pantai tanpa nama
E              A
Selalu ada
A             D
Bawa pulang rasa ini
E              A
Sampai ke kota

[Verse 2]
A                 D
Anak-anak berlari di air
E                  A
Tawa mereka lepas
A                 D
Perahu kecil menepi perlahan
E                A
Membawa cerita pulang

[Pre-Chorus]
D               E
Tidak perlu terburu
A               D
Matahari masih tinggi
D               E
Simpan semua beban
A               E
Di bibir pantai

[Chorus]
A             D
Pantai tanpa nama
E              A
Tempat kita pulang
A             D
Tanpa banyak kata
E              A
Hanya suara ombak
A             D
Pantai tanpa nama
E              A
Selalu ada
A             D
Bawa pulang rasa ini
E              A
Sampai ke kota

[Bridge]
D                E
Kalau nanti kau lelah
A                D
Ingat pasir yang hangat
D                E
Kalau nanti kau rindu
A                E
Kembalilah pulang

[Chorus]
A             D
Pantai tanpa nama
E              A
Tempat kita pulang
A             D
Tanpa banyak kata
E              A
Hanya suara ombak
A             D
Pantai tanpa nama
E              A
Selalu ada
A             D
Bawa pulang rasa ini
E              A
Sampai ke kota

[Outro]
A  D  E  A
A  D  E  A
CHORD
                ,
            ],
        ];
    }
}
