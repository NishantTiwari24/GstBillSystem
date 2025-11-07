<!-- Header -->
    <header id="header">
        <button class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-list"></i>
        </button>
        
        <div class="d-flex align-items-center">
            <div class="dropdown me-3">
                <a href="#" class="dropdown-toggle text-dark text-decoration-none" role="button">
                    <i class="bi bi-bell fs-5"></i>
                </a>
            </div>
            
            <div class="dropdown">
                <a href="#" class="dropdown-toggle text-dark text-decoration-none d-flex align-items-center" role="button">
                    <img src="https://ui-avatars.com/api/?name=Admin+User&background=007bff" class="rounded-circle me-2" width="32" height="32" alt="Admin User">
                    <span>{{ Auth::user()->name ?? 'Guest' }}</span>
                </a>
            </div>
        </div>
    </header>