// ==========================================
// ORDER STATUS — Search & Display Logic
// ==========================================

function searchOrder() {
    const orderId = document.getElementById('orderIdInput').value.trim();
    const resultDiv = document.getElementById('orderResult');
    const emptyDiv = document.getElementById('orderEmpty');
    
    if (!orderId) {
        alert('Veuillez entrer un numéro de commande');
        return;
    }

    // Fetch order from database
    fetch('order-lookup.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ orderId: orderId })
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            displayOrder(data.order, data.items);
            resultDiv.style.display = 'block';
            emptyDiv.style.display = 'none';
        } else {
            alert('Commande introuvable. Vérifiez le numéro saisi.');
            resultDiv.style.display = 'none';
            emptyDiv.style.display = 'block';
        }
    })
    .catch(err => {
        console.error('Error:', err);
        alert('Erreur lors de la recherche. Veuillez réessayer.');
    });
}

function displayOrder(order, items) {
    // Order ID & Date
    document.getElementById('resultOrderId').textContent = order.id;
    const date = new Date(order.created_at);
    document.getElementById('resultDate').textContent = date.toLocaleDateString('fr-FR', {
        day: '2-digit',
        month: 'long',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });

    // Status Badge
    const badge = document.getElementById('resultStatusBadge');
    badge.textContent = getStatusText(order.order_status);
    badge.className = 'status-badge status-' + order.order_status;

    // Timeline Steps
    updateTimeline(order.order_status);

    // Order Items
    const itemsList = document.getElementById('orderItemsList');
    itemsList.innerHTML = items.map(item => `
        <div class="summary-item">
            <span>${item.name} × ${item.quantity}</span>
            <span>${formatPrice(item.price_at_purchase * item.quantity)}</span>
        </div>
    `).join('');

    // Total
    document.getElementById('resultTotal').textContent = formatPrice(order.total_amount);
}

function getStatusText(status) {
    const map = {
        'pending': 'En attente',
        'processing': 'En traitement',
        'delivered': 'Livrée',
        'cancelled': 'Annulée'
    };
    return map[status] || status;
}

function updateTimeline(status) {
    document.getElementById('step-pending').classList.remove('active', 'completed');
    document.getElementById('step-processing').classList.remove('active', 'completed');
    document.getElementById('step-delivered').classList.remove('active', 'completed');

    if (status === 'pending') {
        document.getElementById('step-pending').classList.add('active');
    } else if (status === 'processing') {
        document.getElementById('step-pending').classList.add('completed');
        document.getElementById('step-processing').classList.add('active');
    } else if (status === 'delivered') {
        document.getElementById('step-pending').classList.add('completed');
        document.getElementById('step-processing').classList.add('completed');
        document.getElementById('step-delivered').classList.add('completed');
    }
}

function formatPrice(amount) {
    return new Intl.NumberFormat('fr-FR').format(amount) + ' FCFA';
}

// Enter key search
document.getElementById('orderIdInput')?.addEventListener('keypress', function(e) {
    if (e.key === 'Enter') searchOrder();
});
