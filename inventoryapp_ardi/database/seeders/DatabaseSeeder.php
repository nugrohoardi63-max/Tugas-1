<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\Profile;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@inventory.test'],
            [
                'name'     => 'Admin Inventaris',
                'password' => 'password',
                'role'     => 'admin',
            ]
        );

        $staff = User::updateOrCreate(
            ['email' => 'staff@inventory.test'],
            [
                'name'     => 'Staf Gudang',
                'password' => 'password',
                'role'     => 'staff',
            ]
        );

        Profile::updateOrCreate(
            ['user_id' => $admin->id],
            [
                'age' => 27,
                'bio' => 'Pengelola utama Aplikasi Inventaris yang bertanggung jawab mengatur kategori, produk, dan pemantauan stok.',
            ]
        );

        $elektronik = Category::firstOrCreate(
            ['name' => 'Elektronik'],
            ['description' => 'Perangkat elektronik kantor seperti laptop, monitor, dan aksesori komputer.']
        );

        $atk = Category::firstOrCreate(
            ['name' => 'Alat Tulis Kantor'],
            ['description' => 'Perlengkapan administrasi harian seperti kertas, pulpen, dan buku catatan.']
        );

        $perabotan = Category::firstOrCreate(
            ['name' => 'Perabotan Kantor'],
            ['description' => 'Perabotan ruang kerja seperti meja kerja, kursi ergonomis, dan lemari arsip.']
        );

        $samples = [
            [
                'file'        => 'products/sample-laptop.png',
                'label'       => 'LAPTOP PRO',
                'bg'          => [102, 126, 234],
                'name'        => 'Laptop ThinkPad X1 Carbon',
                'category_id' => $elektronik->id,
                'price'       => 18500000,
                'stock'       => 12,
                'description' => 'Laptop bisnis ringan dengan prosesor Intel Core i7, RAM 16GB, dan SSD 512GB.',
            ],
            [
                'file'        => 'products/sample-monitor.png',
                'label'       => 'MONITOR 27',
                'bg'          => [72, 187, 120],
                'name'        => 'Monitor LG UltraSharp 27 Inci',
                'category_id' => $elektronik->id,
                'price'       => 4250000,
                'stock'       => 4,
                'description' => 'Monitor IPS QHD 27 inci dengan akurasi warna tinggi untuk produktivitas kerja.',
            ],
            [
                'file'        => 'products/sample-paper.png',
                'label'       => 'KERTAS A4',
                'bg'          => [237, 137, 54],
                'name'        => 'Kertas HVS A4 80gsm (1 Dus)',
                'category_id' => $atk->id,
                'price'       => 265000,
                'stock'       => 30,
                'description' => 'Kertas HVS putih ukuran A4 ketebalan 80gsm, isi 5 rim per dus.',
            ],
            [
                'file'        => 'products/sample-chair.png',
                'label'       => 'KURSI KERJA',
                'bg'          => [118, 75, 162],
                'name'        => 'Kursi Kantor Ergonomis Jaring',
                'category_id' => $perabotan->id,
                'price'       => 1750000,
                'stock'       => 8,
                'description' => 'Kursi kerja ergonomis dengan sandaran punggung jaring dan penyangga pinggang.',
            ],
        ];

        $seededProducts = [];

        foreach ($samples as $item) {
            $this->ensureSampleImage($item['file'], $item['label'], $item['bg']);

            $seededProducts[] = Product::firstOrCreate(
                ['name' => $item['name']],
                [
                    'category_id' => $item['category_id'],
                    'image'       => $item['file'],
                    'description' => $item['description'],
                    'price'       => $item['price'],
                    'stock'       => $item['stock'],
                ]
            );
        }

        if (Transaction::count() === 0 && count($seededProducts) >= 2) {
            Transaction::create([
                'product_id' => $seededProducts[0]->id,
                'user_id'    => $admin->id,
                'type'       => 'in',
                'amount'     => 15,
                'notes'      => 'Pengadaan stok awal dari distributor resmi.',
            ]);

            Transaction::create([
                'product_id' => $seededProducts[0]->id,
                'user_id'    => $staff->id,
                'type'       => 'out',
                'amount'     => 3,
                'notes'      => 'Distribusi perangkat untuk tim teknis baru.',
            ]);

            Transaction::create([
                'product_id' => $seededProducts[1]->id,
                'user_id'    => $staff->id,
                'type'       => 'in',
                'amount'     => 4,
                'notes'      => 'Penambahan stok monitor untuk ruang rapat.',
            ]);
        }
    }

    private function ensureSampleImage(string $relativePath, string $label, array $rgb): void
    {
        if (Storage::disk('public')->exists($relativePath)) {
            return;
        }

        if (function_exists('imagecreatetruecolor')) {
            $img = imagecreatetruecolor(400, 300);
            $bg = imagecolorallocate($img, $rgb[0], $rgb[1], $rgb[2]);
            $fg = imagecolorallocate($img, 255, 255, 255);
            imagefill($img, 0, 0, $bg);
            $font = 5;
            $textWidth = imagefontwidth($font) * strlen($label);
            $textHeight = imagefontheight($font);
            imagestring(
                $img,
                $font,
                (int) ((400 - $textWidth) / 2),
                (int) ((300 - $textHeight) / 2),
                $label,
                $fg
            );
            ob_start();
            imagepng($img);
            $binary = ob_get_clean();
            imagedestroy($img);

            Storage::disk('public')->put($relativePath, $binary);

            return;
        }

        $fallbackPng = base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg=='
        );
        Storage::disk('public')->put($relativePath, $fallbackPng);
    }
}
