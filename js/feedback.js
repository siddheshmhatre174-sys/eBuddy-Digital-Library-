// feedback.js
document.getElementById('feedbackForm').addEventListener('submit', function(event) {
    const name = document.getElementById('studentName').value.trim();
    const email = document.getElementById('email').value.trim();
    const message = document.getElementById('message').value.trim();

    if (name === '' || email === '' || message === '') {
        event.preventDefault();
        alert("All fields are required!");
        return false;
    }
    
    // Further validation can be added here
});
