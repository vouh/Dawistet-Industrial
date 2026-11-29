<?php

namespace App\Http\Controllers\Admin;

use App\Enums\EnquiryStatus;
use App\Http\Controllers\Controller;
use App\Mail\EnquiryReplyMail;
use App\Models\Enquiry;
use App\Support\InputRules;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class EnquiryController extends Controller
{
    public function index(Request $request): View
    {
        $status = EnquiryStatus::tryFrom((string) $request->query('status'));
        $q = mb_substr(trim((string) $request->query('q')), 0, InputRules::MAX['search']);

        return view('admin.enquiries', [
            'enquiries' => Enquiry::latest()->with('replies.user')
                ->when($status, fn ($query, $s) => $query->where('status', $s))
                ->when($q, fn ($query, $term) => $query->where(fn ($w) => $w
                    ->where('name', 'like', "%{$term}%")
                    ->orWhere('company', 'like', "%{$term}%")
                    ->orWhere('phone', 'like', "%{$term}%")
                    ->orWhere('email', 'like', "%{$term}%")
                    ->orWhere('interest', 'like', "%{$term}%")))
                ->paginate(20)
                ->withQueryString(),
            'status' => $status,
            'q' => $q,
            'counts' => Enquiry::selectRaw('status, count(*) as n')->groupBy('status')->pluck('n', 'status'),
            'thisMonth' => Enquiry::where('created_at', '>=', now()->startOfMonth())->count(),
        ]);
    }

    public function update(Request $request, Enquiry $enquiry): RedirectResponse
    {
        $data = $request->validate(['status' => ['required', Rule::enum(EnquiryStatus::class)]]);
        $enquiry->update($data);

        return back()->with('status', "Enquiry from {$enquiry->name} marked {$enquiry->status->value}");
    }

    /** Email the customer from the admin. Their replies go to the company inbox. */
    public function reply(Request $request, Enquiry $enquiry): RedirectResponse
    {
        abort_unless($enquiry->email, 422, 'This enquiry has no email address.');

        $data = $request->validateWithBag('reply', [
            'subject' => InputRules::text('subject', required: true),
            'body' => InputRules::text('reply', required: true),
        ]);

        $reply = $enquiry->replies()->make([...$data, 'user_id' => $request->user()->id]);

        try {
            Mail::to($enquiry->email, $enquiry->name)->send(new EnquiryReplyMail($enquiry, $reply));
        } catch (\Throwable $e) {
            report($e);

            return back()->withInput()->withErrors(['body' => 'The email couldn’t be sent. Try again in a minute.'], 'reply');
        }

        $reply->save();
        if ($enquiry->status === EnquiryStatus::New) {
            $enquiry->update(['status' => EnquiryStatus::Contacted]);
        }

        return back()->with('status', "Reply sent to {$enquiry->email}");
    }

    public function destroy(Enquiry $enquiry): RedirectResponse
    {
        $enquiry->delete();

        return back()->with('status', "Enquiry from {$enquiry->name} deleted");
    }

    public function bulkDestroy(Request $request): RedirectResponse
    {
        $ids = $request->validate(['ids' => ['required', 'array'], 'ids.*' => ['integer']])['ids'];
        $deleted = Enquiry::whereKey($ids)->delete();

        return redirect()->route('admin.enquiries.index')->with('status', $deleted === 1 ? '1 enquiry deleted' : "{$deleted} enquiries deleted");
    }
}
