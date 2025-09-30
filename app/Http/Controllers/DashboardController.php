<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Faskes;
use App\Models\UsulanSubmission;

class DashboardController extends Controller
{
    /**
     * Show dashboard with statuses.
     */
    public function index(Request $request)
    {
        // read statuses (for demo keep session based statuses)
        if (!session()->has('statuses')) {
            session(['statuses' => [
                ['nama' => 'Desk Kebutuhan', 'status' => 'Terbuka', 'cetak' => 'Dapat dicetak oleh Dinkes', 'sent' => false],
                ['nama' => 'Usulan Formasi PPPK', 'status' => 'Tertutup', 'cetak' => 'Finalisasi Formasi', 'sent' => false],
            ]]);
        }

        $statuses = session('statuses');

        // read faskes from local DB (database pusat simulation)
        // support pagination via ?per_page=N (default 4)
    $perPage = max(1, (int) $request->query('per_page', 2));
        $faskesQuery = Faskes::orderBy('provinsi')->orderBy('nama_faskes');
        $faskes = $faskesQuery->paginate($perPage)->withQueryString();

        // Attach latest UsulanSubmission (if any) to each faskes so dashboard can show saved usulan
        foreach ($faskes as $f) {
            $f->latestUsulan = UsulanSubmission::where('faskes_id', $f->id)->latest()->first();
            // compute display formasi values (prefer saved usulan if present)
            $f->formasi_terampil = optional($f->latestUsulan)->usulan['terampil'] ?? ($f->formasi['terampil'] ?? 0);
            $f->formasi_ahli_pertama = optional($f->latestUsulan)->usulan['ahli_pertama'] ?? ($f->formasi['ahli_pertama'] ?? 0);
            $f->formasi_ahli_muda = optional($f->latestUsulan)->usulan['ahli_muda'] ?? ($f->formasi['ahli_muda'] ?? 0);
            $f->total_formasi_pppk = optional($f->latestUsulan)->usulan_total ?? ($f->formasi_terampil + $f->formasi_ahli_pertama + $f->formasi_ahli_muda);

            // aggregate from faskes_positions so dashboard matches the per-position data in the form
            $posQuery = \App\Models\FaskesPosition::where('faskes_id', $f->id);

            // desk values
            $f->desk_terampil = (int) $posQuery->sum('desk_terampil');
            $f->desk_ahli_pertama = (int) $posQuery->sum('desk_ahli_pertama');
            $f->desk_ahli_muda = (int) $posQuery->sum('desk_ahli_muda');
            $f->total_desk = $f->desk_terampil + $f->desk_ahli_pertama + $f->desk_ahli_muda;

            // aggregate calculation and existing columns from positions table
            $f->calc_pppk = (int) $posQuery->sum('calc_pppk');
            $f->calc_pns = (int) $posQuery->sum('calc_pns');
            $f->calc_total_asn = (int) $posQuery->sum('calc_total_asn');

            $f->existing_non_asn = (int) $posQuery->sum('existing_non_asn');
            $f->existing_terampil = (int) $posQuery->sum('existing_terampil');
            $f->existing_ahli_pertama = (int) $posQuery->sum('existing_ahli_pertama');
            $f->existing_ahli_muda = (int) $posQuery->sum('existing_ahli_muda');
        }

        return view('dashboard', compact('statuses', 'faskes'));
    }

    /**
     * Finalize a formasi (set to Tertutup and mark as finalized).
     */
    public function finalize(Request $request, $index)
    {
        $statuses = session('statuses', []);

        if (!isset($statuses[$index])) {
            abort(404);
        }

        // If already sent to Menpan, no changes allowed
        if (!empty($statuses[$index]['sent'])) {
            return back()->with('error', 'Data sudah terkirim ke Menpan, tidak bisa diubah lagi.');
        }

        $statuses[$index]['status'] = 'Tertutup';
        $statuses[$index]['cetak'] = 'Finalisasi Formasi';

        session(['statuses' => $statuses]);

        return back()->with('success', 'Berhasil melakukan finalisasi formasi.');
    }

