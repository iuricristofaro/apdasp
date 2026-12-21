<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\AuthLoginRequest;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Jeremykenedy\LaravelToast\Facades\Toast;

class AuthController extends Controller
{
    

    public function showLoginForm()
    {
        try {
            if(auth()->check()) {     
                return redirect()->route('dashboard.index');
            }
        } catch (\Exception $e) {
            Log::error('Erro ao verificar autenticação.', ['error' => $e->getMessage()]);
            Toast::error('Ocorreu um erro ao verificar a autenticação.', 'Erro');
            return back()->withErrors(['error' => 'Ocorreu um erro ao verificar a autenticação.'])->withInput();
        }

        return view('admin.auth.login');
    }

    public function index()
    {
        try {
            if(auth()->check()) {     
                return redirect()->route('dashboard.index');
            }
        } catch (\Exception $e) {
            Log::error('Erro ao verificar autenticação.', ['error' => $e->getMessage()]);
            Toast::error('Ocorreu um erro ao verificar a autenticação.', 'Erro');
            return back()->withErrors(['error' => 'Ocorreu um erro ao verificar a autenticação.'])->withInput();
        }

        return view('admin.auth.login');
    }

    public function processLogin(AuthLoginRequest $request)
    {
        try {
            $validatedData = $request->validated();

            if (auth()->attempt($validatedData)) {
                
                return redirect()->route('dashboard.index');
            }

            Toast::error('Credenciais inválidas.', 'Erro de Login');
            return back()->withErrors(['email' => 'Credenciais inválidas.'])->withInput();
        } catch (\Exception $e) {
            Log::error('Erro ao processar login.', ['error' => $e->getMessage()]);
            Toast::error('Ocorreu um erro ao processar o login.', 'Erro');
            return back()->withErrors(['error' => 'Ocorreu um erro ao processar o login.'])->withInput();
        }
    }

    public function logout(Request $request)
    {
        auth()->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        Toast::success('Sucesso!', 'Você foi desconectado.');
        return redirect()->route('admin.auth.login');
    }
}
