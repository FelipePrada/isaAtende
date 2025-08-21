<?php

namespace App\Http\Controllers\Auth;

use App\Rules\Cpf;
use App\Models\User;
use App\Http\Controllers\Controller;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules;
use Illuminate\View\View;
use Carbon\Carbon;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $request->all();

        if (!empty($data['birthdate'])) {
            if (!preg_match('/^(\d{2})\/(\d{2})\/(\d{4})$/', $data['birthdate'], $matches)) {
                return back()->withErrors(['birthdate' => 'Formato de data inválido. Use dd/mm/aaaa.'])->withInput()->with('openCadastroModal', true);;
            }
    
            [$full, $day, $month, $year] = $matches;
    
            if (!checkdate((int)$month, (int)$day, (int)$year)) {
                return back()->withErrors(['birthdate' => 'Data de nascimento inválida.'])->withInput()->with('openCadastroModal', true);;
            }
    
            $data['birthdate'] = Carbon::createFromDate((int)$year, (int)$month, (int)$day)->format('Y-m-d');
        }

        $validator = Validator::make($data, [
            'name' => ['required', 'string', 'max:255'],
            'c_email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class . ',email'],
            'cpf' => ['required', 'string', new Cpf(), 'unique:' . User::class],
            'c_password' => ['required', 'confirmed', Rules\Password::defaults()],
            'birthdate' => ['required', 'date', 'before:today'],
            'phone' => ['required', 'string', 'max:255'],
            'socials' => ['required', 'string', 'max:255'],
            'to_learn' => ['nullable', 'string'],
            'to_teach' => ['nullable', 'string'],
        ]);
    
        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput()->with('openCadastroModal', true);;
        }

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['c_email'],
            'cpf' => $data['cpf'],
            'password' => Hash::make($data['c_password']),
            'birthdate' => $data['birthdate'],
            'phone' => $data['phone'],
            'socials' => $data['socials'],
            'to_learn' => $data['to_learn'],
            'to_teach' => $data['to_teach'],
            'profile_id' => 2,
        ]);

        event(new Registered($user));

        Auth::login($user);

        return redirect()->route('feed');
    }
}