    /**
     * Request reopening (set to Terbuka). BKD can request pembukaan kembali ke Kemenkes.
     */
    public function reopen(Request $request, $index)
    {
        $statuses = session('statuses', []);

        if (!isset($statuses[$index])) {
            abort(404);
        }

        if (!empty($statuses[$index]['sent'])) {
            return back()->with('error', 'Data sudah terkirim ke Menpan, tidak bisa dibuka kembali.');
        }

        $statuses[$index]['status'] = 'Terbuka';
        $statuses[$index]['cetak'] = 'Belum';

        session(['statuses' => $statuses]);

        return back()->with('success', 'Permintaan pembukaan formasi telah diproses (simulasi).');
    }

    /**
     * Send data to Menpan (final and locked).
     */
    public function sendToMenpan(Request $request, $index)
    {
        $statuses = session('statuses', []);

        if (!isset($statuses[$index])) {
            abort(404);
        }

        // Already sent
        if (!empty($statuses[$index]['sent'])) {
            return back()->with('error', 'Data sudah terkirim ke Menpan sebelumnya.');
        }

        // Only allow sending if it's finalized first
        if (($statuses[$index]['cetak'] ?? '') !== 'Finalisasi Formasi') {
            return back()->with('error', 'Formasi harus difinalisasi sebelum dikirim ke Menpan.');
        }

        $statuses[$index]['sent'] = true;
        $statuses[$index]['status'] = 'Tertutup';
        $statuses[$index]['cetak'] = 'Pengiriman data ke Menpan';

        session(['statuses' => $statuses]);

        return back()->with('success', 'Data berhasil dikirim ke Menpan dan bersifat final.');
    }

    /**
     * List halaman usulan formasi PPPK (demo session-based)
     */
    // removed usulanIndex (dashboard will show faskes table directly)

    /**
     * Show form to create/edit usulan
     */
    public function usulanCreate(Request $request, $id)
    {
        // load faskes from local DB
        $f = Faskes::findOrFail($id);

        // default desk kebutuhan and formasi
        $desk_kebutuhan = $f->desk_kebutuhan ?? ['terampil' => 0, 'ahli_pertama' => 0, 'ahli_muda' => 0];

        // Load positions from DB if present
        $posQuery = \App\Models\FaskesPosition::where('faskes_id', $f->id)->orderBy('id');
        $positions = $posQuery->get()->map(function($p){
            return [
                'nama' => $p->nama_jabatan,
                'desk' => ['terampil' => (int)$p->desk_terampil, 'ahli_pertama' => (int)$p->desk_ahli_pertama, 'ahli_muda' => (int)$p->desk_ahli_muda],
                'abk' => ['terampil' => (int)$p->abk_terampil, 'ahli_pertama' => (int)$p->abk_ahli_pertama, 'ahli_muda' => (int)$p->abk_ahli_muda],
                'calc' => ['pppk' => (int)$p->calc_pppk, 'pns' => (int)$p->calc_pns, 'total_asn' => (int)$p->calc_total_asn],
                'existing' => ['non_asn' => (int)$p->existing_non_asn, 'terampil' => (int)$p->existing_terampil, 'ahli_pertama' => (int)$p->existing_ahli_pertama, 'ahli_muda' => (int)$p->existing_ahli_muda],
            ];
        })->toArray();

        // compute aggregates from positions (so form matches dashboard)
        $aggregates = [
            'desk_terampil' => (int) $posQuery->sum('desk_terampil'),
            'desk_ahli_pertama' => (int) $posQuery->sum('desk_ahli_pertama'),
            'desk_ahli_muda' => (int) $posQuery->sum('desk_ahli_muda'),
            'total_desk' => (int) $posQuery->sum('desk_terampil') + (int) $posQuery->sum('desk_ahli_pertama') + (int) $posQuery->sum('desk_ahli_muda'),

            'calc_pppk' => (int) $posQuery->sum('calc_pppk'),
            'calc_pns' => (int) $posQuery->sum('calc_pns'),
            'calc_total_asn' => (int) $posQuery->sum('calc_total_asn'),

            'existing_non_asn' => (int) $posQuery->sum('existing_non_asn'),
            'existing_terampil' => (int) $posQuery->sum('existing_terampil'),
            'existing_ahli_pertama' => (int) $posQuery->sum('existing_ahli_pertama'),
            'existing_ahli_muda' => (int) $posQuery->sum('existing_ahli_muda'),
        ];


    // load latest existing submission for this faskes (if any)
    $latestSubmission = UsulanSubmission::where('faskes_id', $f->id)->latest()->first();
    // prefill values (we'll use these to populate inputs whether we're in edit mode or not)
    $prefillUsulan = $latestSubmission ? $latestSubmission->usulan : null;
    $prefillTotal = $latestSubmission ? ($latestSubmission->usulan_total ?? 0) : 0;

    // edit mode: when ?edit=1 is present we want to allow the user to edit the saved values
    // without treating the form as already-saved (no green highlight). If edit=1, keep
    // $prefillUsulan for defaults but set $existingSubmission to null so the view won't
    // mark fields as saved.
    $existingSubmission = null;
    if (!$request->query('edit')) {
        $existingSubmission = $latestSubmission;
    }

    // If DB has no positions, fall back to an empty array (view will render nothing)
    return view('usulan.form', [
        'faskesName' => $f->nama_faskes,
        'desk_kebutuhan' => $desk_kebutuhan,
        'faskes' => $f,
        'positions' => $positions,
        // existingUsulan controls the green saved-state; prefillUsulan provides defaults
        'existingUsulan' => $existingSubmission,
    'prefillUsulan' => $prefillUsulan,
    'prefillTotal' => $prefillTotal,
        'aggregates' => $aggregates,
    ]);
    }

