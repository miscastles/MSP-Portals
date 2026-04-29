let selectedMerchant = null;
let originalMerchantList = [];

function openUploadPaymentModal() {
    const modalEl = document.getElementById('uploadPaymentModal');
    if (!modalEl) {
        console.error("Modal not found");
        return;
    }

    const modal = new bootstrap.Modal(modalEl, { backdrop: false });
    modal.show();

    originalMerchantList = [];

    document.getElementById('merchantList').innerHTML = '';
    document.getElementById('updateQueueBody').innerHTML = '';

    const form = document.getElementById('uploadPaymentForm');
    const fileInput = document.getElementById('payment_excel');
    const btn = document.getElementById('btnUpload');

    if (!form || !fileInput || !btn) {
        console.error("One or more elements missing:", { form, fileInput, btn });
        return;
    }

    // ✅ prevent duplicate binding
    form.onsubmit = async function (e) {
        e.preventDefault();

        if (!fileInput.files || fileInput.files.length === 0) {
            showFeedback('Please select an Excel file.', 'danger');
            return;
        }

        const file = fileInput.files[0];

        if (!file.name.match(/\.(xls|xlsx)$/i)) {
            showFeedback('Only .xls and .xlsx files are allowed.', 'danger');
            return;
        }

        if (file.size > 10 * 1024 * 1024) {
            showFeedback('File is too large (max 10MB).', 'danger');
            return;
        }

        const formData = new FormData();
        formData.append('payment_excel', file);

        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Uploading...';

        showFeedback('Processing file...', 'info');

        try {
            const response = await fetch('upload_payment.php', {
                method: 'POST',
                body: formData
            });

            const result = await response.json();

            if (response.ok && result.success) {
                showFeedback(result.message || 'Payments updated successfully!', 'success');

                setTimeout(() => {
                    bootstrap.Modal.getInstance(modalEl).hide();
                }, 1800);
            } else {
                showFeedback(result.message || 'Error processing file.', 'danger');
            }

        } catch (error) {
            showFeedback('Network error: ' + error.message, 'danger');
        } finally {
            btn.disabled = false;
            btn.innerHTML = 'Upload Payments';
        }
    };
}

function populateMerchantList(merchants) {
    const list = document.getElementById('merchantList');
    list.innerHTML = '';

    merchants.forEach(merchant => {
        const li = document.createElement('li');
        li.className = 'list-group-item list-group-item-action';
        li.textContent = merchant.dbaname;
        li.dataset.merchant = JSON.stringify(merchant);
        li.style.cursor = 'pointer';

        li.addEventListener('click', () => {
            selectedMerchant = JSON.parse(li.dataset.merchant);
            document.getElementById('detailMerchantName').value = selectedMerchant.dbaname;
            document.getElementById('detailTID').value = selectedMerchant.tid;
            document.getElementById('detailTerminalModel').value = selectedMerchant.terminalmodel;
            document.getElementById('detailMonthlyPayment').value = selectedMerchant.monthlyterminal;
            document.getElementById('detailAmount').value = selectedMerchant.advrentalpayment;
            document.getElementById('detailDatePaid').value = '';
            document.getElementById('detailCitasID').value = selectedMerchant.citas_id || '';
        });

        list.appendChild(li);
    });
}

const merchantSearch = document.getElementById('merchantSearch');
if (merchantSearch) {
    merchantSearch.addEventListener('input', function () {
        const term = this.value.toLowerCase();
        const filtered = originalMerchantList.filter(m => 
            m.dbaname.toLowerCase().includes(term)
        );
        populateMerchantList(filtered);
    });
}

const addMerchantBtn = document.getElementById('addMerchantBtn');

