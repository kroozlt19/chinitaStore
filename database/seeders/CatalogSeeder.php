<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Maquillaje' => [
                'description' => 'Color, textura y definición para realzar tu belleza en cada ocasión.',
                'palette' => ['#f8bbd0', '#ad1457'],
            ],
            'Skincare' => [
                'description' => 'Rutinas y tratamientos que cuidan, hidratan y protegen tu piel.',
                'palette' => ['#b2dfdb', '#00695c'],
            ],
            'Cabello' => [
                'description' => 'Nutrición y brillo para un cabello sano, suave y radiante.',
                'palette' => ['#ffe0b2', '#bf6b04'],
            ],
            'Perfumes' => [
                'description' => 'Fragancias femeninas que dejan huella y acompañan tu día.',
                'palette' => ['#d1c4e9', '#5e35b1'],
            ],
            'Accesorios' => [
                'description' => 'Herramientas y detalles que complementan tu rutina de belleza.',
                'palette' => ['#cfd8dc', '#455a64'],
            ],
        ];

        $categoryModels = [];

        foreach ($categories as $name => $attributes) {
            $slug = Str::slug($name);
            $imagePath = "categories/{$slug}.svg";

            Storage::disk('public')->put(
                $imagePath,
                $this->svg($name, strtoupper(substr($name, 0, 2)), $attributes['palette'])
            );

            $categoryModels[$name] = Category::updateOrCreate(
                ['slug' => $slug],
                [
                    'name' => $name,
                    'description' => $attributes['description'],
                    'image_path' => $imagePath,
                    'sort_order' => array_search($name, array_keys($categories), true),
                    'is_active' => true,
                ]
            );
        }

        $products = [
            ['Labial Mate Rosa Seductora', 'Maquillaje', 'Chinita Beauty', null, 39.90, 32.90, 25, true, 'Color intenso con acabado aterciopelado y larga duración.'],
            ['Base Líquida Luminosa', 'Maquillaje', 'Chinita Beauty', 'Todo tipo', 59.90, null, 18, true, 'Cobertura natural y luminosa que se adapta a tu piel.'],
            ['Paleta de Sombras Atardecer', 'Maquillaje', 'Glow Studio', null, 79.90, 69.90, 12, true, 'Ocho tonos cálidos para looks de día y de noche.'],
            ['Máscara de Pestañas Volumen', 'Maquillaje', 'Chinita Beauty', null, 34.90, null, 30, false, 'Define y multiplica el volumen de tus pestañas.'],
            ['Rubor en Polvo Durazno', 'Maquillaje', 'Glow Studio', null, 42.90, null, 20, false, 'Un toque de color saludable para tus mejillas.'],
            ['Sérum Vitamina C', 'Skincare', 'Botánica Skin', 'Todo tipo', 89.90, 79.90, 15, true, 'Ilumina y unifica el tono de la piel con vitamina C.'],
            ['Crema Hidratante Ácido Hialurónico', 'Skincare', 'Botánica Skin', 'Seca', 64.90, null, 22, false, 'Hidratación profunda y efecto relleno durante 24 horas.'],
            ['Protector Solar SPF 50', 'Skincare', 'Botánica Skin', 'Todo tipo', 54.90, null, 28, false, 'Protección ligera contra rayos UVA y UVB.'],
            ['Agua Micelar Suave', 'Skincare', 'Botánica Skin', 'Sensible', 29.90, null, 40, false, 'Limpia y desmaquilla sin irritar la piel.'],
            ['Contorno de Ojos Revitalizante', 'Skincare', 'Botánica Skin', 'Todo tipo', 49.90, null, 16, true, 'Reduce ojeras y bolsas con un efecto descansado.'],
            ['Shampoo Nutritivo Keratina', 'Cabello', 'Hair Ritual', null, 44.90, null, 25, false, 'Limpia y nutre el cabello maltratado desde la raíz.'],
            ['Mascarilla Capilar Reparadora', 'Cabello', 'Hair Ritual', null, 39.90, 34.90, 20, false, 'Repara la fibra capilar y devuelve el brillo natural.'],
            ['Eau de Parfum Flor de Cerezo', 'Perfumes', 'Maison Chinita', null, 129.90, null, 10, true, 'Notas florales y frutales con un fondo suave y femenino.'],
            ['Body Mist Vainilla', 'Perfumes', 'Maison Chinita', null, 45.90, null, 30, false, 'Fragancia dulce y fresca para todos los días.'],
            ['Brocha de Maquillaje Pro', 'Accesorios', 'Chinita Tools', null, 24.90, null, 35, false, 'Cerdas suaves para una aplicación uniforme y precisa.'],
            ['Esponja Blender', 'Accesorios', 'Chinita Tools', null, 15.90, null, 50, false, 'Textura flexible para un acabado impecable sin marcas.'],
        ];

        foreach ($products as $row) {
            [$name, $categoryName, $brand, $skinType, $price, $salePrice, $stock, $featured, $short] = $row;

            $slug = Str::slug($name);
            $palette = $categories[$categoryName]['palette'];
            $imagePath = "products/{$slug}.svg";

            Storage::disk('public')->put(
                $imagePath,
                $this->svg($name, $this->initials($name), $palette)
            );

            $product = Product::updateOrCreate(
                ['slug' => $slug],
                [
                    'category_id' => $categoryModels[$categoryName]->id,
                    'name' => $name,
                    'sku' => 'CS-'.strtoupper(Str::substr(Str::slug($name), 0, 6)),
                    'brand' => $brand,
                    'skin_type' => $skinType,
                    'short_description' => $short,
                    'description' => $short.' Formulado con ingredientes de alta calidad, ideal para el uso diario. Presentación práctica y elegante, perfecta para llevar contigo o regalar.',
                    'price' => $price,
                    'sale_price' => $salePrice,
                    'stock' => $stock,
                    'is_active' => true,
                    'is_featured' => $featured,
                ]
            );

            $product->images()->delete();
            $product->images()->create([
                'path' => $imagePath,
                'alt' => $name,
                'is_primary' => true,
                'sort_order' => 0,
            ]);
        }
    }

    protected function initials(string $name): string
    {
        $words = preg_split('/\s+/', trim($name));
        $letters = '';

        foreach (array_slice($words, 0, 2) as $word) {
            $letters .= strtoupper(substr($word, 0, 1));
        }

        return $letters;
    }

    protected function svg(string $name, string $initials, array $palette): string
    {
        [$light, $dark] = $palette;
        $safeName = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
        $safeInitials = htmlspecialchars($initials, ENT_QUOTES, 'UTF-8');

        return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 1000" role="img" aria-label="{$safeName}">
    <defs>
        <linearGradient id="bg" x1="0" y1="0" x2="1" y2="1">
            <stop offset="0%" stop-color="{$light}"/>
            <stop offset="100%" stop-color="{$dark}"/>
        </linearGradient>
    </defs>
    <rect width="800" height="1000" fill="url(#bg)"/>
    <circle cx="650" cy="170" r="220" fill="#ffffff" opacity="0.12"/>
    <circle cx="130" cy="840" r="270" fill="#ffffff" opacity="0.10"/>
    <text x="400" y="105" text-anchor="middle" font-family="Georgia, 'Times New Roman', serif" font-size="22" letter-spacing="9" fill="#ffffff" opacity="0.85">CHINITA STORE</text>
    <text x="400" y="560" text-anchor="middle" font-family="Georgia, 'Times New Roman', serif" font-size="230" font-weight="bold" fill="#ffffff" opacity="0.92">{$safeInitials}</text>
    <text x="400" y="905" text-anchor="middle" font-family="Georgia, 'Times New Roman', serif" font-size="34" fill="#ffffff">{$safeName}</text>
</svg>
SVG;
    }
}
