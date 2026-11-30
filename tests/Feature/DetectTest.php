<?php

namespace Tests\Feature;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

/**
 * The detect flow without a running YOLO service: the Flask API is faked, so the test checks what
 * Laravel sends and how it shows the answer.
 */
class DetectTest extends TestCase
{
    // A valid 1x1 PNG, so the test needs no image extension (GD) to build an upload.
    private const PNG = 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==';

    public function test_the_form_page_loads(): void
    {
        $this->get('/')->assertOk()->assertSee('Deteksi Objek')->assertDontSee('Hasil Deteksi');
    }

    public function test_detect_lists_the_objects_returned_by_the_yolo_api(): void
    {
        Http::fake(['*/detect' => Http::response(['objects' => ['laptop', 'mouse']])]);
        $gambar = UploadedFile::fake()->createWithContent('meja.png', base64_decode(self::PNG));

        $this->post('/detect', ['image' => $gambar])
            ->assertOk()
            ->assertSeeInOrder(['Hasil Deteksi', 'laptop', 'mouse']);

        Http::assertSent(fn ($request) => $request->url() === 'http://127.0.0.1:5000/detect'
            && $request->hasFile('image', null, 'meja.png'));
    }

    public function test_detect_rejects_a_file_that_is_not_an_image(): void
    {
        Http::fake();
        $berkas = UploadedFile::fake()->createWithContent('catatan.txt', 'bukan gambar');

        $this->post('/detect', ['image' => $berkas])->assertSessionHasErrors('image');

        Http::assertNothingSent();
    }
}
