<section class="delete-section">
    <header>
        <h2>Delete Account</h2>
        <p>Once your account is deleted, all of its resources and data will be permanently deleted. Before deleting your account, please download any data or information that you wish to retain.</p>
    </header>

    <button type="button" class="delete-btn" id="openDeleteModal">
        <i class="fas fa-trash-alt"></i> Delete Account
    </button>

    <!-- Delete Account Modal -->
    <div id="deleteModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Delete Account</h3>
                <button class="modal-close">&times;</button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete your account?</p>
                <p class="warning-text">This action cannot be undone. All your data will be permanently removed.</p>
                
                <form method="post" action="{{ route('profile.destroy') }}" id="deleteAccountForm">
                    @csrf
                    @method('delete')
                    
                    <div class="form-group">
                        <label for="password">Password</label>
                        <div class="input-wrapper">
                            <i class="fas fa-lock"></i>
                            <input id="password" name="password" type="password" class="form-input" 
                                   placeholder="Enter your password to confirm" required>
                        </div>
                        @error('password')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="modal-actions">
                        <button type="button" class="cancel-btn">Cancel</button>
                        <button type="submit" class="confirm-delete-btn">
                            <i class="fas fa-trash-alt"></i> Confirm Delete
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<style>
    :root {
        --yellow: #FFD700;
        --orange: #FF8C00;
        --black: #0A0A0A;
        --dark-gray: #1A1A1A;
        --white: #FFFFFF;
        --text-gray: #B0B0B0;
        --error: #f44336;
        --error-dark: #d32f2f;
    }
    
    .delete-section {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }
    
    .delete-section header h2 {
        color: var(--error);
        font-size: 18px;
        font-weight: 700;
        margin-bottom: 8px;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .delete-section header p {
        color: var(--text-gray);
        font-size: 13px;
        line-height: 1.5;
    }
    
    .delete-btn {
        background: transparent;
        border: 2px solid var(--error);
        color: var(--error);
        padding: 12px 24px;
        border-radius: 12px;
        font-size: 14px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.2s;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        width: fit-content;
    }
    
    .delete-btn:hover {
        background: var(--error);
        color: var(--white);
        transform: translateY(-2px);
    }
    
    /* Modal */
    .modal {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.8);
        z-index: 1000;
        align-items: center;
        justify-content: center;
    }
    
    .modal.show {
        display: flex;
    }
    
    .modal-content {
        background: var(--dark-gray);
        border-radius: 20px;
        max-width: 500px;
        width: 90%;
        border: 1px solid rgba(244, 67, 54, 0.3);
        animation: modalSlideIn 0.3s ease;
    }
    
    @keyframes modalSlideIn {
        from {
            opacity: 0;
            transform: translateY(-30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .modal-header {
        padding: 20px 25px;
        border-bottom: 1px solid rgba(244, 67, 54, 0.2);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    
    .modal-header h3 {
        color: var(--error);
        font-size: 20px;
        font-weight: 700;
        margin: 0;
    }
    
    .modal-close {
        background: transparent;
        border: none;
        color: var(--text-gray);
        font-size: 28px;
        cursor: pointer;
        transition: color 0.2s;
    }
    
    .modal-close:hover {
        color: var(--error);
    }
    
    .modal-body {
        padding: 25px;
    }
    
    .modal-body p {
        color: var(--white);
        margin-bottom: 10px;
    }
    
    .warning-text {
        color: var(--error);
        font-size: 13px;
        margin-bottom: 20px !important;
    }
    
    .form-group {
        display: flex;
        flex-direction: column;
        gap: 8px;
        margin-bottom: 20px;
    }
    
    .form-group label {
        color: var(--white);
        font-size: 14px;
        font-weight: 500;
    }
    
    .input-wrapper {
        position: relative;
    }
    
    .input-wrapper i {
        position: absolute;
        left: 15px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--text-gray);
        font-size: 16px;
    }
    
    .form-input {
        width: 100%;
        padding: 12px 15px 12px 45px;
        background: var(--black);
        border: 1px solid #333;
        border-radius: 12px;
        color: var(--white);
        font-size: 14px;
    }
    
    .form-input:focus {
        outline: none;
        border-color: var(--error);
        box-shadow: 0 0 10px rgba(244, 67, 54, 0.2);
    }
    
    .error-message {
        color: var(--error);
        font-size: 12px;
        margin-top: 5px;
    }
    
    .modal-actions {
        display: flex;
        gap: 15px;
        justify-content: flex-end;
        margin-top: 20px;
    }
    
    .cancel-btn {
        background: var(--gray);
        border: none;
        color: var(--white);
        padding: 10px 20px;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 500;
        cursor: pointer;
        transition: background 0.2s;
    }
    
    .cancel-btn:hover {
        background: #444;
    }
    
    .confirm-delete-btn {
        background: var(--error);
        border: none;
        color: var(--white);
        padding: 10px 20px;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.2s;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    
    .confirm-delete-btn:hover {
        background: var(--error-dark);
        transform: translateY(-2px);
    }
    
    @media (max-width: 768px) {
        .modal-content {
            width: 95%;
        }
        
        .modal-actions {
            flex-direction: column;
        }
        
        .cancel-btn, .confirm-delete-btn {
            width: 100%;
            justify-content: center;
        }
    }
</style>

<script>
    // Modal functionality
    const openModalBtn = document.getElementById('openDeleteModal');
    const modal = document.getElementById('deleteModal');
    const closeModalBtn = document.querySelector('.modal-close');
    const cancelBtn = document.querySelector('.cancel-btn');
    
    function openModal() {
        modal.classList.add('show');
    }
    
    function closeModal() {
        modal.classList.remove('show');
    }
    
    openModalBtn.addEventListener('click', openModal);
    closeModalBtn.addEventListener('click', closeModal);
    cancelBtn.addEventListener('click', closeModal);
    
    // Close modal when clicking outside
    modal.addEventListener('click', function(e) {
        if (e.target === modal) {
            closeModal();
        }
    });
</script>
@endsection

Now the profile page has:
- ✅ **Clean card layout** with yellow accents
- ✅ **Profile information section** with icon inputs
- ✅ **Password update section** with validation
- ✅ **Delete account section** with modal confirmation
- ✅ **Responsive design** for mobile devices
- ✅ **Danger card styling** for delete section
- ✅ **Modal popup** for delete confirmation
- ✅ **Consistent black/yellow theme**