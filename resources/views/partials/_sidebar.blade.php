<nav class="main-nav" role="navigation">

    <!-- Mobile menu toggle button (hamburger/x icon) -->
    <input id="main-menu-state" type="checkbox" />
    <label class="main-menu-btn" for="main-menu-state">
        <span class="main-menu-btn-icon"></span> Toggle main menu visibility
    </label>

    <!-- Sample menu definition -->
    <ul id="main-menu" class="sm sm-blue">
        <li>
            <a href="{{ url('/') }}">
                <i class="fa fa-home" style="font-size:20px"></i>Dashboard
            </a>
        </li>
        @if (session('roleId') == 2)
            <li>
                <a href="{{ route('orders') }}">
                    <i class="fa-solid fa-shopping-bag"></i>Orders
                </a>
            </li>
            <li>
                <a href="#">
                    <i class="fa-solid fa-utensils"></i>Menus
                </a>
                <ul>
                    <li>
                        <a href="{{ route('menus.form.add') }}">
                            <i class="fa-solid fa-code-commit"></i>Add New Menu
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('menus') }}">
                            <i class="fa-solid fa-code-commit"></i>Menu List
                        </a>
                    </li>
                </ul>
            </li>
            @if (session('role') == 'owner')
                <li>
                    <a href="{{ route('owner.workers') }}">
                        <i class="fa-solid fa-users"></i>Employees
                    </a>
                </li>
            @endif
        @endif
        @if (session('roleId') == 1)
            <li>
                <a href="{{ route('admin.owners') }}">
                    <i class="fa-solid fa-users"></i>Owners
                </a>
            </li>
            <li>
                <a href="{{ route('admin.restaurants') }}">
                    <i class="fa-regular fa-building"></i>Restaurants
                </a>
            </li>
        @endif
        <li>
            <a href="{{ route('admin.feedbacks') }}">
                <i class="fa-regular fa-comment"></i>
                Customer feedback
            </a>
        </li>
    </ul>
</nav>
