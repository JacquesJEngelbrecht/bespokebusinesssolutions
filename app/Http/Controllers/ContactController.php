<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use App\Mail\ContactEnquiry;

class ContactController extends Controller
{
    /**
     * Handle an inbound contact form submission.
     */
    public function send(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name'    => ['required', 'string', 'max:120'],
            'email'   => ['required', 'email', 'max:255'],
            'company' => ['nullable', 'string', 'max:160'],
            'stage'   => ['required', 'string', 'max:100'],
            'service' => ['nullable', 'string', 'max:100'],
            'message' => ['required', 'string', 'min:20', 'max:5000'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Please review your submission.',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $data = $validator->validated();

        // Send to business owner
        Mail::to(env('MAIL_TO_ADDRESS', config('mail.from.address')))
            ->send(new ContactEnquiry($data));

        // Send acknowledgement to enquirer
        Mail::to($data['email'])
            ->send(new ContactEnquiry($data, isAcknowledgement: true));

        return response()->json([
            'message' => 'Your enquiry has been received. We will be in touch within one business day.',
        ]);
    }
}

