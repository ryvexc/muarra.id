@extends("layout.admin.main")

@section("content")
    <section>
        <div class="page-header">
            <div>
                <h1>{{ lang("Products") }}</h1>
                <p>{{ lang("Manage all products in one place.") }}</p>
            </div>
            
            @if (currentUser()->role->id == 2)
                <a class="btn-primary" href="{{ route('product.create') }}">
                    <i class="fa-solid fa-plus"></i>
                    {{ lang("New Product") }}
                </a>
            @endif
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
                        <label style="white-space: nowrap">{{ lang("Category") }}</label>
                        <select name="category_id" required
                            onchange="filter(this)"
                        >
                            <option value="" selected>{{ lang("All") }}</option>

                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected(request('category_id') == $category->id)>{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group form-group-compact" style="width: 100%">
                        <label style="white-space: nowrap">{{ lang("Subcategory") }}</label>
                        <select name="subcategory_id" required
                            onchange="filter(this)"
                        >
                            <option value="" selected>{{ lang("All") }}</option>

                            @foreach ($subcategories as $subcategory)
                                <option value="{{ $subcategory->id }}" @selected(request('subcategory_id') == $subcategory->id)>{{ $subcategory->name }}</option>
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
                        <button class="btn-success" onclick="window.location.href = '{{ route('product.export', request()->query()) }}'">
                            <i class="fa-solid fa-file-excel"></i>
                        </button>
                    </div>
                </div>
                
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th style="width: 0;">{{ lang("PRODUCT ID") }}</th>
                                <th style="width: 0;">{{ lang("IMAGE") }}</th>
                                <th style="width: 0;">{{ lang("NAME") }}</th>
                                <th style="width: 0;">{{ lang("CATEGORY") }}</th>
                                <th style="width: 0;">{{ LANG("SUBCATEGORY") }}</th>
                                <th style="width: 0;">{{ LANG("HARGA JUAL") }}</th>
                                <th>HARGA MODAL</th>
                                <th style="width: 0;">{{ LANG("UPDATED AT") }}</th>
                                <th style="width: 0;">{{ LANG("CREATED AT") }}</th>
                                @if (currentUser()->role->id <= 2)
                                    <th style="width: 0; text-align: right">{{ lang("ACTION") }}</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($products as $product)
                                <tr>
                                    <td>
                                        <div class="order-id"><span class="dot"></span>#{{ $product->normalizedId() }}</div>
                                    </td>
                                    <td>
                                        <div class="product-thumb">
                                            @if ($product->image_path)
                                                <img src="{{ asset('storage/'.$product->image_path) }}" alt="{{ $product->name }}">
                                            @else
                                                <i class="fa-regular fa-image"></i>
                                            @endif
                                        </div>
                                    </td>
                                    <td>{{ $product->name }}</td>
                                    <td>{{ $product->category->name ?? "-" }}</td>
                                    <td>{{ $product->subcategory->name ?? "-" }}</td>
                                    <td>{{ App\Support\Currency::format("IDR", $product->harga_jual) }}</td>
                                    <td>{{ App\Support\Currency::format("IDR", $product->harga_modal) }}</td>
                                    <td class="date-cell">{{ $product->updated_at }}</td>
                                    <td class="date-cell">{{ $product->created_at }}</td>
                                    @if (currentUser()->role->id <= 2)
                                        <td class="actions">
                                            <a class="icon-btn edit" href="{{ route('product.edit.form', ['id' => $product->id]) }}" title="Edit">
                                                <i class="fa-solid fa-pen"></i>
                                            </a>

                                            <button class="icon-btn delete open-modal" data-modal="deleteModal-{{ $product->id }}" title="Delete">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </td>
                                    @endif
                                </tr>
                            @empty
                                <tr>
                                    <td colSpan="9999" class="date-cell" style="text-align: center">{{ LANG("No data.") }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                <div class="footer">
                    {{ $products->links() }}
                </div>
            </div>
        </div>

        @foreach ($products as $product)
            <div id="deleteModal-{{ $product->id }}" class="modal">
                <div class="modal-content">

                    <div class="modal-header">
                        <div class="modal-title">
                            <div class="modal-icon">
                                <i class="fa-solid fa-box"></i>
                            </div>
                            <div>
                                <h2>{{ lang("Delete Product") }}</h2>
                                <p>{{ lang("Delete") }} #{{ $product->normalizedId() }}.</p>
                            </div>
                        </div>

                        <button class="close-modal" type="button">
                            <i class="fa-solid fa-xmark"></i>
                        </button>
                    </div>

                    <form method="POST" action="{{ route('product.delete', ['id' => $product->id]) }}">
                        @csrf
                        @method("DELETE")

                        <div style="padding: 16px">
                            <p style="margin-bottom: 12px">{{ lang("Are you sure you wanna delete this Product?") }}</p>
    
                            <ul class="info-list">
                                <li>
                                    <span class="label">{{ lang("Name") }}</span>
                                    <span class="value">{{ $product->name }}</span>
                                </li>
    
                                <li>
                                    <span class="label">{{ lang("Category") }}</span>
                                    <span class="value">{{ $product->category->name }}</span>
                                </li>
    
                                <li>
                                    <span class="label">{{ lang("Subcategory") }}</span>
                                    <span class="value">{{ $product->subcategory->name ?? "-" }}</span>
                                </li>
    
                                <li>
                                    <span class="label">{{ lang("Last Updated") }}</span>
                                    <span class="value">{{ $product->updated_at }}</span>
                                </li>

                                <li>
                                    <span class="label">{{ lang("Created At") }}</span>
                                    <span class="value">{{ $product->created_at }}</span>
                                </li>
                            </ul>
                        </div>

                        <div class="modal-footer">
                            <button class="btn-secondary modal-close" type="button">{{ lang("Cancel") }}</button>
                            <button class="btn-primary" type="submit">
                                <i class="fa-solid fa-floppy-disk"></i>
                                {{ lang("Yes, Delete it") }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        @endforeach
    </section>
@endsection

@section("script")
    <script>
        document.querySelectorAll('.currency-input').forEach(input => {
            input.addEventListener('input', function () {
                let raw = this.value.replace(/\D/g, '');

                this.value = raw
                    ? new Intl.NumberFormat('id-ID').format(Number(raw))
                    : '';

                // Cari hidden input yang namanya *_raw
                const rawInput = document.getElementById(`${this.id}_raw`);

                if (rawInput) {
                    rawInput.value = raw;
                }
            });
        });
    </script>
@endsection