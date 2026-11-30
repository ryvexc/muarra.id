@extends("layout.admin.main")

@section("content")
    <section>
        <div class="page-header">
            <div>
                <h1>Absensi</h1>
                <p>Lihat absensi semua karyawan, absensi di check setiap 8 jam.</p>
            </div>
        </div>
        <div>
            <div style="display: flex; justify-content: space-between; width: 100%">
                <div style="display: inline-flex; gap:16px; margin-bottom: 20px;">
                    <div class="form-group form-group-compact" style="width: 100%">
                        <label>Per Page</label>
                        <select name="per_page" required
                            onchange="filter(this)"
                        >
                            @foreach ([10, 25, 50, 100, "All"] as $per_page_value)
                                <option value="{{ $per_page_value }}" @selected(request('per_page') == $per_page_value)>{{ $per_page_value }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group form-group-compact" style="width: 100%">
                        <label style="white-space: nowrap">Branch</label>
                        <select name="assigned_in" required
                            onchange="filter(this)"
                        >
                            <option value="" selected>All</option>

                            @foreach ($branches as $branch)
                                <option value="{{ $branch->id }}" @selected(request('assigned_in') == $branch->id)>{{ $branch->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div style="display: inline-flex; gap: 20px;">
                    <div class="form-group form-group-compact" style="width: 100%">
                        <label>From</label>
                        <input
                            type="date"
                            name="start_date"
                            value="{{ request('start_date') }}"
                            onchange="filter(this)"
                        >
                    </div>

                    <div class="form-group form-group-compact" style="width: 100%">
                        <label>To</label>
                        <input
                            type="date"
                            name="end_date"
                            value="{{ request('end_date') }}"
                            onchange="filter(this)"
                        >
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="toolbar">
                    <div class="search">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke-width="2">
                            <circle cx="11" cy="11" r="7" />
                            <path d="m21 21-4.3-4.3" />
                        </svg>
                        <input placeholder="Im looking for...">
                    </div>
                    
                    <div class="toolbar-right">
                        <button class="btn-success" onclick="window.location.href = '{{ route('staff.export', request()->query()) }}'">
                            <i class="fa-solid fa-file-excel"></i>
                        </button>
                    </div>
                </div>
                
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th style="width: 0;">STAFF ID</th>
                                <th style="width: 0;">NAME</th>
                                <th style="width: 0;">EMAIL</th>
                                <th style="width: 0;">PHONE NUMBER</th>
                                <th style="width: 0;">ROLE</th>
                                <th>ASSIGNED IN</th>
                                <th style="width: 0">STATUS</th>
                                <th style="width: 0">JAM MASUK</th>
                                <th style="text-align: right; width: 0">ACTIONS</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($staffs as $staff)
                                <tr>
                                    <td>
                                        <div class="order-id"><span class="dot"></span>#{{ $staff->normalizedId() }}</div>
                                    </td>
                                    <td>{{ $staff->name }}</td>
                                    <td>{{ $staff->email }}</td>
                                    <td>{{ $staff->phone_number }}</td>
                                    <td>{{ $staff->role->name }}</td>

                                    <td>
                                        @if($staff->branch)
                                            {{ $staff->branch->name }}
                                        @else
                                            <p>Unassigned</p>
                                        @endif
                                    </td>

                                    @if ($staff->absensi)
                                        <td style="color: #4ade80">Sudah Absen</td>
                                        <td class="date-cell" style="text-align: right">{{ $staff->absensi->created_at }}</td>
                                        <td class="actions">
                                            <button class="icon-btn primary open-modal" title="Edit" data-modal="editModal-{{ $staff->id }}" onclick="window.open('{{ asset('storage/'.$staff->absensi->pict_path) }}', '_blank')">
                                                <i class="fa-solid fa-eye"></i>
                                            </button>
                                        </td>
                                    @else
                                        <td style="color: #de4a4a">Belum Absen</td>
                                        <td class="date-cell" style="text-align: right">-</td>
                                        <td></td>
                                    @endif
                                </tr>
                            @empty
                                <tr>
                                    <td colSpan="9999" class="date-cell" style="text-align: center">No data.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                <div class="footer">
                    <span>Showing 3 dari 128</span>
                    <div class="pagination">
                        <button class="active">1</button>
                        <button>2</button>
                        <button>3</button>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection