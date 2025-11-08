// JavaScript for sidebar functionality

document.addEventListener('DOMContentLoaded', function() {
    const sidebar = document.querySelector('.sidebar');
    const toggleButton = document.querySelector('#sidebar-toggle'); // Assuming a button with this ID exists in layout.php

    if (toggleButton && sidebar) {
        toggleButton.addEventListener('click', function() {
            sidebar.classList.toggle('minimized');
        });
    }

    // Notification functionality
    const notificationArea = document.getElementById('notification-area');

    // Function to display a notification
    function showNotification(message, type = 'info') {
        const notification = document.createElement('div');
        notification.classList.add('notification', type);
        notification.innerHTML = `
            <span class="close-btn" onclick="this.parentElement.style.display='none';">&times;</span>
            ${message}
        `;
        notificationArea.appendChild(notification);

        // Automatically hide notification after a few seconds (e.g., 5 seconds)
        setTimeout(() => {
            hideNotification(notification);
        }, 5000);
    }

    // Function to hide a notification with animation
    function hideNotification(notificationElement) {
        notificationElement.classList.add('hide');
        // Remove element after transition
        notificationElement.addEventListener('transitionend', () => {
            notificationElement.remove();
        });
    }

    // Basic Polling for new notifications (Example - consider WebSockets for true real-time)
    function checkForNewNotifications() {
        // Replace with your actual endpoint to check for new notifications
        fetch('api/get_notifications.php') // Assuming you create this endpoint
            .then(response => response.json())
            .then(data => {
                if (data.notifications && data.notifications.length > 0) {
                    data.notifications.forEach(notification => {
                        showNotification(notification.message, notification.type);
                    });
                }
            })
            .catch(error => {
                console.error('Error fetching notifications:', error);
            });
    }

    // Poll for new notifications every 30 seconds (adjust interval as needed)
    // setInterval(checkForNewNotifications, 30000);

    // Initial check for notifications when page loads
    // checkForNewNotifications();


    // Dashboard Chart Functionality (Example using Chart.js)
    // You need to include the Chart.js library in your layout.php or dashboard.php:
    // <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    // Function to fetch data and render chart
    function renderDashboardChart() {
        const ctx = document.getElementById('myChartCanvas'); // Assuming a canvas with this ID in dashboard.php

        if (ctx) {
             // Replace with your actual endpoint to get chart data
            fetch('api/dashboard_data.php') // Assuming you create this endpoint
                .then(response => response.json())
                .then(data => {
                    // Example data structure: { labels: [...], data: [...] }
                    new Chart(ctx, {
                        type: 'bar', // or 'line', 'pie', etc.
                        data: {
                            labels: data.labels,
                            datasets: [{
                                label: 'Sample Data',
                                data: data.data,
                                backgroundColor: 'rgba(54, 162, 235, 0.6)',
                                borderColor: 'rgba(54, 162, 235, 1)',
                                borderWidth: 1
                            }]
                        },
                        options: {
                            // Add chart options here
                        }
                    });
                })
                .catch(error => {
                    console.error('Error fetching chart data:', error);
                });
        }
    }

    // Call the chart rendering function on the dashboard page
    // You might need to check if the current page is the dashboard before calling this.
    // For example:
    // if (window.location.pathname.includes('dashboard.php')) {
    //     renderDashboardChart();
    // }

}); 