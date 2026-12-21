<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Contact;
use App\Mail\ContatoMail;
use App\Models\User;
use Validator;
use Mail;

class WebContactController extends Controller
{
    public function index()

    {

        return view('web.contato.index');

    }

  

    /**

     * Write code on Method

     *

     * @return response()

     */

    public function store(Request $request) 
    { 
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'phone' => 'required',
            'subject' => 'required',
            'message' => 'required',
        ]);

        $data = $request->all();
        
        $mail = Mail::send(new ContatoMail($data));

        
            // Mail::send(new ContatoMail($data));
        

        return back()->with('success', 'Obrigado por entrar em contato!');
    }
}
