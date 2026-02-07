<style>
    .navbar-custom {
        background: linear-gradient(135deg, #4f46e5 0%, #3730a3 100%);
        padding: 0.70rem 0;
        flex-shrink: 0;
    }
    
    .nav-search-container {
        position: relative;
        max-width: 320px;
        width: 100%;
    }

    .nav-search-input {
        background: rgba(255, 255, 255, 0.12);
        border: 1px solid rgba(255, 255, 255, 0.15);
        border-radius: 8px;
        color: white !important;
        padding-left: 2.5rem;
        padding-right: 2.5rem;
        font-size: 0.875rem;
        transition: all 0.25s ease;
    }

    .nav-search-input::placeholder {
        color: rgba(255, 255, 255, 0.6);
        font-size: 0.8rem;
    }

    .nav-search-input:focus {
        background: rgba(255, 255, 255, 0.2);
        box-shadow: 0 0 0 4px rgba(255, 255, 255, 0.05);
        border-color: rgba(255, 255, 255, 0.3);
        outline: none;
    }

    .search-icon-nav {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: rgba(255, 255, 255, 0.5);
        z-index: 5;
    }

    .clear-search-btn {
        position: absolute;
        right: 10px;
        top: 50%;
        transform: translateY(-50%);
        background: none;
        border: none;
        color: rgba(255, 255, 255, 0.6);
        padding: 0;
        cursor: pointer;
        z-index: 10;
        display: none;
        transition: color 0.2s;
    }

    .clear-search-btn:hover {
        color: white;
    }

    .btn-quick-add {
        background: white;
        color: #4f46e5;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.85rem;
        padding: 0.5rem 1rem;
        border: none;
        transition: all 0.2s;
    }

    .nav-link-custom {
        color: rgba(255, 255, 255, 0.8) !important;
        font-weight: 500;
        font-size: 0.9rem;
        padding: 0.5rem 1rem !important;
        transition: all 0.2s;
    }

    .nav-link-custom:hover, .nav-link-custom.active {
        color: white !important;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 8px;
    }

    .system-breadcrumb {
        background: white;
        border-bottom: 1px solid #e2e8f0;
        flex-shrink: 0;
    }
</style>

<nav class="navbar navbar-expand-xl navbar-dark navbar-custom shadow-sm">
    <div class="container-fluid px-lg-5">
        <a class="navbar-brand fw-bold d-flex align-items-center" href="/">
            <div class="bg-white rounded-circle p-1 me-2 d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                <i class="bi bi-person-badge-fill text-primary"></i>
            </div>
            <span class="tracking-tight">EIS<span class="opacity-75 fw-light text-uppercase ms-1" style="font-size: 0.7rem; letter-spacing: 1px;">Portal</span></span>
        </a>

        <div class="collapse navbar-collapse" id="navContent">
            <form action="{{ route('employees.index') }}" method="GET" id="searchForm" class="ms-xl-5 my-3 my-xl-0">
                <div class="nav-search-container">
                    <i class="bi bi-search search-icon-nav"></i>
                    <input type="text" 
                           name="search" 
                           id="navSearchInput"
                           class="form-control nav-search-input" 
                           placeholder="Search name, dept, or position..." 
                           value="{{ request('search') }}"
                           autocomplete="off">
                    
                    <button type="button" id="clearSearch" class="clear-search-btn">
                        <i class="bi bi-x-circle-fill"></i>
                    </button>
                </div>
            </form>

            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item">
                    <a class="nav-link nav-link-custom {{ Request::is('/') ? 'active' : '' }}" href="/">Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link nav-link-custom {{ Request::is('employees*') && !Request::is('employees/create') ? 'active' : '' }}" href="/employees">Employees</a>
                </li>
                <li class="nav-item ms-xl-2">
                    <a href="{{ route('employees.create') }}" class="btn btn-quick-add">
                        <i class="bi bi-plus-lg me-1"></i> Add Employee
                    </a>
                </li>
                <div class="vr d-none d-xl-block mx-3 text-white opacity-25" style="height: 20px;"></div>
                <li class="nav-item">
                    <a class="nav-link nav-link-custom" href="/logout"><i class="bi bi-box-arrow-right"></i></a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('navSearchInput');
    const clearBtn = document.getElementById('clearSearch');

    function toggleClearButton() {
        if (searchInput.value.length > 0) {
            clearBtn.style.display = 'block';
        } else {
            clearBtn.style.display = 'none';
        }
    }

    toggleClearButton();

    searchInput.addEventListener('input', toggleClearButton);

    clearBtn.addEventListener('click', function() {
        searchInput.value = '';
        
        if ("{{ request('search') }}") {
            window.location.href = "{{ route('employees.index') }}";
        } else {
            this.style.display = 'none';
            searchInput.focus();
        }
    });
});
</script>