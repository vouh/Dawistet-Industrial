<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DocShareLink;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class DocShareLinkController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validateWithBag('docs', [
            'label' => ['nullable', 'string', 'max:120'],
        ]);

        $link = DocShareLink::create([
            'token' => DocShareLink::generateToken(),
            'label' => $data['label'] ?? null,
            'code' => DocShareLink::generateCode(),
            'created_by' => $request->user()->id,
        ]);

        return redirect()
            ->route('admin.settings')
            ->with('status', 'Documentation share link created')
            ->with('docs_opened', $link->id)
            ->with('settings_modal', 'docs');
    }

    public function destroy(DocShareLink $docShareLink): RedirectResponse
    {
        $docShareLink->delete();

        return redirect()
            ->route('admin.settings')
            ->with('status', 'Share link deleted — that URL no longer works')
            ->with('settings_modal', 'docs');
    }
}
