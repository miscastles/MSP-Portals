// Add debounce function at the top of your script
function debounce(func, wait) {
    let timeout;
    return function () {
        const context = this, args = arguments;
        clearTimeout(timeout);
        timeout = setTimeout(() => func.apply(context, args), wait);
    };
}

// Function to compress image if it's larger than 5MB
function compressImage(file, maxSizeMB = 5, callback) {
    const maxSizeBytes = maxSizeMB * 1024 * 1024;

    // If file is already under the size limit, return as is
    if (file.size <= maxSizeBytes) {
        callback(file);
        return;
    }

    const reader = new FileReader();
    reader.onload = function (e) {
        const img = new Image();
        img.onload = function () {
            const canvas = document.createElement('canvas');
            let width = img.width;
            let height = img.height;
            let quality = 0.9; // Start with high quality

            // Calculate new dimensions while maintaining aspect ratio
            const maxDimension = 1920; // Maximum width or height
            if (width > height) {
                if (width > maxDimension) {
                    height = Math.round(height * maxDimension / width);
                    width = maxDimension;
                }
            } else {
                if (height > maxDimension) {
                    width = Math.round(width * maxDimension / height);
                    height = maxDimension;
                }
            }

            canvas.width = width;
            canvas.height = height;

            const ctx = canvas.getContext('2d');
            ctx.drawImage(img, 0, 0, width, height);

            // Function to attempt compression with different quality levels
            function attemptCompression(qualityLevel) {
                canvas.toBlob(function (blob) {
                    if (blob.size <= maxSizeBytes || qualityLevel <= 0.1) {
                        // Create a new file with the compressed blob
                        const compressedFile = new File([blob], file.name, {
                            type: 'image/jpeg',
                            lastModified: Date.now()
                        });
                        callback(compressedFile);
                    } else {
                        // Try again with lower quality
                        attemptCompression(qualityLevel - 0.1);
                    }
                }, 'image/jpeg', qualityLevel);
            }

            // Start compression attempts
            attemptCompression(quality);
        };
        img.src = e.target.result;
    };
    reader.readAsDataURL(file);
}

let currentPage = 1;
let loading = false;

function loadMerchants() {
    if (loading) return;
    loading = true;

    const search = document.getElementById('searchInput').value;
    const limit = document.getElementById('entriesSelect').value || 100;
    const status = document.getElementById('statusFilter').value;

    // Show loading indicator
    document.getElementById('merchant-data').innerHTML = '<tr><td colspan="19" class="text-center py-4"><div class="spinner-border text-primary" role="status"></div></td></tr>';

    fetch(`finance-fetch-payment.php?search=${encodeURIComponent(search)}&page=${currentPage}&limit=${limit}&status=${encodeURIComponent(status)}`)
        .then(res => {
            if (!res.ok) throw new Error('Network response was not ok');
            return res.text();
        })
        .then(html => {
            document.getElementById('merchant-data').innerHTML = html;

            // Add event listeners to pagination buttons
            document.querySelectorAll('.pagination-btn').forEach(btn => {
                btn.addEventListener('click', function (e) {
                    e.preventDefault();
                    currentPage = parseInt(this.dataset.page);
                    loadMerchants();
                });
            });
        })
        .catch(err => {
            console.error('Error:', err);
            document.getElementById('merchant-data').innerHTML = '<tr><td colspan="19" class="text-center py-4 text-danger">Error loading data</td></tr>';
        })
        .finally(() => {
            loading = false;
        });
}

document.addEventListener("DOMContentLoaded", function () {

    document.getElementById('searchInput')?.addEventListener('input', debounce(() => {
        currentPage = 1;
        loadMerchants();
    }, 300));

    document.getElementById('entriesSelect')?.addEventListener('change', () => {
        currentPage = 1;
        loadMerchants();
    });

    document.getElementById('statusFilter')?.addEventListener('change', () => {
        currentPage = 1;
        loadMerchants();
    });

});

// Initialize with default limit of 100
document.addEventListener('DOMContentLoaded', function () {
    // Check if there are saved filter values in sessionStorage
    const savedSearch = sessionStorage.getItem('merchantSearch');
    const savedLimit = sessionStorage.getItem('merchantLimit');
    const savedStatus = sessionStorage.getItem('merchantStatus');

    if (savedSearch) {
        document.getElementById('searchInput').value = savedSearch;
    }

    if (savedLimit) {
        document.getElementById('entriesSelect').value = savedLimit;
    } else {
        document.getElementById('entriesSelect').value = '100';
    }

    if (savedStatus) {
        document.getElementById('statusFilter').value = savedStatus;
    }

    loadMerchants();
});

