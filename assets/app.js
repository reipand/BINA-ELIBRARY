// Function to fetch and update table content
function updateTable(tableElement) {
    const ajaxUrl = tableElement.getAttribute('data-ajax-table');
    if (!ajaxUrl) return;

    fetch(ajaxUrl)
        .then(response => response.text())
        .then(html => {
            // Replace the content of the table container
            tableElement.innerHTML = html;
        })
        .catch(error => {
            console.error('Error fetching AJAX table:', error);
        });
}

// Function to poll for notifications
function pollNotifications() {
    const notifBox = document.getElementById('notif-box');
    if (!notifBox) return; // Stop if notification box doesn't exist on the page

    fetch('ajax/notifications.php') // Call the new notification endpoint
        .then(response => response.json())
        .then(data => {
            // Update the notification box based on the count
            if (data.new_members_count > 0) {
                // Display a notification message
                notifBox.innerHTML = '<div class="alert alert-warning"><i class="fas fa-user-plus"></i> Ada <b>' + data.new_members_count + '</b> anggota baru yang belum dikonfirmasi!</div>';
                notifBox.style.display = 'block'; // Show the notification box
            } else {
                // Hide the notification box if no new members
                notifBox.innerHTML = '';
                notifBox.style.display = 'none';
            }
        })
        .catch(error => {
            console.error('Error polling notifications:', error);
            // Optionally display an error message in the notifBox
            // notifBox.innerHTML = '<div class="alert alert-danger">Gagal memuat notifikasi.</div>';
            // notifBox.style.display = 'block';
        });
}

// Initial update and set up polling when the DOM is ready
document.addEventListener('DOMContentLoaded', function() {
    const ajaxTables = document.querySelectorAll('[data-ajax-table]');
    
    ajaxTables.forEach(tableElement => {
        // Initial update
        updateTable(tableElement);
        
        // Set up polling (e.g., every 10 seconds = 10000 milliseconds)
        setInterval(() => updateTable(tableElement), 10000);
    });

    // Set up notification polling
    pollNotifications(); // Initial check
    setInterval(pollNotifications, 30000); // Poll every 30 seconds for notifications
});

// --- Sidebar Toggle --- //
document.addEventListener('DOMContentLoaded', function() {
    const sidebar = document.querySelector('.sidebar');
    const mainContentWrapper = document.getElementById('page-content-wrapper');
    const navbar = document.querySelector('.navbar');
    const sidebarToggle = document.getElementById('sidebarToggle');

    // Check if elements exist
    if (!sidebar || !mainContentWrapper || !navbar || !sidebarToggle) {
        console.error('Sidebar, main content wrapper, navbar, or toggle button not found.');
        return;
    }

    // Apply initial state from localStorage
    const isMinimized = localStorage.getItem('sidebarMinimized') === 'true';
    if (isMinimized) {
        sidebar.classList.add('minimized');
        mainContentWrapper.classList.add('main-content-shifted');
        navbar.classList.add('main-content-shifted');
    }

    sidebarToggle.addEventListener('click', function() {
        // Toggle minimized class on desktop
        if (window.innerWidth > 900) { // Match desktop media query breakpoint
            sidebar.classList.toggle('minimized');
            mainContentWrapper.classList.toggle('main-content-shifted');
            navbar.classList.toggle('main-content-shifted');
            // Save state to localStorage
            const isCurrentlyMinimized = sidebar.classList.contains('minimized');
            localStorage.setItem('sidebarMinimized', isCurrentlyMinimized);
        } else { // Toggle open class on mobile
            sidebar.classList.toggle('open');
        }
    });

    // Optional: Close mobile sidebar when clicking outside or on a link
    // Add event listener to main content wrapper to close sidebar
    mainContentWrapper.addEventListener('click', function() {
        if (window.innerWidth <= 900 && sidebar.classList.contains('open')) {
            sidebar.classList.remove('open');
        }
    });

    // Close mobile sidebar when clicking a navigation link
    const navLinks = document.querySelectorAll('.sidebar nav a');
    navLinks.forEach(link => {
        link.addEventListener('click', function() {
            if (window.innerWidth <= 900 && sidebar.classList.contains('open')) {
                 // Add a small delay to allow navigation before closing
                 setTimeout(() => {
                     sidebar.classList.remove('open');
                 }, 100);
            }
        });
    });
});

// --- Notification Polling --- //
// ... existing code ... 