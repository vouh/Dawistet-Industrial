<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\ReordersRecords;
use App\Http\Controllers\Admin\Concerns\StoresImages;
use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Support\InputRules;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ServiceController extends Controller
{
    use ReordersRecords, StoresImages;

    public function index(Request $request): View
    {
        $filters = [
            'q' => mb_substr(trim((string) $request->query('q')), 0, InputRules::MAX['search']),
            'status' => in_array($request->query('status'), ['published', 'draft'], true) ? $request->query('status') : null,
        ];

        $services = Service::ordered()
            ->when($filters['status'], fn ($q, $s) => $q->where('status', $s))
            ->when($filters['q'], fn ($q, $term) => $q->where(fn ($q) => $q
                ->where('title', 'like', "%{$term}%")
                ->orWhere('summary', 'like', "%{$term}%")
                ->orWhere('text', 'like', "%{$term}%")
                ->orWhere('points', 'like', "%{$term}%")))
            ->get();

        $all = Service::all(['status']);

        return view('admin.services', [
            'services' => $services,
            'filters' => $filters,
            'stats' => [
                'total' => $all->count(),
                'published' => $all->where('status', 'published')->count(),
            ],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        [$service] = Service::createAtTop($this->validated($request));

        return back()->with('status', "“{$service->title}” added".($service->isPublished() ? ' and live' : ' as draft'));
    }

    public function update(Request $request, Service $service): RedirectResponse
    {
        $service->update($this->validated($request, $service));

        return back()->with('status', "“{$service->title}” updated");
    }

    public function toggle(Service $service): RedirectResponse
    {
        $service->update(['status' => $service->isPublished() ? 'draft' : 'published']);

        return back()->with('status', $service->isPublished()
            ? "“{$service->title}” is live on the site"
            : "“{$service->title}” moved to drafts");
    }

    public function move(Request $request, Service $service): RedirectResponse
    {
        $this->moveRecord($service, $request->input('direction') === 'up' ? 'up' : 'down');

        return back();
    }

    public function destroy(Service $service): RedirectResponse
    {
        $this->deleteStoredImage($service);
        $service->delete();

        return back()->with('status', "“{$service->title}” deleted");
    }

    public function bulkDestroy(Request $request): RedirectResponse
    {
        $ids = $request->validate(['ids' => ['required', 'array'], 'ids.*' => ['integer']])['ids'];
        $deleted = 0;

        foreach (Service::whereKey($ids)->get() as $service) {
            $this->deleteStoredImage($service);
            $service->delete();
            $deleted++;
        }

        return redirect()->route('admin.services.index')
            ->with('status', $deleted === 1 ? '1 service deleted' : "{$deleted} services deleted");
    }

    private function validated(Request $request, ?Service $service = null): array
    {
        $data = $request->validateWithBag('service', [
            'title' => InputRules::text('160', required: true),
            'text' => InputRules::text('2000', required: true),
            'points' => InputRules::text('2000'),
            'status' => ['required', Rule::in(['published', 'draft'])],
            ...$this->imageRules(),
        ]);

        // One bullet point per line.
        $data['points'] = array_values(array_filter(array_map('trim', preg_split('/\R/', (string) ($data['points'] ?? '')))));

        return $this->withImage($request, $data, $service, 'services');
    }
}
