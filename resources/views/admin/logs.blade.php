@extends('layouts.app')

@section('title', 'Log Aktivitas Login & Logout - Admin Kecamatan Bekasi Utara')

@section('content')
<section class="section">
    <div class="section-head">
        <div>
            <h2 style="display:flex;align-items:center;gap:8px">
                <x-icon name="shield" size="22" /> Log Aktivitas Login &amp; Logout
            </h2>
            <p>Rekam jejak akses masuk, keluar, sesi berakhir, dan percobaan login gagal pada portal.</p>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="btn-secondary">← Dashboard</a>
    </div>

    <div class="card">
        {{-- Filter Pencarian --}}
        <form method="GET" action="{{ route('logs.index') }}" style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:18px;align-items:center">
            <input type="text" name="q" value="{{ $q }}" class="form-control" style="max-width:260px" placeholder="Cari nama, NIK/Email, atau IP...">

            <select name="action" class="form-control" style="width:auto">
                <option value="">Semua Aktivitas</option>
                <option value="login" {{ $action === 'login' ? 'selected' : '' }}>Login Berhasil</option>
                <option value="logout" {{ $action === 'logout' ? 'selected' : '' }}>Logout Manual</option>
                <option value="timeout" {{ $action === 'timeout' ? 'selected' : '' }}>Auto-Timeout</option>
                <option value="failed" {{ $action === 'failed' ? 'selected' : '' }}>Gagal Login</option>
            </select>

            <select name="role" class="form-control" style="width:auto">
                <option value="">Semua Role</option>
                <option value="user" {{ $role === 'user' ? 'selected' : '' }}>Warga (User)</option>
                <option value="admin" {{ $role === 'admin' ? 'selected' : '' }}>Admin</option>
            </select>

            <button type="submit" class="btn-secondary">Filter</button>
            @if($q || $action || $role)
                <a href="{{ route('logs.index') }}" class="btn-secondary">Reset</a>
            @endif
        </form>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Waktu</th>
                        <th>Pengguna &amp; Identitas</th>
                        <th>Role</th>
                        <th>Aktivitas</th>
                        <th>Metode</th>
                        <th>IP &amp; Perangkat</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                        @php
                            $actBg = match($log->action) {
                                'login' => 'var(--green-bg)',
                                'logout' => 'var(--sky)',
                                'timeout' => 'var(--amber-bg)',
                                'failed' => 'var(--red-bg)',
                                default => '#f1f5f9',
                            };
                            $actCol = match($log->action) {
                                'login' => 'var(--green)',
                                'logout' => 'var(--blue2)',
                                'timeout' => 'var(--amber)',
                                'failed' => 'var(--red)',
                                default => 'var(--muted)',
                            };
                            $actLabel = match($log->action) {
                                'login' => 'LOGIN',
                                'logout' => 'LOGOUT',
                                'timeout' => 'TIMEOUT',
                                'failed' => 'GAGAL LOGIN',
                                default => strtoupper($log->action),
                            };
                        @endphp
                        <tr>
                            <td style="white-space:nowrap">
                                <strong style="color:var(--blue)">{{ $log->created_at->format('d M Y') }}</strong><br>
                                <small style="color:var(--muted)">{{ $log->created_at->format('H:i:s') }} WIB</small>
                            </td>
                            <td>
                                <strong>{{ $log->user_name }}</strong><br>
                                <small style="color:var(--blue2);font-weight:600">{{ $log->user_identifier }}</small>
                            </td>
                            <td>
                                <span class="role-badge {{ $log->role === 'admin' ? 'role-admin' : 'role-user' }}">
                                    {{ $log->role === 'admin' ? 'Admin' : ($log->role === 'user' ? 'Warga' : 'Lainnya') }}
                                </span>
                            </td>
                            <td>
                                <span class="tag" style="background:{{ $actBg }};color:{{ $actCol }}">
                                    {{ $actLabel }}
                                </span>
                            </td>
                            <td><span class="tag">{{ $log->method }}</span></td>
                            <td style="max-width:240px">
                                <strong style="font-size:12.5px;color:var(--ink)">{{ $log->ip_address ?? '-' }}</strong><br>
                                <small style="color:var(--muted);display:block;white-space:nowrap;overflow:hidden;text-overflow:ellipsis" title="{{ $log->user_agent }}">
                                    {{ $log->user_agent ?: '-' }}
                                </small>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align:center;color:var(--muted);padding:26px">
                                Belum ada catatan aktivitas login atau logout.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination Sederhana Pure CSS --}}
        @if($logs->hasPages())
            <div style="display:flex;justify-content:space-between;align-items:center;margin-top:18px;padding-top:14px;border-top:1px solid var(--line);flex-wrap:wrap;gap:10px;font-size:13px">
                <span style="color:var(--muted)">
                    Halaman <strong>{{ $logs->currentPage() }}</strong> dari <strong>{{ $logs->lastPage() }}</strong> (Total {{ $logs->total() }} log)
                </span>
                <div style="display:flex;gap:8px">
                    @if($logs->onFirstPage())
                        <span class="btn-secondary" style="opacity:.45;cursor:not-allowed">← Sebelumnya</span>
                    @else
                        <a href="{{ $logs->previousPageUrl() }}" class="btn-secondary">← Sebelumnya</a>
                    @endif

                    @if($logs->hasMorePages())
                        <a href="{{ $logs->nextPageUrl() }}" class="btn-secondary">Berikutnya →</a>
                    @else
                        <span class="btn-secondary" style="opacity:.45;cursor:not-allowed">Berikutnya →</span>
                    @endif
                </div>
            </div>
        @endif
    </div>
</section>
@endsection