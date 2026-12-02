@extends("layout.admin.main")

@section("content")
    <section>
        <div class="page-header">
            <div>
                <h1>{{ lang("Branches") }}</h1>
                <p>{{ lang("Manage all branches in one place.") }}</p>
            </div>
            <button class="btn-primary open-modal" data-modal="addCategoryModal">
                <i class="fa-solid fa-plus"></i>
                {{ lang("New Branch") }}
            </button>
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
                        <button class="btn-success" onclick="window.location.href = '{{ route('branch.export', request()->query()) }}'">
                            <i class="fa-solid fa-file-excel"></i>
                        </button>
                    </div>
                </div>

                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>{{ lang("BRANCH ID") }}</th>
                                <th>{{ lang("NAME") }}</th>
                                <th>{{ lang("MANAGER") }}</th>
                                <th>{{ lang("ADDRESS") }}</th>
                                <th>{{ lang("UPDATED AT") }}</th>
                                <th>{{ lang("CREATED AT") }}</th>
                                <th style="text-align: right">{{ lang("ACTIONS") }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($branches as $branch)
                                <tr>
                                    <td><div class="order-id"><span class="dot"></span>#{{ $branch->normalizedId() }}</div></td>
                                    <td>{{ $branch->name }}</td>
                                    <td>
                                        @if($branch->manager)
                                            <div><span>{{ $branch->manager->name }}</span><p>{{ $branch->manager->email }}</p></div>
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td>{{ $branch->address }}</td>
                                    <td class="date-cell" style="text-align: right">{{ $branch->updated_at }}</td>
                                    <td class="date-cell" style="text-align: right">{{ $branch->created_at }}</td>
                                    <td class="actions">
                                        <button class="icon-btn edit open-modal" title="{{ lang("Edit") }}" data-modal="editModal-{{ $branch->id }}"><i class="fa-solid fa-pen"></i></button>
                                        <button class="icon-btn delete open-modal" title="{{ lang("Delete") }}" data-modal="deleteModal-{{ $branch->id }}"><i class="fa-solid fa-trash"></i></button>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="9999" class="date-cell" style="text-align: center">{{ lang("No data.") }}</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="footer">{{ $branches->links() }}</div>
            </div>
        </div>

        <div id="addCategoryModal" class="modal">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="modal-title">
                        <div class="modal-icon"><i class="fa-solid fa-box"></i></div>
                        <div>
                            <h2>{{ lang("New Branch") }}</h2>
                            <p>{{ lang("Add a new branch.") }}</p>
                        </div>
                    </div>
                    <button class="close-modal" type="button"><i class="fa-solid fa-xmark"></i></button>
                </div>
                <form method="POST" action="{{ route('branch.post') }}">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group">
                            <label>{{ lang("Name") }}</label>
                            <input type="text" placeholder="{{ lang("Name") }}" name="name" required>
                        </div>
                        <div class="form-group">
                            <label>{{ lang("Address") }}</label>
                            <input type="text" placeholder="{{ lang("Address") }}" name="address" required>
                        </div>
                        <div class="form-group">
                            <label>{{ lang("Manager") }}</label>
                            <select name="manager_id">
                                <option value="" selected disabled>-- {{ lang("Select Manager") }} --</option>
                                @foreach ($managers as $manager)
                                    <option value="{{ $manager->id }}">{{ $manager->name }} - {{ $manager->email }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button class="btn-secondary modal-close" type="button">{{ lang("Cancel") }}</button>
                        <button class="btn-primary" type="submit"><i class="fa-solid fa-floppy-disk"></i> {{ lang("Save") }}</button>
                    </div>
                </form>
            </div>
        </div>

        @foreach ($branches as $branch)
            <div id="editModal-{{ $branch->id }}" class="modal">
                <div class="modal-content">
                    <div class="modal-header">
                        <div class="modal-title">
                            <div class="modal-icon"><i class="fa-solid fa-box"></i></div>
                            <div>
                                <h2>{{ lang("Edit Branch") }}</h2>
                                <p>{{ lang("Edit") }} #{{ $branch->normalizedId() }}.</p>
                            </div>
                        </div>
                        <button class="close-modal" type="button"><i class="fa-solid fa-xmark"></i></button>
                    </div>
                    <form method="POST" action="{{ route('branch.edit', ['id' => $branch->id]) }}">
                        @csrf
                        @method("PUT")
                        <div class="modal-body">
                            <div class="form-group">
                                <label>{{ lang("Branch Name") }}</label>
                                <input type="text" placeholder="{{ lang("Example: Comp.") }}" name="name" required value="{{ $branch->name }}">
                            </div>
                            <div class="form-group">
                                <label>{{ lang("Branch Address") }}</label>
                                <input type="text" placeholder="{{ lang("Example: Comp.") }}" name="address" required value="{{ $branch->address }}">
                            </div>
                            <div class="form-group">
                                <label>{{ lang("Manager") }}</label>
                                <select name="manager_id" required>
                                    <option value="" selected disabled>-- {{ lang("Select Manager") }} --</option>
                                    @foreach ($managers as $manager)
                                        <option value="{{ $manager->id }}" @selected($manager->id == ($branch->manager->id ?? 0))>{{ $manager->name }} - {{ $manager->email }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button class="btn-secondary modal-close" type="button">{{ lang("Cancel") }}</button>
                            <button class="btn-primary" type="submit"><i class="fa-solid fa-floppy-disk"></i> {{ lang("Save") }}</button>
                        </div>
                    </form>
                </div>
            </div>

            <div id="deleteModal-{{ $branch->id }}" class="modal">
                <div class="modal-content">
                    <div class="modal-header">
                        <div class="modal-title">
                            <div class="modal-icon"><i class="fa-solid fa-box"></i></div>
                            <div>
                                <h2>{{ lang("Delete Branch") }}</h2>
                                <p>{{ lang("Delete") }} #{{ $branch->normalizedId() }}.</p>
                            </div>
                        </div>
                        <button class="close-modal" type="button"><i class="fa-solid fa-xmark"></i></button>
                    </div>
                    <form method="POST" action="{{ route('branch.delete', ['id' => $branch->id]) }}">
                        @csrf
                        @method("DELETE")
                        <div style="padding: 16px">
                            <p style="margin-bottom: 12px">{{ lang("Are you sure you want to delete this branch?") }}</p>
                            <ul class="info-list">
                                <li><span class="label">{{ lang("Name") }}</span><span class="value">{{ $branch->name }}</span></li>
                                <li><span class="label">{{ lang("Manager") }}</span><span class="value">{{ $branch->manager->name ?? "-" }}</span></li>
                                <li><span class="label">{{ lang("Manager Email") }}</span><span class="value">{{ $branch->manager->email ?? "-" }}</span></li>
                            </ul>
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
