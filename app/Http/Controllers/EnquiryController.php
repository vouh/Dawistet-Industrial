<?php

namespace App\Http\Controllers;

use App\Mail\NewEnquiryReceived;
use App\Models\Enquiry;
use App\Support\ForwardToTeam;
use App\Support\InputRules;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class EnquiryController extends Controller
{
    public function create(Request $request): View
    {
        $product = strip_tags($request->string('product')->limit(120, '')->toString());

        return view('pages.contact', [
            'prefill' => $product ? "I'd like a quote for: {$product}\n\nQuantity / size: " : '',
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        // Honeypot: real visitors never see or fill the "website" field.
        if ($request->filled('website')) {
            return redirect()->route('contact');
        }

        $data = $request->validate([
            'name' => InputRules::name(),
            'company' => InputRules::company(),
            'phone' => InputRules::phone(),
            'email' => InputRules::email(),
            'interest' => ['required', 'string', Rule::in(Arr::flatten(config('site.interests')))],
            'message' => InputRules::text('message', required: true, public: true),
        ], InputRules::messages());

        $enquiry = Enquiry::create($data);
        ForwardToTeam::send(new NewEnquiryReceived($enquiry));

        return redirect()->to(route('contact').'#quote')
            ->with('enquiry_whatsapp', $enquiry->whatsappUrl());
    }
}
