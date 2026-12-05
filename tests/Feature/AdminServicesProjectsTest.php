<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminServicesProjectsTest extends TestCase
{
    use RefreshDatabase;

    public function test_existing_services_and_projects_are_in_the_database_and_on_the_site(): void
    {
        $this->assertSame(7, Service::count());
        $this->assertSame(7, Project::count());
        $this->assertSame('boilers', Service::ordered()->first()->slug);
        $this->assertSame(['Firebox refractory lining', 'Shell & steam line insulation', 'Door seals with ceramic rope'], Service::ordered()->first()->points);

        $this->get('/services')->assertOk()->assertSee('id="boilers"', false)->assertSee(asset('images/18.webp'));
        // Bullet points moved to each service's own page.
        $this->get('/services/boilers')->assertOk()->assertSee('Firebox refractory lining');
        $this->get('/projects')->assertOk()->assertSee('Incinerator Refractory Lining')->assertSee('project-card')
            ->assertSee(route('projects.show', 'incinerator-refractory-lining'));
        $this->get('/projects/incinerator-refractory-lining')->assertOk()
            ->assertSee('More projects')->assertSee('Enquire')->assertSee('WhatsApp')
            ->assertSee('About this project');
        // Only services with a summary are listed on the home page.
        $this->get('/')->assertOk()->assertSee('Boiler Installation')->assertDontSee('Insulation &amp; Refractory Lining', false);
    }

    public function test_admin_pages_render(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get('/admin/services')->assertOk()->assertSee('Industrial Cladding')->assertSee('Add service')
            ->assertDontSee('Photo description')->assertDontSee('Home page summary');
        $this->get('/admin/services?q=cyclone')->assertOk()->assertSee('Cyclone Installation')->assertDontSee('Industrial Cladding');
        $this->get('/admin/projects')->assertOk()->assertSee('Steel Incinerator')->assertSee('Add project')
            ->assertDontSee('Photo description');
        $this->get('/admin')->assertOk()->assertSee(route('admin.services.index'))->assertSee(route('admin.projects.index'));
    }

    public function test_service_create_update_toggle_delete(): void
    {
        Storage::fake('public');
        $this->actingAs(User::factory()->create());

        $this->post('/admin/services', [
            'title' => 'Boiler Installation',
            'text' => 'Full boiler house fit-out.',
            'points' => "Pipework\r\n\r\n  Lagging  \nCladding",
            'status' => 'draft',
            'image_file' => UploadedFile::fake()->image('boiler.png'),
        ])->assertRedirect()->assertSessionHasNoErrors();

        $service = Service::latest('id')->first();
        $this->assertSame('boiler-installation', $service->slug);
        $this->assertSame(['Pipework', 'Lagging', 'Cladding'], $service->points);
        // Newest first, in the admin and on the site.
        $this->assertSame($service->id, Service::ordered()->first()->id);
        $this->assertSame(['Boiler Installation', 'Boiler Installation', 'Industrial Cladding'], Service::ordered()->limit(3)->pluck('title')->all());
        Storage::disk('public')->assertExists($service->image);
        $this->get('/services')->assertDontSee('Full boiler house fit-out.');

        $this->patch("/admin/services/{$service->slug}/toggle")->assertRedirect();
        $this->get('/services')->assertSee('Full boiler house fit-out.');

        // Renaming keeps the slug (and the page URL); replacing the photo with a URL removes the upload.
        $stored = $service->image;
        $this->put("/admin/services/{$service->slug}", [
            'title' => 'Boiler Houses', 'text' => 'Updated.', 'status' => 'published',
            'image_url' => 'https://images.unsplash.com/photo-1.jpg',
        ])->assertSessionHasNoErrors();
        Storage::disk('public')->assertMissing($stored);
        $service->refresh();
        $this->assertSame('Boiler Houses', $service->title);
        $this->assertSame('boiler-installation', $service->slug);
        $this->assertSame([], $service->points);
        $this->get('/services')->assertSee('Updated.');

        $this->delete("/admin/services/{$service->slug}")->assertRedirect();
        $this->assertSame(7, Service::count());
    }

    public function test_project_create_update_move_delete(): void
    {
        $this->actingAs(User::factory()->create());

        // Tile size is optional.
        $this->post('/admin/projects', ['title' => 'Bakery Oven', 'tag' => 'Ovens', 'size' => '', 'status' => 'published'])
            ->assertRedirect()->assertSessionHasNoErrors();
        $project = Project::latest('id')->first();
        $this->assertSame('bakery-oven', $project->slug);
        $this->assertNull($project->size);
        $this->assertSame('large', $project->sizeAt(7)); // 8th tile starts the pattern again
        $this->assertSame($project->id, Project::ordered()->first()->id); // newest first
        $this->get('/projects')->assertSeeInOrder(['Bakery Oven', 'Fireplaces &amp; Pizza Ovens'], false);
        $this->get('/projects/bakery-oven')->assertOk()->assertSee('Bakery Oven')->assertSee('Ovens');

        $this->patch("/admin/projects/{$project->slug}/move", ['direction' => 'down'])->assertRedirect();
        $this->assertSame(['Fireplaces & Pizza Ovens', 'Bakery Oven', 'Roofing Insulation'],
            Project::ordered()->limit(3)->pluck('title')->all());

        // Moving the first record up is a no-op.
        $first = Project::ordered()->first();
        $this->patch("/admin/projects/{$first->slug}/move", ['direction' => 'up'])->assertRedirect();
        $this->assertSame($first->id, Project::ordered()->first()->id);

        $this->put("/admin/projects/{$project->slug}", ['title' => 'Bakery Oven', 'tag' => 'Ovens', 'size' => 'large', 'status' => 'draft'])
            ->assertSessionHasNoErrors();
        $this->assertSame('large', $project->fresh()->size);
        $this->get('/projects')->assertDontSee('Bakery Oven');
        $this->get('/projects/bakery-oven')->assertNotFound(); // drafts have no public page

        $this->delete("/admin/projects/{$project->slug}")->assertRedirect();
        $this->assertSame(7, Project::count());
    }

    public function test_invalid_input_returns_errors_in_each_bag(): void
    {
        $this->actingAs(User::factory()->create());

        $this->post('/admin/services', ['status' => 'published', 'points' => '<script>x</script>'])
            ->assertSessionHasErrorsIn('service', ['title', 'text', 'points']);
        $this->post('/admin/projects', ['status' => 'published', 'size' => 'huge'])
            ->assertSessionHasErrorsIn('project', ['title', 'tag', 'size']);
    }

    public function test_guests_cannot_manage_services_or_projects(): void
    {
        $this->get('/admin/services')->assertRedirect('/admin/login');
        $this->get('/admin/projects')->assertRedirect('/admin/login');
        $this->delete('/admin/services/'.Service::first()->slug)->assertRedirect('/admin/login');
        $this->assertSame(7, Service::count());
    }
}