// Save filter values when they change
document.getElementById('searchInput').addEventListener('input', debounce(function () {
    sessionStorage.setItem('merchantSearch', this.value);
}, 500));

document.getElementById('entriesSelect').addEventListener('change', function () {
    sessionStorage.setItem('merchantLimit', this.value);
});

document.getElementById('statusFilter').addEventListener('change', function () {
    sessionStorage.setItem('merchantStatus', this.value);
});

function openBillingModal(citasId) {
    document.getElementById('billing_merchant_id').value = citasId;

    // Fetch merchant data including start_billing_date
    fetch('finance-billing-creation.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: new URLSearchParams({
            citas_id: citasId,
            preview: true
        })
    })
        .then(res => {
            if (!res.ok) {
                throw new Error('Network response was not ok');
            }
            return res.json();
        })
        .then(data => {
            if (data.error) {
                alert(data.error);
                return;
            }

            // Set form values
            document.getElementById('terminal_mdl').value = data.terminalmodel || '';
            document.getElementById('terminal_qty').value = data.termqty || '';
            //document.getElementById('advance_payment').value = '';
            document.getElementById('monthly_amount').value = data.monthlyterminal || '';
            
            // Clear ONLY the date field
            document.getElementById('start_date').value = '';

            // Clear the file input
            document.getElementById('payment_proof').value = '';
        })
        .catch(err => {
            console.error('Error:', err);
            alert('Error loading merchant data. Please check console for details.');
        });

    // Show modal with no backdrop (no grey background)
    const modal = new bootstrap.Modal(document.getElementById('billingModal'), {
        backdrop: false
    });
    modal.show();
}

// =====================
// Month & Year Handling
// =====================
/*
const yearSelect = document.getElementById("year_select");
const rentalMonths = document.getElementById("rental_months");
const selectedMonths = document.getElementById("selected_months");

const months = [
  "January","February","March","April","May","June",
  "July","August","September","October","November","December"
];

// Populate year dropdown dynamically (current year ± 3)
(function populateYears() {
    const currentYear = new Date().getFullYear();
    for (let y = currentYear - 2; y <= currentYear + 3; y++) {
        let option = document.createElement("option");
        option.value = y;
        option.textContent = y;

        if (yearSelect)
            yearSelect.appendChild(option);
    }
})();

// When year changes, rebuild months with Y-m-d values
yearSelect.addEventListener("change", function () {
    rentalMonths.innerHTML = "";
    if (!this.value) {
        rentalMonths.innerHTML = '<option value="">-- Select Year First --</option>';
        return;
    }
    let year = this.value;
    months.forEach((m, i) => {
        let monthNum = (i+1).toString().padStart(2,"0");
        let option = document.createElement("option");
        option.value = `${year}-${monthNum}-01`;
        option.textContent = m;

        if (rentalMonths)
            rentalMonths.appendChild(option);
    });
});

// When selecting months, show labels in textbox
rentalMonths.addEventListener("change", function () {
    let selectedText = Array.from(this.selectedOptions).map(opt => opt.text).join(", ");
    let selectedValues = Array.from(this.selectedOptions).map(opt => opt.value);

    selectedMonths.value = selectedText; // shows "January, April"
    console.log("Values sent:", selectedValues); // ["2026-01-01","2026-04-01"]

    // 🔹 if you want to use this for advance payment calculation:
    document.getElementById('rental_months_count').value = selectedValues.length;
    calculateAdvancePayment();
});
*/

// =====================
// Advance Payment Calc
// =====================
/*
function calculateAdvancePayment() {
    const monthlyAmount = parseFloat(document.getElementById('monthly_amount').value) || 0;
    const rentalMonthsCount = parseFloat(document.getElementById('rental_months_count').value) || 0;

    const advancePayment = monthlyAmount * rentalMonthsCount;
    document.getElementById('advance_payment').value = advancePayment.toFixed(2);
}

// Live calc listeners
document.getElementById('monthly_amount').addEventListener('input', calculateAdvancePayment);

// Billing form submission
document.getElementById('billingForm').addEventListener('submit', function (e) {
    e.preventDefault();

    const form = e.target;
    const formData = new FormData(form);

    // Get the file input
    const fileInput = document.getElementById('payment_proof');
    const file = fileInput.files[0];

    // If no file is selected, proceed with submission
    if (!file) {
        submitForm(form, formData);
        return;
    }

    // Show loading state for compression
    const submitBtn = form.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Compressing...';
    submitBtn.disabled = true;

    // Compress the image if needed
    compressImage(file, 5, function (compressedFile) {
        // Replace the file in the form data with the compressed version
        formData.set('payment_proof', compressedFile);

        // Update button text and submit the form
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Processing...';
        submitBtn.disabled = true;
        submitForm(form, formData);
    });
});
*/

