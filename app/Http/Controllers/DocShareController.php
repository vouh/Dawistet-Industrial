<?php

namespace App\Http\Controllers;

use App\Models\DocShareLink;
use App\Support\HowTo;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DocShareController extends Controller
{
    public function show(Request $request, string $token): View
    {
        $link = DocShareLink::where('token', $token)->firstOrFail();
        $unlocked = $this->unlocked($request, $link);

        return view('admin.docs-share', [
            'link' => $link,
            'unlocked' => $unlocked,
            'dataUrl' => $unlocked ? route('docs.share.data', $link->token) : null,
        ]);
    }

    public function data(Request $request, string $token): JsonResponse
    {
        $link = DocShareLink::where('token', $token)->firstOrFail();
        abort_unless($this->unlocked($request, $link), 403);

        return response()->json(HowTo::data());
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
        // Share URLs always need the access code (even for signed-in admins).
        // Admins can open /admin/docs from the modal without the code.
        $grants = $request->session()->get('doc_share_grants', []);

        return ! empty($grants[$link->token]);
    }
}
