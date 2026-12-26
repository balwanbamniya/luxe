<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Inventory;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use App\Models\Review;
use App\Models\User;
use App\Models\Wishlist;
use Illuminate\Database\Seeder;

class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        $categoriesData = [
            [
                'name' => "Women's Tailoring",
                'slug' => 'womens-tailoring',
                'description' => 'Precision-cut blazers, fluid wide-leg trousers, and bias-cut silk silhouettes in muted architectural tones.',
                'image_path' => 'images/editorial/collection-womens.webp',
                'meta_title' => "Women's Luxury Tailoring & Silk Ready-to-Wear | LUXE",
                'meta_description' => 'Explore minimalist blazers, wide-leg wool trousers, and silk dresses tailored with quiet precision.',
                'sort_order' => 1,
                'is_featured' => true,
            ],
            [
                'name' => "Men's Minimal",
                'slug' => 'mens-minimal',
                'description' => 'Unstructured Italian wool suiting, organic washed linen shirting, and pleated everyday trousers.',
                'image_path' => 'images/editorial/collection-mens.webp',
                'meta_title' => "Men's Minimalist Menswear & Tailoring | LUXE",
                'meta_description' => 'Refined menswear essentials crafted from Italian virgin wool, fine merino, and Belgian linen.',
                'sort_order' => 2,
                'is_featured' => true,
            ],
            [
                'name' => 'Outerwear & Knitwear',
                'slug' => 'outerwear-knitwear',
                'description' => 'Double-faced wool overcoats, belted trench silhouettes, and heavy-gauge Mongolian cashmere knits.',
                'image_path' => 'images/editorial/collection-outerwear.webp',
                'meta_title' => 'Luxury Wool Outerwear & Cashmere Knitwear | LUXE',
                'meta_description' => 'Discover hand-finished double-faced wool coats and pure cashmere knitwear built for generational wear.',
                'sort_order' => 3,
                'is_featured' => true,
            ],
            [
                'name' => 'Leather & Accessories',
                'slug' => 'leather-accessories',
                'description' => 'Sculptural calfskin totes, Italian silk twill scarves, and minimalist leather footwear.',
                'image_path' => 'images/editorial/collection-accessories.webp',
                'meta_title' => 'Calfskin Leather Bags, Scarves & Footwear | LUXE',
                'meta_description' => 'Architectural full-grain leather goods, silk scarves, and handcrafted minimalist footwear.',
                'sort_order' => 4,
                'is_featured' => true,
            ],
        ];

        $categories = [];
        foreach ($categoriesData as $cat) {
            $categories[$cat['slug']] = Category::updateOrCreate(
                ['slug' => $cat['slug']],
                array_merge($cat, ['is_active' => true])
            );
        }

        $products = [
            // WOMEN'S TAILORING
            [
                'category' => 'womens-tailoring',
                'name' => 'Alabaster Double-Breasted Virgin Wool Blazer',
                'slug' => 'alabaster-double-breasted-virgin-wool-blazer',
                'sku_prefix' => 'LX-WT-101',
                'short_description' => 'Relaxed architectural blazer tailored from Italian virgin wool with natural horn buttons.',
                'description' => 'Cut with an elongated, slightly dropped shoulder, this double-breasted blazer exemplifies quiet tailoring. Fully canvassed in lightweight Bemberg cupro so it drapes effortlessly over silk camisoles or fine merino knits.',
                'fabric_and_care' => '98% RWS Certified Virgin Wool, 2% Elastane. Lining: 100% Cupro. Specialist dry clean only.',
                'base_price_inr' => 24900,
                'sale_price_inr' => null,
                'base_price_usd' => 310,
                'sale_price_usd' => null,
                'is_featured' => true,
                'is_new_arrival' => true,
                'is_best_seller' => true,
                'img_code' => 'p01',
                'colors' => [['Alabaster Cream', '#EAE5DC'], ['Obsidian Black', '#141413']],
                'sizes' => ['XS', 'S', 'M', 'L'],
            ],
            [
                'category' => 'womens-tailoring',
                'name' => 'High-Waist Pleated Fluid Wool Trousers',
                'slug' => 'high-waist-pleated-fluid-wool-trousers',
                'sku_prefix' => 'LX-WT-102',
                'short_description' => 'Floor-grazing wide-leg trousers featuring deep front pleats and concealed hook closure.',
                'description' => 'Designed to elongate the silhouette, these fluid gabardine wool trousers sit cleanly at the natural waist and fall in an unbroken architectural column.',
                'fabric_and_care' => '100% Super 120s Australian Virgin Wool. Dry clean with low heat steam.',
                'base_price_inr' => 15900,
                'sale_price_inr' => 13500,
                'base_price_usd' => 195,
                'sale_price_usd' => 165,
                'is_featured' => true,
                'is_new_arrival' => false,
                'is_best_seller' => true,
                'img_code' => 'p02',
                'colors' => [['Warm Taupe', '#9B9082'], ['Obsidian Black', '#141413']],
                'sizes' => ['XS', 'S', 'M', 'L'],
            ],
            [
                'category' => 'womens-tailoring',
                'name' => 'Bias-Cut Mulberry Silk Midi Slip Dress',
                'slug' => 'bias-cut-mulberry-silk-midi-slip-dress',
                'sku_prefix' => 'LX-WT-103',
                'short_description' => 'Luminous 22-momme mulberry silk midi dress cut on a true 45-degree bias.',
                'description' => 'Crafted from heavy 22-momme sandwashed mulberry silk for a matte, pearlescent lustre. Features a subtle cowl neckline, delicate rouleau straps, and French seams throughout.',
                'fabric_and_care' => '100% 22-Momme Mulberry Silk. Hand wash cold with silk detergent or dry clean.',
                'base_price_inr' => 21500,
                'sale_price_inr' => null,
                'base_price_usd' => 265,
                'sale_price_usd' => null,
                'is_featured' => false,
                'is_new_arrival' => true,
                'is_best_seller' => false,
                'img_code' => 'p03',
                'colors' => [['Champagne Stone', '#DFD7C8'], ['Espresso', '#382B24']],
                'sizes' => ['XS', 'S', 'M', 'L'],
            ],
            [
                'category' => 'womens-tailoring',
                'name' => 'Poplin Architectural Oversized Tunic Shirt',
                'slug' => 'poplin-architectural-oversized-tunic-shirt',
                'sku_prefix' => 'LX-WT-104',
                'short_description' => 'Crisp organic Supima cotton poplin shirt with concealed placket and sculpted cuffs.',
                'description' => 'An elevated wardrobe anchor woven in high-density organic cotton poplin. Detailed with mother-of-pearl buttons hidden beneath a clean placket and deep side gussets.',
                'fabric_and_care' => '100% Organic Supima Cotton. Machine wash gentle at 30°C, line dry in shade.',
                'base_price_inr' => 9900,
                'sale_price_inr' => null,
                'base_price_usd' => 125,
                'sale_price_usd' => null,
                'is_featured' => false,
                'is_new_arrival' => true,
                'is_best_seller' => true,
                'img_code' => 'p11',
                'colors' => [['Optic White', '#FAF9F6'], ['Sandstone', '#C9BEA9']],
                'sizes' => ['XS', 'S', 'M', 'L'],
            ],

            // MEN'S MINIMAL
            [
                'category' => 'mens-minimal',
                'name' => 'Unstructured Charcoal Hopsack Wool Jacket',
                'slug' => 'unstructured-charcoal-hopsack-wool-jacket',
                'sku_prefix' => 'LX-MM-201',
                'short_description' => 'Deconstructed two-button jacket in breathable open-weave Italian hopsack wool.',
                'description' => 'Tailored without rigid shoulder pads for cardigan-like ease while preserving a sharp lapel line. Finished with patch pockets, horn buttons, and butterfly half-lining.',
                'fabric_and_care' => '100% Virgin Hopsack Wool (Woven in Biella, Italy). Dry clean only.',
                'base_price_inr' => 26500,
                'sale_price_inr' => null,
                'base_price_usd' => 330,
                'sale_price_usd' => null,
                'is_featured' => true,
                'is_new_arrival' => true,
                'is_best_seller' => true,
                'img_code' => 'p05',
                'colors' => [['Charcoal Slate', '#2E2E2C'], ['Deep Navy', '#1B222C']],
                'sizes' => ['S', 'M', 'L', 'XL'],
            ],
            [
                'category' => 'mens-minimal',
                'name' => 'Belgian Flax Relaxed Band-Collar Shirt',
                'slug' => 'belgian-flax-relaxed-band-collar-shirt',
                'sku_prefix' => 'LX-MM-202',
                'short_description' => 'Garment-washed European flax linen shirt with minimalist grandad collar.',
                'description' => 'Pre-washed with natural enzymes for an immediately soft, lived-in hand feel. Cut with a straight hem and pleated back yoke for breathable warm-weather sophistication.',
                'fabric_and_care' => '100% Masters of Linen Certified Belgian Flax. Machine wash cold, warm iron.',
                'base_price_inr' => 8900,
                'sale_price_inr' => 7490,
                'base_price_usd' => 115,
                'sale_price_usd' => 95,
                'is_featured' => false,
                'is_new_arrival' => false,
                'is_best_seller' => true,
                'img_code' => 'p14',
                'colors' => [['Raw Ecru', '#E5DEC9'], ['Washed Olive', '#535746']],
                'sizes' => ['S', 'M', 'L', 'XL'],
            ],
            [
                'category' => 'mens-minimal',
                'name' => 'Tapered Double-Pleat Cavalry Twill Trousers',
                'slug' => 'tapered-double-pleat-cavalry-twill-trousers',
                'sku_prefix' => 'LX-MM-203',
                'short_description' => 'Structured cavalry twill trousers with side waist-adjuster tabs and gentle taper.',
                'description' => 'Eliminating the need for a belt, brushed gunmetal side tabs allow micro-adjustment at the waist. Crisp diagonal twill weave resists creasing across long travel days.',
                'fabric_and_care' => '70% Virgin Wool, 30% Organic Cotton. Dry clean recommended.',
                'base_price_inr' => 14500,
                'sale_price_inr' => null,
                'base_price_usd' => 180,
                'sale_price_usd' => null,
                'is_featured' => false,
                'is_new_arrival' => true,
                'is_best_seller' => false,
                'img_code' => 'p06',
                'colors' => [['Obsidian Black', '#141413'], ['Stone Khaki', '#B2A794']],
                'sizes' => ['S', 'M', 'L', 'XL'],
            ],
            [
                'category' => 'mens-minimal',
                'name' => 'Extra-Fine Merino Mock-Neck Knit',
                'slug' => 'extra-fine-merino-mock-neck-knit',
                'sku_prefix' => 'LX-MM-204',
                'short_description' => '16-gauge Zegna Baruffa merino wool knit engineered to layer cleanly beneath tailoring.',
                'description' => 'Fully fashioned on seamless knitting frames for zero bulk at the armholes. Thermoregulating extra-fine 19.5-micron merino wool retains shape season after season.',
                'fabric_and_care' => '100% Extra-Fine Merino Wool. Hand wash cold, dry flat on towel.',
                'base_price_inr' => 11900,
                'sale_price_inr' => null,
                'base_price_usd' => 150,
                'sale_price_usd' => null,
                'is_featured' => true,
                'is_new_arrival' => false,
                'is_best_seller' => true,
                'img_code' => 'p12',
                'colors' => [['Espresso', '#382B24'], ['Oatmeal', '#D8CFB8']],
                'sizes' => ['S', 'M', 'L', 'XL'],
            ],

            // OUTERWEAR & KNITWEAR
            [
                'category' => 'outerwear-knitwear',
                'name' => 'Atelier Hand-Stitched Double-Faced Wool Coat',
                'slug' => 'atelier-hand-stitched-double-faced-wool-coat',
                'sku_prefix' => 'LX-OK-301',
                'short_description' => 'Unlined double-faced wool-cashmere wrap coat finished with invisible hand-blindstitching.',
                'description' => 'Our signature winter investment piece. Two layers of wool and cashmere are woven together and split by hand at the seams, creating featherlight warmth without internal lining stiffness.',
                'fabric_and_care' => '90% Virgin Wool, 10% Inner Mongolian Cashmere. Specialist dry clean only.',
                'base_price_inr' => 42900,
                'sale_price_inr' => null,
                'base_price_usd' => 540,
                'sale_price_usd' => null,
                'is_featured' => true,
                'is_new_arrival' => true,
                'is_best_seller' => true,
                'img_code' => 'p04',
                'colors' => [['Camel Sand', '#B89B78'], ['Obsidian Black', '#141413']],
                'sizes' => ['XS', 'S', 'M', 'L'],
            ],
            [
                'category' => 'outerwear-knitwear',
                'name' => 'Heavy-Gauge Ribbed Pure Cashmere Crewneck',
                'slug' => 'heavy-gauge-ribbed-pure-cashmere-crewneck',
                'sku_prefix' => 'LX-OK-302',
                'short_description' => '7-gauge 4-ply pure Grade-A cashmere sweater in relaxed architectural proportions.',
                'description' => 'Knitted from lofty 15.5-micron combed cashmere fibres with saddle shoulders and deep ribbed trims. Softens further with every wear while resisting pilling.',
                'fabric_and_care' => '100% Grade-A Inner Mongolian Cashmere. Hand wash cold, reshape and dry flat.',
                'base_price_inr' => 28900,
                'sale_price_inr' => 24900,
                'base_price_usd' => 360,
                'sale_price_usd' => 310,
                'is_featured' => true,
                'is_new_arrival' => false,
                'is_best_seller' => true,
                'img_code' => 'p07',
                'colors' => [['Oatmeal Melange', '#D8CFB8'], ['Charcoal', '#343432']],
                'sizes' => ['XS', 'S', 'M', 'L', 'XL'],
            ],
            [
                'category' => 'outerwear-knitwear',
                'name' => 'Water-Repellent Gabardine Storm Trench',
                'slug' => 'water-repellent-gabardine-storm-trench',
                'sku_prefix' => 'LX-OK-303',
                'short_description' => 'Oversized raglan-sleeve trench coat woven in PFC-free water-repellent cotton gabardine.',
                'description' => 'Reinterpreting heritage rainwear through a minimalist lens: clean storm flap, leather-backed buckle tabs, and a generous vent engineered for movement.',
                'fabric_and_care' => '100% High-Twist Organic Cotton Gabardine. Dry clean only.',
                'base_price_inr' => 32500,
                'sale_price_inr' => null,
                'base_price_usd' => 410,
                'sale_price_usd' => null,
                'is_featured' => false,
                'is_new_arrival' => true,
                'is_best_seller' => false,
                'img_code' => 'p08',
                'colors' => [['Limestone', '#CFC8B8'], ['Dark Moss', '#3A3F35']],
                'sizes' => ['S', 'M', 'L', 'XL'],
            ],
            [
                'category' => 'outerwear-knitwear',
                'name' => 'Sculpted Cardigan in Brushed Alpaca Wool',
                'slug' => 'sculpted-cardigan-in-brushed-alpaca-wool',
                'sku_prefix' => 'LX-OK-304',
                'short_description' => 'Cloud-weight brushed Suri alpaca cardigan with smoked horn buttons and V-neckline.',
                'description' => 'Textural luxury with remarkable warmth-to-weight ratio. Features dropped shoulders, integrated welt pockets, and subtle cocoon shaping at the hem.',
                'fabric_and_care' => '78% Suri Alpaca, 19% Polyamide, 3% Elastane. Hand wash cold, dry flat.',
                'base_price_inr' => 17900,
                'sale_price_inr' => null,
                'base_price_usd' => 225,
                'sale_price_usd' => null,
                'is_featured' => false,
                'is_new_arrival' => true,
                'is_best_seller' => false,
                'img_code' => 'p13',
                'colors' => [['Warm Ivory', '#EFECE4'], ['Umber', '#5B4636']],
                'sizes' => ['XS', 'S', 'M', 'L'],
            ],

            // LEATHER & ACCESSORIES
            [
                'category' => 'leather-accessories',
                'name' => 'Sculptural Calfskin Architectural Tote',
                'slug' => 'sculptural-calfskin-architectural-tote',
                'sku_prefix' => 'LX-LA-401',
                'short_description' => 'Full-grain Italian vegetable-tanned calfskin shopper with bonded suede interior.',
                'description' => 'Hand-assembled in Tuscany from supple full-grain leather with hand-painted edgeink, discreet foil embossing, and an internal detachable zipped pochette.',
                'fabric_and_care' => '100% Vegetable-Tanned Italian Calfskin; Micro-suede lining. Store in dust bag provided.',
                'base_price_inr' => 34900,
                'sale_price_inr' => null,
                'base_price_usd' => 440,
                'sale_price_usd' => null,
                'is_featured' => true,
                'is_new_arrival' => true,
                'is_best_seller' => true,
                'img_code' => 'p09',
                'colors' => [['Obsidian Black', '#141413'], ['Cognac Tan', '#7B4B2A']],
                'sizes' => ['One Size'],
            ],
            [
                'category' => 'leather-accessories',
                'name' => 'Crescent Saddle Crossbody Bag',
                'slug' => 'crescent-saddle-crossbody-bag',
                'sku_prefix' => 'LX-LA-402',
                'short_description' => 'Minimalist curved leather shoulder bag with brushed brass magnetic clasp.',
                'description' => 'Proportioned for day-to-evening versatility with an adjustable shoulder strap that converts effortlessly from underarm baguette to crossbody wear.',
                'fabric_and_care' => '100% Smooth Box Calfskin. Wipe gently with soft dry cloth.',
                'base_price_inr' => 23500,
                'sale_price_inr' => 19900,
                'base_price_usd' => 295,
                'sale_price_usd' => 249,
                'is_featured' => false,
                'is_new_arrival' => false,
                'is_best_seller' => true,
                'img_code' => 'p10',
                'colors' => [['Espresso', '#382B24'], ['Chalk Cream', '#ECE7DD']],
                'sizes' => ['One Size'],
            ],
            [
                'category' => 'leather-accessories',
                'name' => 'Fringed Pure Cashmere Oversized Stole',
                'slug' => 'fringed-pure-cashmere-oversized-stole',
                'sku_prefix' => 'LX-LA-403',
                'short_description' => 'Generously proportioned 200cm × 70cm woven cashmere wrap finished with ripple brushing.',
                'description' => 'Woven on traditional shuttle looms and brushed with natural teasels for a subtle water-wave sheen and enveloping softness.',
                'fabric_and_care' => '100% Pure Cashmere (200cm × 70cm). Dry clean only.',
                'base_price_inr' => 13900,
                'sale_price_inr' => null,
                'base_price_usd' => 175,
                'sale_price_usd' => null,
                'is_featured' => false,
                'is_new_arrival' => true,
                'is_best_seller' => false,
                'img_code' => 'p15',
                'colors' => [['Oatmeal', '#D8CFB8'], ['Obsidian Black', '#141413']],
                'sizes' => ['One Size'],
            ],
            [
                'category' => 'leather-accessories',
                'name' => 'Square-Toe Minimalist Nappa Loafer',
                'slug' => 'square-toe-minimalist-nappa-loafer',
                'sku_prefix' => 'LX-LA-404',
                'short_description' => 'Blake-stitched glove-soft lambskin loafer with collapsible heel counter.',
                'description' => 'Handcrafted with a refined architectural square toe, cushioned calfskin footbed, and stacked leather heel with protective rubber insert.',
                'fabric_and_care' => '100% Italian Nappa Leather upper and sole. Condition periodically with neutral cream.',
                'base_price_inr' => 19500,
                'sale_price_inr' => null,
                'base_price_usd' => 245,
                'sale_price_usd' => null,
                'is_featured' => true,
                'is_new_arrival' => false,
                'is_best_seller' => false,
                'img_code' => 'p16',
                'colors' => [['Obsidian Black', '#141413'], ['Warm Bone', '#E6DFD1']],
                'sizes' => ['37', '38', '39', '40', '41'],
            ],
        ];

        $aria = User::where('email', 'aria.mehta@example.com')->first();
        $julien = User::where('email', 'julien.laurent@example.com')->first();

        foreach ($products as $index => $item) {
            $name = trim($item['name']);
            $product = Product::updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'category_id' => $categories[$item['category']]->id,
                    'name' => $name,
                    'sku_prefix' => $item['sku_prefix'],
                    'short_description' => $item['short_description'],
                    'description' => $item['description'],
                    'fabric_and_care' => $item['fabric_and_care'],
                    'base_price_inr' => $item['base_price_inr'],
                    'sale_price_inr' => $item['sale_price_inr'],
                    'base_price_usd' => $item['base_price_usd'],
                    'sale_price_usd' => $item['sale_price_usd'],
                    'is_active' => true,
                    'is_featured' => $item['is_featured'],
                    'is_new_arrival' => $item['is_new_arrival'],
                    'is_best_seller' => $item['is_best_seller'],
                    'meta_title' => "{$name} | LUXE",
                    'meta_description' => $item['short_description'],
                ]
            );

            $imgCode = $item['img_code'];
            ProductImage::updateOrCreate(
                ['product_id' => $product->id, 'sort_order' => 1],
                [
                    'image_path' => "images/products/{$imgCode}-a.webp",
                    'webp_path' => "images/products/{$imgCode}-a.webp",
                    'alt_text' => "{$name} — Editorial Front View",
                    'color_name' => $item['colors'][0][0],
                    'is_primary' => true,
                ]
            );

            ProductImage::updateOrCreate(
                ['product_id' => $product->id, 'sort_order' => 2],
                [
                    'image_path' => "images/products/{$imgCode}-b.webp",
                    'webp_path' => "images/products/{$imgCode}-b.webp",
                    'alt_text' => "{$name} — Detail & Drape View",
                    'color_name' => $item['colors'][1][0] ?? $item['colors'][0][0],
                    'is_primary' => false,
                ]
            );

            foreach ($item['colors'] as $cIdx => [$colorName, $colorHex]) {
                $colorSlug = strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $colorName), 0, 3));
                foreach ($item['sizes'] as $sIdx => $size) {
                    $sizeCode = strtoupper(str_replace(' ', '', $size));
                    $sku = "{$item['sku_prefix']}-{$colorSlug}-{$sizeCode}";

                    $variant = ProductVariant::updateOrCreate(
                        ['sku' => $sku],
                        [
                            'product_id' => $product->id,
                            'size' => $size,
                            'color_name' => $colorName,
                            'color_hex' => $colorHex,
                            'is_active' => true,
                        ]
                    );

                    // Include realistic low-stock variants for admin analytics
                    $qty = (($index + $cIdx + $sIdx) % 11 === 0) ? 3 : (8 + (($index * 3 + $sIdx * 2) % 16));

                    Inventory::updateOrCreate(
                        ['product_variant_id' => $variant->id],
                        [
                            'quantity' => $qty,
                            'reserved_quantity' => 0,
                            'low_stock_threshold' => 5,
                        ]
                    );
                }
            }

            if ($aria && $index < 4) {
                Wishlist::updateOrCreate([
                    'user_id' => $aria->id,
                    'product_id' => $product->id,
                ]);

                Review::updateOrCreate(
                    ['product_id' => $product->id, 'user_id' => $aria->id],
                    [
                        'rating' => 5,
                        'title' => 'Impeccable drape and finishing',
                        'comment' => 'The fabric weight and interior seam finishing rival heritage European houses at three times the price. True to size with an effortless architectural fall.',
                        'is_verified_purchase' => true,
                        'is_approved' => true,
                    ]
                );
            }

            if ($julien && ($index >= 4 && $index < 7)) {
                Review::updateOrCreate(
                    ['product_id' => $product->id, 'user_id' => $julien->id],
                    [
                        'rating' => 5,
                        'title' => 'Quiet luxury done right',
                        'comment' => 'Minimalist cut, zero branding clutter, and extraordinary natural yarn quality.',
                        'is_verified_purchase' => true,
                        'is_approved' => true,
                    ]
                );
            }
        }
    }
}
