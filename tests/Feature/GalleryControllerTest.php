<?php

namespace Tests\Feature;

use App\Models\GalleryImage;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class GalleryControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_gallery_page_renders_only_visible_photos(): void
    {
        $visiblePhoto = GalleryImage::create([
            'image' => 'images/gallery/visible.jpg',
            'caption' => 'Visible photo',
            'sort' => 1,
        ]);
        GalleryImage::create([
            'image' => 'images/gallery/hidden.jpg',
            'caption' => 'Hidden photo',
            'sort' => 2,
            'is_active' => false,
        ]);

        $this->get(route('gallery'))
            ->assertOk()
            ->assertSee($visiblePhoto->caption)
            ->assertDontSee('Hidden photo');
    }

    public function test_home_page_does_not_render_a_gallery_section(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertDontSee('id="gallery"', false);
    }
}
