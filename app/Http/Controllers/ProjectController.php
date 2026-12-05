<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Response;

class ProjectController extends Controller
{
    public function index(): Response
    {
        return response()
            ->view('pages.projects', [
                'projects' => Project::published()->ordered()->get(),
            ])
            ->header('Cache-Control', 'private, no-cache, must-revalidate');
    }

    public function show(Project $project): Response
    {
        abort_unless($project->isPublished(), 404);

        $others = Project::published()
            ->ordered()
            ->where('id', '!=', $project->id)
            ->take(3)
            ->get();

        return response()
            ->view('pages.project', [
                'project' => $project,
                'others' => $others,
            ])
            ->header('Cache-Control', 'private, no-cache, must-revalidate');
    }
}
