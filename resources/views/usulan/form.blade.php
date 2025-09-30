<x-layout>
    <x-slot:title>Form Usulan Formasi PPPK</x-slot:title>

    @php
        // Controller provides two things:
        // - $existingUsulan: when non-null we should render the green "saved" state
        // - $prefillUsulan: when present, use as default values for inputs (even in edit mode)
        $existingUsulan = $existingUsulan ?? null;
        $prefillUsulan = $prefillUsulan ?? null;
        $prefillTotal = $prefillTotal ?? 0;

        // Safe helpers for arrays
        $desk = $faskes->desk_kebutuhan ?? [];
        $abk = $faskes->formasi ?? [];
        $existing = $faskes->existing ?? ['terampil'=>0,'ahli_pertama'=>0,'ahli_muda'=>0,'total'=>0];
        // Edit mode is when controller intentionally set existingUsulan to null but prefill is present
        $isEditMode = is_null($existingUsulan) && !is_null($prefillUsulan);
    @endphp

    <div class="mb-4">
        <a href="{{ url('/') }}" class="inline-block mb-3 px-3 py-1 bg-red-500 text-white rounded">Kembali</a>
        <h1 class="text-2xl font-semibold">Usulan Formasi {{ $faskes->nama_faskes ?? $faskesName }}</h1>
        <div class="text-sm text-gray-600">Kode Faskes: {{ $faskes->kode_faskes ?? '-' }} &middot; Kepemilikan: {{ $faskes->tipe_faskes ?? '-' }}</div>
    </div>

    <form method="POST" action="{{ route('usulan.store') }}" class="space-y-4">
        @csrf
        <input type="hidden" name="faskes_id" value="{{ $faskes->id }}">

        <div class="grid grid-cols-3 gap-6">
            <!-- Left: Usulan inputs (gray when not saved, green when saved) -->
            <div class="col-span-3">
                @if($isEditMode)
                    <div class="mb-3 p-2 bg-yellow-50 border border-yellow-200 text-sm">Anda sedang melihat data yang belum disimpan. Lengkapi perubahan lalu tekan <strong>Simpan Usulan Formasi</strong> untuk menyimpan. <a href="?" class="underline">Kembali ke tampilan default</a></div>
                @endif
                @php $panelClass = $existingUsulan ? 'bg-green-50 border-green-300' : 'bg-gray-50 border-gray-200'; @endphp
                <div class="col-span-3">
                    <h2 class="font-medium mb-3">Usulan Formasi PPPK</h2>

                    <div class="overflow-x-auto">
                        <table class="w-full text-sm border-collapse">
                            <thead>
                                <tr class="bg-gray-100 text-left text-xs text-gray-700">
                                    <th class="p-2 border" rowspan="3">No</th>
                                    <th class="p-2 border" rowspan="3">Nama Jabatan</th>

                                    <th class="p-2 border text-center {{ $existingUsulan ? 'bg-green-300' : 'bg-gray-300' }}" colspan="7">Usulan Formasi PPPK</th>

                                    <th class="p-2 border text-center" colspan="3">Desk Kebutuhan</th>
                                    <th class="p-2 border text-center" rowspan="3">Total Desk</th>

                                    <th class="p-2 border text-center" colspan="3">Perhitungan Kebutuhan</th>

                                    <th class="p-2 border text-center" colspan="4">Eksisting 3 Jenjang/Seluruh</th>
                                </tr>

                                <tr class="bg-gray-100 text-left text-xs text-gray-700">
                                    <!-- group each jenjang into 2 columns -->
                                    <th class="p-2 border text-center {{ $existingUsulan ? 'bg-green-300' : 'bg-gray-300' }}" colspan="2">Terampil</th>
                                    <th class="p-2 border text-center {{ $existingUsulan ? 'bg-green-300' : 'bg-gray-300' }}" colspan="2">Ahli Pertama</th>
                                    <th class="p-2 border text-center {{ $existingUsulan ? 'bg-green-300' : 'bg-gray-300' }}" colspan="2">Ahli Muda</th>
                                    <th class="p-2 border text-center {{ $existingUsulan ? 'bg-green-300' : 'bg-gray-300' }}" rowspan="2">Total<br>Formasi PPPK</th>

                                    <th class="p-2 border text-center" rowspan="2">Terampil</th>
                                    <th class="p-2 border text-center" rowspan="2">Ahli Pertama</th>
                                    <th class="p-2 border text-center" rowspan="2">Ahli Muda</th>

                                    <th class="p-2 border text-center" rowspan="2">PPPK</th>
                                    <th class="p-2 border text-center" rowspan="2">PNS</th>
                                    <th class="p-2 border text-center" rowspan="2">Total ASN</th>

                                    <th class="p-2 border text-center" rowspan="2">Non ASN</th>
                                    <th class="p-2 border text-center" rowspan="2">Terampil</th>
                                    <th class="p-2 border text-center" rowspan="2">Ahli Pertama</th>
                                    <th class="p-2 border text-center" rowspan="2">Ahli Muda</th>
                                </tr>

                                <tr class="bg-gray-300 text-left text-xs text-gray-700">
                                    <!-- for each jenjang, show Usulan and MHPK -->
                                    <th class="p-2 border text-center {{ $existingUsulan ? 'bg-green-300' : '' }}">Usulan</th>
                                    <th class="p-2 border text-center {{ $existingUsulan ? 'bg-green-300' : '' }}">MHPK</th>

                                    <th class="p-2 border text-center {{ $existingUsulan ? 'bg-green-300' : '' }}">Usulan</th>
                                    <th class="p-2 border text-center {{ $existingUsulan ? 'bg-green-300' : '' }}">MHPK</th>

                                    <th class="p-2 border text-center {{ $existingUsulan ? 'bg-green-300' : '' }}">Usulan</th>
                                    <th class="p-2 border text-center {{ $existingUsulan ? 'bg-green-300' : '' }}">MHPK</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($positions as $i => $pos)
                                    <tr class="bg-white">
                                        <td class="p-2 border align-top text-sm">{{ $i + 1 }}</td>
                                        <td class="p-2 border align-top text-sm">{{ $pos['nama'] }}</td>
                                        <!-- Usulan Terampil (input) -->
                                        <td class="p-2 border text-center {{ $existingUsulan ? 'bg-green-300' : 'bg-gray-300' }}">
                                            <input type="number" name="rows[{{ $i }}][usulan_terampil]" value="{{ old('rows.'.$i.'.usulan_terampil', $prefillUsulan['rows'][$i]['usulan_terampil'] ?? ($existingUsulan->usulan['rows'][$i]['usulan_terampil'] ?? 0)) }}" min="0" max="{{ $pos['desk']['terampil'] ?? 0 }}" class="w-16 mx-auto usulan-input" data-row-index="{{ $i }}">
                                            <input type="hidden" name="rows[{{ $i }}][desk_terampil]" value="{{ $pos['desk']['terampil'] ?? 0 }}">
                                        </td>
                                        <!-- MHPK Terampil (select) -->
                                        <td class="p-2 border text-center {{ $existingUsulan ? 'bg-green-300' : 'bg-gray-300' }}">
                                            <select name="rows[{{ $i }}][mhpk_terampil]" class="w-20">
                                                <option value="">-</option>
                                                @for($y=1;$y<=5;$y++)
                                                    <option value="{{ $y }}" {{ (string)old('rows.'.$i.'.mhpk_terampil', $prefillUsulan['rows'][$i]['mhpk_terampil'] ?? ($existingUsulan->usulan['rows'][$i]['mhpk_terampil'] ?? '')) === (string)$y ? 'selected' : '' }}>{{ $y }} THN</option>
                                                @endfor
                                            </select>
                                        </td>

                                        <!-- Usulan Ahli Pertama -->
                                        <td class="p-2 border text-center {{ $existingUsulan ? 'bg-green-300' : 'bg-gray-300' }}">
                                            <input type="number" name="rows[{{ $i }}][usulan_ahli_pertama]" value="{{ old('rows.'.$i.'.usulan_ahli_pertama', $prefillUsulan['rows'][$i]['usulan_ahli_pertama'] ?? ($existingUsulan->usulan['rows'][$i]['usulan_ahli_pertama'] ?? 0)) }}" min="0" max="{{ $pos['desk']['ahli_pertama'] ?? 0 }}" class="w-16 mx-auto usulan-input" data-row-index="{{ $i }}">
                                            <input type="hidden" name="rows[{{ $i }}][desk_ahli_pertama]" value="{{ $pos['desk']['ahli_pertama'] ?? 0 }}">
                                        </td>
                                        <!-- MHPK Ahli Pertama -->
                                        <td class="p-2 border text-center {{ $existingUsulan ? 'bg-green-300' : 'bg-gray-300' }}">
                                            <select name="rows[{{ $i }}][mhpk_ahli_pertama]" class="w-20">
                                                <option value="">-</option>
                                                @for($y=1;$y<=5;$y++)
                                                    <option value="{{ $y }}" {{ (string)old('rows.'.$i.'.mhpk_ahli_pertama', $prefillUsulan['rows'][$i]['mhpk_ahli_pertama'] ?? ($existingUsulan->usulan['rows'][$i]['mhpk_ahli_pertama'] ?? '')) === (string)$y ? 'selected' : '' }}>{{ $y }} THN</option>
                                                @endfor
                                            </select>
                                        </td>

                                        <!-- Usulan Ahli Muda -->
                                        <td class="p-2 border text-center {{ $existingUsulan ? 'bg-green-300' : 'bg-gray-300' }}">
                                            <input type="number" name="rows[{{ $i }}][usulan_ahli_muda]" value="{{ old('rows.'.$i.'.usulan_ahli_muda', $prefillUsulan['rows'][$i]['usulan_ahli_muda'] ?? ($existingUsulan->usulan['rows'][$i]['usulan_ahli_muda'] ?? 0)) }}" min="0" max="{{ $pos['desk']['ahli_muda'] ?? 0 }}" class="w-16 mx-auto usulan-input" data-row-index="{{ $i }}">
                                            <input type="hidden" name="rows[{{ $i }}][desk_ahli_muda]" value="{{ $pos['desk']['ahli_muda'] ?? 0 }}">
                                        </td>
                                        <!-- MHPK Ahli Muda -->
                                        <td class="p-2 border text-center {{ $existingUsulan ? 'bg-green-300' : 'bg-gray-300' }}">
                                            <select name="rows[{{ $i }}][mhpk_ahli_muda]" class="w-20">
                                                <option value="">-</option>
                                                @for($y=1;$y<=5;$y++)
                                                    <option value="{{ $y }}" {{ (string)old('rows.'.$i.'.mhpk_ahli_muda', $prefillUsulan['rows'][$i]['mhpk_ahli_muda'] ?? ($existingUsulan->usulan['rows'][$i]['mhpk_ahli_muda'] ?? '')) === (string)$y ? 'selected' : '' }}>{{ $y }} THN</option>
                                                @endfor
                                            </select>
                                        </td>

                                        <!-- Total Formasi PPPK (sum of three usulan columns) -->
                                        <td class="p-2 border text-center {{ $existingUsulan ? 'bg-green-300' : 'bg-gray-300' }}">
                                            <input type="number" name="rows[{{ $i }}][row_total]" readonly value="{{ old('rows.'.$i.'.row_total', $prefillUsulan['rows'][$i]['row_total'] ?? ($existingUsulan->usulan['rows'][$i]['row_total'] ?? 0)) }}" class="w-20 row-total" data-row-index="{{ $i }}">
                                        </td>

                                        <!-- Desk Kebutuhan columns -->
                                        <td class="p-2 border text-center">{{ $pos['desk']['terampil'] ?? 0 }}</td>
                                        <td class="p-2 border text-center">{{ $pos['desk']['ahli_pertama'] ?? 0 }}</td>
                                        <td class="p-2 border text-center">{{ $pos['desk']['ahli_muda'] ?? 0 }}</td>

                                        <!-- Total Desk -->
                                        <td class="p-2 border text-center">{{ ($pos['desk']['terampil'] ?? 0) + ($pos['desk']['ahli_pertama'] ?? 0) + ($pos['desk']['ahli_muda'] ?? 0) }}</td>

                                        <!-- Perhitungan Kebutuhan -->
                                        <td class="p-2 border text-center calc-pppk">{{ $pos['calc']['pppk'] ?? 0 }}</td>
                                        <td class="p-2 border text-center calc-pns">{{ $pos['calc']['pns'] ?? 0 }}</td>
                                        <td class="p-2 border text-center calc-asn">{{ $pos['calc']['total_asn'] ?? 0 }}</td>

                                        <!-- Eksisting columns -->
                                        <td class="p-2 border text-center existing-non">{{ $pos['existing']['non_asn'] ?? 0 }}</td>
                                        <td class="p-2 border text-center existing-terampil">{{ $pos['existing']['terampil'] ?? 0 }}</td>
                                        <td class="p-2 border text-center existing-ahli1">{{ $pos['existing']['ahli_pertama'] ?? 0 }}</td>
                                        <td class="p-2 border text-center existing-ahlimuda">{{ $pos['existing']['ahli_muda'] ?? 0 }}</td>
                                    </tr>
                                @endforeach

                                <!-- Totals row (sum of all position rows) -->
                                <tr class="bg-gray-50 font-semibold">
                                    <td class="p-2 border {{ $existingUsulan ? 'bg-gray-100' : '' }}" colspan="2">Total</td>
                                    <td class="p-2 border text-center {{ $existingUsulan ? 'bg-green-300' : '' }}" id="total_usulan_terampil">0</td>
                                    <td class="p-2 border text-center {{ $existingUsulan ? 'bg-green-300' : '' }}">&nbsp;</td>
                                    <td class="p-2 border text-center {{ $existingUsulan ? 'bg-green-300' : '' }}" id="total_usulan_ahli1">0</td>
                                    <td class="p-2 border text-center {{ $existingUsulan ? 'bg-green-300' : '' }}">&nbsp;</td>
                                    <td class="p-2 border text-center {{ $existingUsulan ? 'bg-green-300' : '' }}" id="total_usulan_ahlimuda">0</td>
                                    <td class="p-2 border text-center {{ $existingUsulan ? 'bg-green-300' : '' }}">&nbsp;</td>
                                    <td class="p-2 border text-center {{ $existingUsulan ? 'bg-green-300' : '' }}" id="total_formasi_pppk">0</td>

                                    <td class="p-2 border text-center" id="total_desk_terampil">0</td>
                                    <td class="p-2 border text-center" id="total_desk_ahli1">0</td>
                                    <td class="p-2 border text-center" id="total_desk_ahlimuda">0</td>
                                    <td class="p-2 border text-center" id="total_total_desk">0</td>

                                    <td class="p-2 border text-center" id="total_calc_pppk">0</td>
                                    <td class="p-2 border text-center" id="total_calc_pns">0</td>
                                    <td class="p-2 border text-center" id="total_calc_asn">0</td>

                                    <td class="p-2 border text-center" id="total_existing_nonasn">0</td>
                                    <td class="p-2 border text-center" id="total_existing_terampil">0</td>
                                    <td class="p-2 border text-center" id="total_existing_ahli1">0</td>
                                    <td class="p-2 border text-center" id="total_existing_ahlimuda">0</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4 p-3 bg-gray-100 border border-gray-300 rounded text-sm text-gray-700">
                        <p><strong>Petunjuk:</strong></p>
                        <ul class="list-disc list-inside">
                            <li>Isi formasi sesuai kebutuhan riil pada faskes Anda.</li>
                            <li>Pastikan jumlah total formasi tidak melebihi kuota yang tersedia.</li>
                            <li>Setelah menekan tombol <em>Simpan Usulan Formasi</em>, data akan disimpan ke sistem.</li>
                        </ul>
                    </div>
