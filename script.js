// Simple form validation
document.addEventListener('DOMContentLoaded', function() {
    const accountForm = document.getElementById('accountForm');
    
    if (accountForm) {
        accountForm.addEventListener('submit', function(e) {
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirm_password').value;
            
            if (password !== confirmPassword) {
                e.preventDefault();
                alert('Passwords do not match!');
            }
            
            if (password.length < 6) {
                e.preventDefault();
                alert('Password must be at least 6 characters long!');
            }
        });
    }
    
    // Auto-hide messages after 3 seconds
    const messages = document.querySelectorAll('.message');
    messages.forEach(function(message) {
        setTimeout(function() {
            message.style.display = 'none';
        }, 3000);
    });
});

// Simple cookie display function (optional)
function showCookieInfo() {
    console.log('Cookies:', document.cookie);
}