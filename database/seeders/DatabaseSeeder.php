<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Book;
use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Limpeza inicial
        Storage::disk('public')->deleteDirectory('covers');
        
        $this->command->info('🧹 Limpando banco e baixando capas "Indie"...');

        // 2. Criar seu Usuário Principal (Para você testar o painel)
        $mainAuthor = User::factory()->create([
            'name' => 'Daniel Autor',
            'email' => 'teste@teste.com',
            'password' => bcrypt('12345678'),
            'is_author' => true,
            'biography' => 'Autor independente focado em ficção especulativa e dramas urbanos. Buscando meu espaço no mercado nacional.',
        ]);

        // 3. Criar Outros Autores Independentes (Para a vitrine ficar variada)
        $otherAuthors = User::factory(4)->create([
            'is_author' => true,
            'password' => bcrypt('12345678'), // Todos com a mesma senha para facilitar testes se precisar
        ]);

        // Juntar todos os autores numa lista para distribuir os livros
        $allAuthors = $otherAuthors->prepend($mainAuthor);

        // 4. Categorias
        $cats = [
            'Romance Contemporâneo', 
            'Poesia Brasileira', 
            'Ficção Científica BR', 
            'Terror e Suspense', 
            'Autoajuda e Carreira'
        ];
        foreach ($cats as $cat) {
            Category::create(['name' => $cat]);
        }

        // ==========================================
        // 5. LIVROS FÍSICOS (Obras impressas)
        // ==========================================
        $physicalBooks = [
            [
                'title' => 'Ecos do Sertão Profundo',
                'description' => 'Uma narrativa emocionante sobre a vida no interior do nordeste, explorando as raízes familiares e os segredos guardados por gerações de uma família de rendeiras.',
                'price' => 35.90,
                'cover_url' => 'https://images.unsplash.com/photo-1474932430478-367dbb6832c1?auto=format&fit=crop&q=80&w=400&h=600', // Foto de campo/natureza
                'stock' => 12
            ],
            [
                'title' => 'O Café da Rua 7',
                'description' => 'Crônicas urbanas que se passam inteiramente dentro de uma cafeteria em São Paulo. Histórias de amor, perda e esperança ouvidas por um barista observador.',
                'price' => 29.90,
                'cover_url' => 'https://images.unsplash.com/photo-1509042239860-f550ce710b93?auto=format&fit=crop&q=80&w=400&h=600', // Foto de café/arte
                'stock' => 5
            ],
            [
                'title' => 'Betoneira de Sonhos',
                'description' => 'Antologia poética que mistura a dureza da construção civil com a leveza dos sonhos de um operário. Uma obra visceral e tocante.',
                'price' => 25.00,
                'cover_url' => 'https://images.unsplash.com/photo-1516962215378-7fa2e137ae93?auto=format&fit=crop&q=80&w=400&h=600', // Textura urbana/concreto
                'stock' => 30
            ],
            [
                'title' => 'Sombras na Mantiqueira',
                'description' => 'Um suspense policial ambientado nas montanhas de Minas Gerais. Um detetive aposentado precisa resolver um último caso que envolve folclore local.',
                'price' => 42.50,
                'cover_url' => 'https://images.unsplash.com/photo-1519074069444-1ba4fff66d16?auto=format&fit=crop&q=80&w=400&h=600', // Floresta/mistério
                'stock' => 8
            ],
            [
                'title' => 'Manual do Adulto Falho',
                'description' => 'Um guia bem-humorado e irônico sobre como sobreviver aos boletos, reuniões online e crises existenciais dos 30 anos. Capa: Café derramado representando o caos.',
                'price' => 39.90,
                'cover_url' => 'https://images.unsplash.com/photo-1580828343064-fde4fc206bc6?auto=format&fit=crop&q=80&w=400&h=600', // NOVO: Café derramado/bagunça
                'stock' => 100
            ]
        ];

        // ==========================================
        // 6. LIVROS DIGITAIS (E-books)
        // ==========================================
        $digitalBooks = [
            [
                'title' => 'Cyber-Agreste: 2077',
                'description' => 'Ficção científica tupiniquim. No futuro distópico, cangaceiros cibernéticos lutam pelo controle da água digital no semiárido tecnológico.',
                'price' => 12.90,
                'cover_url' => 'https://images.unsplash.com/photo-1535905557558-afc4877a26fc?auto=format&fit=crop&q=80&w=400&h=600', // Cyberpunk/Luzes
            ],
            [
                'title' => 'Receitas da Vovó Nina',
                'description' => 'E-book interativo com as receitas mais secretas da culinária mineira, passadas de geração em geração, agora digitalizadas.',
                'price' => 19.90,
                'cover_url' => 'https://images.unsplash.com/photo-1495521821757-a1efb6729352?auto=format&fit=crop&q=80&w=400&h=600', // Comida/Pães
            ],
            [
                'title' => 'Marketing para Tímidos',
                'description' => 'Como divulgar sua arte sem precisar fazer dancinhas. Um guia para introvertidos que querem vender seus produtos na internet.',
                'price' => 22.00,
                'cover_url' => 'https://images.unsplash.com/photo-1552664730-d307ca884978?auto=format&fit=crop&q=80&w=400&h=600', // Reunião/Negócios
            ],
            [
                'title' => 'A Menina que Ouvia Cores',
                'description' => 'Literatura infantil ilustrada. Conta a história de Lia, uma garotinha sinestésica que descobre que o mundo é muito mais colorido do que parece.',
                'price' => 15.00,
                'cover_url' => 'https://images.unsplash.com/photo-1502691876148-a84978e59af8?auto=format&fit=crop&q=80&w=400&h=600', // Arte/Colorido
            ],
            [
                'title' => 'Minimalismo Tropical',
                'description' => 'Como viver com menos em um país onde se acumula tudo. Dicas de organização e estilo de vida para a realidade brasileira.',
                'price' => 9.90,
                'cover_url' => 'https://images.unsplash.com/photo-1485627658391-1365e4e0dbfe?auto=format&fit=crop&q=80&w=400&h=600', // Minimalismo/Planta
            ]
        ];

        // Distribuir os livros entre os autores (incluindo você)
        $this->seedBooks($physicalBooks, 'physical', $allAuthors);
        $this->seedBooks($digitalBooks, 'digital', $allAuthors);
    }

    private function seedBooks($booksData, $type, $authors)
    {
        foreach ($booksData as $index => $data) {
            // Pega um autor rotativo da lista (para distribuir bem)
            $author = $authors[$index % $authors->count()];

            // Baixar a Capa
            $coverPath = null;
            try {
                // Tenta baixar com timeout para não travar se a imagem for pesada
                $context = stream_context_create(['http' => ['timeout' => 10]]); // Aumentei para 10s
                $contents = file_get_contents($data['cover_url'], false, $context);
                
                if ($contents) {
                    $name = 'covers/' . uniqid() . '.jpg';
                    Storage::disk('public')->put($name, $contents);
                    $coverPath = $name;
                }
            } catch (\Exception $e) {
                // Se der erro, segue sem capa
                $coverPath = null;
            }

            Book::create([
                'user_id' => $author->id,
                'title' => $data['title'],
                'description' => $data['description'],
                'price' => $data['price'],
                'type' => $type,
                'stock_quantity' => $type === 'physical' ? ($data['stock'] ?? 0) : 0,
                'cover_image' => $coverPath,
                'file_path' => $type === 'digital' ? 'books_files/dummy.pdf' : null,
            ]);
        }
    }
}