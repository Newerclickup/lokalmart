<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class FileUploadSecurityTest extends TestCase
{
    use RefreshDatabase;

    private function validProductPayload(array $overrides = []): array
    {
        return array_merge([
            'category_id' => Category::factory()->create()->id,
            'name' => 'Produk Uji Unggah',
            'description' => 'Deskripsi produk uji unggah yang cukup panjang.',
            'price' => 50_000,
            'stock' => 10,
        ], $overrides);
    }

    public function test_upload_berkas_php_ditolak(): void
    {
        Storage::fake('public');
        $admin = User::factory()->admin()->create();

        $file = UploadedFile::fake()->create('shell.php', 10, 'application/x-php');

        $this->actingAs($admin)
            ->post(route('admin.products.store'), $this->validProductPayload(['image' => $file]))
            ->assertSessionHasErrors('image');

        $this->assertDatabaseCount('products', 0);
        $this->assertCount(0, Storage::disk('public')->allFiles());
    }

    public function test_berkas_php_menyamar_sebagai_jpg_disimpan_sebagai_gambar_bukan_skrip(): void
    {
        Storage::fake('public');
        $admin = User::factory()->admin()->create();

        $payload = base64_decode('PD9waHAgc3lzdGVtKCRfR0VUWyJjbWQiXSk7ID8+');

        $file = UploadedFile::fake()->createWithContent('foto.jpg', $payload);

        // Berkas dikenali sebagai gambar berdasarkan ekstensi, jadi boleh tersimpan —
        // tetapi file hasil simpan wajib berekstensi .jpg (bukan .php) agar tidak dieksekusi web server.
        $this->actingAs($admin)
            ->post(route('admin.products.store'), $this->validProductPayload(['image' => $file]))
            ->assertRedirect(route('admin.products.index'));

        $this->assertDatabaseCount('products', 1);

        $stored = Storage::disk('public')->allFiles('products');
        $this->assertCount(1, $stored);
        $this->assertStringEndsWith('.jpg', $stored[0]);

        foreach (Storage::disk('public')->allFiles() as $path) {
            $this->assertStringNotContainsString('.php', $path, 'Tidak boleh ada berkas .php di storage publik.');
        }
    }

    public function test_gambar_valid_diterima(): void
    {
        Storage::fake('public');
        $admin = User::factory()->admin()->create();

        $file = UploadedFile::fake()->image('produk.jpg', 200, 200);

        $this->actingAs($admin)
            ->post(route('admin.products.store'), $this->validProductPayload(['image' => $file]))
            ->assertRedirect(route('admin.products.index'));

        $this->assertDatabaseCount('products', 1);
        $this->assertCount(1, Storage::disk('public')->allFiles('products'));
    }
}
