<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use App\Models\User;

class ProfileController extends Controller {

    public function show(Request $request, $slug) {
        $user = User::where('slug', $slug)->firstOrFail();
        $perPage = 5;

        $posts = $user->posts()
            ->latest()
            ->with('likes', 'comments', 'user.followers', 'user.following', 'user.keywords')
            ->paginate($perPage);

        if ($request->ajax()) {
            return view('partials.posts', ['unseenPosts' => $posts])->render();
        }

        return view('profile.show', compact('user', 'posts'));
    }

    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse {
        $user = $request->user();
        $validated = $request->validated();

        $user->fill($validated);

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }

    public function updatePicture(Request $request) {
        $request->validate([
            'cropped_image' => 'nullable|string',
            'image' => 'nullable|file|mimes:jpg,jpeg,png|max:5120',
        ]);

        $user = auth()->user();

        if ($request->filled('cropped_image')) {
            $data = $request->input('cropped_image');

            if (preg_match('/^data:image\/(\w+);base64,/', $data, $matches)) {
                $extension = strtolower($matches[1]);
                $data = substr($data, strpos($data, ',') + 1);
                $data = base64_decode($data);

                $filename = 'profile_pictures/' . uniqid() . '.' . $extension;
                Storage::disk('public')->put($filename, $data);

                if ($user->image_path) {
                    Storage::disk('public')->delete($user->image_path);
                }

                $user->image_path = $filename;
                $user->save();

                return back()->with('status', 'profile-picture-updated');
            }
        }

        return back()->withErrors(['image' => 'Nenhuma imagem foi enviada ou cortada.']);
    }

    public function destroyPicture(Request $request) {
        $user = $request->user();

        if ($user->image_path && Storage::disk('public')->exists($user->image_path)) {
            Storage::disk('public')->delete($user->image_path);
            $user->image_path = null;
            $user->save();
        }

        return back()->with('status', 'profile-picture-deleted');
    }

    public function updateBio(Request $request) {
        $user = $request->user();
        $request->validate([
            'bio' => 'nullable|string|max:1000',
        ]);

        $user->bio = $request->bio;
        $user->save();

        return back()->with('success', 'Bio atualizada com sucesso.');
    }

    public function updateProductsServices(Request $request) {
        $user = $request->user();

        $request->validate([
            'products_services' => ['nullable', 'string', 'max:1000'],
        ]);

        $user->products_services = $request->input('products_services');
        $user->save();

        return back()->with('success', 'Produtos/serviços atualizado com sucesso.');
    }
}