// Function to handle form submission
function submitForm(form, formData) {
    const submitBtn = form.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;

    fetch('finance-billing-creation.php', {
        method: 'POST',
        body: formData
    })
        .then(res => {
            if (!res.ok) {
                throw new Error('Network response was not ok');
            }
            return res.json();
        })
        .then(data => {
            if (data.error) {
                alert('Error: ' + data.error);
                return;
            }
            
            if (data.success) {
                alert(data.message || 'Billing created successfully');
                const modal = bootstrap.Modal.getInstance(document.getElementById('billingModal'));
                modal.hide();
                form.reset();

                // Preserve filter values when reloading
                const search = document.getElementById('searchInput').value;
                const limit = document.getElementById('entriesSelect').value;
                const status = document.getElementById('statusFilter').value;

                loadMerchants();

                // Restore filter values after reload
                document.getElementById('searchInput').value = search;
                document.getElementById('entriesSelect').value = limit;
                document.getElementById('statusFilter').value = status;
            }
        })
        .catch(err => {
            console.error('Error:', err);
            alert('Failed to create billing.');
        })
        .finally(() => {
            // Restore button state
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
        });
}

// Function to confirm and process waived status
function confirmWaived(merchantId, event) {
    const confirmation = confirm("Are you sure you want to WAIVED this merchant?");

    if (confirmation) {
        // Show loading indicator
        const originalText = event.target.innerHTML;
        event.target.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Processing...';
        event.target.disabled = true;

        // Use AJAX to submit
        fetch('waived_status.php?id=' + merchantId)
            .then(response => {
                // First, try to parse as JSON
                return response.json().then(data => {
                    return {
                        data: data,
                        ok: response.ok,
                        status: response.status
                    };
                }).catch(() => {
                    // If JSON parsing fails, return as text
                    return response.text().then(text => {
                        return {
                            text: text,
                            ok: response.ok,
                            status: response.status
                        };
                    });
                });
            })
            .then(result => {
                if (result.data) {
                    // Handle JSON response
                    if (result.data.success) {
                        // Preserve filter values when reloading
                        const search = document.getElementById('searchInput').value;
                        const limit = document.getElementById('entriesSelect').value;
                        const status = document.getElementById('statusFilter').value;

                        loadMerchants();

                        // Restore filter values after reload
                        document.getElementById('searchInput').value = search;
                        document.getElementById('entriesSelect').value = limit;
                        document.getElementById('statusFilter').value = status;

                        alert('Merchant status updated to WAIVED successfully!');
                    } else {
                        alert('Error: ' + (result.data.message || 'Unknown error'));
                        event.target.innerHTML = originalText;
                        event.target.disabled = false;
                    }
                } else if (result.text) {
                    // Handle non-JSON response (legacy behavior)
                    if (result.ok) {
                        // Preserve filter values when reloading
                        const search = document.getElementById('searchInput').value;
                        const limit = document.getElementById('entriesSelect').value;
                        const status = document.getElementById('statusFilter').value;

                        loadMerchants();

                        // Restore filter values after reload
                        document.getElementById('searchInput').value = search;
                        document.getElementById('entriesSelect').value = limit;
                        document.getElementById('statusFilter').value = status;

                        alert('Merchant status updated to WAIVED successfully!');
                    } else {
                        alert('Error: ' + result.text.substring(0, 100));
                        event.target.innerHTML = originalText;
                        event.target.disabled = false;
                    }
                }
            })
            .catch(error => {
                alert('Error: ' + error.message);
                event.target.innerHTML = originalText;
                event.target.disabled = false;

                // Log the full error for debugging
                console.error('Full error:', error);
            });
    }
}

// Handle Upload Button Click
document.addEventListener('click', function (e) {
  if (e.target.classList.contains('upload-btn')) {

    const rowId = e.target.getAttribute('data-id');
    const citasId = e.target.getAttribute('data-citas');

    const fileInput = document.querySelector(
      `.upload-proof[data-id="${rowId}"]`
    );

    if (!fileInput.files.length) {
      alert('Please select an image first.');
      return;
    }

    const formData = new FormData();
    formData.append('id', rowId);
    formData.append('payment_proof', fileInput.files[0]);

    fetch('upload_payment_proof.php', {
      method: 'POST',
      body: formData
    })
    .then(response => response.json())
    .then(res => {
      if (res.success) {
        alert('Image uploaded successfully!');
        showPayment_history(citasId); // reload correctly
      } else {
        alert('Upload failed.');
      }
    });
  }
});

