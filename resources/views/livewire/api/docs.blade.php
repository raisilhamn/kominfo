<div>
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">API Documentation</h1>
        <p class="text-sm text-gray-500 mt-1">REST API — Sanctum token authentication</p>
    </div>

    <div class="mb-6 rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
        <h2 class="text-sm font-semibold text-gray-900 mb-3">Authentication</h2>
        <p class="text-sm text-gray-600 mb-3">Add to every request:</p>
        <pre class="rounded-lg bg-gray-50 p-3 text-xs font-mono">Authorization: Bearer YOUR_TOKEN
Accept: application/json</pre>
        <p class="text-sm text-gray-600 mt-3">Generate tokens at <a href="{{ route('tokens.index') }}" wire:navigate class="text-indigo-600 hover:underline">API Tokens</a> page.</p>
    </div>

    @php
        $endpoints = [
            'Jabatan' => [
                ['POST', '/api/v1/jabatan', 'Create jabatan', '{"nama_jabatan":"Staff IT","gaji_pokok":3000000}'],
                ['GET', '/api/v1/jabatan', 'List all jabatan', ''],
                ['GET', '/api/v1/jabatan/{id}', 'Get single jabatan', ''],
                ['PUT', '/api/v1/jabatan/{id}', 'Update jabatan', '{"nama_jabatan":"Senior IT","gaji_pokok":5000000}'],
                ['DELETE', '/api/v1/jabatan/{id}', 'Delete jabatan', ''],
            ],
            'Pegawai' => [
                ['POST', '/api/v1/pegawai', 'Create pegawai', '{"nama":"John","gelar":"S1","id_jabatan":1}'],
                ['GET', '/api/v1/pegawai', 'List pegawai (sorted by gelar)', ''],
                ['GET', '/api/v1/pegawai/{id}', 'Get single pegawai', ''],
                ['PUT', '/api/v1/pegawai/{id}', 'Update pegawai', '{"nama":"John Doe","gelar":"S2","id_jabatan":2}'],
                ['DELETE', '/api/v1/pegawai/{id}', 'Delete pegawai', ''],
                ['GET', '/api/v1/pegawai/{id}/gaji?bulan=01&tahun=2025', 'Gaji rekap', ''],
            ],
            'Presensi' => [
                ['POST', '/api/v1/presensi', 'Create presensi', '{"id_pegawai":1,"tanggal":"2025-01-07","status_hadir":"hadir","jam_masuk":"08:00:00","jam_keluar":"18:00:00"}'],
                ['GET', '/api/v1/presensi', 'List all presensi', ''],
                ['GET', '/api/v1/presensi/{id}', 'Get single presensi', ''],
                ['PUT', '/api/v1/presensi/{id}', 'Update presensi', '{"status_hadir":"alpa"}'],
                ['DELETE', '/api/v1/presensi/{id}', 'Delete presensi', ''],
            ],
        ];
    @endphp

    @foreach($endpoints as $group => $items)
    <div class="mb-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-3">{{ $group }}</h2>
        <div class="space-y-3">
            @foreach($items as $item)
            <div class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm">
                <div class="flex items-center gap-2 mb-2">
                    <span class="rounded px-2 py-0.5 text-xs font-bold
                        {{ $item[0] === 'GET' ? 'bg-green-100 text-green-800' : '' }}
                        {{ $item[0] === 'POST' ? 'bg-blue-100 text-blue-800' : '' }}
                        {{ $item[0] === 'PUT' ? 'bg-orange-100 text-orange-800' : '' }}
                        {{ $item[0] === 'DELETE' ? 'bg-red-100 text-red-800' : '' }}">
                        {{ $item[0] }}
                    </span>
                    <code class="text-sm font-mono text-gray-900">{{ $item[1] }}</code>
                </div>
                <p class="text-sm text-gray-600 mb-1">{{ $item[2] }}</p>
                @if($item[3])
                <pre class="rounded-lg bg-gray-50 p-2 text-xs font-mono overflow-x-auto">{{ $item[3] }}</pre>
                @endif
            </div>
            @endforeach
        </div>
    </div>
    @endforeach
</div>
