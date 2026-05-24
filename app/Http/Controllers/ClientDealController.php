<?php

namespace App\Http\Controllers;

use App\Models\ClientDeal;
use App\Models\Lead;
use App\Models\Division;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ClientDealController extends Controller
{
    /**
     * Display deals listing with filter and sort
     */
    public function index(Request $request)
    {
        $user = $request->user();

        $query = ClientDeal::forUser($user)->with(['lead', 'sales', 'division']);

        // Filter by month
        if ($month = $request->get('month')) {
            $query->whereMonth('tanggal_transaksi', $month);
        }

        // Filter by year
        if ($year = $request->get('year')) {
            $query->whereYear('tanggal_transaksi', $year);
        }

        // Filter by date
        if ($date = $request->get('date')) {
            $query->whereDate('tanggal_transaksi', $date);
        }

        // Sort by omzet
        $sortOmzet = $request->get('sort_omzet');
        if (in_array($sortOmzet, ['asc', 'desc'])) {
            $query->orderBy('nominal_omzet', $sortOmzet);
        } else {
            $query->latest('tanggal_transaksi');
        }

        $deals = $query->paginate(15)->withQueryString();

        // Get available years for filter
        $years = ClientDeal::forUser($user)
            ->selectRaw('YEAR(tanggal_transaksi) as year')
            ->distinct()
            ->orderBy('year', 'desc')
            ->pluck('year');

        return view('deals.index', compact('deals', 'years', 'sortOmzet'));
    }

    /**
     * Show create deal form
     */
    public function create(Request $request)
    {
        $user = Auth::user();

        // Get leads that don't have deals yet, filtered by division
        $leads = Lead::forUser($user)
            ->doesntHave('clientDeal')
            ->where('status', 'hot')
            ->orderBy('name')
            ->get();

        // Get sales users in the same division
        $salesUsers = $user->isSuperadmin()
            ? User::whereIn('role', ['admin', 'agent'])->orderBy('name')->get()
            : User::where('division_id', $user->division_id)->whereIn('role', ['admin', 'agent'])->orderBy('name')->get();

        $divisions = $user->isSuperadmin()
            ? Division::all()
            : Division::where('id', $user->division_id)->get();

        return view('deals.create', compact('leads', 'salesUsers', 'divisions'));
    }

    /**
     * Store a new deal
     */
    public function store(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'lead_id' => 'required|exists:leads,id',
            'pembelian_barang' => 'required|string|max:255',
            'nominal_omzet' => 'required|numeric|min:0',
            'metode_pembayaran' => 'required|in:full_payment,termin',
            'tanggal_transaksi' => 'required|date',
            'sales_id' => 'required|exists:users,id',
            'division_id' => 'required|exists:divisions,id',
        ]);

        // Non-superadmin can only add to their own division
        if (!$user->isSuperadmin()) {
            $validated['division_id'] = $user->division_id;
        }

        ClientDeal::create($validated);

        // Update lead status to hot if not already
        $lead = Lead::find($validated['lead_id']);
        if ($lead && $lead->status !== 'hot') {
            $lead->update(['status' => 'hot']);
        }

        return redirect()->route('deals.index')->with('success', 'Deal berhasil ditambahkan!');
    }

    /**
     * Show edit deal form
     */
    public function edit(ClientDeal $deal)
    {
        $user = Auth::user();

        // Check division access
        if (!$user->isSuperadmin() && $deal->division_id !== $user->division_id) {
            abort(403, 'Anda tidak memiliki akses ke deal ini.');
        }

        $deal->load('lead');

        // Get all leads for selection (including current)
        $leads = Lead::forUser($user)->orderBy('name')->get();

        $salesUsers = $user->isSuperadmin()
            ? User::whereIn('role', ['admin', 'agent'])->orderBy('name')->get()
            : User::where('division_id', $user->division_id)->whereIn('role', ['admin', 'agent'])->orderBy('name')->get();

        $divisions = $user->isSuperadmin()
            ? Division::all()
            : Division::where('id', $user->division_id)->get();

        return view('deals.edit', compact('deal', 'leads', 'salesUsers', 'divisions'));
    }

    /**
     * Update a deal
     */
    public function update(Request $request, ClientDeal $deal)
    {
        $user = $request->user();

        // Check division access
        if (!$user->isSuperadmin() && $deal->division_id !== $user->division_id) {
            abort(403, 'Anda tidak memiliki akses ke deal ini.');
        }

        $validated = $request->validate([
            'lead_id' => 'required|exists:leads,id',
            'pembelian_barang' => 'required|string|max:255',
            'nominal_omzet' => 'required|numeric|min:0',
            'metode_pembayaran' => 'required|in:full_payment,termin',
            'tanggal_transaksi' => 'required|date',
            'sales_id' => 'required|exists:users,id',
            'division_id' => 'required|exists:divisions,id',
        ]);

        // Non-superadmin can only update within their own division
        if (!$user->isSuperadmin()) {
            $validated['division_id'] = $user->division_id;
        }

        $deal->update($validated);

        return redirect()->route('deals.index')->with('success', 'Deal berhasil diupdate!');
    }

    /**
     * Delete a deal
     */
    public function destroy(ClientDeal $deal)
    {
        $user = Auth::user();

        // Check division access
        if (!$user->isSuperadmin() && $deal->division_id !== $user->division_id) {
            abort(403, 'Anda tidak memiliki akses ke deal ini.');
        }

        $deal->delete();

        return redirect()->route('deals.index')->with('success', 'Deal berhasil dihapus!');
    }
}
