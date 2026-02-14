
function editEntry(id, title, content) {
    document.getElementById('edit_id').value = id;
    document.getElementById('edit_title').value = title;
    document.getElementById('edit_content').value = content;
    var editModal = new bootstrap.Modal(document.getElementById('editModal'));
    editModal.show();
}

// Function to delete entry - shows confirmation dialog
function deleteEntry(id) {
    window.deleteEntryId = id;

    var deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
    deleteModal.show();

}

// Function to confirm deletion and submit form
function confirmDelete() {
    var id = window.deleteEntryId;

    var form = document.createElement('form');
    form.method = 'POST';
    form.action = 'delete_entry.php';

    var input = document.createElement('input');
    input.type = 'hidden';
    input.name = 'id';
    input.value = id;
    
    form.appendChild(input);
    document.body.appendChild(form);
    form.submit();
}

// Function to show alert messages
function showAlert(message, type = 'success') {
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type} alert-dismissible fade show`;
    alertDiv.style.position = 'fixed';
    alertDiv.style.top = '20px';
    alertDiv.style.right = '20px';
    alertDiv.style.zIndex = '9999';
    alertDiv.style.minWidth = '300px';
    alertDiv.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    document.body.appendChild(alertDiv);
    
    setTimeout(() => {
        alertDiv.remove();
    }, 5000);
}

// Function to handle URL parameters and show messages
function handleUrlMessages() {
    const urlParams = new URLSearchParams(window.location.search);
    const message = urlParams.get('message');
    
    if (message) {
        let alertType = 'success';
        let alertMessage = '';
        let alertIcon = '';
        
        switch(message) {
            case 'added':
                alertMessage = '<i class="fas fa-check-circle"></i> Journal entry added successfully!';
                alertType = 'success';
                break;
            case 'updated':
                alertMessage = '<i class="fas fa-check-circle"></i> Journal entry updated successfully!';
                alertType = 'success';
                break;
            case 'deleted':
                alertMessage = '<i class="fas fa-check-circle"></i> Journal entry deleted successfully!';
                alertType = 'warning';
                break;
            case 'error':
                alertMessage = '<i class="fas fa-exclamation-circle"></i> An error occurred. Please try again.';
                alertType = 'danger';
                break;
            default:
                alertMessage = '<i class="fas fa-info-circle"></i> Operation completed.';
                alertType = 'info';
        }
        
        // Create and display alert
        const alertDiv = document.createElement('div');
        alertDiv.className = `alert alert-${alertType} alert-dismissible fade show`;
        alertDiv.innerHTML = `
            ${alertMessage}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        
        const container = document.querySelector('.container');
        container.insertBefore(alertDiv, container.firstChild);
        
        window.scrollTo({ top: 0, behavior: 'smooth' });
        
        const newUrl = window.location.pathname;
        window.history.replaceState({}, document.title, newUrl);
        
        setTimeout(() => {
            alertDiv.classList.remove('show');
            setTimeout(() => alertDiv.remove(), 150);
        }, 5000);
    }
}

// Function to validate form inputs
function validateForm(formId) {
    const form = document.getElementById(formId);
    const title = form.querySelector('[name="title"]').value.trim();
    const content = form.querySelector('[name="content"]').value.trim();
    
    if (title === '') {
        showAlert('<i class="fas fa-exclamation-triangle"></i> Please enter a title for your entry.', 'warning');
        return false;
    }
    
    if (content === '') {
        showAlert('<i class="fas fa-exclamation-triangle"></i> Please write some content for your entry.', 'warning');
        return false;
    }
    
    if (title.length > 255) {
        showAlert('<i class="fas fa-exclamation-triangle"></i> Title is too long. Maximum 255 characters.', 'warning');
        return false;
    }
    
    return true;
}

// Function to clear form after submission
function clearForm(formId) {
    const form = document.getElementById(formId);
    if (form) {
        form.reset();
    }
}

// Function to count characters in textarea
function updateCharacterCount(textareaId, counterId) {
    const textarea = document.getElementById(textareaId);
    const counter = document.getElementById(counterId);
    
    if (textarea && counter) {
        const length = textarea.value.length;
        counter.textContent = `${length} characters`;
    }
}

// Function to animate entry deletion
function animateEntryDeletion(entryId) {
    const entry = document.getElementById(`entry-${entryId}`);
    if (entry) {
        entry.style.transition = 'all 0.3s ease';
        entry.style.opacity = '0';
        entry.style.transform = 'translateX(-20px)';
        
        setTimeout(() => {
            entry.remove();
        }, 300);
    }
}

// Function to format date display
function formatDate(dateString) {
    const date = new Date(dateString);
    const options = { 
        year: 'numeric', 
        month: 'long', 
        day: 'numeric', 
        hour: '2-digit', 
        minute: '2-digit' 
    };
    return date.toLocaleDateString('en-US', options);
}

// Function to search/filter entries
function filterEntries(searchTerm) {
    const entries = document.querySelectorAll('.journal-entry');
    const term = searchTerm.toLowerCase();
    
    entries.forEach(entry => {
        const title = entry.querySelector('h4').textContent.toLowerCase();
        const content = entry.querySelector('.entry-content').textContent.toLowerCase();
        
        if (title.includes(term) || content.includes(term)) {
            entry.style.display = 'block';
        } else {
            entry.style.display = 'none';
        }
    });
}

// Function to initialize tooltips (Bootstrap)
function initializeTooltips() {
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
}

// Function to add smooth scroll behavior
function smoothScrollToTop() {
    window.scrollTo({
        top: 0,
        behavior: 'smooth'
    });
}


// Initialize everything when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    
    handleUrlMessages();
    
    if (typeof bootstrap !== 'undefined') {
        initializeTooltips();
    }
    
    restoreDraft();
    document.addEventListener('keydown', handleKeyboardShortcuts);
    setInterval(saveDraft, 30000);
    
    // Add form validation
    const journalForm = document.getElementById('journalForm');
    if (journalForm) {
        journalForm.addEventListener('submit', function(e) {
            if (!validateForm('journalForm')) {
                e.preventDefault();
            } else {
                clearDraft();
            }
        });
    }
    
    const editForm = document.getElementById('editForm');
    if (editForm) {
        editForm.addEventListener('submit', function(e) {
            if (!validateForm('editForm')) {
                e.preventDefault();
            }
        });
    }
    
    // Add auto-growing textarea
    const textareas = document.querySelectorAll('textarea');
    textareas.forEach(textarea => {
        textarea.addEventListener('input', function() {
            this.style.height = 'auto';
            this.style.height = (this.scrollHeight) + 'px';
        });
    });
    
    // Add fade-in animation to entries
    const entries = document.querySelectorAll('.journal-entry');
    entries.forEach((entry, index) => {
        entry.style.opacity = '0';
        entry.style.transform = 'translateY(20px)';
        
        setTimeout(() => {
            entry.style.transition = 'all 0.5s ease';
            entry.style.opacity = '1';
            entry.style.transform = 'translateY(0)';
        }, index * 100);
    });
    
    console.log('Journal application initialized successfully! 📝');
});

// Prevent form resubmission on page refresh
if (window.history.replaceState) {
    window.history.replaceState(null, null, window.location.href);
}
