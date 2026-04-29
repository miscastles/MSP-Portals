$(document).ready(function () {
    // Store the original data for filtering
    var originalData = [];

    function fetchActivityHistory() {
        $.ajax({
            url: '/msp/msp/msp/tables/admin/fetch-activity-history.php',
            method: 'GET',
            dataType: 'json',
            success: function (data) {
                // Store the original data for search filtering
                originalData = data;

                // Display all data initially
                populateTable(data);
            },
            error: function () {
                console.error('Failed to fetch activity history data.');
            }
        });
    }

    // Function to populate the table with data
    function populateTable(data) {
        var tableBody = $('#activity-history-table tbody');
        tableBody.empty(); // Clear any existing rows

        if (data.length === 0) {
            tableBody.append('<tr><td colspan="4" class="text-center">No matching activities found</td></tr>');
            return;
        }

        // Iterate over the data and append to the table
        data.forEach(function (activity) {
            var row = $('<tr></tr>');
            row.append('<td>' + escapeHtml(activity.name) + '</td>');
            row.append('<td>' + escapeHtml(activity.role) + '</td>');
            row.append('<td>' + escapeHtml(activity.activity) + '</td>');
            row.append('<td>' + formatDateTime(activity.date_time) + '</td>');
            tableBody.append(row);
        });
    }

    // Function to search activities
    function searchActivities(query) {
        if (!query) {
            // If search is empty, show all data
            populateTable(originalData);
            return;
        }

        var filteredData = originalData.filter(function (activity) {
            return (
                activity.name.toLowerCase().includes(query.toLowerCase()) ||
                activity.role.toLowerCase().includes(query.toLowerCase()) ||
                activity.activity.toLowerCase().includes(query.toLowerCase()) ||
                activity.date_time.toLowerCase().includes(query.toLowerCase())
            );
        });

        populateTable(filteredData);
    }

    // Helper function to escape HTML to prevent XSS
    function escapeHtml(text) {
        var map = {
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        };
        return text.replace(/[&<>"']/g, function (m) { return map[m]; });
    }

    // Helper function to format date time
    function formatDateTime(dateTimeString) {
        var date = new Date(dateTimeString);
        return date.toLocaleString();
    }

    // Event listener for search button
    $('#search-button').click(function () {
        var query = $('#search-input').val();
        searchActivities(query);
    });

    // Event listener for Enter key in search input
    $('#search-input').keyup(function (e) {
        if (e.key === 'Enter') {
            var query = $(this).val();
            searchActivities(query);
        }
    });

    // Call the function to fetch data on page load
    fetchActivityHistory();

    // Optional: Refresh data every 5 seconds for live updates
    //setInterval(fetchActivityHistory, 5000);
});