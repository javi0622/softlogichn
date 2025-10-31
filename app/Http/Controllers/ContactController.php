<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Routing\Controller;

class ContactController extends Controller
{
    public function send(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string',
            'email' => 'required|email',
            'message' => 'required|string',
        ]);



        Mail::raw("Mensaje de: {$data['name']} ({$data['email']})\n\n{$data['message']}", function ($message) use ($data) {
            $message->to('projectmanager@softlogichn.com')
                ->subject('Nuevo mensaje desde el sitio web Softlogic');
        });

        return back()->with('success', 'Tu mensaje ha sido enviado correctamente. ¡Gracias por contactarnos!');
    }
}
