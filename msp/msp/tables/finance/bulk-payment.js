let selectedMerchant = null;
let originalMerchantList = [];

function openBulkPaymentModal() {
    const modal = new bootstrap.Modal(document.getElementById('bulkPaymentModal'), { backdrop: false });
    modal.show();

    originalMerchantList = [];
    document.getElementById('merchantList').innerHTML = '';
    document.getElementById('updateQueueBody').innerHTML = '';

    fetch('/msp/msp/msp/tables/finance/finance-bulk-payment.php')
        .then(response => {
            if (!response.ok) {
                return response.text().then(text => {
                    throw new Error(`Server error (${response.status}): ${text}`);
                });
            }
            const contentType = response.headers.get('content-type');
            if (!contentType.includes('application/json')) {
                return response.text().then(text => {
                    throw new Error(`Expected JSON but got: ${contentType}. Response: ${text}`);
                });
            }
            return response.json();
        })
        .then(data => {
            if (!Array.isArray(data)) throw new Error('Expected array but got: ' + JSON.stringify(data));
            originalMerchantList = data;
            populateMerchantList(data);
        })
        .catch(err => {
            console.error('Fetch error:', err);
            const li = document.createElement('li');
            li.className = 'list-group-item text-danger';
            li.textContent = 'Error loading merchant list: ' + err.message;
            document.getElementById('merchantList').appendChild(li);
        });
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

document.getElementById('merchantSearch').addEventListener('input', function () {
    const term = this.value.toLowerCase();
    const filtered = originalMerchantList.filter(m => m.dbaname.toLowerCase().includes(term));
    populateMerchantList(filtered);
});

document.getElementById('addMerchantBtn').addEventListener('click', () => {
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

document.getElementById('submitBulkPayment').addEventListener('click', function () {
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
                const modal = bootstrap.Modal.getInstance(document.getElementById('bulkPaymentModal'));
                modal.hide();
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
