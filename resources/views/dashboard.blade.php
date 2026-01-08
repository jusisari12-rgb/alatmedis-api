<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard - Daftar Alat Medis') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    @if(session('success'))
                        <div class="mb-4 text-green-600">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="mb-4">
                        <a href="{{ route('alat-medis.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            Tambah Alat Medis
                        </a>
                    </div>

                    <table class="min-w-full bg-white border border-gray-300">
                        <thead class="bg-gray-800 text-white">
                            <tr>
                                <th class="w-1/5 text-left py-3 px-4 uppercase font-semibold text-sm border-b">Nama Alat</th>
                                <th class="w-1/5 text-left py-3 px-4 uppercase font-semibold text-sm border-b">Merk</th>
                                <th class="w-1/5 text-left py-3 px-4 uppercase font-semibold text-sm border-b">Tahun</th>
                                <th class="w-1/5 text-left py-3 px-4 uppercase font-semibold text-sm border-b">Kondisi</th>
                                <th class="w-1/5 text-left py-3 px-4 uppercase font-semibold text-sm border-b">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="text-gray-700">
                            @forelse($alatMedis as $alat)
                                <tr class="border-b">
                                    <td class="w-1/5 text-left py-3 px-4">{{ $alat->nama_alat }}</td>
                                    <td class="w-1/5 text-left py-3 px-4">{{ $alat->merk }}</td>
                                    <td class="w-1/5 text-left py-3 px-4">{{ $alat->tahun }}</td>
                                    <td class="w-1/5 text-left py-3 px-4">{{ $alat->kondisi }}</td>
                                    <td class="w-1/5 text-left py-3 px-4">
                                        <a href="{{ route('alat-medis.edit', $alat->id) }}" class="text-blue-500 hover:text-blue-700">Edit</a>
                                        <form action="{{ route('alat-medis.destroy', $alat->id) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-500 hover:text-red-700 ml-2" onclick="return confirm('Apakah Anda yakin ingin menghapus?')">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-3 px-4 border-b">Tidak ada data alat medis.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
