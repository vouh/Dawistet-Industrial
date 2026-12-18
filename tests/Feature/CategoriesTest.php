<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class CategoriesTest extends TestCase
{
    use RefreshDatabase;

    public function test_original_categories_are_in_the_database_in_order(): void
    {
        $this->assertSame(['thermal', 'refractory', 'acoustic', 'accessories'], Category::ordered()->pluck('slug')->all());
        $this->assertSame('Thermal Insulation', Product::make(['category' => 'thermal'])->category->name);
    }

    public function test_settings_add_rename_and_delete_a_category(): void
    {
        $this->actingAs(User::factory()->create());

        $this->post('/admin/settings/categories', [
            'name' => '  Pipe Insulation ',
            'tagline' => 'Lagging for process lines',
            'image_url' => 'https://example.com/pipe.jpg',
        ])->assertRedirect()->assertSessionHasNoErrors();
        $category = Category::where('name', 'Pipe Insulation')->sole();
        $this->assertSame('pipe-insulation', $category->slug);
        $this->assertSame(5, $category->sort_order);
        $this->assertSame('Lagging for process lines', $category->tagline);
        $this->assertSame('https://example.com/pipe.jpg', $category->image);

        $this->get('/admin/settings')->assertOk()->assertSee('Pipe Insulation')->assertSee('Lagging for process lines');
        $this->get('/')->assertOk()->assertSee('Pipe Insulation')->assertSee('Shop by category');
        $this->get('/admin/products')->assertSee('<option value="pipe-insulation">Pipe Insulation</option>', false);

        // Duplicate names are refused, whatever the case.
        $this->post('/admin/settings/categories', ['name' => 'pipe insulation'])->assertSessionHasErrorsIn('category', 'name');

        // Renaming keeps the slug, so links and products keep working.
        $this->put("/admin/settings/categories/{$category->id}", [
            'name' => 'Pipe Lagging',
            'tagline' => 'Updated tagline',
        ])->assertSessionHasNoErrors();
        $fresh = $category->fresh();
        $this->assertSame(['Pipe Lagging', 'pipe-insulation', 'Updated tagline'], [$fresh->name, $fresh->slug, $fresh->tagline]);
        $this->put("/admin/settings/categories/{$category->id}", ['name' => 'Acoustic Insulation'])
            ->assertSessionHasErrorsIn('category_'.$category->id, 'name');

        $this->delete("/admin/settings/categories/{$category->id}")->assertRedirect()->assertSessionHas('status');
        $this->assertNull(Category::find($category->id));
        // Deleted twice (e.g. from another tab): back to Settings, not a 404.
        $this->delete("/admin/settings/categories/{$category->id}")->assertRedirect(route('admin.settings'));
    }

    public function test_default_categories_have_home_page_images(): void
    {
        $thermal = Category::forSlug('thermal');
        $this->assertSame('images/4.webp', $thermal->image);
        $this->assertSame('Thermal supply ready', $thermal->tagline);
        $this->assertStringContainsString('images/4.webp', $thermal->image_url);

        $this->get('/')->assertOk()
            ->assertSee('Shop by category')
            ->assertSee('Thermal Insulation')
            ->assertSee('Thermal supply ready');
    }

    public function test_category_with_products_cannot_be_deleted(): void
    {
        $this->actingAs(User::factory()->create());
        $category = Category::create(['name' => 'Pipe Insulation']);
        Product::create(['category' => $category->slug, 'name' => 'Pipe Wrap', 'description' => 'Wrap', 'status' => 'draft']);

        $this->delete("/admin/settings/categories/{$category->id}")
            ->assertRedirect()
            ->assertSessionHas('error', '“Pipe Insulation” still has 1 product. Move them to another category or delete them first.');
        $this->assertNotNull($category->fresh());

        // The database refuses too, whatever deletes it.
        $this->expectException(QueryException::class);
        Category::whereKey($category->id)->delete();
    }

    public function test_new_category_is_used_by_products_and_the_public_site(): void
    {
        $this->actingAs(User::factory()->create());
        $category = Category::create(['name' => 'Pipe Insulation']);

        $this->post('/admin/products', ['name' => 'Pipe Wrap', 'category' => 'pipe-insulation', 'description' => 'Wrap', 'status' => 'published'])
            ->assertSessionHasNoErrors();
        $this->post('/admin/products', ['name' => 'Ghost', 'category' => 'no-such-category', 'description' => 'x', 'status' => 'published'])
            ->assertSessionHasErrorsIn('product', 'category');

        $product = Product::where('name', 'Pipe Wrap')->sole();
        $this->assertTrue($product->category->is($category));

        // The Filter dropdown lists every category from Settings, including empty ones.
        $this->get('/products')->assertOk()
            ->assertSee('id="product-filter-menu"', false)
            ->assertSee('Pipe Insulation')
            ->assertSee('Accessories');
        $this->get($product->url())->assertOk()->assertSee('Pipe Insulation');
        $this->get('/admin/products?category=pipe-insulation')->assertOk()->assertSee('Pipe Wrap');
    }

    public function test_import_accepts_new_categories_by_slug_or_name(): void
    {
        $this->actingAs(User::factory()->create());
        Category::create(['name' => 'Pipe Insulation']);

        $csv = "name,category,description\nPipe Wrap,Pipe Insulation,Wrap\nPipe Tape,pipe-insulation,Tape\n";
        $file = UploadedFile::fake()->createWithContent('products.csv', $csv);
        $this->post('/admin/products/import', ['file' => $file])->assertSessionHasNoErrors();

        $this->assertSame(['pipe-insulation', 'pipe-insulation'], Product::orderBy('id')->get()->map(fn ($p) => $p->category->slug)->all());
    }

    public function test_products_added_before_the_change_are_moved_to_the_top(): void
    {
        // Starter catalogue created together, then two products added later at the end of the list.
        $starter = now()->subWeek();
        foreach (['Rockwool', 'Fire Bricks'] as $i => $name) {
            Product::create(['category' => 'thermal', 'name' => $name, 'description' => 'x', 'status' => 'published', 'sort_order' => $i + 1])
                ->forceFill(['created_at' => $starter])->save();
        }
        Product::create(['category' => 'thermal', 'name' => 'Added Monday', 'description' => 'x', 'status' => 'published', 'sort_order' => 3])
            ->forceFill(['created_at' => now()->subDays(2)])->save();
        Product::create(['category' => 'thermal', 'name' => 'Added Today', 'description' => 'x', 'status' => 'published', 'sort_order' => 4]);

        (require database_path('migrations/2026_12_01_000005_order_content_newest_first.php'))->up();

        $this->assertSame(['Added Today', 'Added Monday', 'Rockwool', 'Fire Bricks'], Product::ordered()->pluck('name')->all());
    }

    public function test_new_products_go_to_the_top_in_admin_and_on_the_site(): void
    {
        $this->actingAs(User::factory()->create());
        Product::create(['category' => 'thermal', 'name' => 'Old Product', 'description' => 'x', 'status' => 'published', 'sort_order' => 1]);

        $this->post('/admin/products', ['name' => 'Brand New', 'category' => 'thermal', 'description' => 'x', 'status' => 'published'])
            ->assertSessionHasNoErrors();
        $this->get('/admin/products')->assertSeeInOrder(['Brand New', 'Old Product']);
        $this->get('/products')->assertSeeInOrder(['Brand New', 'Old Product']);

        // An imported batch also goes on top, in the file's order.
        $csv = "name,category,description\nFirst In File,thermal,x\nSecond In File,thermal,x\n";
        $this->post('/admin/products/import', ['file' => UploadedFile::fake()->createWithContent('p.csv', $csv)])->assertSessionHasNoErrors();
        $this->assertSame(['First In File', 'Second In File', 'Brand New', 'Old Product'], Product::ordered()->pluck('name')->all());
    }
}
