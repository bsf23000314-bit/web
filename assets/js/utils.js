/* ========================================
   Utility Functions
   ======================================== */

/**
 * Show/hide elements
 */
function showElement(id) {
    document.getElementById(id).style.display = 'block';
}

function hideElement(id) {
    document.getElementById(id).style.display = 'none';
}

/**
 * Toggle element visibility
 */
function toggleElement(id) {
    const elem = document.getElementById(id);
    elem.style.display = elem.style.display === 'none' ? 'block' : 'none';
}

/**
 * Validate form fields
 */
function validateForm(formId) {
    const form = document.getElementById(formId);
    const inputs = form.querySelectorAll('input[required], textarea[required], select[required]');
    
    for (let input of inputs) {
        if (input.value.trim() === '') {
            alert(`${input.previousElementSibling.textContent} is required.`);
            input.focus();
            return false;
        }
    }
    return true;
}

/**
 * Confirm deletion with modal
 */
function confirmDelete(id, name) {
    return confirm(`Are you sure you want to delete "${name}"? This action cannot be undone.`);
}

/**
 * Escape HTML to prevent XSS
 */
function escapeHtml(text) {
    const map = {
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
    };
    return text.replace(/[&<>"']/g, m => map[m]);
}

/**
 * Format date to readable format
 */
function formatDate(dateString) {
    const date = new Date(dateString);
    return date.toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'long',
        day: 'numeric'
    });
}

/**
 * Format time to HH:MM
 */
function formatTime(timeString) {
    const [hours, minutes] = timeString.split(':');
    return `${hours}:${minutes}`;
}

/**
 * Clear form fields
 */
function clearForm(formId) {
    document.getElementById(formId).reset();
}

/**
 * Disable/enable form buttons during submission
 */
function setFormSubmitting(formId, isSubmitting) {
    const buttons = document.querySelectorAll(`#${formId} button[type="submit"]`);
    buttons.forEach(btn => {
        btn.disabled = isSubmitting;
        btn.textContent = isSubmitting ? 'Processing...' : btn.dataset.originalText || 'Submit';
    });
}
