<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

class MemberController extends Controller
{
    public function index(): View
    {
        return view('welcome', [
            'members' => Member::query()->orderBy('id')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'role' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'skills' => ['nullable', 'string', 'max:255'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'name.required' => 'Nama anggota wajib diisi.',
            'role.required' => 'Peran anggota wajib diisi.',
            'photo.image' => 'File yang diunggah harus berupa gambar.',
            'photo.mimes' => 'Foto harus berformat JPG, PNG, atau WebP.',
            'photo.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('members', 'public');

            if (! $photoPath) {
                return back()->withInput()->withErrors([
                    'photo' => 'Foto gagal disimpan. Silakan coba lagi.',
                ]);
            }

            $validated['photo_path'] = $photoPath;
        }

        Member::create($validated);

        return redirect()->route('home')->with('success', 'Anggota berhasil ditambahkan.');
    }

    public function update(Request $request, Member $member): RedirectResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:255'],
            'role' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'skills' => ['nullable', 'string', 'max:255'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'name.required' => 'Nama anggota wajib diisi.',
            'role.required' => 'Peran anggota wajib diisi.',
            'photo.image' => 'File yang diunggah harus berupa gambar.',
            'photo.mimes' => 'Foto harus berformat JPG, PNG, atau WebP.',
            'photo.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        if ($validator->fails()) {
            return redirect()->route('home')
                ->withErrors($validator)
                ->withInput()
                ->with('edit_member_id', $member->id);
        }

        $validated = $validator->validated();
        $previousPhotoPath = $member->photo_path;

        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('members', 'public');

            if (! $photoPath) {
                return redirect()->route('home')
                    ->withErrors(['photo' => 'Foto gagal disimpan. Silakan coba lagi.'])
                    ->withInput()
                    ->with('edit_member_id', $member->id);
            }

            $validated['photo_path'] = $photoPath;
        }

        $member->update($validated);

        if ($request->hasFile('photo') && $previousPhotoPath) {
            Storage::disk('public')->delete($previousPhotoPath);
        }

        return redirect()->route('home')->with('success', 'Data anggota berhasil diperbarui.');
    }

    public function destroy(Member $member): RedirectResponse
    {
        $photoPath = $member->photo_path;
        $member->delete();

        if ($photoPath) {
            Storage::disk('public')->delete($photoPath);
        }

        return redirect()->route('home')->with('success', 'Anggota berhasil dihapus.');
    }
}
