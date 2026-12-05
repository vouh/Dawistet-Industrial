<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\DocSession;
use App\Support\Documentation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/** Mints a session-bound random docs URL (different every click). */
class DocsController extends Controller
{
    public function show(Request $request): RedirectResponse
    {
        return $this->open($request);
    }

    public function open(Request $request): RedirectResponse
    {
        $ticket = DocSession::mint($request);
        $topic = Documentation::firstTopicId();
        abort_unless($topic, 404);

        return redirect()->route('documentation.show', [$ticket, $topic]);
    }
}
