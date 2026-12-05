<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\ReordersRecords;
use App\Http\Controllers\Admin\Concerns\StoresImages;
use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Support\InputRules;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProjectController extends Controller
{
    use ReordersRecords, StoresImages;

    public function index(Request $request): View
    {
        $filters = [
            'q' => mb_substr(trim((string) $request->query('q')), 0, InputRules::MAX['search']),
            'status' => in_array($request->query('status'), ['published', 'draft'], true) ? $request->query('status') : null,
        ];

        $projects = Project::ordered()
            ->when($filters['status'], fn ($q, $s) => $q->where('status', $s))
            ->when($filters['q'], fn ($q, $term) => $q->where(fn ($q) => $q
                ->where('title', 'like', "%{$term}%")
                ->orWhere('tag', 'like', "%{$term}%")
                ->orWhere('text', 'like', "%{$term}%")))
            ->get();

        $all = Project::all(['status']);

        return view('admin.projects', [
            'projects' => $projects,
            'filters' => $filters,
            'sizes' => Project::SIZES,
            'stats' => [
                'total' => $all->count(),
                'published' => $all->where('status', 'published')->count(),
            ],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        [$project] = Project::createAtTop($this->validated($request));

        return back()->with('status', $project->isPublished()
            ? "“{$project->title}” added and live on Projects"
            : "“{$project->title}” added as draft");
    }

    public function update(Request $request, Project $project): RedirectResponse
    {
        $project->update($this->validated($request, $project));

        return back()->with('status', $project->isPublished()
            ? "“{$project->title}” updated — live on Projects"
            : "“{$project->title}” updated");
    }

    public function toggle(Project $project): RedirectResponse
    {
        $project->update(['status' => $project->isPublished() ? 'draft' : 'published']);

        return back()->with('status', $project->isPublished()
            ? "“{$project->title}” is live on the site"
            : "“{$project->title}” moved to drafts");
    }

    public function move(Request $request, Project $project): RedirectResponse
    {
        $this->moveRecord($project, $request->input('direction') === 'up' ? 'up' : 'down');

        return back();
    }

    public function destroy(Project $project): RedirectResponse
    {
        $this->deleteStoredImage($project);
        $project->delete();

        return back()->with('status', "“{$project->title}” deleted");
    }

    public function bulkDestroy(Request $request): RedirectResponse
    {
        $ids = $request->validate(['ids' => ['required', 'array'], 'ids.*' => ['integer']])['ids'];
        $deleted = 0;

        foreach (Project::whereKey($ids)->get() as $project) {
            $this->deleteStoredImage($project);
            $project->delete();
            $deleted++;
        }

        return redirect()->route('admin.projects.index')
            ->with('status', $deleted === 1 ? '1 project deleted' : "{$deleted} projects deleted");
    }

    private function validated(Request $request, ?Project $project = null): array
    {
        $data = $request->validateWithBag('project', [
            'title' => InputRules::text('160', required: true),
            'tag' => InputRules::text('60', required: true),
            'text' => InputRules::text('255'),
            'size' => ['nullable', Rule::in(array_keys(Project::SIZES))],
            'status' => ['required', Rule::in(['published', 'draft'])],
            ...$this->imageRules(),
        ]);

        return $this->withImage($request, $data, $project, 'projects');
    }
}
