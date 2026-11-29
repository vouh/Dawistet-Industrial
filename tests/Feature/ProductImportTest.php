<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class ProductImportTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create());
    }

    private function csv(string $content, string $name = 'products.csv'): UploadedFile
    {
        return UploadedFile::fake()->createWithContent($name, $content);
    }

    public function test_template_and_guide_download(): void
    {
        $this->get('/admin/products/import/template')
            ->assertOk()
            ->assertHeader('Content-Type', 'text/csv; charset=UTF-8')
            ->assertDownload('dawistet-products-template.csv')
            ->assertSee('name,category,description,spec,uses,price,status,high_temp', false);

        $pdf = $this->get('/admin/products/import/guide')->assertOk()->assertHeader('Content-Type', 'application/pdf')
            ->assertDownload('dawistet-product-import-guide.pdf');
        $file = $pdf->baseResponse->getFile()->getPathname();
        $this->assertStringStartsWith('%PDF', file_get_contents($file));

        // Built once, then reused.
        $this->assertSame($file, $this->get('/admin/products/import/guide')->baseResponse->getFile()->getPathname());

        $this->get('/admin/products')->assertOk()->assertSee('Import CSV')->assertSee('Download template (CSV)');
    }

    public function test_guide_failure_shows_a_message_instead_of_a_broken_download(): void
    {
        // No saved copy yet, and the storage folder can't be written.
        array_map('unlink', glob(storage_path('app/pdf/product-import-guide-*.pdf')) ?: []);
        \Illuminate\Support\Facades\File::partialMock()->shouldReceive('ensureDirectoryExists')->andThrow(new \RuntimeException('disk full'));

        $this->get('/admin/products/import/guide')
            ->assertRedirect('/admin/products')
            ->assertSessionHas('error', 'The PDF guide couldn’t be created right now. Try again in a minute.');
    }

    public function test_guests_cannot_import(): void
    {
        auth()->logout();
        $this->get('/admin/products/import/template')->assertRedirect('/admin/login');
        $this->post('/admin/products/import')->assertRedirect('/admin/login');
    }

    public function test_imports_valid_rows_and_normalises_values(): void
    {
        $csv = "\u{FEFF}name,category,description,spec,uses,price,status,high_temp\n"
            ."Ceramic Fibre Blanket 128kg/m³,thermal,\"Lightweight, for kilns.\",1260°C,Furnaces · Kilns,\"KES 4,500\",,yes\n"
            ."Acoustic Foam,Acoustic Insulation,Absorbs echo.,,,,draft,\n"
            .",,,,,,,\n";

        $this->post('/admin/products/import', ['file' => $this->csv($csv)])
            ->assertRedirect('/admin/products')
            ->assertSessionHas('status', '2 products imported');

        $blanket = Product::where('name', 'Ceramic Fibre Blanket 128kg/m³')->sole();
        $this->assertSame('thermal', $blanket->category->value);
        $this->assertSame(4500, $blanket->price);
        $this->assertSame('published', $blanket->status);
        $this->assertTrue($blanket->is_hot);
        $this->assertSame('Lightweight, for kilns.', $blanket->description);
        $this->assertNull($blanket->image);

        $foam = Product::where('name', 'Acoustic Foam')->sole();
        $this->assertSame('acoustic', $foam->category->value);
        $this->assertSame('draft', $foam->status);
        $this->assertNull($foam->price);
        $this->assertFalse($foam->is_hot);
        $this->assertGreaterThan($blanket->sort_order, $foam->sort_order);
    }

    public function test_semicolon_separated_excel_files_work(): void
    {
        $csv = "name;category;description\nRockwool Slab;refractory;Dense slab\n";

        $this->post('/admin/products/import', ['file' => $this->csv($csv)])->assertSessionHas('status', '1 product imported');
        $this->assertSame('refractory', Product::sole()->category->value);
    }

    public function test_any_bad_row_imports_nothing_and_lists_every_problem(): void
    {
        $csv = "name,category,description,price,status,high_temp\n"
            ."Good Product,thermal,Fine,100,published,no\n"
            ."<script>alert(1)</script>,thermal,Bad name,,,\n"
            ."Second,plastics,Wrong category,12.50,live,maybe\n"
            ."Good Product,thermal,Same name again,,,\n";

        $response = $this->post('/admin/products/import', ['file' => $this->csv($csv)])->assertSessionHasErrorsIn('import', 'file');
        $errors = session('errors')->getBag('import')->all();

        $this->assertSame(0, Product::count());
        $this->assertContains('Row 3, name: The name can only contain plain text.', $errors);
        $this->assertContains('Row 4, category: Use one of: thermal, refractory, acoustic, accessories.', $errors);
        $this->assertContains('Row 4, price: Enter the price as a whole number, e.g. 4500.', $errors);
        $this->assertContains('Row 4, status: Use "published" or "draft".', $errors);
        $this->assertContains('Row 4, high_temp: Use "yes" or "no".', $errors);
        $this->assertContains('Row 5, name: “Good Product” is already in row 2 of this file.', $errors);
    }

    public function test_existing_products_are_skipped(): void
    {
        Product::create(['category' => 'thermal', 'name' => 'Rockwool', 'description' => 'Original', 'status' => 'published']);
        $csv = "name,category,description\nrockwool,thermal,Changed\nNew One,thermal,Fresh\n";

        $this->post('/admin/products/import', ['file' => $this->csv($csv)])
            ->assertSessionHas('status', '1 product imported, 1 skipped because they already exist');

        $this->assertSame('Original', Product::where('name', 'Rockwool')->sole()->description);
        $this->assertSame(2, Product::count());
    }

    public function test_rejects_wrong_files_and_wrong_columns(): void
    {
        $this->post('/admin/products/import', [])->assertSessionHasErrorsIn('import', 'file');
        $this->post('/admin/products/import', ['file' => $this->csv("<?php echo 1;", 'evil.php')])->assertSessionHasErrorsIn('import', 'file');
        $this->post('/admin/products/import', ['file' => $this->csv("title,type\nA,B\n")])->assertSessionHasErrorsIn('import', 'file');
        $this->post('/admin/products/import', ['file' => $this->csv("name,category,description\n")])->assertSessionHasErrorsIn('import', 'file');
        $this->assertSame(0, Product::count());
    }

    public function test_row_limit(): void
    {
        $csv = "name,category,description\n";
        for ($i = 1; $i <= 501; $i++) {
            $csv .= "Product {$i},thermal,Description\n";
        }

        $this->post('/admin/products/import', ['file' => $this->csv($csv)])->assertSessionHasErrorsIn('import', 'file');
        $this->assertSame(0, Product::count());
    }
}