function showPayment_history(citasId) {
  // Fetch proof of payment details via AJAX
  fetch('get_proof_payment_details.php?id=' + citasId)
    .then(response => response.json())
    .then(data => {
      // Get the tbody element
      const tbody = document.getElementById('payment-history-body');
      tbody.innerHTML = ''; // Clear existing rows

      // Check if data is an array and has records
      if (Array.isArray(data) && data.length > 0) {
        data.forEach(row => {
          // Format the payment date to m-d-Y format
          let paymentDate = 'N/A';
          if (row.date_paid) {
            const date = new Date(row.date_paid);
            if (!isNaN(date)) {
              const month = (date.getMonth() + 1).toString().padStart(2, '0');
              const day = date.getDate().toString().padStart(2, '0');
              const year = date.getFullYear();
              paymentDate = `${month}-${day}-${year}`;
            }
          }

          // Determine the image source
          let imgSrc = 'assets/no-image.png'; // Default placeholder
          let imgAlt = 'No proof of payment available';
          if (row.payment_proof) {
            if (row.payment_proof.startsWith('/9j/')) {
              imgSrc = "data:image/jpeg;base64," + row.payment_proof;
              imgAlt = 'Proof of Payment';
            } else if (row.payment_proof.startsWith('iVBORw0KGgo=')) {
              imgSrc = "data:image/png;base64," + row.payment_proof;
              imgAlt = 'Proof of Payment';
            } else if (isBase64(row.payment_proof)) {
              imgSrc = "data:image;base64," + row.payment_proof;
              imgAlt = 'Proof of Payment';
            } else {
              imgSrc = row.payment_proof;
              imgAlt = 'Proof of Payment';
            }
          }

          // Create table row
          const rowHtml = `
            <tr>
              <td class="text-center">${paymentDate}</td>
              <td class="text-center">${row.amount || 'N/A'}</td>
              <td class="text-center">${row.bank_type || 'N/A'}</td>
              <td class="text-center">${row.reference_no || 'N/A'}</td>
              <td class="text-center">
                <img src="${imgSrc}" alt="${imgAlt}" 
                    class="img-fluid rounded shadow-lg mb-2" 
                    style="max-height: 30vh;">

                <div>
                    <a href="${imgSrc}" target="_blank">View Image</a>
                </div>

                <div class="mt-2">
                    <input type="file"
                        accept="image/*"
                        class="form-control form-control-sm upload-proof"
                        data-id="${row.id}"
                        data-citas="${citasId}" />

                    <button class="btn btn-sm btn-primary mt-1 upload-btn"
                            data-id="${row.id}"
                            data-citas="${citasId}">
                    Upload Image
                    </button>
                </div>
              </td>
            </tr>
          `;
          tbody.insertAdjacentHTML('beforeend', rowHtml);
        });
      } else {
        // If no data, show a single row with N/A values
        tbody.innerHTML = `
          <tr>
            <td class="text-center">N/A</td>
            <td class="text-center">N/A</td>
            <td class="text-center">N/A</td>
            <td class="text-center">N/A</td>
            <td class="text-center">
              <img src="assets/no-image.png" alt="No proof of payment available" class="img-fluid rounded shadow-lg mb-3" style="max-height: 30vh;">
              <div><a href="assets/no-image.png" target="_blank">View Image</a></div>
            </td>
          </tr>
        `;
      }

      // Show the modal
      const modal = new bootstrap.Modal(document.getElementById('payment_history'), {
        backdrop: false
      });
      modal.show();
    })
    .catch(error => {
      console.error('Error fetching proof of payment details:', error);
      alert('Error loading proof of payment details');
    });
}

// Helper function to check if string is base64
function isBase64(str) {
    try {
        return btoa(atob(str)) === str;
    } catch (err) {
        return false;
    }
}

// Function to open the Paid Modal
function openPaidModal(citasId) {
    document.getElementById('paid_merchant_id').value = citasId;

    // Clear previous values
    document.getElementById('payment_date').value = '';
    document.getElementById('payment_proof').value = '';

    // Set today's date as default
    // const today = new Date().toISOString().split('T')[0];
    // document.getElementById('payment_date').value = today;

    // Show modal with no backdrop
    const modal = new bootstrap.Modal(document.getElementById('paidModal'), {
        backdrop: false
    });
    modal.show();
}

