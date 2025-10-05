function toggleDayNightMode() {
    let app = document.querySelector('.app'); // Adjust this selector according to your layout structure

    if (app.classList.contains('night-mode')) {
        // Switch to Day mode
        app.classList.remove('night-mode');
        localStorage.setItem('mode', 'day');
    } else {
        // Switch to Night mode
        app.classList.add('night-mode');
        localStorage.setItem('mode', 'night');
    }
}

// Handle toggling when the checkbox changes
document.addEventListener('DOMContentLoaded', function() {
    let toggle = document.getElementById('dayNightToggle');

    toggle.addEventListener('change', function() {
        toggleDayNightMode();
    });

    // Check local storage for mode preference
    let mode = localStorage.getItem('mode');
    if (mode === 'night') {
        toggle.checked = true;
        toggleDayNightMode();
    }
});