    /**
     * Store usulan (session demo)
     */
    public function usulanStore(Request $request)
    {
        // Expect rows[] payload: each row contains usulan_terampil, usulan_ahli_pertama, usulan_ahli_muda and desk values
        $data = $request->validate([
            'faskes_id' => 'required|integer|exists:faskes,id',
            'rows' => 'required|array|min:1',
            'rows.*.usulan_terampil' => 'nullable|integer|min:0',
            'rows.*.usulan_ahli_pertama' => 'nullable|integer|min:0',
            'rows.*.usulan_ahli_muda' => 'nullable|integer|min:0',
            'rows.*.desk_terampil' => 'nullable|integer|min:0',
            'rows.*.desk_ahli_pertama' => 'nullable|integer|min:0',
            'rows.*.desk_ahli_muda' => 'nullable|integer|min:0',
            'rows.*.mhpk_terampil' => 'nullable|in:1,2,3,4,5',
            'rows.*.mhpk_ahli_pertama' => 'nullable|in:1,2,3,4,5',
            'rows.*.mhpk_ahli_muda' => 'nullable|in:1,2,3,4,5',
            'usulan_total' => 'required|integer|min:0',
        ]);

        $f = Faskes::findOrFail($data['faskes_id']);

        // validate per-row usulan does not exceed desk per row
        $totalTerampil = 0;
        $totalAhli1 = 0;
        $totalAhliMuda = 0;

        foreach ($data['rows'] as $i => $row) {
            $u_t = (int) ($row['usulan_terampil'] ?? 0);
            $u_a1 = (int) ($row['usulan_ahli_pertama'] ?? 0);
            $u_am = (int) ($row['usulan_ahli_muda'] ?? 0);

            $d_t = (int) ($row['desk_terampil'] ?? 0);
            $d_a1 = (int) ($row['desk_ahli_pertama'] ?? 0);
            $d_am = (int) ($row['desk_ahli_muda'] ?? 0);

            if ($u_t > $d_t || $u_a1 > $d_a1 || $u_am > $d_am) {
                return back()->with('error', "Jumlah usulan di baris " . ($i+1) . " melebihi Desk Kebutuhan.")->withInput();
            }

            $totalTerampil += $u_t;
            $totalAhli1 += $u_a1;
            $totalAhliMuda += $u_am;
        }

        $usulanSummary = [
            'terampil' => $totalTerampil,
            'ahli_pertama' => $totalAhli1,
            'ahli_muda' => $totalAhliMuda,
            'rows' => $data['rows'],
        ];

        $submission = UsulanSubmission::create([
            'faskes_id' => $data['faskes_id'],
            'usulan' => $usulanSummary,
            'usulan_total' => $data['usulan_total'],
            'status' => 'Tersimpan',
        ]);

    return redirect()->route('usulan.create', ['id' => $data['faskes_id']])->with('success', 'Usulan berhasil disimpan.');
    }
}