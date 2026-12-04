<?php

namespace App\Http\Controllers;

use App\Models\DocShareLink;
use App\Support\AdminDocs;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DocShareController extends Controller
{
    public function show(Request $request, string $token, ?string $slug = null): View
    {
        $link = DocShareLink::where('token', $token)->firstOrFail();
        $unlocked = $this->unlocked($request, $link);

        $catalog = AdminDocs::catalog();
        $page = $unlocked ? AdminDocs::page($slug) : null;

        abort_if($unlocked && $slug && ! $page, 404);

        return view('admin.docs-share', [
            'link' => $link,
            'unlocked' => $unlocked,
            'catalog' => $catalog,
            'page' => $page ?? ($unlocked ? AdminDocs::page(null) : null),
            'shareMode' => true,
        ]);
    }

    public function unlock(Request $request, string $token): RedirectResponse
    {
        $link = DocShareLink::where('token', $token)->firstOrFail();

        $code = $request->validate([
            'code' => ['required', 'string', 'max:100'],
        ])['code'];

        if (! hash_equals($link->code, trim($code))) {
            return back()
                ->withErrors(['code' => 'That access code is not correct.'])
                ->withInput();
        }

        $grants = $request->session()->get('doc_share_grants', []);
        $grants[$link->token] = true;
        $request->session()->put('doc_share_grants', $grants);

        return redirect()->route('docs.share', $link->token);
    }

    private function unlocked(Request $request, DocShareLink $link): bool
    {
        if ($request->user()) {
            return true;
        }

        $grants = $request->session()->get('doc_share_grants', []);

        return ! empty($grants[$link->token]);
    }
}
