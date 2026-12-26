
<aside class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <div class="logo-icon">
            <i class="fa-solid fa-store"></i>
        </div>

        <div class="logo-text">
            <h1>Muarra POS</h1>
            @authany
                @if (currentUser()->role_id == 1)
                    <p>{{ currentUser()->name }}</p>
                @elseif (currentUser()->role_id == 3)
                    <p>{{ currentUser()->branch->name }}</p>
                @else
                    <p>{{ currentUser()->tenant->name }}</p>
                @endif
            @endauthany
        </div>

        <button type="button" class="sidebar-close" id="sidebarClose" aria-label="Close sidebar">
            <i class="fa-solid fa-xmark"></i>
        </button>
    </div>

    <nav id="sidebar-menu">
        @if(currentUser()->role_id == 2)
            <div class="menu-group">
                <span class="menu-title">Main Menu</span>

                <a class="menu-item {{ request()->routeIs('dashboard.index') ? 'active' : '' }}" href="{{ route('dashboard.index') }}">
                    <i class="fa-solid fa-house"></i>
                    <span>{{ lang("Dashboard") }}</span>
                </a>

                <a class="menu-item {{ request()->routeIs('order.index') ? 'active' : '' }}" href="{{ route('order.index') }}">
                    <i class="fa-solid fa-cart-shopping"></i>
                    <span>{{ lang("Orders") }}</span>
                </a>

                <a class="menu-item {{ request()->routeIs('shift.*') ? 'active' : '' }}" href="{{ route('shift.index') }}">
                    <i class="fa-solid fa-clock"></i>
                    <span>{{ lang("Shifts") }}</span>
                </a>

                <a class="menu-item {{ request()->routeIs('branch.*') ? 'active' : '' }}" href="{{ route('branch.index') }}">
                    <i class="fa-solid fa-code-branch"></i>
                    <span>{{ lang("Branches") }}</span>
                </a>

                <a class="menu-item {{ request()->routeIs('staff.index') ? 'active' : '' }}" href="{{ route('staff.index') }}">
                    <i class="fa-solid fa-users"></i>
                    <span>{{ lang("Staff") }}</span>
                </a>

                <a class="menu-item {{ request()->routeIs('staff.absensi.*') ? 'active' : '' }}" href="{{ route('staff.absensi.index') }}">
                    <i class="fa-solid fa-calendar-check"></i>
                    <span>{{ lang("Attendance") }}</span>
                </a>
            </div>

            <div class="menu-group">
                <span class="menu-title">Items</span>

                <a class="menu-item {{ request()->routeIs('product.*') ? 'active' : '' }}" href="{{ route('product.index') }}">
                    <i class="fa-solid fa-box-open"></i>
                    <span>{{ lang("Products") }}</span>
                </a>

                <a class="menu-item {{ request()->routeIs('category.index') ? 'active' : '' }}" href="{{ route('category.index') }}">
                    <i class="fa-solid fa-layer-group"></i>
                    <span>{{ lang("Categories") }}</span>
                </a>

                <a class="menu-item {{ request()->routeIs('discount.index') ? 'active' : '' }}" href="{{ route('discount.index') }}">
                    <i class="fa-solid fa-tags"></i>
                    <span>{{ lang("Discounts") }}</span>
                </a>
            </div>

            <div class="menu-group">
                <span class="menu-title">Inventory</span>

                <a class="menu-item {{ request()->routeIs('stock.index') ? 'active' : '' }}" href="{{ route('stock.index') }}">
                    <i class="fa-solid fa-boxes-stacked"></i>
                    <span>{{ lang("Stocks") }}</span>
                </a>

                <a class="menu-item {{ request()->routeIs('supply.index') ? 'active' : '' }}" href="{{ route('supply.index') }}">
                    <i class="fa-solid fa-truck-ramp-box"></i>
                    <span>{{ lang("Supplies") }}</span>
                </a>

                <a class="menu-item {{ request()->routeIs('inventory-history.index') ? 'active' : '' }}" href="{{ route('inventory-history.index') }}">
                    <i class="fa-solid fa-clock-rotate-left"></i>
                    <span>{{ lang("History") }}</span>
                </a>

                <a class="menu-item {{ request()->routeIs('stock-report.*') ? 'active' : '' }}" href="{{ route('stock-report.index') }}">
                    <i class="fa-solid fa-clipboard-list"></i>
                    <span>{{ lang("Stock Reports") }}</span>
                </a>
            </div>

            <div class="menu-group">
                <span class="menu-title">Finance</span>

                <a class="menu-item">
                    <i class="fa-solid fa-chart-pie"></i>
                    <span>{{ lang("Dashboard") }}</span>
                </a>

                <a class="menu-item {{ request()->routeIs('wallet.main.index') ? 'active' : '' }}" href="{{ route('wallet.main.index') }}">
                    <i class="fa-solid fa-wallet"></i>
                    <span>Wallet</span>
                </a>

                <a class="menu-item {{ request()->routeIs('wallet.history.index') ? 'active' : '' }}" href="{{ route('wallet.history.index') }}">
                    <i class="fa-solid fa-clock-rotate-left"></i>
                    <span>{{ lang("History") }}</span>
                </a>

                <a class="menu-item {{ request()->routeIs('wallet.branch') ? 'active' : '' }}" href="{{ route('wallet.branch') }}">
                    <i class="fa-solid fa-building-columns"></i>
                    <span>Branch</span>
                </a>
            </div>

        @elseif (currentUser()->role_id == 3)
            <div class="menu-group">
                <span class="menu-title">Main Menu</span>

                <a class="menu-item {{ request()->routeIs('dashboard.index') ? 'active' : '' }}" href="{{ route('dashboard.index') }}">
                    <i class="fa-solid fa-house"></i>
                    <span>{{ lang("Dashboard") }}</span>
                </a>

                <a class="menu-item {{ request()->routeIs('order.index') ? 'active' : '' }}" href="{{ route('order.index') }}">
                    <i class="fa-solid fa-cart-shopping"></i>
                    <span>{{ lang("Orders") }}</span>
                </a>

                <a class="menu-item {{ request()->routeIs('shift.*') ? 'active' : '' }}" href="{{ route('shift.index') }}">
                    <i class="fa-solid fa-clock"></i>
                    <span>{{ lang("Shifts") }}</span>
                </a>

                <a class="menu-item {{ request()->routeIs('staff.index') ? 'active' : '' }}" href="{{ route('staff.index') }}">
                    <i class="fa-solid fa-users"></i>
                    <span>{{ lang("Staff") }}</span>
                </a>

                <a class="menu-item {{ request()->routeIs('staff.absensi.*') ? 'active' : '' }}" href="{{ route('staff.absensi.index') }}">
                    <i class="fa-solid fa-calendar-check"></i>
                    <span>{{ lang("Attendance") }}</span>
                </a>
            </div>

            <div class="menu-group">
                <span class="menu-title">Items</span>

                <a class="menu-item {{ request()->routeIs('product.*') ? 'active' : '' }}" href="{{ route('product.index') }}">
                    <i class="fa-solid fa-box-open"></i>
                    <span>{{ lang("Products") }}</span>
                </a>

                <a class="menu-item {{ request()->routeIs('category.index') ? 'active' : '' }}" href="{{ route('category.index') }}">
                    <i class="fa-solid fa-layer-group"></i>
                    <span>{{ lang("Categories") }}</span>
                </a>

                <a class="menu-item {{ request()->routeIs('discount.index') ? 'active' : '' }}" href="{{ route('discount.index') }}">
                    <i class="fa-solid fa-tags"></i>
                    <span>{{ lang("Discounts") }}</span>
                </a>
            </div>

            <div class="menu-group">
                <span class="menu-title">Inventory</span>

                <a class="menu-item {{ request()->routeIs('stock.index') ? 'active' : '' }}" href="{{ route('stock.index') }}">
                    <i class="fa-solid fa-boxes-stacked"></i>
                    <span>{{ lang("Stocks") }}</span>
                </a>

                <a class="menu-item {{ request()->routeIs('supply.index') ? 'active' : '' }}" href="{{ route('supply.index') }}">
                    <i class="fa-solid fa-truck-ramp-box"></i>
                    <span>{{ lang("Supplies") }}</span>
                </a>

                <a class="menu-item {{ request()->routeIs('inventory-history.index') ? 'active' : '' }}" href="{{ route('inventory-history.index') }}">
                    <i class="fa-solid fa-clock-rotate-left"></i>
                    <span>{{ lang("History") }}</span>
                </a>

                <a class="menu-item {{ request()->routeIs('stock-report.*') ? 'active' : '' }}" href="{{ route('stock-report.index') }}">
                    <i class="fa-solid fa-clipboard-list"></i>
                    <span>{{ lang("Stock Reports") }}</span>
                </a>
            </div>

            <div class="menu-group">
                <span class="menu-title">Finance</span>

                <a class="menu-item {{ request()->routeIs('wallet.main.index') ? 'active' : '' }}" href="{{ route('wallet.main.index') }}">
                    <i class="fa-solid fa-wallet"></i>
                    <span>Wallet</span>
                </a>

                <a class="menu-item {{ request()->routeIs('wallet.history.index') ? 'active' : '' }}" href="{{ route('wallet.history.index') }}">
                    <i class="fa-solid fa-clock-rotate-left"></i>
                    <span>{{ lang("History") }}</span>
                </a>
            </div>

        @elseif (currentUser()->role_id == 1)
            <div class="menu-group">
                <span class="menu-title">MAIN</span>

                <a class="menu-item {{ request()->routeIs('tenant.*') ? 'active' : '' }}" href="{{ route('tenant.index') }}">
                    <i class="fa-solid fa-building"></i>
                    <span>Tenants</span>
                </a>

                <a class="menu-item {{ request()->routeIs('registered-user.*') ? 'active' : '' }}" href="{{ route('registered-user.index') }}">
                    <i class="fa-solid fa-user-plus"></i>
                    <span>Registered User</span>
                </a>
            </div>
        @endif
    </nav>

    <div class="sidebar-footer">
        <a class="menu-item {{ request()->routeIs('settings.*') ? 'active' : '' }}" href="{{ route('settings.index') }}">
            <i class="fa-solid fa-gear"></i>
            <span>{{ lang("Settings") }}</span>
        </a>

        <div class="profile-menu">
            <div class="profile-info">
                <div class="profile-avatar">
                    {{ strtoupper(substr(currentUser()->name, 0, 1)) }}
                </div>

                <div class="profile-details">
                    <span class="profile-name">
                        {{ currentUser()->name }}
                    </span>
                    <span class="profile-email">
                        {{ currentUser()->role->name }}
                    </span>
                </div>

                <a class="menu-item logout" href="{{ route('logout') }}">
                    <i class="fa-solid fa-right-from-bracket" style="transform: rotate(-180deg)"></i>
                </a>
            </div>
        </div>
    </div>
</aside>
