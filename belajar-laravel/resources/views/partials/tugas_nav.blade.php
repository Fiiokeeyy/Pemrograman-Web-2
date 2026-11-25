<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

    .tugas-master-header {
        font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        background-color: #0f172a;
        border-bottom: 1px solid #1e293b;
        color: #f8fafc;
        padding: 0 20px;
        position: sticky;
        top: 0;
        z-index: 9999;
    }
    .tugas-header-inner {
        max-width: 1200px;
        margin: 0 auto;
        display: flex;
        justify-content: space-between;
        align-items: center;
        height: 56px;
    }
    .tugas-brand {
        display: flex;
        align-items: center;
        gap: 10px;
        font-weight: 700;
        font-size: 14px;
        letter-spacing: -0.01em;
        color: #ffffff;
        text-decoration: none;
    }
    .tugas-brand-badge {
        background-color: #2563eb;
        color: #ffffff;
        font-size: 11px;
        font-weight: 700;
        padding: 2px 8px;
        border-radius: 4px;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }
    .tugas-nav-menu {
        display: flex;
        align-items: center;
        gap: 6px;
        list-style: none;
        margin: 0;
        padding: 0;
    }
    .tugas-nav-link {
        font-size: 13px;
        font-weight: 500;
        color: #94a3b8;
        text-decoration: none;
        padding: 6px 12px;
        border-radius: 6px;
        transition: all 0.15s ease;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .tugas-nav-link:hover {
        color: #ffffff;
        background-color: #1e293b;
    }
    .tugas-nav-link.active {
        color: #ffffff;
        background-color: #1e293b;
        font-weight: 600;
        border-bottom: 2px solid #38bdf8;
        border-radius: 6px 6px 0 0;
    }
    .tugas-user-badge {
        font-size: 12px;
        color: #cbd5e1;
        background-color: #1e293b;
        border: 1px solid #334155;
        padding: 4px 10px;
        border-radius: 4px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    @media (max-width: 768px) {
        .tugas-header-inner {
            flex-direction: column;
            height: auto;
            padding: 10px 0;
            gap: 10px;
        }
        .tugas-nav-menu {
            flex-wrap: wrap;
            justify-content: center;
        }
    }
</style>

<header class="tugas-master-header">
    <div class="tugas-header-inner">
        <a href="{{ url('/') }}" class="tugas-brand">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1-2.5-2.5Z"/><path d="M6 6h10"/><path d="M6 10h10"/></svg>
            <span>PORTAL TUGAS MANDIRI</span>
            <span class="tugas-brand-badge">PEMWEB 2</span>
        </a>

        <nav>
            <ul class="tugas-nav-menu">
                <li>
                    <a href="{{ url('/') }}" class="tugas-nav-link {{ ($tugasAktif ?? '') == 'hub' ? 'active' : '' }}">
                        Beranda Hub
                    </a>
                </li>
                <li>
                    <a href="{{ url('/klinik') }}" class="tugas-nav-link {{ ($tugasAktif ?? '') == 'klinik' ? 'active' : '' }}">
                        M12: Klinik Kampus
                    </a>
                </li>
                <li>
                    <a href="{{ url('/laboratorium') }}" class="tugas-nav-link {{ ($tugasAktif ?? '') == 'lab' ? 'active' : '' }}">
                        M13: Inventaris Lab
                    </a>
                </li>
                <li>
                    <a href="{{ url('/perpus/katalog-api') }}" class="tugas-nav-link {{ ($tugasAktif ?? '') == 'perpus-katalog' ? 'active' : '' }}">
                        M14-16: E-Perpus (SPA API)
                    </a>
                </li>
                <li>
                    <a href="{{ url('/perpus/login') }}" class="tugas-nav-link {{ ($tugasAktif ?? '') == 'perpus-auth' ? 'active' : '' }}">
                        Login Role Perpus
                    </a>
                </li>
            </ul>
        </nav>

        <div class="tugas-user-badge">
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="7" r="4"/><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/></svg>
            <span>Aufa Wafi D. (231011401814)</span>
        </div>
    </div>
</header>
