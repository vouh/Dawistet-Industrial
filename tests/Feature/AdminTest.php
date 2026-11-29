<?php

namespace Tests\Feature;

use App\Mail\AdminLoginCode;
use App\Models\Enquiry;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\ProductSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['email' => 'admin@dawistet.test', 'password' => 'secret-pass']);
    }

    public function test_guests_are_sent_to_login(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->get('/admin/products')->assertRedirect('/admin/login');
        $this->get('/admin/login')->assertOk();
    }

    public function test_login_rejects_wrong_password_and_accepts_right_one(): void
    {
        $this->admin();

        $this->post('/admin/login', ['email' => 'admin@dawistet.test', 'password' => 'wrong'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();

        Mail::fake();
        $this->post('/admin/login', ['email' => 'admin@dawistet.test', 'password' => 'secret-pass'])
            ->assertRedirect('/admin/login/verify');
        $this->assertGuest();

        $code = null;
        Mail::assertSent(AdminLoginCode::class, function (AdminLoginCode $mail) use (&$code) {
            $code = $mail->code;

            return $mail->hasTo('admin@dawistet.test');
        });

        $this->get('/admin/login/verify')->assertOk()->assertSee('Enter sign-in code sent to your email')->assertSee('Expires in');

        $this->post('/admin/login/verify', ['code' => $code === '000000' ? '111111' : '000000'])
            ->assertSessionHasErrors('code');
        $this->assertGuest();

        $this->post('/admin/login/verify', ['code' => $code])->assertRedirect('/admin');
        $this->assertAuthenticated();
    }

    public function test_three_wrong_codes_lock_out(): void
    {
        $this->admin();
        Mail::fake();
        $this->post('/admin/login', ['email' => 'admin@dawistet.test', 'password' => 'secret-pass']);

        $code = null;
        Mail::assertSent(AdminLoginCode::class, function (AdminLoginCode $mail) use (&$code) {
            $code = $mail->code;

            return true;
        });
        $wrong = $code === '000000' ? '111111' : '000000';

        $this->post('/admin/login/verify', ['code' => $wrong])->assertSessionHasErrors('code');
        $this->post('/admin/login/verify', ['code' => $wrong])->assertSessionHasErrors('code');
        $this->post('/admin/login/verify', ['code' => $wrong])
            ->assertRedirect('/admin/login')
            ->assertSessionHasErrors(['email' => 'Too many failed attempts. Try again later.']);

        // Even the right code is refused while locked out.
        $this->post('/admin/login/verify', ['code' => $code])->assertRedirect('/admin/login');
        $this->assertGuest();
    }

    public function test_three_wrong_passwords_lock_out_for_five_minutes(): void
    {
        $this->admin();
        Mail::fake();

        foreach (range(1, 2) as $i) {
            $this->post('/admin/login', ['email' => 'admin@dawistet.test', 'password' => 'wrong'])
                ->assertSessionHasErrors(['email' => 'Those details don’t match an admin account.']);
        }
        $this->post('/admin/login', ['email' => 'admin@dawistet.test', 'password' => 'wrong'])
            ->assertSessionHasErrors(['email' => 'Too many failed attempts. Try again later.']);

        // The right password is refused during the lockout, and no code is sent.
        $this->post('/admin/login', ['email' => 'admin@dawistet.test', 'password' => 'secret-pass'])
            ->assertSessionHasErrors(['email' => 'Too many failed attempts. Try again later.']);
        Mail::assertNothingSent();

        $this->travel(301)->seconds();
        $this->post('/admin/login', ['email' => 'admin@dawistet.test', 'password' => 'secret-pass'])
            ->assertRedirect('/admin/login/verify');
    }

    public function test_admin_pages_render(): void
    {
        $this->seed(ProductSeeder::class);
        Enquiry::create(['name' => 'Jane', 'phone' => '0712345678', 'interest' => 'Incinerator', 'message' => 'Quote please']);
        $this->actingAs($this->admin());

        $this->get('/admin')->assertOk()->assertSee('Jane');
        $this->get('/admin/products')->assertOk()->assertSee('Maxheat A')->assertSee('1750°C');
        $this->get('/admin/products?category=acoustic&q=foam')->assertOk()->assertSee('Acoustic Foam')->assertDontSee('Rockwool');
        $this->get('/admin/enquiries')->assertOk()->assertSee('Quote please');
    }

    public function test_product_create_update_toggle_delete(): void
    {
        Storage::fake('public');
        $this->actingAs($this->admin());

        $this->post('/admin/products', [
            'name' => 'Ceramic Fibre Blanket 128',
            'category' => 'thermal',
            'description' => 'Rolls.',
            'status' => 'draft',
            'price' => '4500',
            'is_hot' => '1',
            'image_file' => UploadedFile::fake()->image('blanket.png'),
        ])->assertRedirect()->assertSessionHasNoErrors();

        $product = Product::sole();
        $this->assertSame(4500, $product->price);
        $this->assertTrue($product->is_hot);
        Storage::disk('public')->assertExists($product->image);
        $this->get('/products')->assertDontSee('Ceramic Fibre Blanket 128');

        $this->patch("/admin/products/{$product->id}/toggle")->assertRedirect();
        $this->get('/products')->assertSee('Ceramic Fibre Blanket 128');

        // Switching to an external URL removes the uploaded file.
        $stored = $product->image;
        $this->put("/admin/products/{$product->id}", [
            'name' => 'Blanket 128', 'category' => 'thermal', 'description' => 'Rolls.', 'status' => 'published',
            'image_url' => 'https://images.unsplash.com/photo-1.jpg',
        ])->assertSessionHasNoErrors();
        Storage::disk('public')->assertMissing($stored);
        $this->assertSame('Blanket 128', $product->fresh()->name);
        $this->assertFalse($product->fresh()->is_hot);

        $this->delete("/admin/products/{$product->id}")->assertRedirect();
        $this->assertSame(0, Product::count());
    }

    public function test_invalid_product_returns_errors_in_product_bag(): void
    {
        $this->actingAs($this->admin());

        $this->post('/admin/products', ['category' => 'nope', 'status' => 'published'])
            ->assertSessionHasErrorsIn('product', ['name', 'category', 'description']);
    }

    public function test_enquiry_status_update_and_delete(): void
    {
        $this->actingAs($this->admin());
        $enquiry = Enquiry::create(['name' => 'Jane', 'phone' => '0712345678', 'interest' => 'Incinerator', 'message' => 'Hi']);

        $this->patch("/admin/enquiries/{$enquiry->id}", ['status' => 'quoted'])->assertRedirect();
        $this->assertSame('quoted', $enquiry->fresh()->status->value);

        $this->delete("/admin/enquiries/{$enquiry->id}")->assertRedirect();
        $this->assertSame(0, Enquiry::count());
    }

    public function test_seeder_creates_admin_and_catalogue(): void
    {
        config(['site.admin.password' => 'from-env-123']);

        $this->seed();

        $this->assertSame(20, Product::count());
        $this->post('/admin/login', ['email' => config('site.admin.email'), 'password' => 'from-env-123'])
            ->assertRedirect('/admin/login/verify');

        $rockwool = Product::where('name', 'Rockwool')->sole();
        $this->assertSame('images/20.webp', $rockwool->image);
        $this->assertSame(asset('images/20.webp'), $rockwool->image_url);
        $this->assertFileExists(public_path('images/20.webp'));
    }

    public function test_replacing_a_product_photo_never_deletes_shared_site_photos(): void
    {
        Storage::fake('public');
        $this->actingAs($this->admin());
        $product = Product::create(['category' => 'thermal', 'name' => 'Rockwool', 'description' => 'Wool', 'status' => 'published', 'image' => 'images/20.webp']);

        $this->assertFalse($product->hasStoredImage());
        $this->put("/admin/products/{$product->id}", [
            'name' => 'Rockwool', 'category' => 'thermal', 'description' => 'Wool', 'status' => 'published', 'remove_image' => 1,
        ])->assertSessionHasNoErrors();

        $this->assertNull($product->fresh()->image);
        $this->assertFileExists(public_path('images/20.webp'));
    }
}