// Paid form submission
document.getElementById('paidForm').addEventListener('submit', function (e) {
    e.preventDefault();

    const form = e.target;
    const formData = new FormData(form);

    // Get the file input
    const fileInput = document.getElementById('payment_proof');
    const file = fileInput.files[0];

    // Validate payment date
    const paymentDate = document.getElementById('payment_date').value;
    if (!paymentDate) {
        alert('Please select a payment date');
        return;
    }

    // Show loading state
    const submitBtn = form.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Processing...';
    submitBtn.disabled = true;

    // If no file is selected, proceed with submission
    if (!file) {
        submitPaidForm(form, formData, submitBtn, originalText);
        return;
    }

    // Check if file is an image and needs compression
    if (file.type.startsWith('image/') && file.size > 5 * 1024 * 1024) {
        // Compress the image if it's larger than 5MB
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Compressing...';

        compressImage(file, 5, function (compressedFile) {
            // Replace the file in the form data with the compressed version
            formData.set('payment_proof', compressedFile);
            submitPaidForm(form, formData, submitBtn, originalText);
        });
    } else {
        // For non-image files or images under 5MB, submit as is
        submitPaidForm(form, formData, submitBtn, originalText);
    }
});

// Function to handle paid form submission
function submitPaidForm(form, formData, submitBtn, originalText) {
    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Processing...';

    fetch('paid_status.php', {
        method: 'POST',
        body: formData
    })
        .then(res => res.text())
        .then(data => {
            // Check if the response contains success or error message
            if (data.includes('success=')) {
                alert('Payment Proof Successfully Uploaded');
            } else if (data.includes('error=')) {
                alert('Failed: ' + data.match(/error=([^&]*)/)[1]);
            } else {
                alert('Payment Proof Successfully Uploaded'); // Default to success
            }

            const modal = bootstrap.Modal.getInstance(document.getElementById('paidModal'));
            modal.hide();
            form.reset();

            // Preserve filter values when reloading
            const search = document.getElementById('searchInput').value;
            const limit = document.getElementById('entriesSelect').value;
            const status = document.getElementById('statusFilter').value;

            loadMerchants();

            // Restore filter values after reload
            document.getElementById('searchInput').value = search;
            document.getElementById('entriesSelect').value = limit;
            document.getElementById('statusFilter').value = status;
        })
        .catch(err => {
            console.error('Error:', err);
            alert('Failed to mark as paid.');
        })
        .finally(() => {
            // Restore button state
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
        });
}

// Function to open the return modal and set the merchant ID
function openRevokedModal(citasId) {
    document.getElementById('revoke_merchant_id').value = citasId;

    // Remove backdrop only
    const returnModal = new bootstrap.Modal(document.getElementById('revokeModal'), {
    backdrop: false
    });

    returnModal.show();
}

// Handle return form submission
document.getElementById('revokeForm').addEventListener('submit', function (event) {
    event.preventDefault();

    const form = event.target;
    const formData = new FormData(form);
    const submitButton = form.querySelector('button[type="submit"]');
    const merchantId = formData.get('citas_id');

    // Save original button text
    const originalText = submitButton.innerHTML;

    // Show loading spinner
    submitButton.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Processing...';
    submitButton.disabled = true;

    fetch('revoke_status.php', {
    method: 'POST',
    body: formData
    })
    .then(response => {
        return response.json().then(data => {
        return { data: data, ok: response.ok, status: response.status };
        }).catch(() => {
        return response.text().then(text => {
            return { text: text, ok: response.ok, status: response.status };
        });
        });
    })
    .then(result => {
        if (result.data) {
        if (result.data.success) {
            alert('Merchant successfully returned!');

            // Hide modal
            const revokeModal = bootstrap.Modal.getInstance(document.getElementById('revokeModal'));
            revokeModal.hide();
            form.reset();

            // Refresh table with the last search & filter
            loadMerchants();

        } else {
            alert('Error: ' + (result.data.message || 'Unknown error'));
        }
        } else if (result.text) {
        if (result.ok) {
            alert('Merchant successfully returned!');
            const revokeModal = bootstrap.Modal.getInstance(document.getElementById('revokeModal'));
            revokeModal.hide();
            form.reset();

            // Refresh table
            loadMerchants();

        } else {
            alert('Error: ' + result.text.substring(0, 100));
        }
        }
    })
    .catch(error => {
        alert('Error: ' + error.message);
        console.error('Full error:', error);
    })
    .finally(() => {
        // Restore button
        submitButton.innerHTML = originalText;
        submitButton.disabled = false;
    });
});