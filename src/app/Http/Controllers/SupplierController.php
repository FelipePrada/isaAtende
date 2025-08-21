<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Auth\Events\Registered;

class SupplierController extends Controller {
    public function show($token) {
        $data = Cache::get("registration_link_{$token}");

        if (!$data) {
            abort(404, 'Link expirado ou inválido.');
        }

        return view('supplier.register', [
            'type' => $data['type'],
            'token' => $token
        ]);
    }

    public function store(Request $request, $token) {
        $data = Cache::get("registration_link_{$token}");

        if (!$data) {
            abort(404, 'Link expirado ou inválido.');
        }

        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string', 'max:500'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::defaults()],
            'socials' => ['nullable', 'string', 'max:255'],
        ];

        if ($data['type'] === 'fornecedor') {
            $rules = array_merge($rules, [
                'cnpj' => ['required', 'string', 'max:18', 'unique:users,cnpj'],
                'contact_email' => ['nullable', 'email', 'max:255'],
                'whatsapp_1' => ['required', 'string', 'max:20'],
                'whatsapp_2' => ['nullable', 'string', 'max:20'],
                'whatsapp_3' => ['nullable', 'string', 'max:20'],
                'name_contact_1' => ['required', 'string', 'max:255'],
                'name_contact_2' => ['nullable', 'string', 'max:255'],
                'name_contact_3' => ['nullable', 'string', 'max:255'],
            ]);
        } else {
            $rules = array_merge($rules, [
                'cpf_cnpj' => ['required', 'string', 'max:18', 'unique:users,cpf'],
                'phone' => ['required', 'string', 'max:20'],
            ]);
        }

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $userData = [
            'name' => $request->input('name'),
            'address' => $request->input('address'),
            'email' => $request->input('email'),
            'socials' => $request->input('socials'),
            'password' => Hash::make($request->input('password')),
            'profile_id' => $data['type'] === 'fornecedor' ? 4 : 3,
        ];

        if ($data['type'] === 'fornecedor') {
            $userData['cnpj'] = $request->input('cnpj');
            $userData['contact_email'] = $request->input('contact_email');
            $userData['whatsapp_1'] = $request->input('whatsapp_1');
            $userData['whatsapp_2'] = $request->input('whatsapp_2');
            $userData['whatsapp_3'] = $request->input('whatsapp_3');
            $userData['name_contact_1'] = $request->input('name_contact_1');
            $userData['name_contact_2'] = $request->input('name_contact_2');
            $userData['name_contact_3'] = $request->input('name_contact_3');
        } else {
            $userData['cpf'] = $request->input('cpf_cnpj');
            $userData['phone'] = $request->input('phone');
        }

        $user = User::create($userData);

        Cache::forget("registration_link_{$token}");

        event(new Registered($user));

        Auth::login($user);

        return redirect()->route('feed');
    }
}