<!-- Hidden field untuk total formasi -->
<input type="hidden" name="usulan_total" id="usulan_total" value="0">

                    <div class="mt-4 grid grid-cols-3 gap-4 items-end">
                        <div></div>
                        <div></div>
                        <div class="text-right">
                            <button type="submit" class="px-3 py-1 bg-green-600 text-white rounded">Simpan Usulan Formasi</button>
                        </div>
                    </div>
                </div>
            </div>

            
        </div>
    </form>

    @if($errors->any())
        <div class="mt-4 p-3 bg-red-100 text-red-800 rounded">
            <ul class="list-disc pl-5">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <script>
        // compute per-column totals and per-row totals
        function computeTotals() {
            let totalTerampil = 0;
            let totalAhli1 = 0;
            let totalAhliMuda = 0;
            let totalFormasi = 0;

            let totalDeskTerampil = 0;
            let totalDeskAhli1 = 0;
            let totalDeskAhliMuda = 0;
            let totalDeskAll = 0;

            let totalCalcPppk = 0;
            let totalCalcPns = 0;
            let totalCalcAsn = 0;

            let totalExistingNon = 0;
            let totalExistingTerampil = 0;
            let totalExistingAhli1 = 0;
            let totalExistingAhliMuda = 0;

            // iterate rows (table body rows only)
            document.querySelectorAll('table tbody tr').forEach(function(row){
                const idxInput = row.querySelector('input[data-row-index]');
                if (!idxInput) return;
                const idx = idxInput.getAttribute('data-row-index');

                const tEl = row.querySelector('input[name="rows['+idx+'][usulan_terampil]"]');
                const a1El = row.querySelector('input[name="rows['+idx+'][usulan_ahli_pertama]"]');
                const a2El = row.querySelector('input[name="rows['+idx+'][usulan_ahli_muda]"]');

                const dTEl = row.querySelector('input[name="rows['+idx+'][desk_terampil]"]');
                const dA1El = row.querySelector('input[name="rows['+idx+'][desk_ahli_pertama]"]');
                const dA2El = row.querySelector('input[name="rows['+idx+'][desk_ahli_muda]"]');

                const calcPppkEl = row.querySelector('.calc-pppk');
                const calcPnsEl = row.querySelector('.calc-pns');
                const calcAsnEl = row.querySelector('.calc-asn');

                const existingNonEl = row.querySelector('.existing-non');
                const existingTerampilEl = row.querySelector('.existing-terampil');
                const existingAhli1El = row.querySelector('.existing-ahli1');
                const existingAhliMudaEl = row.querySelector('.existing-ahlimuda');

                const t = tEl ? parseInt(tEl.value || 0) : 0;
                const a1 = a1El ? parseInt(a1El.value || 0) : 0;
                const a2 = a2El ? parseInt(a2El.value || 0) : 0;

                const dT = dTEl ? parseInt(dTEl.value || 0) : 0;
                const dA1 = dA1El ? parseInt(dA1El.value || 0) : 0;
                const dA2 = dA2El ? parseInt(dA2El.value || 0) : 0;

                // enforce max
                if (tEl && dTEl && t > dT) tEl.value = dT;
                if (a1El && dA1El && a1 > dA1) a1El.value = dA1;
                if (a2El && dA2El && a2 > dA2) a2El.value = dA2;

                const rowTotalEl = row.querySelector('.row-total');
                const rowTotal = (parseInt(tEl ? tEl.value : 0) || 0) + (parseInt(a1El ? a1El.value : 0) || 0) + (parseInt(a2El ? a2El.value : 0) || 0);
                if (rowTotalEl) rowTotalEl.value = rowTotal;

                totalTerampil += parseInt(tEl ? tEl.value || 0 : 0);
                totalAhli1 += parseInt(a1El ? a1El.value || 0 : 0);
                totalAhliMuda += parseInt(a2El ? a2El.value || 0 : 0);
                totalFormasi += rowTotal;

                totalDeskTerampil += dT;
                totalDeskAhli1 += dA1;
                totalDeskAhliMuda += dA2;
                totalDeskAll += (dT + dA1 + dA2);

                // parse calc and existing columns when available
                if (calcPppkEl) totalCalcPppk += parseInt(calcPppkEl.textContent || 0) || 0;
                if (calcPnsEl) totalCalcPns += parseInt(calcPnsEl.textContent || 0) || 0;
                if (calcAsnEl) totalCalcAsn += parseInt(calcAsnEl.textContent || 0) || 0;

                if (existingNonEl) totalExistingNon += parseInt(existingNonEl.textContent || 0) || 0;
                if (existingTerampilEl) totalExistingTerampil += parseInt(existingTerampilEl.textContent || 0) || 0;
                if (existingAhli1El) totalExistingAhli1 += parseInt(existingAhli1El.textContent || 0) || 0;
                if (existingAhliMudaEl) totalExistingAhliMuda += parseInt(existingAhliMudaEl.textContent || 0) || 0;
            });

            // write totals into totals row
            document.getElementById('total_usulan_terampil').textContent = totalTerampil;
            document.getElementById('total_usulan_ahli1').textContent = totalAhli1;
            document.getElementById('total_usulan_ahlimuda').textContent = totalAhliMuda;
            document.getElementById('total_formasi_pppk').textContent = totalFormasi;

            document.getElementById('total_desk_terampil').textContent = totalDeskTerampil;
            document.getElementById('total_desk_ahli1').textContent = totalDeskAhli1;
            document.getElementById('total_desk_ahlimuda').textContent = totalDeskAhliMuda;
            document.getElementById('total_total_desk').textContent = totalDeskAll;

            document.getElementById('total_calc_pppk').textContent = totalCalcPppk;
            document.getElementById('total_calc_pns').textContent = totalCalcPns;
            document.getElementById('total_calc_asn').textContent = totalCalcAsn;

            document.getElementById('total_existing_nonasn').textContent = totalExistingNon;
            document.getElementById('total_existing_terampil').textContent = totalExistingTerampil;
            document.getElementById('total_existing_ahli1').textContent = totalExistingAhli1;
            document.getElementById('total_existing_ahlimuda').textContent = totalExistingAhliMuda;

            // set hidden grand total field if present
            const grand = document.getElementById('usulan_total');
            if (grand) grand.value = totalFormasi;
        }

        // attach listeners to inputs
        document.querySelectorAll('.usulan-input').forEach(function(el){
            el.addEventListener('input', function(){ computeTotals(); });
        });

        window.addEventListener('load', function(){ computeTotals(); });
    </script>

</x-layout>