if (addMerchantBtn) {
    addMerchantBtn.addEventListener('click', () => {

        if (!selectedMerchant) return alert('Please select a merchant first');

        const datePaid = document.getElementById('detailDatePaid').value;
        if (!datePaid) return alert('Please select a payment date');

        const queueBody = document.getElementById('updateQueueBody');

        if ([...queueBody.children].some(row => row.cells[1].textContent === selectedMerchant.tid)) {
            return alert('This merchant is already in the update queue');
        }

        const row = document.createElement('tr');
        row.dataset.merchant = JSON.stringify(selectedMerchant);

        row.innerHTML = `
            <td>${selectedMerchant.dbaname}</td>
            <td>${selectedMerchant.tid}</td>
            <td>${selectedMerchant.months_due}</td>
            <td>${selectedMerchant.advrentalpayment}</td>
            <td><input type="date" class="form-control form-control-sm" value="${datePaid}" required></td>
            <td><button class="btn btn-sm btn-danger remove-btn">Remove</button></td>
        `;

        row.querySelector('.remove-btn').addEventListener('click', () => {
            queueBody.removeChild(row);

            const li = document.createElement('li');
            li.className = 'list-group-item list-group-item-action';
            li.textContent = selectedMerchant.dbaname;
            li.dataset.merchant = JSON.stringify(selectedMerchant);
            li.style.cursor = 'pointer';

            li.addEventListener('click', () => {
                selectedMerchant = JSON.parse(li.dataset.merchant);
                document.getElementById('detailMerchantName').value = selectedMerchant.dbaname;
                document.getElementById('detailTID').value = selectedMerchant.tid;
                document.getElementById('detailTerminalModel').value = selectedMerchant.terminalmodel;
                document.getElementById('detailMonthlyPayment').value = selectedMerchant.monthlyterminal;
                document.getElementById('detailAmount').value = selectedMerchant.advrentalpayment;
                document.getElementById('detailDatePaid').value = '';
                document.getElementById('detailCitasID').value = selectedMerchant.citas_id || '';
            });

            document.getElementById('merchantList').appendChild(li);
        });

        queueBody.appendChild(row);
        document.getElementById('merchantDetailsForm').reset();
        selectedMerchant = null;
    });
}

const submitUploadPaymentBtn = document.getElementById('submitUploadPayment');

if (submitUploadPaymentBtn) {
    submitUploadPaymentBtn.addEventListener('click', function () {
        const submitBtn = this;
        const rows = document.querySelectorAll('#updateQueueBody tr');

        if (rows.length === 0) return alert('No merchants in the update queue');

        const invalid = [...rows].filter(row => !row.querySelector('input[type="date"]').value);
        if (invalid.length > 0) return alert('Please ensure all merchants have a valid payment date');

        const payments = [...rows].map(row => {
            const merchant = JSON.parse(row.dataset.merchant);
            return {
                tid: merchant.tid,
                date_paid: row.querySelector('input[type="date"]').value
            };
        });

        submitBtn.disabled = true;
        submitBtn.innerHTML = `<span class="spinner-border spinner-border-sm" role="status"></span> Processing...`;

        fetch('/msp/msp/msp/tables/finance/finance-bulk-payment-update.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify({ payments })
        })
        .then(async response => {
            const contentType = response.headers.get('content-type');

            if (!response.ok) {
                const errorText = await response.text();
                throw new Error(`Server error (${response.status}): ${errorText}`);
            }

            if (contentType && contentType.includes('application/json')) {
                return response.json();
            } else {
                throw new Error('Unexpected response format');
            }
        })
        .then(data => {
            if (data.success) {
                alert(`Successfully updated ${data.updated} payments.`);
                const modal = bootstrap.Modal.getInstance(document.getElementById('uploadPaymentModal'));
                modal?.hide(); // ✅ safe call
                location.reload();
            } else {
                throw new Error(data.message || 'Failed to update payments');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error processing payments: ' + error.message);
        })
        .finally(() => {
            submitBtn.disabled = false;
            submitBtn.textContent = 'Submit Payment';
        });
    });
}
