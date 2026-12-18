<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use App\Models\ContactReply;
use App\Notifications\ContactNotification;
use App\Notifications\ContactReplyNotification;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Redirect;

class ContactController extends Controller
{

    public function contactUs(Request $request)
    {
        $rules = [
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                'max:255',
                function ($attribute, $value, $fail) {
                    $today = Carbon::today();
                    $contact = Contact::where('email', $value)->where('created_at', '>=', $today)->first();
                    if ($contact) {
                        $fail('You have already submitted a contact us form today, our support team will contact you shortly.');
                    }
                },
            ],
            'phone' => 'required|string|min:10|max:12',
            'message' => 'required|string|max:1000',
        ];

        $request->validate($rules);

        $contact = Contact::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'message' => $request->message,
            'created_at' => \Carbon\Carbon::now()->toDateTimeString(),
            'updated_at' => \Carbon\Carbon::now()->toDateTimeString(),
        ]);

        // Notification::route('mail', $request->email)->notify(new ContactNotification($contact));

        return returnRedirect('success', 'Request submitted successfully');
    }

    public function contactReply(Request $request)
    {
        $rules = [
            'contact_id' => 'required|exists:contacts,id',
            'subject' => 'required|string|min:2|max:150',
            'message' => 'required|string|max:1000',
        ];

        $request->validate($rules);

        $contact = Contact::findOrFail($request->contact_id);
        $reply = new ContactReply();
        $reply->contact_id = $request->contact_id;
        $reply->subject = $request->subject;
        $reply->message = $request->message;
        $reply->save();

        Notification::route('mail', $contact->email)->notify(new ContactReplyNotification($contact, $reply->subject, $reply->message));

        return returnRedirect('success', 'Reply submitted successfully');
    }

}
