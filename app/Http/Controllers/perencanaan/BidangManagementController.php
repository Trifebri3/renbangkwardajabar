<?php

namespace App\Http\Controllers\perencanaan;

use App\Http\Controllers\Controller;
use App\Models\Bidang;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BidangManagementController extends Controller
{
    /**
     * Display a listing of bidangs and their user assignments.
     */
    public function index(): View
    {
        $bidangs = Bidang::with(['users'])
            ->withCount(['programs', 'users'])
            ->orderBy('name')
            ->get();

        $allUsers = User::orderBy('name')->get();

        return view('perencanaan.bidang.index', compact('bidangs', 'allUsers'));
    }

    /**
     * Store a newly created bidang in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:bidangs,name'],
            'code' => ['nullable', 'string', 'max:50', 'unique:bidangs,code'],
            'description' => ['nullable', 'string', 'max:1000'],
            'is_active' => ['nullable', 'boolean'],
            'user_ids' => ['nullable', 'array'],
            'user_ids.*' => ['exists:users,id'],
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);

        $bidang = Bidang::create([
            'name' => $validated['name'],
            'code' => $validated['code'] ?? null,
            'description' => $validated['description'] ?? null,
            'is_active' => $validated['is_active'],
        ]);

        if (! empty($validated['user_ids'])) {
            $bidang->users()->sync($validated['user_ids']);
        }

        return redirect()->route('perencanaan.bidang.index')
            ->with('success', "Bidang '{$bidang->name}' berhasil ditambahkan.");
    }

    /**
     * Update the specified bidang in storage.
     */
    public function update(Request $request, Bidang $bidang): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:bidangs,name,'.$bidang->id],
            'code' => ['nullable', 'string', 'max:50', 'unique:bidangs,code,'.$bidang->id],
            'description' => ['nullable', 'string', 'max:1000'],
            'is_active' => ['nullable', 'boolean'],
            'user_ids' => ['nullable', 'array'],
            'user_ids.*' => ['exists:users,id'],
        ]);

        $validated['is_active'] = $request->boolean('is_active', $bidang->is_active);

        $bidang->update([
            'name' => $validated['name'],
            'code' => $validated['code'] ?? null,
            'description' => $validated['description'] ?? null,
            'is_active' => $validated['is_active'],
        ]);

        if (isset($validated['user_ids'])) {
            $bidang->users()->sync($validated['user_ids']);
        }

        return redirect()->route('perencanaan.bidang.index')
            ->with('success', "Bidang '{$bidang->name}' berhasil diperbarui.");
    }

    /**
     * Remove the specified bidang from storage.
     */
    public function destroy(Bidang $bidang): RedirectResponse
    {
        if ($bidang->programs()->exists()) {
            return redirect()->route('perencanaan.bidang.index')
                ->with('error', "Bidang '{$bidang->name}' tidak dapat dihapus karena sudah memiliki program terdaftar.");
        }

        $name = $bidang->name;
        $bidang->users()->detach();
        $bidang->delete();

        return redirect()->route('perencanaan.bidang.index')
            ->with('success', "Bidang '{$name}' berhasil dihapus.");
    }

    /**
     * Assign users to a bidang.
     */
    public function assignUsers(Request $request, Bidang $bidang): RedirectResponse
    {
        $validated = $request->validate([
            'user_ids' => ['nullable', 'array'],
            'user_ids.*' => ['exists:users,id'],
        ]);

        $bidang->users()->sync($validated['user_ids'] ?? []);

        return redirect()->route('perencanaan.bidang.index')
            ->with('success', "Penanggung jawab Bidang '{$bidang->name}' berhasil diperbarui.");
    }
}
