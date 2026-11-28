<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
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
        ], [
            'name.required' => 'Nama anggota wajib diisi.',
            'role.required' => 'Peran anggota wajib diisi.',
        ]);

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
        ], [
            'name.required' => 'Nama anggota wajib diisi.',
            'role.required' => 'Peran anggota wajib diisi.',
        ]);

        if ($validator->fails()) {
            return redirect()->route('home')
                ->withErrors($validator)
                ->withInput()
                ->with('edit_member_id', $member->id);
        }

        $member->update($validator->validated());

        return redirect()->route('home')->with('success', 'Data anggota berhasil diperbarui.');
    }

    public function destroy(Member $member): RedirectResponse
    {
        $member->delete();

        return redirect()->route('home')->with('success', 'Anggota berhasil dihapus.');
    }
}
