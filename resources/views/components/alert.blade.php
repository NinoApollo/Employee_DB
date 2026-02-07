@if(session('success'))
<div class="alert alert-success alert-dismissible fade show shadow-sm border-0 mb-4" 
     role="alert" 
     style="position: fixed; top: 20px; right: 20px; z-index: 9999; min-width: 300px;">
    <div class="d-flex align-items-center">
        <div class="me-3">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-check-circle-fill text-success" viewBox="0 0 16 16">
                <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z"/>
            </svg>
        </div>
        <div class="flex-grow-1">
            <h6 class="mb-1 fw-bold">Success!</h6>
            <p class="mb-0 small">{{ session('success') }}</p>
        </div>
        <button type="button" class="btn-close ms-3" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
</div>
@endif

@if(session('error'))
<div class="alert alert-danger alert-dismissible fade show shadow-sm border-0 mb-4" 
     role="alert" 
     style="position: fixed; top: 20px; right: 20px; z-index: 9999; min-width: 300px;">
    <div class="d-flex align-items-center">
        <div class="me-3">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-exclamation-triangle-fill text-danger" viewBox="0 0 16 16">
                <path d="M8.982 1.566a1.13 1.13 0 0 0-1.96 0L.165 13.233c-.457.778.091 1.767.98 1.767h13.713c.889 0 1.438-.99.98-1.767L8.982 1.566zM8 5c.535 0 .954.462.9.995l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 5.995A.905.905 0 0 1 8 5zm.002 6a1 1 0 1 1 0 2 1 1 0 0 1 0-2z"/>
            </svg>
        </div>
        <div class="flex-grow-1">
            <h6 class="mb-1 fw-bold">Error!</h6>
            <p class="mb-0 small">{{ session('error') }}</p>
        </div>
        <button type="button" class="btn-close ms-3" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
</div>
@endif

@if(session('warning'))
<div class="alert alert-warning alert-dismissible fade show shadow-sm border-0 mb-4" 
     role="alert" 
     style="position: fixed; top: 20px; right: 20px; z-index: 9999; min-width: 300px;">
    <div class="d-flex align-items-center">
        <div class="me-3">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-exclamation-circle-fill text-warning" viewBox="0 0 16 16">
                <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zM8 4a.905.905 0 0 0-.9.995l.35 3.507a.552.552 0 0 0 1.1 0l.35-3.507A.905.905 0 0 0 8 4zm.002 6a1 1 0 1 0 0 2 1 1 0 0 0 0-2z"/>
            </svg>
        </div>
        <div class="flex-grow-1">
            <h6 class="mb-1 fw-bold">Warning!</h6>
            <p class="mb-0 small">{{ session('warning') }}</p>
        </div>
        <button type="button" class="btn-close ms-3" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
</div>
@endif

@if(session('info'))
<div class="alert alert-info alert-dismissible fade show shadow-sm border-0 mb-4" 
     role="alert" 
     style="position: fixed; top: 20px; right: 20px; z-index: 9999; min-width: 300px;">
    <div class="d-flex align-items-center">
        <div class="me-3">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-info-circle-fill text-info" viewBox="0 0 16 16">
                <path d="M8 16A8 8 0 1 0 8 0a8 8 0 0 0 0 16zm.93-9.412-1 4.705c-.07.34.029.533.304.533.194 0 .487-.07.686-.246l-.088.416c-.287.346-.92.598-1.465.598-.703 0-1.002-.422-.808-1.319l.738-3.468c.064-.293.006-.399-.287-.47l-.451-.081.082-.381 2.29-.287zM8 5.5a1 1 0 1 1 0-2 1 1 0 0 1 0 2z"/>
            </svg>
        </div>
        <div class="flex-grow-1">
            <h6 class="mb-1 fw-bold">Info</h6>
            <p class="mb-0 small">{{ session('info') }}</p>
        </div>
        <button type="button" class="btn-close ms-3" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
</div>
@endif

@if($errors->any())
<div class="alert alert-danger alert-dismissible fade show shadow-sm border-0 mb-4" 
     role="alert" 
     style="position: fixed; top: 20px; right: 20px; z-index: 9999; min-width: 300px;">
    <div class="d-flex align-items-center">
        <div class="me-3">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-x-circle-fill text-danger" viewBox="0 0 16 16">
                <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zM5.354 4.646a.5.5 0 1 0-.708.708L7.293 8l-2.647 2.646a.5.5 0 0 0 .708.708L8 8.707l2.646 2.647a.5.5 0 0 0 .708-.708L8.707 8l2.647-2.646a.5.5 0 0 0-.708-.708L8 7.293 5.354 4.646z"/>
            </svg>
        </div>
        <div class="flex-grow-1">
            <h6 class="mb-1 fw-bold">Validation Error!</h6>
            <ul class="mb-0 small ps-3" style="list-style: none;">
                @foreach($errors->all() as $error)
                <li class="mb-1">{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        <button type="button" class="btn-close ms-3" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
</div>
@endif

<script>
document.addEventListener('DOMContentLoaded', function() {
    const alerts = document.querySelectorAll('.alert');
    
    alerts.forEach(alert => {
        setTimeout(() => {
            if (alert && alert.classList.contains('show')) {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            }
        }, 5000);
        
        alert.addEventListener('close.bs.alert', function () {
            this.classList.add('fade');
        });
    });
});
</script>