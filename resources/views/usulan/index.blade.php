<x-layout>
    <x-slot:title>Daftar Usulan Formasi PPPK</x-slot:title>

    <div class="mb-4 flex justify-between items-center">
        <h2 class="text-lg font-semibold">Daftar Data Usulan</h2>
        <div class="flex space-x-2">
            <form method="GET" action="{{ route('usulan.index') }}">
                <input type="text" name="q" placeholder="Cari faskes..." class="border px-2 py-1 rounded text-sm">
                <button class="px-2 py-1 bg-gray-700 text-white rounded text-sm">Cari</button>
            </form>
            <a href="{{ route('usulan.create') }}" class="px-3 py-1 bg-blue-600 text-white rounded text-sm">Usulan Formasi PPPK</a>
        </div>
    </div>

    @if(session('success'))
        <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="mb-4 p-3 bg-red-100 text-red-800 rounded">{{ session('error') }}</div>
    @endif

    <div class="overflow-x-auto">
        <table class="min-w-full border border-gray-300 rounded-lg">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-4 py-2 text-left text-sm font-semibold">ID</th>
                    <th class="px-4 py-2 text-left text-sm font-semibold">Faskes</th>
                    <th class="px-4 py-2 text-left text-sm font-semibold">Desk Kebutuhan</th>
                    <th class="px-4 py-2 text-left text-sm font-semibold">Data Usulan Formasi PPPK</th>
                    <th class="px-4 py-2 text-left text-sm font-semibold">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @foreach($usulans as $u)
                    <tr>
                        <td class="px-4 py-2">{{ $u['id'] }}</td>
                        <td class="px-4 py-2">{{ $u['nama_faskes'] ?? ($u['faskes'] ?? '') }}</td>
                        <td class="px-4 py-2">{{ $u['desk_kebutuhan']['terampil'] ?? ($u['desk_kebutuhan'] ?? '') }}</td>
                        <td class="px-4 py-2">{{ $u['usulan_total'] ?? 0 }}</td>
                        <td class="px-4 py-2">{{ $u['status'] ?? '' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</x-layout>