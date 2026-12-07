<?php

namespace App\Http\Controllers;

use App\Mail\ContactInquiry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public const PROJECT_TYPES = [
        'new-build' => 'New Laravel application or feature',
        'rescue' => 'Upgrade, bug fixing or code rescue',
        'integration' => 'API / hardware / systems integration',
        'infrastructure' => 'Server setup, audit or hardening',
        'retainer' => 'Ongoing maintenance & support',
        'other' => 'Something else',
    ];

    public function send(Request $request)
    {
        // Honeypot: real visitors never see or fill this field.
        if (filled($request->input('website'))) {
            return response()->json(['message' => 'Email sent successfully!']);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email:rfc|max:255',
            'project_type' => 'nullable|string|in:'.implode(',', array_keys(self::PROJECT_TYPES)),
            'message' => 'required|string|max:5000',
        ]);

        $validated['project_type_label'] = self::PROJECT_TYPES[$validated['project_type'] ?? ''] ?? 'Not specified';

        Mail::to(config('portfolio.email'))->send(new ContactInquiry($validated));

        return response()->json(['message' => 'Email sent successfully!']);
    }
}
