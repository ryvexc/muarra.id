@extends("layout.admin.main")

@section("content")
    @php
        $hasTenant = $tenant !== null;
        $canEditMerchant = $userdata instanceof \App\Models\User && $hasTenant;
        $selectedLanguage = old('language', $settings['general.language'] ?? 'id');
        $receiptSize = old('receipt_size', $settings['receipt.size'] ?? '58');
        $showBusinessAddress = ($settings['receipt.show_business_address'] ?? '1') === '1';
        $showCashierName = ($settings['receipt.show_cashier_name'] ?? '1') === '1';
    @endphp

    <section class="settings-page">
        <div class="page-header">
            <div>
                <h1>{{ lang("Settings") }}</h1>
                <p>{{ lang("Manage your account and business preferences.") }}</p>
            </div>
        </div>

        @if (session('success'))
            <div style="margin-bottom: 16px; padding: 12px 16px; border-radius: 10px; background: rgba(34, 197, 94, 0.12); border: 1px solid rgba(34, 197, 94, 0.35); color: #4ade80;">
                <i class="fa-solid fa-circle-check" style="margin-right: 6px;"></i>
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div style="margin-bottom: 16px; padding: 12px 16px; border-radius: 10px; background: rgba(239, 68, 68, 0.12); border: 1px solid rgba(239, 68, 68, 0.35); color: #f87171;">
                <ul style="margin: 0; padding-left: 18px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="settings-layout">
            <aside class="settings-navigation">
                <div class="settings-nav-group">
                    <span class="settings-nav-label">
                        {{ lang("ACCOUNT") }}
                    </span>

                    <a href="#general" class="settings-nav-item active">
                        <i class="fa-regular fa-user"></i>
                        <span>{{ lang("General") }}</span>
                    </a>

                    <a href="#security" class="settings-nav-item">
                        <i class="fa-solid fa-shield-halved"></i>
                        <span>{{ lang("Security") }}</span>
                    </a>
                </div>

                @if ($hasTenant)
                    <div class="settings-nav-group">
                        <span class="settings-nav-label">
                            {{ lang("BUSINESS") }}
                        </span>

                        <a href="#business" class="settings-nav-item">
                            <i class="fa-solid fa-store"></i>
                            <span>{{ lang("Merchant Profile") }}</span>
                        </a>

                        <a href="#receipt" class="settings-nav-item">
                            <i class="fa-solid fa-receipt"></i>
                            <span>{{ lang("Receipt") }}</span>
                        </a>

                        <a href="#landing-page" class="settings-nav-item">
                            <i class="fa-solid fa-panorama"></i>
                            <span>{{ lang("Landing Page") }}</span>
                        </a>
                    </div>
                @endif
            </aside>

            <div class="settings-content">
                {{-- General --}}
                <form action="{{ route('settings.post') }}" method="POST" class="settings-card" id="general">
                    @csrf
                    <input type="hidden" name="section" value="general">

                    <div class="settings-card-header">
                        <div>
                            <h3>{{ lang("General Information") }}</h3>
                            <p>{{ lang("Manage your personal account information.") }}</p>
                        </div>
                        <div class="settings-card-icon">
                            <i class="fa-regular fa-user"></i>
                        </div>
                    </div>

                    <div class="settings-form-grid">
                        <div class="settings-field">
                            <label>{{ lang("Full Name") }}</label>
                            <input
                                type="text"
                                name="name"
                                value="{{ old('name', $userdata->name) }}"
                                placeholder="{{ lang('Enter your name') }}"
                                required
                            >
                        </div>

                        <div class="settings-field">
                            <label>{{ lang("Email Address") }}</label>
                            <input
                                type="email"
                                name="email"
                                value="{{ old('email', $userdata->email ?? '') }}"
                                placeholder="{{ lang('Enter your email') }}"
                                required
                            >
                        </div>

                        <div class="settings-field">
                            <label>{{ lang("Role") }}</label>
                            <input type="text" value="{{ $userdata->role->name ?? '' }}" disabled>
                        </div>

                        <div class="settings-field">
                            <label>{{ lang("Language") }}</label>
                            <select name="language">
                                <option value="en" @selected($selectedLanguage === 'en')>English</option>
                                <option value="id" @selected($selectedLanguage === 'id')>Bahasa Indonesia</option>
                            </select>
                        </div>
                    </div>

                    <div class="settings-card-footer">
                        <span>{{ lang("Changes to your account information will appear here.") }}</span>
                        <button type="submit" class="settings-save-button">
                            {{ lang("Save Changes") }}
                        </button>
                    </div>
                </form>

                @if ($hasTenant)
                    {{-- Business Profile --}}
                    <form action="{{ route('settings.post') }}" method="POST" class="settings-card" id="business">
                        @csrf
                        <input type="hidden" name="section" value="business">

                        <div class="settings-card-header">
                            <div>
                                <h3>{{ lang("Merchant Profile") }}</h3>
                                <p>{{ lang("Configure your merchant information.") }}</p>
                            </div>
                            <div class="settings-card-icon">
                                <i class="fa-solid fa-store"></i>
                            </div>
                        </div>

                        <div class="settings-form-grid">
                            <div class="settings-field">
                                <label>{{ lang("Merchant Name") }}</label>
                                <input
                                    type="text"
                                    name="merchant_name"
                                    placeholder="{{ lang('Enter merchant name') }}"
                                    value="{{ old('merchant_name', $tenant->name) }}"
                                    @disabled(! $canEditMerchant)
                                    required
                                >
                            </div>

                            <div class="settings-field">
                                <label>{{ lang("Merchant Email") }}</label>
                                <input
                                    type="email"
                                    name="merchant_email"
                                    placeholder="{{ lang('Enter merchant email') }}"
                                    value="{{ old('merchant_email', $settings['merchant.email'] ?? '') }}"
                                    @disabled(! $canEditMerchant)
                                >
                            </div>

                            <div class="settings-field">
                                <label>{{ lang("Phone Number") }}</label>
                                <input
                                    type="tel"
                                    name="merchant_phone_number"
                                    placeholder="+62"
                                    value="{{ old('merchant_phone_number', $settings['merchant.phone_number'] ?? '') }}"
                                    @disabled(! $canEditMerchant)
                                >
                            </div>

                            <div class="settings-field">
                                <label>{{ lang("Website") }}</label>

                                <div class="slug-input-group">
                                    <span class="slug-prefix">https://</span>

                                    <input
                                        type="text"
                                        name="merchant_slug"
                                        placeholder="Enter your slug"
                                        value="{{ old('merchant_slug', $tenant->slug ?? '') }}"
                                        @disabled(! $canEditMerchant)
                                        required
                                    >

                                    <span class="slug-suffix">.muarra.id</span>
                                </div>
                            </div>

                            <div class="settings-field full-width">
                                <label>{{ lang("Business Address") }}</label>
                                <textarea
                                    rows="3"
                                    name="merchant_address"
                                    placeholder="{{ lang('Enter merchant address') }}"
                                    @disabled(! $canEditMerchant)
                                >{{ old('merchant_address', $settings['merchant.address'] ?? '') }}</textarea>
                            </div>
                        </div>

                        <div class="settings-card-footer">
                            <span>
                                {{ $canEditMerchant ? lang("Your business information can be displayed on receipts.") : lang("Only the business owner can update merchant profile.") }}
                            </span>
                            @if ($canEditMerchant)
                                <button type="submit" class="settings-save-button">
                                    {{ lang("Save Changes") }}
                                </button>
                            @endif
                        </div>
                    </form>

                    {{-- Receipt --}}
                    <form action="{{ route('settings.post') }}" method="POST" class="settings-card" id="receipt">
                        @csrf
                        <input type="hidden" name="section" value="receipt">

                        <div class="settings-card-header">
                            <div>
                                <h3>{{ lang("Receipt Settings") }}</h3>
                                <p>{{ lang("Customize how transaction receipts are printed.") }}</p>
                            </div>
                            <div class="settings-card-icon">
                                <i class="fa-solid fa-receipt"></i>
                            </div>
                        </div>

                        <div class="settings-form-grid">
                            <div class="settings-field">
                                <label>{{ lang("Receipt Size") }}</label>
                                <select name="receipt_size">
                                    <option value="58" @selected($receiptSize === '58')>58 mm</option>
                                    <option value="80" @selected($receiptSize === '80')>80 mm</option>
                                </select>
                            </div>

                            <div class="settings-field">
                                <label>{{ lang("Receipt Footer") }}</label>
                                <input
                                    type="text"
                                    name="receipt_footer"
                                    value="{{ old('receipt_footer', $settings['receipt.footer'] ?? '') }}"
                                    placeholder="{{ lang('Thank you for your purchase!') }}"
                                >
                            </div>
                        </div>

                        <div class="settings-options">
                            <label class="settings-option">
                                <div>
                                    <strong>{{ lang("Show Business Address") }}</strong>
                                    <span>{{ lang("Display your business address on receipts.") }}</span>
                                </div>
                                <input type="checkbox" name="receipt_show_business_address" value="1" @checked($showBusinessAddress)>
                                <span class="settings-switch"></span>
                            </label>

                            <label class="settings-option">
                                <div>
                                    <strong>{{ lang("Show Cashier Name") }}</strong>
                                    <span>{{ lang("Display the cashier name on receipts.") }}</span>
                                </div>
                                <input type="checkbox" name="receipt_show_cashier_name" value="1" @checked($showCashierName)>
                                <span class="settings-switch"></span>
                            </label>
                        </div>

                        <div class="settings-card-footer">
                            <span>{{ lang("Receipt preferences apply to printed transactions.") }}</span>
                            <button type="submit" class="settings-save-button">
                                {{ lang("Save Changes") }}
                            </button>
                        </div>
                    </form>

                    {{-- Landing Page --}}
                    <div class="settings-card" id="landing-page">
                        <div class="settings-card-header">
                            <div>
                                <h3>{{ lang("Landing Page") }}</h3>
                                <p>{{ lang("Manage banner images displayed on your landing page.") }}</p>
                            </div>
                            <div class="settings-card-icon">
                                <i class="fa-solid fa-panorama"></i>
                            </div>
                        </div>

                        @if ($canEditMerchant)
                            <form
                                action="{{ route('settings.landing.banners.store') }}"
                                method="POST"
                                enctype="multipart/form-data"
                                style="display: flex; align-items: flex-end; justify-content: space-between; gap: 12px; flex-wrap: wrap; margin-bottom: 20px;"
                            >
                                @csrf
                                <div class="settings-field" style="flex: 1; min-width: 240px;">
                                    <label>{{ lang("Upload Banner Images") }}</label>
                                    <input
                                        type="file"
                                        name="banners[]"
                                        accept="image/png,image/jpeg,image/webp"
                                        multiple
                                        required
                                    >
                                    <span class="product-image-hint">{{ lang("JPG, PNG, or WEBP. Max 5MB each.") }}</span>
                                </div>
                                <button type="submit" class="settings-save-button">
                                    <i class="fa-solid fa-upload" style="margin-right: 6px;"></i>
                                    {{ lang("Upload Banner") }}
                                </button>
                            </form>
                        @endif

                        <div class="table-wrap">
                            <table>
                                <thead>
                                    <tr>
                                        <th style="width: 0;">#</th>
                                        <th style="width: 0;">{{ lang("PREVIEW") }}</th>
                                        <th>{{ lang("FILE") }}</th>
                                        <th style="width: 0; text-align: right;">{{ lang("ACTIONS") }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($bannerImages as $index => $bannerPath)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>
                                                <a href="{{ asset('storage/'.$bannerPath) }}" target="_blank" rel="noopener noreferrer">
                                                    <img
                                                        src="{{ asset('storage/'.$bannerPath) }}"
                                                        alt="Banner {{ $index + 1 }}"
                                                        style="width: 120px; height: 56px; object-fit: cover; border-radius: 8px; border: 1px solid var(--border); display: block;"
                                                    >
                                                </a>
                                            </td>
                                            <td class="date-cell">{{ basename($bannerPath) }}</td>
                                            <td class="actions">
                                                <a
                                                    class="icon-btn primary"
                                                    href="{{ asset('storage/'.$bannerPath) }}"
                                                    target="_blank"
                                                    rel="noopener noreferrer"
                                                    title="{{ lang('View Banner') }}"
                                                >
                                                    <i class="fa-solid fa-eye"></i>
                                                </a>
                                                @if ($canEditMerchant)
                                                    <form
                                                        action="{{ route('settings.landing.banners.delete') }}"
                                                        method="POST"
                                                        style="display: inline;"
                                                        onsubmit="return confirm('{{ lang('Are you sure you want to delete this banner image?') }}');"
                                                    >
                                                        @csrf
                                                        @method('DELETE')
                                                        <input type="hidden" name="banner_path" value="{{ $bannerPath }}">
                                                        <button type="submit" class="icon-btn delete" title="{{ lang('Delete') }}">
                                                            <i class="fa-solid fa-trash"></i>
                                                        </button>
                                                    </form>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="date-cell" style="text-align: center;">
                                                {{ lang("No banner images uploaded yet.") }}
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <div class="settings-card-footer">
                            <span>
                                {{ $canEditMerchant ? lang("Uploaded banner images are saved for your tenant landing page.") : lang("Only the business owner can manage landing page banners.") }}
                            </span>
                        </div>
                    </div>
                @endif

                {{-- Security --}}
                <form action="{{ route('settings.post') }}" method="POST" class="settings-card" id="security">
                    @csrf
                    <input type="hidden" name="section" value="security">

                    <div class="settings-card-header">
                        <div>
                            <h3>{{ lang("Security") }}</h3>
                            <p>{{ lang("Keep your account secure.") }}</p>
                        </div>
                        <div class="settings-card-icon">
                            <i class="fa-solid fa-shield-halved"></i>
                        </div>
                    </div>

                    <div class="settings-form-grid">
                        <div class="settings-field full-width">
                            <label>{{ lang("Current Password") }}</label>
                            <input
                                type="password"
                                name="current_password"
                                placeholder="{{ lang('Enter current password') }}"
                                required
                            >
                        </div>

                        <div class="settings-field">
                            <label>{{ lang("New Password") }}</label>
                            <input
                                type="password"
                                name="new_password"
                                placeholder="{{ lang('Enter new password') }}"
                                required
                            >
                        </div>

                        <div class="settings-field">
                            <label>{{ lang("Confirm New Password") }}</label>
                            <input
                                type="password"
                                name="new_password_confirmation"
                                placeholder="{{ lang('Confirm new password') }}"
                                required
                            >
                        </div>
                    </div>

                    <div class="settings-card-footer">
                        <span>{{ lang("Use a strong password to protect your account.") }}</span>
                        <button type="submit" class="settings-save-button">
                            {{ lang("Update Password") }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>
@endsection

@section("script")
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const navItems = document.querySelectorAll('.settings-nav-item');
            const sections = document.querySelectorAll('.settings-card');

            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        navItems.forEach(item => {
                            item.classList.toggle(
                                'active',
                                item.getAttribute('href') === `#${entry.target.id}`
                            );
                        });
                    }
                });
            }, {
                rootMargin: '-20% 0px -65% 0px'
            });

            sections.forEach(section => observer.observe(section));
        });
    </script>
@endsection
