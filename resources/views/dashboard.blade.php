<x-layout>
    <x-slot:title>Dashboard</x-slot:title>

    @if(session('success'))
        <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="mb-4 p-3 bg-red-100 text-red-800 rounded">{{ session('error') }}</div>
    @endif

    <div class="overflow-x-auto mb-6">
        <table class="min-w-full border border-gray-300 rounded-lg">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-4 py-2 text-left text-sm font-semibold text-gray-700">Nama Status</th>
                    <th class="px-4 py-2 text-left text-sm font-semibold text-gray-700">Status</th>
                    <th class="px-4 py-2 text-left text-sm font-semibold text-gray-700">Cetak</th>
                    <th class="px-4 py-2 text-left text-sm font-semibold text-gray-700">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @foreach($statuses as $i => $status)
                    <tr>
                        <td class="px-4 py-2 text-sm text-gray-800">{{ $status['nama'] }}</td>
                        <td class="px-4 py-2 text-sm">
                            @if(($status['status'] ?? '') === 'Terbuka')
                                <span class="px-2 py-1 rounded bg-green-100 text-green-700">Terbuka</span>
                                <span class="ml-2 text-gray-500 text-xs">BKD dapat melakukan pengusulan formasi</span>
                            @elseif(($status['status'] ?? '') === 'Tertutup')
                                <span class="px-2 py-1 rounded bg-red-100 text-red-700">Tertutup</span>
                                <span class="ml-2 text-gray-500 text-xs">BKD sudah melakukan finalisasi data</span>
                            @endif
                        </td>
                        <td class="px-4 py-2 text-sm text-gray-800">
                            {{-- Cetak column logic per requirements --}}
                            @if(!empty($status['sent']))
                                Pengiriman data ke Menpan
                            @else
                                @if(($status['status'] ?? '') === 'Terbuka')
                                    Dapat dicetak oleh Dinkes
                                @elseif(($status['status'] ?? '') === 'Tertutup')
                                    {{ $status['cetak'] ?? 'Belum' }}
                                @else
                                    Belum
                                @endif
                            @endif
                        </td>
                        <td class="px-4 py-2 text-sm">
                            {{-- Aksi buttons --}}
                            <div class="flex space-x-2">
                                @if(empty($status['sent']))
                                    @if(($status['status'] ?? '') === 'Terbuka')
                                        {{-- Allow BKD to propose formasi: no server action needed in this mockup --}}
                                        <span class="text-xs text-gray-600">BKD dapat mengusulkan</span>
                                        {{-- Show Finalize button to close proposals --}}
                                        <form method="POST" action="{{ route('dashboard.finalize', ['index' => $i]) }}">
                                            @csrf
                                            <button type="submit" class="px-2 py-1 bg-blue-600 text-white rounded text-xs">Finalisasi Formasi</button>
                                        </form>
                                    @elseif(($status['status'] ?? '') === 'Tertutup')
                                        {{-- If closed but not sent, allow reopen request and sending to Menpan after finalization --}}
                                        <form method="POST" action="{{ route('dashboard.reopen', ['index' => $i]) }}">
                                            @csrf
                                            <button type="submit" class="px-2 py-1 bg-yellow-500 text-white rounded text-xs">Minta Pembukaan</button>
                                        </form>

                                        {{-- If finalized, show button to send to Menpan --}}
                                        @if(($status['cetak'] ?? '') === 'Finalisasi Formasi')
                                            <form method="POST" action="{{ route('dashboard.send', ['index' => $i]) }}" onsubmit="return confirm('Kirim data ke Menpan? Proses ini bersifat final.')">
                                                @csrf
                                                <button type="submit" class="px-2 py-1 bg-green-600 text-white rounded text-xs">Pengiriman data ke Menpan</button>
                                            </form>
                                        @endif
                                    @endif
                                @else
                                    <span class="text-xs text-gray-500">Data sudah terkirim — final</span>
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    {{-- Daftar Data Usulan Formasi PPPK (diambil dari DB lokal 'faskes') --}}
    @if(isset($faskes) && $faskes->count() > 0)
        <h3 class="text-md font-semibold mb-2">Daftar Data Usulan Formasi PPPK</h3>
        <div class="overflow-x-auto mb-6">
            <table class="min-w-full border border-gray-300 rounded-lg table-auto">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-3 py-2 text-left text-sm font-semibold" rowspan="2">No</th>
                        <th class="px-3 py-2 text-left text-sm font-semibold" rowspan="2">Provinsi</th>
                        <th class="px-3 py-2 text-left text-sm font-semibold" rowspan="2">Kode Faskes</th>
                        <th class="px-3 py-2 text-left text-sm font-semibold" rowspan="2">Nama Faskes</th>
                        <th class="px-3 py-2 text-left text-sm font-semibold" rowspan="2">Tipe Faskes</th>
                        <th class="px-3 py-2 text-left text-sm font-semibold" rowspan="2">Aksi</th>
                        <th class="px-3 py-2 text-center text-sm font-semibold" colspan="4">Formasi</th>
                        <th class="px-3 py-2 text-center text-sm font-semibold" colspan="4">Desk Kebutuhan</th>
                        <th class="px-3 py-2 text-center text-sm font-semibold" colspan="3">Perhitungan</th>
                        <th class="px-3 py-2 text-center text-sm font-semibold" colspan="4">Eksisting</th>
                    </tr>
                    <tr class="bg-gray-100">
                        <th class="px-3 py-2 text-sm font-semibold">Terampil</th>
                        <th class="px-3 py-2 text-sm font-semibold">Ahli Pertama</th>
                        <th class="px-3 py-2 text-sm font-semibold">Ahli Muda</th>
                        <th class="px-3 py-2 text-sm font-semibold">Total</th>
                        <th class="px-3 py-2 text-sm font-semibold">Terampil</th>
                        <th class="px-3 py-2 text-sm font-semibold">Ahli Pertama</th>
                        <th class="px-3 py-2 text-sm font-semibold">Ahli Muda</th>
                        <th class="px-3 py-2 text-sm font-semibold">Total Desk</th>
                        <th class="px-3 py-2 text-sm font-semibold">PPPK</th>
                        <th class="px-3 py-2 text-sm font-semibold">PNS</th>
                        <th class="px-3 py-2 text-sm font-semibold">Total ASN</th>
                        <th class="px-3 py-2 text-sm font-semibold">Non ASN</th>
                        <th class="px-3 py-2 text-sm font-semibold">Terampil</th>
                        <th class="px-3 py-2 text-sm font-semibold">Ahli Pertama</th>
                        <th class="px-3 py-2 text-sm font-semibold">Ahli Muda</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($faskes as $idx => $u)
                        <tr class="bg-white">
                            <td class="px-3 py-2">{{ ($faskes->currentPage()-1) * $faskes->perPage() + $idx + 1 }}</td>
                            <td class="px-3 py-2">{{ $u->provinsi }}</td>
                            <td class="px-3 py-2">{{ $u->kode_faskes }}</td>
                            <td class="px-3 py-2">{{ $u->nama_faskes }}</td>
                            <td class="px-3 py-2">{{ $u->tipe_faskes }}</td>
                            <td class="px-3 py-2">
                                <a href="{{ route('usulan.create', ['id' => $u->id]) }}" class="w-full block text-center px-4 py-2 bg-yellow-500 hover:bg-yellow-600 text-white rounded-md text-sm font-medium shadow">Usulan Formasi PPPK</a>
                            </td>
                            <td class="px-3 py-2 text-center">{{ $u->formasi_terampil }}</td>
                            <td class="px-3 py-2 text-center">{{ $u->formasi_ahli_pertama }}</td>
                            <td class="px-3 py-2 text-center">{{ $u->formasi_ahli_muda }}</td>
                            <td class="px-3 py-2 text-center">{{ $u->total_formasi_pppk }}</td>
                            <td class="px-3 py-2 text-center">{{ $u->desk_terampil }}</td>
                            <td class="px-3 py-2 text-center">{{ $u->desk_ahli_pertama }}</td>
                            <td class="px-3 py-2 text-center">{{ $u->desk_ahli_muda }}</td>
                            <td class="px-3 py-2 text-center">{{ $u->total_desk }}</td>
                            <td class="px-3 py-2 text-center">{{ $u->calc_pppk }}</td>
                            <td class="px-3 py-2 text-center">{{ $u->calc_pns }}</td>
                            <td class="px-3 py-2 text-center">{{ $u->calc_total_asn }}</td>
                            <td class="px-3 py-2 text-center">{{ $u->existing_non_asn }}</td>
                            <td class="px-3 py-2 text-center">{{ $u->existing_terampil }}</td>
                            <td class="px-3 py-2 text-center">{{ $u->existing_ahli_pertama }}</td>
                            <td class="px-3 py-2 text-center">{{ $u->existing_ahli_muda }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
            <div class="mt-3">
                @include('pagination', ['paginator' => $faskes])
            </div>
    @endif
</x-layout>
