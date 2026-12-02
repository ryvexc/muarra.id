@extends("layout.admin.main")

@section("content")
    <section>
        <div class="page-header">
            <div>
                <h1>{{ lang("Incoming Supplies") }}</h1>
                <p>{{ lang("Manage all your incoming supplies.") }}</p>
            </div>
            
            <button class="btn-primary open-modal" data-modal="addModal">
                <i class="fa-solid fa-plus"></i>
                {{ lang("New Supply") }}
            </button>
        </div>
        <div>
            <div style="display: flex; justify-content: space-between; width: 100%">
                <div style="display: inline-flex; gap:16px; margin-bottom: 20px;">
                    <div class="form-group form-group-compact" style="width: 100%">
                        <label>{{ lang("Per Page") }}</label>
                        <select name="per_page" required
                            onchange="filter(this)"
                        >
                            @foreach ([10, 25, 50, 100, "All"] as $per_page_value)
                                <option value="{{ $per_page_value }}" @selected(request('per_page') == $per_page_value)>{{ $per_page_value }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group form-group-compact" style="width: 100%">
                        <label style="white-space: nowrap">{{ lang("Branch") }}</label>
                        <select name="branch_id" required
                            onchange="filter(this)"
                        >
                            <option value="" selected>{{ lang("All") }}</option>

                            @foreach ($branches as $branch)
                                <option value="{{ $branch->id }}" @selected(request('branch_id') == $branch->id)>{{ $branch->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div style="display: inline-flex; gap: 20px;">
                    <div class="form-group form-group-compact" style="width: 100%">
                        <label>{{ lang("From") }}</label>
                        <input
                            type="date"
                            name="start_date"
                            value="{{ request('start_date') }}"
                            onchange="filter(this)"
                        >
                    </div>

                    <div class="form-group form-group-compact" style="width: 100%">
                        <label>{{ lang("To") }}</label>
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
                        <input id="implementSearch-input" placeholder="{{ lang("I'm looking for...") }}">
                    </div>
                    
                    <div class="toolbar-right">

                    </div>
                </div>
                
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th style="width: 0;">ID</th>
                                <th style="width: 0;">ID BARANG</th>
                                <th style="width: 0;">NAMA BARANG</th>
                                <th style="width: 0;">JUMLAH</th>
                                <th style="width: 0;">SATUAN</th>
                                <th style="width: 0;">{{ lang("BRANCH") }}</th>
                                <th style="">{{ lang("TOTAL PRICE") }}</th>
                                <th style="width: 0; text-align: right">{{ lang("CREATED AT") }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($supplies as $supply)
                                <tr>
                                    <td>
                                        <div class="order-id"><span class="dot"></span>#{{ $supply->normalizedId() }}</div>
                                    </td>
                                    <td>#{{ $supply->ingredient->normalizedId() }}</td>
                                    <td>
                                        {{ $supply->ingredient->name }}
                                        @if ($supply->ingredient->deleted_at)
                                            <span style="color:#f87171">({{ lang("DELETED") }})</span>
                                        @endif
                                    </td>
                                    <td style="text-align: right">{{ $supply->quantity }}</td>
                                    <td>{{ $supply->ingredient->unit_of_measurement->symbol }}</td>
                                    <td>{{ $supply->branch->name }}</td>
                                    <td>{{ App\Support\Currency::format("IDR", $supply->ingredient->harga_satuan * $supply->quantity) }}</td>
                                    <td class="date-cell" style="text-align: right">{{ $supply->created_at }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colSpan="9999" class="date-cell" style="text-align: center">{{ lang("No data.") }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                <div class="footer">
                    {{ $supplies->links() }}
                </div>
            </div>
        </div>

        <div id="addModal" class="modal">
            <div class="modal-content">

                <div class="modal-header">
                    <div class="modal-title">
                        <div class="modal-icon">
                            <i class="fa-solid fa-box"></i>
                        </div>
                        <div>
                            <h2>{{ lang("New Supply") }}</h2>
                            <p>{{ lang("Supply your stock.") }}</p>
                        </div>
                    </div>

                    <button class="close-modal" type="button">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>

                <form method="POST" action="{{ route('supply.post') }}">
                    @csrf
                    <div class="modal-body">
                        @if (currentUser()->role->id == 2)
                            <div class="form-group">
                                <label>{{ lang("Branch") }}</label>
                                <select name="branch_id" required>
                                    <option value="" selected disabled>-- {{ lang("Select Branch") }} --</option>

                                    @foreach ($branches as $branch)
                                        <option value="{{ $branch->id }}">#{{ $branch->normalizedId() }} - {{ $branch->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        @endif

                        <div class="form-group">
                            <label>Barang</label>
                            <select name="ingredient_id" required>
                                <option value="" selected disabled>-- {{ lang("Select Ingredient") }} --</option>

                                @foreach ($ingredients as $ingredient)
                                    <option value="{{ $ingredient->id }}">#{{ $ingredient->normalizedId() }} - {{ $ingredient->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label>{{ lang("Quantity") }}</label>
                            <input type="number" placeholder="0" name="quantity" required>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button class="btn-secondary modal-close" type="button">{{ lang("Cancel") }}</button>
                        <button class="btn-primary" type="submit">
                            <i class="fa-solid fa-floppy-disk"></i>
                            {{ lang("Save") }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>
@endsection

@section("script")
    
@endsection