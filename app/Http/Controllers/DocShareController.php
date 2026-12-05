<?php

namespace App\Http\Controllers;

use App\Models\DocShareLink;
use App\Support\Documentation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DocShareController extends Controller
{
    public function show(Request $request, string $token): View|RedirectResponse
    {
        $link = $this->findActive($token);

        if ($link instanceof View) {
            return $link;
        }

        if (! $this->unlocked($request, $link)) {
            return view('documentation.share-lock', ['link' => $link]);
        }

        $id = Documentation::firstTopicId();
        abort_unless($id, 404);

        return redirect()->route('docs.share.topic', [$token, $id]);
    }

    public function topic(Request $request, string $token, string $topic): View
    {
        $link = $this->findActive($token);
        if ($link instanceof View) {
            return $link;
        }

        abort_unless($this->unlocked($request, $link), 403);

        $item = Documentation::find($topic);
        abort_unless($item, 404);

        $catalog = Documentation::catalog();

        return view('documentation.show', [
            'catalog' => $catalog,
            'topics' => Documentation::topics(),
            'groups' => $catalog['groups'],
            'topic' => $item,
            'html' => Documentation::html($item),
            'shareMode' => true,
            'shareToken' => $token,
        ]);
    }

    public function unlock(Request $request, string $token): RedirectResponse
    {
        $link = DocShareLink::where('token', $token)->firstOrFail();

        if ($link->isExpired()) {
            return back()->withErrors(['code' => 'This share link has expired.']);
        }

        $code = $request->validate([
            'code' => ['required', 'string', 'max:100'],
        ])['code'];

        if (! hash_equals($link->code, trim($code))) {
            return back()
                ->withErrors(['code' => 'That access code is not correct.'])
                ->withInput();
        }

        $grants = $request->session()->get('doc_share_grants', []);
        // Bind unlock to this browser session id — copying the URL alone is not enough.
        $grants[$link->token] = [
            'session' => $request->session()->getId(),
            'at' => time(),
        ];
        $request->session()->put('doc_share_grants', $grants);

        return redirect()->route('docs.share', $link->token);
    }

    private function findActive(string $token): DocShareLink|View
    {
        $link = DocShareLink::where('token', $token)->firstOrFail();

        if ($link->isExpired()) {
            return view('documentation.share-expired', ['link' => $link]);
        }

        return $link;
    }

    private function unlocked(Request $request, DocShareLink $link): bool
    {
        $grants = $request->session()->get('doc_share_grants', []);
        $grant = $grants[$link->token] ?? null;

        if ($grant === true) {
            // Legacy boolean grants from before session binding.
            return true;
        }

        if (! is_array($grant)) {
            return false;
        }

        return ($grant['session'] ?? null) === $request->session()->getId();
    }
}
