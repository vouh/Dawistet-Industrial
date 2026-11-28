<?php

namespace App\Http\Controllers\Admin;

use App\Enums\EnquiryStatus;
use App\Http\Controllers\Controller;
use App\Models\Enquiry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class EnquiryController extends Controller
{
    public function index(Request $request): View
    {
        $status = EnquiryStatus::tryFrom((string) $request->query('status'));

        return view('admin.enquiries', [
            'enquiries' => Enquiry::latest()
                ->when($status, fn ($q, $s) => $q->where('status', $s))
                ->paginate(20)
                ->withQueryString(),
            'status' => $status,
            'counts' => Enquiry::selectRaw('status, count(*) as n')->groupBy('status')->pluck('n', 'status'),
        ]);
    }

    public function update(Request $request, Enquiry $enquiry): RedirectResponse
    {
        $data = $request->validate(['status' => ['required', Rule::enum(EnquiryStatus::class)]]);
        $enquiry->update($data);

        return back()->with('status', "Enquiry from {$enquiry->name} marked {$enquiry->status->value}");
    }

    public function destroy(Enquiry $enquiry): RedirectResponse
    {
        $enquiry->delete();

        return back()->with('status', "Enquiry from {$enquiry->name} deleted");
    }
}
