<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use App\Models\Division;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LeadController extends Controller
{
    /**
     * Display leads listing with sort, filter, search
     */
    public function index(Request $request)
    {
        $user = $request->user();

        $query = Lead::forUser($user)->with(['division', 'creator']);

        // Search
        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('whatsapp', 'like', "%{$search}%")
                  ->orWhere('instansi', 'like', "%{$search}%")
                  ->orWhere('domisili', 'like', "%{$search}%");
            });
        }

        // Filter by status
        if ($status = $request->get('status')) {
            $query->byStatus($status);
        }

        // Filter by sumber
        if ($sumber = $request->get('sumber')) {
            $query->where('sumber', $sumber);
        }

        // Sort by name (default ascending)
        $sortName = $request->get('sort_name', 'asc');
        if (in_array($sortName, ['asc', 'desc'])) {
            $query->orderBy('name', $sortName);
        }

        $leads = $query->paginate(15)->withQueryString();

        // Get unique sumber values for filter dropdown
        $sumberOptions = Lead::forUser($user)->whereNotNull('sumber')->distinct()->pluck('sumber');

        return view('leads.index', compact('leads', 'sortName', 'sumberOptions'));
    }

    /**
     * Show create lead form
     */
    public function create()
    {
        $user = Auth::user();
        $divisions = $user->isSuperadmin()
            ? Division::all()
            : Division::where('id', $user->division_id)->get();

        return view('leads.create', compact('divisions'));
    }

    /**
     * Store a new lead
     */
    public function store(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'whatsapp' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'instansi' => 'nullable|string|max:255',
            'domisili' => 'nullable|string|max:255',
            'kebutuhan' => 'nullable|string',
            'sumber' => 'nullable|string|max:255',
            'division_id' => 'required|exists:divisions,id',
        ]);

        // Non-superadmin can only add to their own division
        if (!$user->isSuperadmin()) {
            $validated['division_id'] = $user->division_id;
        }

        $validated['created_by'] = $user->id;
        $validated['status'] = 'new';

        Lead::create($validated);

        return redirect()->route('leads.index')->with('success', 'Lead berhasil ditambahkan!');
    }

    /**
     * Show edit lead form
     */
    public function edit(Lead $lead)
    {
        $user = Auth::user();

        // Check division access
        if (!$user->isSuperadmin() && $lead->division_id !== $user->division_id) {
            abort(403, 'Anda tidak memiliki akses ke lead ini.');
        }

        $divisions = $user->isSuperadmin()
            ? Division::all()
            : Division::where('id', $user->division_id)->get();

        return view('leads.edit', compact('lead', 'divisions'));
    }

    /**
     * Update a lead
     */
    public function update(Request $request, Lead $lead)
    {
        $user = $request->user();

        // Check division access
        if (!$user->isSuperadmin() && $lead->division_id !== $user->division_id) {
            abort(403, 'Anda tidak memiliki akses ke lead ini.');
        }

        // Agent can only update status
        if ($user->isAgent()) {
            $validated = $request->validate([
                'status' => 'required|in:new,contacted,cold,potential,hot',
            ]);
            $lead->update($validated);
            return redirect()->route('leads.index')->with('success', 'Status lead berhasil diupdate!');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'whatsapp' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'instansi' => 'nullable|string|max:255',
            'domisili' => 'nullable|string|max:255',
            'kebutuhan' => 'nullable|string',
            'status' => 'required|in:new,contacted,cold,potential,hot',
            'sumber' => 'nullable|string|max:255',
            'division_id' => 'required|exists:divisions,id',
        ]);

        // Non-superadmin can only update within their own division
        if (!$user->isSuperadmin()) {
            $validated['division_id'] = $user->division_id;
        }

        $lead->update($validated);

        return redirect()->route('leads.index')->with('success', 'Lead berhasil diupdate!');
    }

    /**
     * Delete a lead
     */
    public function destroy(Lead $lead)
    {
        $user = Auth::user();

        // Check division access
        if (!$user->isSuperadmin() && $lead->division_id !== $user->division_id) {
            abort(403, 'Anda tidak memiliki akses ke lead ini.');
        }

        $lead->delete();

        return redirect()->route('leads.index')->with('success', 'Lead berhasil dihapus!');
    }

    /**
     * Update lead status (for Agent quick action)
     */
    public function updateStatus(Request $request, Lead $lead)
    {
        $user = $request->user();

        // Check division access
        if (!$user->isSuperadmin() && $lead->division_id !== $user->division_id) {
            abort(403, 'Anda tidak memiliki akses ke lead ini.');
        }

        $validated = $request->validate([
            'status' => 'required|in:new,contacted,cold,potential,hot',
        ]);

        $lead->update($validated);

        return redirect()->route('leads.index')->with('success', 'Status lead berhasil diupdate!');
    }

    /**
     * Import leads from CSV
     */
    public function import(Request $request)
    {
        $user = $request->user();

        $request->validate([
            'csv_file' => 'required|file|mimes:csv,txt|max:2048',
        ]);

        $file = $request->file('csv_file');
        $handle = fopen($file->getRealPath(), 'r');

        // Read header
        $header = fgetcsv($handle);
        if (!$header) {
            return back()->with('error', 'File CSV kosong atau format tidak valid.');
        }

        // Normalize header
        $header = array_map(function ($col) {
            return strtolower(trim($col));
        }, $header);

        $imported = 0;
        $errors = 0;

        while (($row = fgetcsv($handle)) !== false) {
            if (count($row) !== count($header)) {
                $errors++;
                continue;
            }

            $data = array_combine($header, $row);

            try {
                Lead::create([
                    'name' => $data['name'] ?? $data['nama'] ?? '',
                    'whatsapp' => $data['whatsapp'] ?? $data['wa'] ?? $data['phone'] ?? null,
                    'email' => $data['email'] ?? null,
                    'instansi' => $data['instansi'] ?? $data['instansi/pemda'] ?? null,
                    'domisili' => $data['domisili'] ?? null,
                    'kebutuhan' => $data['kebutuhan'] ?? null,
                    'sumber' => $data['sumber'] ?? null,
                    'status' => 'new',
                    'division_id' => $user->isSuperadmin() ? ($data['division_id'] ?? 1) : $user->division_id,
                    'created_by' => $user->id,
                ]);
                $imported++;
            } catch (\Exception $e) {
                $errors++;
            }
        }

        fclose($handle);

        $message = "Berhasil import {$imported} lead.";
        if ($errors > 0) {
            $message .= " ({$errors} baris gagal diimport)";
        }

        return redirect()->route('leads.index')->with('success', $message);
    }
}
