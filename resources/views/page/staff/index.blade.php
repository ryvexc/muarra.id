@extends("layout.admin.main")

@section("content")
    <section>
        <div class="page-header">
            <div>
                <h1>{{ lang("Staff") }}</h1>
                <p>{{ lang("Manage all staff in one place.") }}</p>
            </div>
            @if (currentUser()->role->id == 2)
                <button class="btn-primary open-modal" data-modal="addCategoryModal">
                    <i class="fa-solid fa-plus"></i>
                    {{ lang("New Staff") }}
                </button>
            @endif
        </div>
        <div>
            <div style="display: flex; justify-content: space-between; width: 100%">
                <div style="display: inline-flex; gap:16px; margin-bottom: 20px;">
                    <div class="form-group form-group-compact" style="width: 100%">
                        <label>{{ lang("Per Page") }}</label>
                        <select name="per_page" required onchange="filter(this)">
                            @foreach ([10, 25, 50, 100, "All"] as $per_page_value)
                                <option value="{{ $per_page_value }}" @selected(request('per_page') == $per_page_value)>{{ $per_page_value == "All" ? lang("All") : $per_page_value }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group form-group-compact" style="width: 100%">
                        <label style="white-space: nowrap">{{ lang("Assigned In") }}</label>
                        <select name="assigned_in" required onchange="filter(this)">
                            <option value="" selected>{{ lang("All") }}</option>
                            @foreach ($branches as $branch)
                                <option value="{{ $branch->id }}" @selected(request('assigned_in') == $branch->id)>{{ $branch->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div style="display: inline-flex; gap: 20px;">
                    <div class="form-group form-group-compact" style="width: 100%">
                        <label>{{ lang("From") }}</label>
                        <input type="date" name="start_date" value="{{ request('start_date') }}" onchange="filter(this)">
                    </div>
                    <div class="form-group form-group-compact" style="width: 100%">
                        <label>{{ lang("To") }}</label>
                        <input type="date" name="end_date" value="{{ request('end_date') }}" onchange="filter(this)">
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
                        <input id="implementSearch-input" placeholder="{{ lang("I'm looking for...") }}">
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
                                <th>{{ lang("STAFF ID") }}</th>
                                <th>{{ lang("NAME") }}</th>
                                <th>{{ lang("EMAIL") }}</th>
                                <th>{{ lang("PHONE NUMBER") }}</th>
                                <th>{{ lang("ROLE") }}</th>
                                <th>{{ lang("ASSIGNED IN") }}</th>
                                <th>{{ lang("UPDATED AT") }}</th>
                                <th>{{ lang("CREATED AT") }}</th>
                                <th style="text-align: right">{{ lang("ACTIONS") }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($staffs as $staff)
                                <tr>
                                    <td><div class="order-id"><span class="dot"></span>#{{ $staff->normalizedId() }}</div></td>
                                    <td>{{ $staff->name }}</td>
                                    <td>{{ $staff->email }}</td>
                                    <td>{{ $staff->phone_number }}</td>
                                    <td>{{ $staff->role->name }}</td>
                                    <td>
                                        @if($staff->branch)
                                            {{ $staff->branch->name }}
                                        @else
                                            <p>{{ lang("Unassigned") }}</p>
                                        @endif
                                    </td>
                                    <td class="date-cell" style="text-align: right">{{ $staff->updated_at }}</td>
                                    <td class="date-cell" style="text-align: right">{{ $staff->created_at }}</td>
                                    <td class="actions">
                                        <button class="icon-btn edit open-modal" title="{{ lang("Edit") }}" data-modal="editModal-{{ $staff->id }}"><i class="fa-solid fa-pen"></i></button>
                                        @if (currentUser()->role->id <= 2)
                                            <button class="icon-btn delete open-modal" title="{{ lang("Delete") }}" data-modal="deleteModal-{{ $staff->id }}"><i class="fa-solid fa-trash"></i></button>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="9999" class="date-cell" style="text-align: center">{{ lang("No data.") }}</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="footer">{{ $staffs->links() }}</div>
            </div>
        </div>

        <div id="addCategoryModal" class="modal">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="modal-title">
                        <div class="modal-icon"><i class="fa-solid fa-box"></i></div>
                        <div>
                            <h2>{{ lang("New Staff") }}</h2>
                            <p>{{ lang("Add a new staff.") }}</p>
                        </div>
                    </div>
                    <button class="close-modal" type="button"><i class="fa-solid fa-xmark"></i></button>
                </div>
                <form method="POST" action="{{ route('staff.post') }}">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group">
                            <label>{{ lang("Branch") }}</label>
                            <select name="branch_id">
                                <option value="" selected disabled>-- {{ lang("Select Branch") }} --</option>
                                @foreach ($branches as $branch)
                                    <option value="{{ $branch->id }}">{{ $branch->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label>{{ lang("Staff Role") }}</label>
                            <select name="role_id" required>
                                <option value="" selected disabled>-- {{ lang("Select Role") }} --</option>
                                @foreach ($roles as $role)
                                    <option value="{{ $role->id }}">{{ $role->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label>{{ lang("Name") }}</label>
                            <input type="text" placeholder="{{ lang("Name") }}" name="name" required>
                        </div>
                        <div class="form-group">
                            <label>{{ lang("Email") }}</label>
                            <input type="email" placeholder="{{ lang("Email") }}" name="email" required>
                        </div>
                        <div class="form-group">
                            <label>{{ lang("Phone Number") }}</label>
                            <input type="text" placeholder="{{ lang("Phone Number") }}" name="phone_number">
                        </div>
                        <div class="form-group">
                            <label>{{ lang("Password") }}</label>
                            <input type="password" placeholder="{{ lang("Password") }}" name="password" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button class="btn-secondary modal-close" type="button">{{ lang("Cancel") }}</button>
                        <button class="btn-primary" type="submit"><i class="fa-solid fa-floppy-disk"></i> {{ lang("Save") }}</button>
                    </div>
                </form>
            </div>
        </div>

        @foreach ($staffs as $staff)
            <div id="editModal-{{ $staff->id }}" class="modal">
                <div class="modal-content">
                    <div class="modal-header">
                        <div class="modal-title">
                            <div class="modal-icon"><i class="fa-solid fa-box"></i></div>
                            <div>
                                <h2>{{ lang("Edit Staff") }}</h2>
                                <p>{{ lang("Edit") }} #{{ $staff->normalizedId() }}.</p>
                            </div>
                        </div>
                        <button class="close-modal" type="button"><i class="fa-solid fa-xmark"></i></button>
                    </div>
                    <form method="POST" action="{{ route('staff.edit', ['id' => $staff->id]) }}">
                        @csrf
                        @method("PUT")
                        <div class="modal-body">
                            <div class="form-group">
                                <label>{{ lang("Branch") }}</label>
                                <select name="branch_id" @disabled(currentUser()->role->id > 2)>
                                    <option value="" selected disabled>-- {{ lang("Select Branch") }} --</option>
                                    @foreach ($branches as $branch)
                                        <option value="{{ $branch->id }}" @selected($branch->id == ($staff->branch->id ?? 0))>{{ $branch->name }}</option>
                                    @endforeach
                                </select>
                                @if (currentUser()->role->id > 2)
                                    <input type="hidden" name="branch_id" value="{{ $staff->branch->id }}">
                                @endif
                            </div>
                            <div class="form-group">
                                <label>{{ lang("Staff Role") }}</label>
                                <select name="role_id" required @disabled(currentUser()->role->id > 2)>
                                    <option value="" selected disabled>-- {{ lang("Select Role") }} --</option>
                                    @foreach ($roles as $role)
                                        <option value="{{ $role->id }}" @selected($role->id == $staff->role->id)>{{ $role->name }}</option>
                                    @endforeach
                                </select>
                                @if (currentUser()->role->id > 2)
                                    <input type="hidden" name="role_id" value="{{ $staff->role->id }}">
                                @endif
                            </div>
                            <div class="form-group">
                                <label>{{ lang("Name") }}</label>
                                <input type="text" placeholder="{{ lang("Name") }}" name="name" required value="{{ $staff->name }}" @disabled(currentUser()->role->id > 2)>
                                @if (currentUser()->role->id > 2)
                                    <input type="hidden" name="name" value="{{ $staff->name }}">
                                @endif
                            </div>
                            <div class="form-group">
                                <label>{{ lang("Email") }}</label>
                                <input type="email" placeholder="{{ lang("Email") }}" name="email" required value="{{ $staff->email }}">
                            </div>
                            <div class="form-group">
                                <label>{{ lang("Phone Number") }}</label>
                                <input type="text" placeholder="000000000" name="phone_number" value="{{ $staff->phone_number }}">
                            </div>
                            <div class="form-group">
                                <label>{{ lang("Password") }}</label>
                                <input type="password" placeholder="{{ lang("Password") }}" name="password">
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button class="btn-secondary modal-close" type="button">{{ lang("Cancel") }}</button>
                            <button class="btn-primary" type="submit"><i class="fa-solid fa-floppy-disk"></i> {{ lang("Save") }}</button>
                        </div>
                    </form>
                </div>
            </div>

            <div id="deleteModal-{{ $staff->id }}" class="modal">
                <div class="modal-content">
                    <div class="modal-header">
                        <div class="modal-title">
                            <div class="modal-icon"><i class="fa-solid fa-box"></i></div>
                            <div>
                                <h2>{{ lang("Delete Staff") }}</h2>
                                <p>{{ lang("Delete") }} #{{ $staff->normalizedId() }}.</p>
                            </div>
                        </div>
                        <button class="close-modal" type="button"><i class="fa-solid fa-xmark"></i></button>
                    </div>
                    <form method="POST" action="{{ route('staff.delete', ['id' => $staff->id]) }}">
                        @csrf
                        @method("DELETE")
                        <div style="padding: 16px">
                            <p style="margin-bottom: 12px">{{ lang("Are you sure you want to delete this staff member?") }}</p>
                            <ul class="info-list"></ul>
                        </div>
                        <div class="modal-footer">
                            <button class="btn-secondary modal-close" type="button">{{ lang("Cancel") }}</button>
                            <button class="btn-primary" type="submit"><i class="fa-solid fa-floppy-disk"></i> {{ lang("Yes, Delete it") }}</button>
                        </div>
                    </form>
                </div>
            </div>
        @endforeach
    </section>
@endsection
