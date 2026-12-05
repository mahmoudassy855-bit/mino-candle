<?php

namespace App\Http\Controllers;

use App\Models\Subscriber;
use Illuminate\Http\Request;

class NewsletterController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|email|max:190',
        ], [
            'email.required' => 'اكتب بريدك الإلكتروني',
            'email.email' => 'البريد الإلكتروني مش صحيح',
        ]);

        Subscriber::firstOrCreate(['email' => $data['email']]);

        return back()->with('success', 'تم الاشتراك! هيوصلك كود الخصم على بريدك');
    }
}
