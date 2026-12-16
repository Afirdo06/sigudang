<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Kelola Hak Akses</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }
        body { font-family: 'DM Sans', sans-serif; background: #F1F5F9; color: #1A1C1E; margin: 0; padding: 0; }
        body.modal-open { overflow: hidden; }

        .header { background: #0f2942; color: white; padding: 0.9rem 2rem; display: flex; justify-content: space-between; align-items: center; position: sticky; top: 0; z-index: 100; box-shadow: 0 2px 8px rgba(0,0,0,0.12); }
        .header-title { display: flex; align-items: center; gap: 15px; }
        .header-title img { width: 40px; border-radius: 8px; }
        .header-title h3 { margin: 0; font-size: 18px; }
        .header-user { display: flex; align-items: center; gap: 20px; }
        .btn-logout { background: #EF4444; color: white; border: none; padding: 8px 16px; border-radius: 6px; cursor: pointer; font-weight: bold; font-family: inherit; }
        .btn-back { background: #3b82f6; color: white; border: none; padding: 8px 16px; border-radius: 6px; cursor: pointer; font-weight: bold; text-decoration: none; font-size: 14px; }
        .btn-primary { background: #10b981; color: white; border: none; padding: 10px 20px; border-radius: 6px; cursor: pointer; font-weight: bold; font-family: inherit; font-size: 14px; }
        
        .container { max-width: 1280px; margin: 1.5rem auto; padding: 0 1.5rem; }
        .card { background: white; border-radius: 12px; padding: 24px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); border: 1px solid #E2E8F0; display: flex; flex-direction: column; }
        .card-header-flex { display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; flex-wrap: wrap; gap: 12px; }
        .card-title { font-size: 22px; font-weight: 700; color: #0f2942; }

        /* Filter, Search & Sort Toolbar */
        .filter-toolbar {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            align-items: center;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 12px 14px;
            margin-bottom: 14px;
        }
        .search-box {
            position: relative;
            flex: 1;
            min-width: 240px;
        }
        .search-box input {
            width: 100%;
            padding: 9px 12px 9px 36px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-family: inherit;
            font-size: 13.5px;
            background: white;
            color: #1A1C1E;
            outline: none;
            transition: all 0.15s;
        }
        .search-box input:focus { border-color: #3b82f6; box-shadow: 0 0 0 3px rgba(59,130,246,0.12); }
        .search-box .search-icon {
            position: absolute;
            left: 11px;
            top: 50%;
            transform: translateY(-50%);
            color: #64748b;
            pointer-events: none;
            font-size: 14px;
        }
        .toolbar-select {
            padding: 9px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-family: inherit;
            font-size: 13.5px;
            background: white;
            color: #1A1C1E;
            outline: none;
            cursor: pointer;
            transition: all 0.15s;
        }
        .toolbar-select:focus { border-color: #3b82f6; box-shadow: 0 0 0 3px rgba(59,130,246,0.12); }
        .btn-reset-filter {
            background: #e2e8f0;
            color: #475569;
            border: none;
            padding: 9px 14px;
            border-radius: 8px;
            font-family: inherit;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.15s;
            display: none;
        }
        .btn-reset-filter:hover { background: #cbd5e1; color: #0f2942; }
        .toolbar-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 13px;
            color: #64748b;
            margin-bottom: 10px;
            padding: 0 2px;
        }

        /* Sticky Table & Scrollbar Container */
        .table-scroll-wrapper {
            max-height: calc(100vh - 295px);
            overflow: auto;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            position: relative;
            background: white;
        }
        .table-scroll-wrapper::-webkit-scrollbar { width: 10px; height: 12px; }
        .table-scroll-wrapper::-webkit-scrollbar-track { background: #f1f5f9; border-radius: 6px; }
        .table-scroll-wrapper::-webkit-scrollbar-thumb { background: #94a3b8; border-radius: 6px; border: 2px solid #f1f5f9; }
        .table-scroll-wrapper::-webkit-scrollbar-thumb:hover { background: #64748b; }

        table.access-table { width: 100%; border-collapse: separate; border-spacing: 0; margin: 0; }
        table.access-table th, table.access-table td { padding: 14px 16px; text-align: left; border-bottom: 1px solid #e2e8f0; vertical-align: middle; }
        
        /* Sticky Header (ikut turun saat di-scroll) */
        table.access-table thead th {
            position: sticky;
            top: 0;
            z-index: 20;
            background: #f8fafc;
            font-weight: 700;
            color: #475569;
            text-transform: uppercase;
            font-size: 12.5px;
            border-bottom: 2px solid #cbd5e1;
            white-space: nowrap;
            cursor: pointer;
            user-select: none;
            transition: background 0.15s;
        }
        table.access-table thead th:hover { background: #eff6ff; color: #0f2942; }
        table.access-table thead th.active-sort { background: #eff6ff; color: #1d4ed8; }
        .sort-indicator { display: inline-block; margin-left: 4px; font-size: 11px; color: #94a3b8; }
        table.access-table thead th.active-sort .sort-indicator { color: #1d4ed8; font-weight: 800; }

        /* Sticky First Column (Pengguna) saat scroll kiri-kanan */
        table.access-table thead th:first-child {
            position: sticky;
            left: 0;
            z-index: 30;
            background: #f8fafc;
            border-right: 1px solid #e2e8f0;
            min-width: 280px;
        }
        table.access-table thead th:first-child:hover { background: #eff6ff; }
        table.access-table tbody td:first-child {
            position: sticky;
            left: 0;
            z-index: 10;
            background: #ffffff;
            border-right: 1px solid #e2e8f0;
            min-width: 280px;
        }
        table.access-table tbody tr:hover td { background: #f8fafc; }
        table.access-table tbody tr:hover td:first-child { background: #f8fafc; }

        .user-info { display: flex; flex-direction: column; gap: 3px; }
        .user-top-row { display: flex; align-items: center; justify-content: space-between; gap: 8px; }
        .user-name-wrap { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
        .user-name { font-weight: 700; color: #0f2942; font-size: 15px; }
        .user-dept { font-size: 13px; font-weight: 600; color: #334155; display: flex; align-items: center; gap: 5px; }
        .user-email { font-size: 12.5px; color: #64748b; }
        .user-role { font-size: 11px; font-weight: 700; background: #e2e8f0; color: #475569; padding: 2px 8px; border-radius: 12px; width: fit-content; }
        .btn-edit-user { background: #eff6ff; color: #2563eb; border: 1px solid #bfdbfe; padding: 4px 10px; border-radius: 6px; cursor: pointer; font-size: 12px; font-weight: 600; transition: all 0.15s; white-space: nowrap; }
        .btn-edit-user:hover { background: #dbeafe; border-color: #93c5fd; }

        /* Toggle Switch CSS */
        .switch { position: relative; display: inline-block; width: 46px; height: 24px; }
        .switch input { opacity: 0; width: 0; height: 0; }
        .slider { position: absolute; cursor: pointer; top: 0; left: 0; right: 0; bottom: 0; background-color: #cbd5e1; transition: .3s; border-radius: 24px; }
        .slider:before { position: absolute; content: ""; height: 18px; width: 18px; left: 3px; bottom: 3px; background-color: white; transition: .3s; border-radius: 50%; box-shadow: 0 2px 4px rgba(0,0,0,0.2); }
        input:checked + .slider { background-color: #10b981; }
        input:checked + .slider:before { transform: translateX(22px); }

        .toast-container { position: fixed; bottom: 20px; right: 20px; z-index: 1100; }
        .toast { background: #10b981; color: white; padding: 15px 20px; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.15); margin-top: 10px; font-weight: 500; transform: translateX(120%); transition: transform 0.3s ease-out; }
        .toast.show { transform: translateX(0); }

        /* Modal CSS - Fixed Inner Scrolling */
        .modal-overlay {
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(15, 41, 66, 0.55);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 999;
            padding: 20px;
            overscroll-behavior: contain;
        }
        .modal {
            background: white;
            border-radius: 12px;
            width: 100%;
            max-width: 520px;
            max-height: 88vh;
            display: flex;
            flex-direction: column;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
            overflow: hidden;
        }
        .modal-header {
            padding: 20px 26px 16px;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-shrink: 0;
        }
        .modal-title { font-size: 19px; font-weight: 700; color: #0f2942; margin: 0; }
        .modal-close-btn { background: none; border: none; font-size: 20px; color: #64748b; cursor: pointer; padding: 4px 8px; border-radius: 6px; line-height: 1; }
        .modal-close-btn:hover { background: #f1f5f9; color: #0f2942; }
        .modal-body {
            padding: 20px 26px;
            overflow-y: auto;
            flex: 1;
            overscroll-behavior: contain;
        }
        .modal-body::-webkit-scrollbar { width: 8px; }
        .modal-body::-webkit-scrollbar-track { background: #f1f5f9; border-radius: 4px; }
        .modal-body::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }
        .modal-body::-webkit-scrollbar-thumb:hover { background: #94a3b8; }

        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; font-size: 13.5px; font-weight: 600; margin-bottom: 6px; color: #475569; }
        .form-group input:not([type="checkbox"]), .form-group select { width: 100%; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 6px; font-family: inherit; font-size: 14px; box-sizing: border-box; background: white; color: #1A1C1E; }
        .form-group input:not([type="checkbox"]):focus, .form-group select:focus { outline: none; border-color: #3b82f6; box-shadow: 0 0 0 3px rgba(59,130,246,0.12); }
        .checkbox-card { display: flex !important; align-items: flex-start; gap: 12px; padding: 12px 14px; border: 1px solid #cbd5e1; border-radius: 8px; background: #f8fafc; cursor: pointer; transition: all 0.2s; margin-bottom: 0; }
        .checkbox-card:hover { border-color: #3b82f6; background: #eff6ff; }
        .checkbox-card input[type="checkbox"] { width: 18px; height: 18px; margin-top: 2px; cursor: pointer; accent-color: #10b981; flex-shrink: 0; }
        .badge-public { display: inline-block; font-size: 11px; font-weight: 700; padding: 2px 8px; border-radius: 999px; background: #dcfce7; color: #15803d; text-transform: uppercase; letter-spacing: 0.03em; }
        .badge-private { display: inline-block; font-size: 11px; font-weight: 700; padding: 2px 8px; border-radius: 999px; background: #f1f5f9; color: #64748b; text-transform: uppercase; letter-spacing: 0.03em; }
        .modal-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            padding: 16px 26px;
            border-top: 1px solid #e2e8f0;
            background: #f8fafc;
            flex-shrink: 0;
        }
        .btn-cancel { background: #e2e8f0; color: #475569; border: none; padding: 10px 20px; border-radius: 6px; cursor: pointer; font-weight: bold; font-family: inherit; font-size: 14px; }
        .btn-cancel:hover { background: #cbd5e1; }

        /* Table inside Kelola Aplikasi modal */
        .manage-apps-table { width: 100%; border-collapse: collapse; }
        .manage-apps-table th, .manage-apps-table td { padding: 12px 10px; text-align: left; border-bottom: 1px solid #e2e8f0; }
        .manage-apps-table th { position: sticky; top: -20px; background: #f8fafc; font-size: 12px; font-weight: 700; color: #64748b; text-transform: uppercase; z-index: 5; }
    </style>
</head>
<body>
    <div class="header">
        <div class="header-title">
            <img src="{{ asset('img/Logo_DKJ.jpeg') }}" alt="DKJ Logo">
            <h3>PT Dunia Kimia Jaya - Admin Panel</h3>
        </div>
        <div class="header-user">
            <a href="{{ route('dashboard') }}" class="btn-back">Kembali ke Dashboard</a>
            <div>
                <strong>{{ Auth::user()->name }}</strong><br>
                <small>Super Admin</small>
            </div>
            <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                @csrf
                <button type="submit" class="btn-logout">Logout</button>
            </form>
        </div>
    </div>

    <div class="container">
        @if(session('success'))
            <div style="background:#10b981; color:white; padding:14px 18px; border-radius:8px; margin-bottom:16px; font-weight: 500;">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div style="background:#ef4444; color:white; padding:14px 18px; border-radius:8px; margin-bottom:16px; font-weight: 500;">
                {{ $errors->first() }}
            </div>
        @endif

        <div class="card">
            <div class="card-header-flex">
                <div>
                    <div class="card-title" style="margin-bottom: 4px;">Kelola Hak Akses Pengguna</div>
                    <p style="color: #64748b; margin: 0; font-size: 14px;">Atur data pengguna serta aplikasi apa saja yang dapat diakses oleh masing-masing akun.</p>
                </div>
                <div style="display: flex; gap: 10px;">
                    <button class="btn-primary" style="background: #3b82f6;" onclick="openModal('manageAppsModal')">⚙️ Kelola Aplikasi</button>
                    <button class="btn-primary" onclick="openModal('addAppModal')">+ Tambah Aplikasi</button>
                </div>
            </div>

            @php
                $uniqueDepts = $users->pluck('department')->filter()->unique()->sort()->values();
            @endphp

            <!-- Filter, Search & Sort Toolbar -->
            <div class="filter-toolbar">
                <div class="search-box">
                    <span class="search-icon">🔍</span>
                    <input type="text" id="userSearchInput" placeholder="Cari nama, departemen, atau email pengguna..." oninput="applyFiltersAndSort()">
                </div>

                <select id="deptFilterSelect" class="toolbar-select" onchange="applyFiltersAndSort()">
                    <option value="">Semua Departemen</option>
                    @foreach($uniqueDepts as $dept)
                        <option value="{{ strtolower($dept) }}">{{ $dept }}</option>
                    @endforeach
                </select>

                <select id="roleFilterSelect" class="toolbar-select" onchange="applyFiltersAndSort()">
                    <option value="">Semua Role</option>
                    <option value="super_admin">Super Admin</option>
                    <option value="admin">Admin</option>
                    <option value="purchasing">Purchasing</option>
                    <option value="user">User</option>
                </select>

                <select id="appAuthorityFilterSelect" class="toolbar-select" onchange="applyFiltersAndSort()">
                    <option value="">Filter Authority Aplikasi</option>
                    @foreach($applications as $app)
                        <option value="has_{{ $app->id }}">✅ Punya Akses: {{ $app->name }}</option>
                        <option value="no_{{ $app->id }}">❌ Tanpa Akses: {{ $app->name }}</option>
                    @endforeach
                </select>

                <select id="sortSelect" class="toolbar-select" onchange="handleSortDropdownChange()">
                    <option value="name_asc">Urutkan: Nama (A - Z)</option>
                    <option value="name_desc">Urutkan: Nama (Z - A)</option>
                    <option value="dept_asc">Urutkan: Departemen (A - Z)</option>
                    <option value="dept_desc">Urutkan: Departemen (Z - A)</option>
                    <option value="access_desc">Urutkan: Akses Aplikasi Terbanyak</option>
                    <option value="access_asc">Urutkan: Akses Aplikasi Tersedikit</option>
                    @foreach($applications as $app)
                        <option value="app_{{ $app->id }}_desc">Authority {{ $app->name }} (Aktif di Atas)</option>
                        <option value="app_{{ $app->id }}_asc">Authority {{ $app->name }} (Nonaktif di Atas)</option>
                    @endforeach
                </select>

                <button type="button" id="resetFilterBtn" class="btn-reset-filter" onclick="resetFiltersAndSort()">↺ Reset</button>
            </div>

            <div class="toolbar-meta">
                <span id="userCountInfo">Menampilkan <strong>{{ $users->count() }}</strong> dari <strong>{{ $users->count() }}</strong> pengguna</span>
            </div>

            <div class="table-scroll-wrapper">
                <table class="access-table" id="usersAccessTable">
                    <thead>
                        <tr>
                            <th id="th_user" onclick="toggleColumnSort('name')" title="Klik untuk urutkan Nama Pengguna">
                                Pengguna <span class="sort-indicator" id="sort_ind_name">↕</span>
                            </th>
                            @foreach($applications as $app)
                                <th id="th_app_{{ $app->id }}" onclick="toggleColumnSort('app_{{ $app->id }}')" title="Klik untuk urutkan berdasarkan Authority {{ $app->name }}">
                                    <div style="display: flex; align-items: center; gap: 6px; flex-wrap: wrap;">
                                        @if($app->image_icon)
                                            <img src="{{ asset('storage/' . $app->image_icon) }}" alt="icon" style="width: 20px; height: 20px; object-fit: contain; vertical-align: middle;">
                                        @else
                                            {{ $app->icon }}
                                        @endif
                                        <span>{{ $app->name }}</span>
                                        @if($app->is_public)
                                            <span class="badge-public">Public</span>
                                        @endif
                                        <span class="sort-indicator" id="sort_ind_app_{{ $app->id }}">↕</span>
                                    </div>
                                </th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody id="usersTableBody">
                        @foreach($users as $user)
                        @php
                            $userAppIds = $user->applications->pluck('id')->toArray();
                            $effectiveRole = $user->is_super_admin ? 'super_admin' : ($user->role ?: 'user');
                        @endphp
                        <tr class="user-row"
                            data-user-id="{{ $user->id }}"
                            data-name="{{ strtolower($user->name) }}"
                            data-dept="{{ strtolower($user->department ?? '') }}"
                            data-email="{{ strtolower($user->email) }}"
                            data-role="{{ strtolower($effectiveRole) }}"
                            data-access-count="{{ count($userAppIds) }}"
                            @foreach($applications as $app)
                                data-app-{{ $app->id }}="{{ in_array($app->id, $userAppIds) ? '1' : '0' }}"
                            @endforeach
                        >
                            <td>
                                <div class="user-info">
                                    <div class="user-top-row">
                                        <div class="user-name-wrap">
                                            <span class="user-name">{{ $user->name }}</span>
                                            @if($user->is_super_admin)
                                                <span class="user-role" style="background: #dbeafe; color: #1d4ed8;">Super Admin</span>
                                            @elseif($user->role === 'admin')
                                                <span class="user-role" style="background: #fef3c7; color: #d97706;">Admin</span>
                                            @else
                                                <span class="user-role">{{ ucfirst($user->role ?: 'User') }}</span>
                                            @endif
                                        </div>
                                        <button type="button" class="btn-edit-user" onclick="openModal('editUserModal_{{ $user->id }}')">✏️ Edit</button>
                                    </div>
                                    <span class="user-dept">🏢 {{ $user->department ?: 'Tanpa Departemen' }}</span>
                                    <span class="user-email">{{ $user->email }}</span>
                                </div>
                            </td>
                            @foreach($applications as $app)
                            <td>
                                <label class="switch">
                                    <input type="checkbox"
                                           id="toggle_{{ $user->id }}_{{ $app->id }}"
                                           onchange="toggleAccess({{ $user->id }}, {{ $app->id }}, this.checked)"
                                           {{ in_array($app->id, $userAppIds) ? 'checked' : '' }}>
                                    <span class="slider"></span>
                                </label>
                            </td>
                            @endforeach
                        </tr>
                        @endforeach
                        <tr id="emptySearchRow" style="display: none;">
                            <td colspan="{{ count($applications) + 1 }}" style="text-align: center; padding: 32px; color: #64748b; font-size: 15px;">
                                Tidak ada pengguna yang cocok dengan pencarian atau filter yang dipilih.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modals Edit Pengguna -->
    @foreach($users as $user)
    <div class="modal-overlay" id="editUserModal_{{ $user->id }}" onclick="handleOverlayClick(event, 'editUserModal_{{ $user->id }}')">
        <div class="modal">
            <div class="modal-header">
                <div class="modal-title">Edit Pengguna: {{ $user->name }}</div>
                <button type="button" class="modal-close-btn" onclick="closeModal('editUserModal_{{ $user->id }}')">&times;</button>
            </div>
            <form action="{{ route('admin.users.edit', $user->id) }}" method="POST" style="display: flex; flex-direction: column; flex: 1; overflow: hidden; margin: 0;">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="form-group">
                        <label>Nama Lengkap</label>
                        <input type="text" name="name" required value="{{ $user->name }}">
                    </div>
                    <div class="form-group">
                        <label>Departemen</label>
                        <input type="text" name="department" value="{{ $user->department }}" placeholder="Contoh: IT, Purchasing, Sales, Finance">
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" required value="{{ $user->email }}">
                    </div>
                    <div class="form-group">
                        <label>Role</label>
                        <select name="role">
                            <option value="user" {{ $user->role === 'user' ? 'selected' : '' }}>User</option>
                            <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>Admin</option>
                            <option value="purchasing" {{ $user->role === 'purchasing' ? 'selected' : '' }}>Purchasing</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Password Baru <span style="font-weight: 400; color: #94a3b8;">(Kosongkan jika tidak ingin mengubah)</span></label>
                        <input type="password" name="password" minlength="8" placeholder="Minimal 8 karakter">
                    </div>
                    <div class="form-group" style="margin-bottom: 0;">
                        <label class="checkbox-card">
                            <input type="checkbox" name="is_super_admin" value="1" {{ $user->is_super_admin ? 'checked' : '' }}>
                            <div>
                                <div style="font-weight: 700; color: #0f2942; font-size: 14px; margin-bottom: 2px;">Akses Super Admin</div>
                                <div style="font-weight: 400; color: #64748b; font-size: 12.5px; line-height: 1.4;">Izinkan pengguna ini membuka Admin Panel serta mengelola pengguna & aplikasi.</div>
                            </div>
                        </label>
                    </div>
                </div>
                <div class="modal-actions" style="justify-content: space-between;">
                    <button type="button" class="btn-logout" onclick="if(confirm('Yakin ingin menghapus akun {{ $user->name }}?')) document.getElementById('deleteUserForm_{{ $user->id }}').submit();">Hapus Akun</button>
                    <div style="display: flex; gap: 10px;">
                        <button type="button" class="btn-cancel" onclick="closeModal('editUserModal_{{ $user->id }}')">Batal</button>
                        <button type="submit" class="btn-primary">Simpan Perubahan</button>
                    </div>
                </div>
            </form>
            <form id="deleteUserForm_{{ $user->id }}" action="{{ route('admin.users.destroy', $user->id) }}" method="POST" style="display: none;">
                @csrf
                @method('DELETE')
            </form>
        </div>
    </div>
    @endforeach

    <!-- Modal Tambah Aplikasi -->
    <div class="modal-overlay" id="addAppModal" onclick="handleOverlayClick(event, 'addAppModal')">
        <div class="modal">
            <div class="modal-header">
                <div class="modal-title">Tambah Aplikasi Baru</div>
                <button type="button" class="modal-close-btn" onclick="closeModal('addAppModal')">&times;</button>
            </div>
            <form action="{{ route('admin.applications.store') }}" method="POST" enctype="multipart/form-data" style="display: flex; flex-direction: column; flex: 1; overflow: hidden; margin: 0;">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label>Nama Aplikasi</label>
                        <input type="text" name="name" required placeholder="Contoh: HRIS">
                    </div>
                    <div class="form-group">
                        <label>Deskripsi (Opsional)</label>
                        <input type="text" name="description" placeholder="Contoh: Sistem Informasi SDM">
                    </div>
                    <div style="display: flex; gap: 15px;">
                        <div class="form-group" style="flex: 1;">
                            <label>Ikon (Emoji)</label>
                            <input type="text" name="icon" value="💻" placeholder="Contoh: 👥">
                        </div>
                        <div class="form-group" style="flex: 2;">
                            <label>Atau Upload Logo (opsional)</label>
                            <input type="file" name="image_icon" accept="image/jpeg,image/png,image/jpg" style="padding: 7px;">
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Callback URL SSO</label>
                        <input type="url" name="callback_url" required placeholder="Contoh: http://localhost:8003/sso-login">
                    </div>
                    <div class="form-group" style="margin-bottom: 0;">
                        <label class="checkbox-card">
                            <input type="checkbox" name="is_public" value="1">
                            <div>
                                <div style="font-weight: 700; color: #0f2942; font-size: 14px; margin-bottom: 2px;">Public Aplikasi (Semua Akun)</div>
                                <div style="font-weight: 400; color: #64748b; font-size: 12.5px; line-height: 1.4;">Centang agar semua akun (termasuk akun baru saat registrasi/login) otomatis mendapatkan akses dan melihat aplikasi ini di dashboard.</div>
                            </div>
                        </label>
                    </div>
                </div>
                <div class="modal-actions">
                    <button type="button" class="btn-cancel" onclick="closeModal('addAppModal')">Batal</button>
                    <button type="submit" class="btn-primary">Simpan Aplikasi</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Kelola Aplikasi -->
    <div class="modal-overlay" id="manageAppsModal" onclick="handleOverlayClick(event, 'manageAppsModal')">
        <div class="modal" style="max-width: 720px;">
            <div class="modal-header">
                <div class="modal-title">Kelola Aplikasi</div>
                <button type="button" class="modal-close-btn" onclick="closeModal('manageAppsModal')">&times;</button>
            </div>
            <div class="modal-body">
                <table class="manage-apps-table">
                    <thead>
                        <tr>
                            <th>Aplikasi</th>
                            <th>Status Akses</th>
                            <th>URL</th>
                            <th style="text-align: right;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($applications as $app)
                        <tr>
                            <td>
                                <div style="display: flex; align-items: center; gap: 10px;">
                                    @if($app->image_icon)
                                        <img src="{{ asset('storage/' . $app->image_icon) }}" alt="icon" style="width: 24px; height: 24px; object-fit: contain;">
                                    @else
                                        {{ $app->icon }}
                                    @endif
                                    <strong>{{ $app->name }}</strong>
                                </div>
                            </td>
                            <td>
                                @if($app->is_public)
                                    <span class="badge-public">Public</span>
                                @else
                                    <span class="badge-private">Private</span>
                                @endif
                            </td>
                            <td style="font-size: 13px; color: #64748b; word-break: break-all;">{{ $app->callback_url }}</td>
                            <td style="text-align: right; white-space: nowrap;">
                                <div style="display: flex; gap: 8px; justify-content: flex-end;">
                                    <button type="button" class="btn-primary" style="background: #eab308; padding: 6px 12px; font-size: 13px;" onclick="switchModal('manageAppsModal', 'editAppModal_{{ $app->id }}')">Edit</button>
                                    <form action="{{ route('admin.applications.destroy', $app->id) }}" method="POST" style="margin: 0;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus aplikasi ini? Hak akses untuk semua pengguna akan ikut terhapus.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-logout" style="padding: 6px 12px; font-size: 13px;">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="modal-actions">
                <button type="button" class="btn-cancel" onclick="closeModal('manageAppsModal')">Tutup</button>
            </div>
        </div>
    </div>

    <!-- Modals Edit Aplikasi -->
    @foreach($applications as $app)
    <div class="modal-overlay" id="editAppModal_{{ $app->id }}" onclick="handleOverlayClick(event, 'editAppModal_{{ $app->id }}')">
        <div class="modal">
            <div class="modal-header">
                <div class="modal-title">Edit Aplikasi: {{ $app->name }}</div>
                <button type="button" class="modal-close-btn" onclick="switchModal('editAppModal_{{ $app->id }}', 'manageAppsModal')">&times;</button>
            </div>
            <form action="{{ route('admin.applications.update', $app->id) }}" method="POST" enctype="multipart/form-data" style="display: flex; flex-direction: column; flex: 1; overflow: hidden; margin: 0;">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="form-group">
                        <label>Nama Aplikasi</label>
                        <input type="text" name="name" required value="{{ $app->name }}">
                    </div>
                    <div class="form-group">
                        <label>Deskripsi (Opsional)</label>
                        <input type="text" name="description" value="{{ $app->description }}">
                    </div>
                    <div style="display: flex; gap: 15px;">
                        <div class="form-group" style="flex: 1;">
                            <label>Ikon (Emoji)</label>
                            <input type="text" name="icon" value="{{ $app->icon }}">
                        </div>
                        <div class="form-group" style="flex: 2;">
                            <label>Ubah Logo (opsional)</label>
                            <input type="file" name="image_icon" accept="image/jpeg,image/png,image/jpg" style="padding: 7px;">
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Callback URL SSO</label>
                        <input type="url" name="callback_url" required value="{{ $app->callback_url }}">
                    </div>
                    <div class="form-group" style="margin-bottom: 0;">
                        <label class="checkbox-card">
                            <input type="checkbox" name="is_public" value="1" {{ $app->is_public ? 'checked' : '' }}>
                            <div>
                                <div style="font-weight: 700; color: #0f2942; font-size: 14px; margin-bottom: 2px;">Public Aplikasi (Semua Akun)</div>
                                <div style="font-weight: 400; color: #64748b; font-size: 12.5px; line-height: 1.4;">Centang untuk memberikan akses ke semua akun & akun baru. Hilangkan centang untuk mengubah ke Private (mencabut akses otomatis dari seluruh akun biasa).</div>
                            </div>
                        </label>
                    </div>
                </div>
                <div class="modal-actions">
                    <button type="button" class="btn-cancel" onclick="switchModal('editAppModal_{{ $app->id }}', 'manageAppsModal')">Batal</button>
                    <button type="submit" class="btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
    @endforeach

    <div class="toast-container" id="toastContainer"></div>

    <script>
        const totalUsersCount = {{ $users->count() }};
        let currentSortKey = 'name';
        let currentSortDir = 'asc';

        function openModal(id) {
            const el = document.getElementById(id);
            if (el) {
                el.style.display = 'flex';
                document.body.classList.add('modal-open');
            }
        }

        function closeModal(id) {
            const el = document.getElementById(id);
            if (el) {
                el.style.display = 'none';
            }
            const anyOpen = Array.from(document.querySelectorAll('.modal-overlay')).some(m => m.style.display === 'flex');
            if (!anyOpen) {
                document.body.classList.remove('modal-open');
            }
        }

        function switchModal(closeId, openId) {
            const closeEl = document.getElementById(closeId);
            const openEl = document.getElementById(openId);
            if (closeEl) closeEl.style.display = 'none';
            if (openEl) openEl.style.display = 'flex';
            document.body.classList.add('modal-open');
        }

        function handleOverlayClick(event, id) {
            if (event.target.id === id) {
                closeModal(id);
            }
        }

        function showToast(message) {
            const container = document.getElementById('toastContainer');
            const toast = document.createElement('div');
            toast.className = 'toast';
            toast.textContent = message;
            container.appendChild(toast);
            
            setTimeout(() => toast.classList.add('show'), 10);
            
            setTimeout(() => {
                toast.classList.remove('show');
                setTimeout(() => toast.remove(), 300);
            }, 3000);
        }

        function handleSortDropdownChange() {
            const val = document.getElementById('sortSelect').value;
            if (val.endsWith('_asc')) {
                currentSortKey = val.slice(0, -4);
                currentSortDir = 'asc';
            } else if (val.endsWith('_desc')) {
                currentSortKey = val.slice(0, -5);
                currentSortDir = 'desc';
            }
            updateHeaderSortIndicators();
            applyFiltersAndSort();
        }

        function toggleColumnSort(key) {
            if (currentSortKey === key) {
                currentSortDir = currentSortDir === 'asc' ? 'desc' : 'asc';
            } else {
                currentSortKey = key;
                // Jika klik kolom aplikasi, default urutkan yang punya akses (1) di atas ('desc')
                currentSortDir = key.startsWith('app_') ? 'desc' : 'asc';
            }
            const dropdownVal = `${currentSortKey}_${currentSortDir}`;
            const sortSelect = document.getElementById('sortSelect');
            if (Array.from(sortSelect.options).some(o => o.value === dropdownVal)) {
                sortSelect.value = dropdownVal;
            }
            updateHeaderSortIndicators();
            applyFiltersAndSort();
        }

        function updateHeaderSortIndicators() {
            document.querySelectorAll('table.access-table thead th').forEach(th => th.classList.remove('active-sort'));
            document.querySelectorAll('.sort-indicator').forEach(ind => ind.textContent = '↕');

            if (currentSortKey === 'name') {
                const th = document.getElementById('th_user');
                const ind = document.getElementById('sort_ind_name');
                if (th) th.classList.add('active-sort');
                if (ind) ind.textContent = currentSortDir === 'asc' ? '↑' : '↓';
            } else if (currentSortKey.startsWith('app_')) {
                const appId = currentSortKey.replace('app_', '');
                const th = document.getElementById(`th_app_${appId}`);
                const ind = document.getElementById(`sort_ind_app_${appId}`);
                if (th) th.classList.add('active-sort');
                if (ind) ind.textContent = currentSortDir === 'desc' ? '↓ (Aktif)' : '↑ (Nonaktif)';
            }
        }

        function applyFiltersAndSort() {
            const query = document.getElementById('userSearchInput').value.trim().toLowerCase();
            const deptFilter = document.getElementById('deptFilterSelect').value;
            const roleFilter = document.getElementById('roleFilterSelect').value;
            const appAuthorityFilter = document.getElementById('appAuthorityFilterSelect').value;
            const sortVal = document.getElementById('sortSelect').value;

            const tbody = document.getElementById('usersTableBody');
            const rows = Array.from(tbody.querySelectorAll('tr.user-row'));
            let visibleCount = 0;

            rows.forEach(row => {
                const name = row.getAttribute('data-name') || '';
                const dept = row.getAttribute('data-dept') || '';
                const email = row.getAttribute('data-email') || '';
                const role = row.getAttribute('data-role') || '';

                const matchesSearch = !query || name.includes(query) || dept.includes(query) || email.includes(query) || role.includes(query);
                const matchesDept = !deptFilter || dept === deptFilter;
                const matchesRole = !roleFilter || role === roleFilter;

                let matchesAppAuthority = true;
                if (appAuthorityFilter) {
                    if (appAuthorityFilter.startsWith('has_')) {
                        const appId = appAuthorityFilter.replace('has_', '');
                        matchesAppAuthority = row.getAttribute(`data-app-${appId}`) === '1';
                    } else if (appAuthorityFilter.startsWith('no_')) {
                        const appId = appAuthorityFilter.replace('no_', '');
                        matchesAppAuthority = row.getAttribute(`data-app-${appId}`) === '0';
                    }
                }

                if (matchesSearch && matchesDept && matchesRole && matchesAppAuthority) {
                    row.style.display = '';
                    visibleCount++;
                } else {
                    row.style.display = 'none';
                }
            });

            // Sort rows
            rows.sort((a, b) => {
                let cmp = 0;
                if (currentSortKey === 'name') {
                    cmp = (a.getAttribute('data-name') || '').localeCompare(b.getAttribute('data-name') || '');
                } else if (currentSortKey === 'dept') {
                    cmp = (a.getAttribute('data-dept') || '').localeCompare(b.getAttribute('data-dept') || '');
                    if (cmp === 0) {
                        cmp = (a.getAttribute('data-name') || '').localeCompare(b.getAttribute('data-name') || '');
                    }
                } else if (currentSortKey === 'access') {
                    const countA = parseInt(a.getAttribute('data-access-count') || '0', 10);
                    const countB = parseInt(b.getAttribute('data-access-count') || '0', 10);
                    cmp = countA - countB;
                    if (cmp === 0) {
                        cmp = (a.getAttribute('data-name') || '').localeCompare(b.getAttribute('data-name') || '');
                    }
                } else if (currentSortKey.startsWith('app_')) {
                    const appId = currentSortKey.replace('app_', '');
                    const hasA = parseInt(a.getAttribute(`data-app-${appId}`) || '0', 10);
                    const hasB = parseInt(b.getAttribute(`data-app-${appId}`) || '0', 10);
                    cmp = hasA - hasB;
                    if (cmp === 0) {
                        return (a.getAttribute('data-name') || '').localeCompare(b.getAttribute('data-name') || '');
                    }
                }
                return currentSortDir === 'asc' ? cmp : -cmp;
            });

            const emptyRow = document.getElementById('emptySearchRow');
            rows.forEach(row => tbody.insertBefore(row, emptyRow));
            emptyRow.style.display = visibleCount === 0 ? '' : 'none';

            document.getElementById('userCountInfo').innerHTML =
                `Menampilkan <strong>${visibleCount}</strong> dari <strong>${totalUsersCount}</strong> pengguna`;

            const hasActiveFilter = query !== '' || deptFilter !== '' || roleFilter !== '' || appAuthorityFilter !== '' || sortVal !== 'name_asc';
            document.getElementById('resetFilterBtn').style.display = hasActiveFilter ? 'inline-block' : 'none';
        }

        function resetFiltersAndSort() {
            document.getElementById('userSearchInput').value = '';
            document.getElementById('deptFilterSelect').value = '';
            document.getElementById('roleFilterSelect').value = '';
            document.getElementById('appAuthorityFilterSelect').value = '';
            document.getElementById('sortSelect').value = 'name_asc';
            currentSortKey = 'name';
            currentSortDir = 'asc';
            updateHeaderSortIndicators();
            applyFiltersAndSort();
        }

        async function toggleAccess(userId, appId, access) {
            try {
                const response = await fetch('{{ route('admin.users.update') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        user_id: userId,
                        application_id: appId,
                        access: access ? 1 : 0
                    })
                });
                
                const data = await response.json();
                
                if (data.success) {
                    // Update data attributes on the row so live sorting & filtering stay accurate
                    const row = document.querySelector(`tr.user-row[data-user-id="${userId}"]`);
                    if (row) {
                        row.setAttribute(`data-app-${appId}`, access ? '1' : '0');
                        let totalAccess = 0;
                        row.querySelectorAll('input[type="checkbox"]').forEach(cb => {
                            if (cb.checked) totalAccess++;
                        });
                        row.setAttribute('data-access-count', totalAccess.toString());
                    }
                    showToast('Hak akses berhasil diperbarui!');
                } else {
                    alert('Gagal memperbarui hak akses.');
                }
            } catch (error) {
                console.error(error);
                alert('Terjadi kesalahan jaringan.');
            }
        }

        // Inisialisasi urutan awal saat halaman dibuka
        updateHeaderSortIndicators();
    </script>
</body>
</html>
