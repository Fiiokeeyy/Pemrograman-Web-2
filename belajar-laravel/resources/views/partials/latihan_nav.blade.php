<style>
    .latihan-nav-strip {
        background-color: #0f172a;
        color: #f8fafc;
        padding: 10px 16px;
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
        font-size: 13px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 10px;
        border-bottom: 2px solid #334155;
        margin-bottom: 20px;
    }
    .latihan-nav-brand {
        display: flex;
        align-items: center;
        gap: 8px;
        font-weight: 600;
        color: #38bdf8;
    }
    .latihan-nav-brand a {
        color: #38bdf8;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }
    .latihan-nav-brand a:hover {
        text-decoration: underline;
    }
    .latihan-nav-steps {
        display: flex;
        align-items: center;
        gap: 6px;
        flex-wrap: wrap;
    }
    .nav-step-pill {
        display: inline-flex;
        align-items: center;
        padding: 4px 10px;
        border-radius: 4px;
        font-size: 12px;
        text-decoration: none;
        color: #cbd5e1;
        background-color: #1e293b;
        border: 1px solid #334155;
        transition: all 0.15s ease;
    }
    .nav-step-pill:hover {
        background-color: #334155;
        color: #ffffff;
    }
    .nav-step-pill.active {
        background-color: #0284c7;
        color: #ffffff;
        font-weight: 600;
        border-color: #38bdf8;
    }
    .nav-step-sep {
        color: #64748b;
        font-size: 11px;
    }
    .latihan-nav-actions {
        display: flex;
        gap: 8px;
    }
    .btn-nav-act {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 4px;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        color: white;
        background-color: #2563eb;
    }
    .btn-nav-act:hover {
        background-color: #1d4ed8;
    }
</style>

<div class="latihan-nav-strip">
    <div class="latihan-nav-brand">
        <a href="{{ url('/') }}">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
            <span>Hub Utama SIAKAD</span>
        </a>
        <span style="color: #64748b;">|</span>
        <span style="color: #94a3b8; font-size: 12px;">Alur Latihan Praktik:</span>
    </div>

    <div class="latihan-nav-steps">
        <a href="{{ url('/biodata') }}" class="nav-step-pill {{ ($modulAktif ?? '') == '12' ? 'active' : '' }}">
            M12: Routing & Biodata
        </a>
        <span class="nav-step-sep">&rarr;</span>
        <a href="{{ url('/matakuliah') }}" class="nav-step-pill {{ ($modulAktif ?? '') == '13' ? 'active' : '' }}">
            M13: MVC Mata Kuliah
        </a>
        <span class="nav-step-sep">&rarr;</span>
        <a href="{{ url('/login') }}" class="nav-step-pill {{ ($modulAktif ?? '') == '14' ? 'active' : '' }}">
            M14: Auth & Role
        </a>
        <span class="nav-step-sep">&rarr;</span>
        <a href="{{ url('/client-mahasiswa') }}" class="nav-step-pill {{ ($modulAktif ?? '') == '15' ? 'active' : '' }}">
            M15: REST API Mahasiswa
        </a>
        <span class="nav-step-sep">&rarr;</span>
        <a href="{{ url('/uji-nilai') }}" class="nav-step-pill {{ ($modulAktif ?? '') == '16' ? 'active' : '' }}">
            M16: Testing & IPK
        </a>
        <span class="nav-step-sep">&rarr;</span>
        <a href="{{ url('/laporan') }}" class="nav-step-pill {{ ($modulAktif ?? '') == '17' ? 'active' : '' }}">
            M17: Laporan PDF & Excel
        </a>
    </div>

    @if(!empty($nextUrl))
    <div class="latihan-nav-actions">
        <a href="{{ url($nextUrl) }}" class="btn-nav-act">
            {{ $nextLabel ?? 'Lanjut ke Modul Selanjutnya' }} &rarr;
        </a>
    </div>
    @endif
</div>
