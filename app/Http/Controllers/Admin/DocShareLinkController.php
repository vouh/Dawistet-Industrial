<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DocShareLink;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DocShareLinkController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validateWithBag('docs', [
            'label' => ['nullable', 'string', 'max:120'],
            'expires_mode' => ['required', Rule::in(['unlimited', 'hours', 'days'])],
            'expires_amount' => ['nullable', 'integer', 'min:1', 'max:8760'],
        ]);

        $mode = $data['expires_mode'];
        if (in_array($mode, ['hours', 'days'], true) && empty($data['expires_amount'])) {
            return back()
                ->withErrors(['expires_amount' => 'Enter how many '.$mode.'.'], 'docs')
                ->withInput()
                ->with('settings_modal', 'docs');
        }

        $link = DocShareLink::create([
            'token' => DocShareLink::generateToken(),
            'label' => $data['label'] ?? null,
            'code' => DocShareLink::generateCode(),
            'created_by' => $request->user()->id,
            'expires_at' => DocShareLink::expiresAtFromInput($mode, $data['expires_amount'] ?? null),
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
