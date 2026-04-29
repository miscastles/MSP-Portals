// billing_summary.js
// Separate JavaScript file for handling Billing Collection Summary updates
// Include this in the dashboard HTML: <script src="path/to/billing_summary.js"></script>
// Assumes formatCurrency function is available from the main script

const monthNames = ['january', 'february', 'march', 'april', 'may', 'june', 'july', 'august', 'september', 'october', 'november', 'december'];

function updateBillingSummary(year) {
    $.ajax({
        url: '/msp/DB/fetch_data/get_billing_collection_summary.php', // Adjust path if needed
        type: 'GET',
        data: { year: year },
        dataType: 'json',
        success: function(data) {
            // Update Total of Merchant Billing table (counts)
            for (let m = 1; m <= 12; m++) {
                const mo = data.summary[m];
                const monthKey = monthNames[m - 1];
                $('#tb_' + monthKey).text(mo.total_merchants);
                $('#tb_new_merchants_' + monthKey).text(mo.new_merchants);
                $('#tb_non-ada_' + monthKey).text(mo.non_ada);
                $('#tb_ada_' + monthKey).text(mo.ada);
            }

            // Update Total Amount of Billing table
            for (let m = 1; m <= 12; m++) {
                const mo = data.summary[m];
                const monthKey = monthNames[m - 1];
                $('#tab_' + monthKey).text(formatCurrency(mo.total_billing_amount));
                $('#tab_new_merchants_' + monthKey).text(formatCurrency(mo.new_merchants_billing_amount));
                $('#tab_non-ada_' + monthKey).text(formatCurrency(mo.non_ada_billing_amount));
                $('#tab_ada_' + monthKey).text(formatCurrency(mo.ada_billing_amount));
            }

            // Update Total Amount Collected table
            for (let m = 1; m <= 12; m++) {
                const mo = data.summary[m];
                const monthKey = monthNames[m - 1];
                $('#tac_' + monthKey).text(formatCurrency(mo.total_collected_amount));
                $('#tac_new_merchants_' + monthKey).text(formatCurrency(mo.new_merchants_collected_amount));
                $('#tac_non-ada_' + monthKey).text(formatCurrency(mo.non_ada_collected_amount));
                $('#tac_ada_' + monthKey).text(formatCurrency(mo.ada_collected_amount));
            }

            // Update Summary table
            for (let m = 1; m <= 12; m++) {
                const mo = data.summary[m];
                const monthKey = monthNames[m - 1];
                $('#tba_' + monthKey).text(formatCurrency(mo.total_billing_amount));
                $('#tca_' + monthKey).text(formatCurrency(mo.total_collected_amount));
                $('#ar_' + monthKey).text(formatCurrency(mo.total_ar));
            }

            // Update Notes table
            for (let m = 1; m <= 12; m++) {
                const n = data.notes[m];
                const monthKey = monthNames[m - 1];
                $('#note1_' + monthKey).text(n.note1_count);
                $('#note2_' + monthKey).text(n.note2_count);
                $('#note3_' + monthKey).text(n.note3_count);
                $('#note4_' + monthKey).text(n.note4_count);
                $('#note5_' + monthKey).text(n.note5_count);
                $('#note6_' + monthKey).text(n.note6_count);

                const totalDueCount = n.note1_count + n.note2_count + n.note3_count + n.note4_count + n.note5_count + n.note6_count;
                $('#notes_due_' + monthKey).text(totalDueCount);
                $('#notes_amount_' + monthKey).text(formatCurrency(n.total_amount_due));
            }

            // Update # of Merchant column for notes (total across year)
            for (let t = 1; t <= 6; t++) {
                $('#note' + t + '_merchants').text(data.note_merchants[t]);
            }
        },
        error: function(xhr, status, error) {
            console.error('Error fetching billing summary data:', error);
        }
    });
}

// To integrate with dashboard: Call on page load and year change
// Example usage in main script:
// $(document).ready(function() {
//     updateBillingSummary($('#filterYear').val());
//     $('#filterYear').on('change', function() {
//         updateBillingSummary($(this).val());
//     });
// });