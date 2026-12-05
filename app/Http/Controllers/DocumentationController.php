<?php

namespace App\Http\Controllers;

use App\Support\DocSession;
use App\Support\Documentation;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DocumentationController extends Controller
{
    public function show(Request $request, string $ticket, string $topic): View
    {
        abort_unless(DocSession::valid($request, $ticket), 403);

        $item = Documentation::find($topic);
        abort_unless($item, 404);

        $catalog = Documentation::catalog();

        return view('documentation.show', [
            'catalog' => $catalog,
            'topics' => Documentation::topics(),
            'groups' => $catalog['groups'],
            'topic' => $item,
            'html' => Documentation::html($item),
            'shareMode' => false,
            'sessionTicket' => $ticket,
        ]);
    }
}
