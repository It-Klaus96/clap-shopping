// ==========================================
// ORDER STATUS — Search & Display Logic
// ==========================================

document.addEventListener('DOMContentLoaded', function() {
    // Bind search button
    const searchBtn = document.getElementById('searchBtn');
    const orderIdInput = document.getElementById('orderIdInput');
    
    if (searchBtn) searchBtn.addEventListener('click', searchOrder);
    
    // Enter key search
    if (orderIdInput) {
        orderIdInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') searchOrder();
        });
    }
});

function searchOrder() {
    const orderId = document.getElementById('orderIdInput').value.trim();
    const resultDiv = document.getElementById('orderResult');
    const emptyDiv = document.getElementById('orderEmpty');
    
    if (!orderId) {
        alert('Veuillez entrer un numéro de commande');
        return;
    }

    console.log('🔍 Searching for order:', orderId);
    emptyDiv.querySelector('h3').textContent = 'Recherche en cours...';

    fetch('order-lookup.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ orderId: orderId })
    })
    .then(res => {
        console.log('📥 Response status:', res.status);
        return res.json();
    })
    .then(data => {
        console.log('📦 Data received:', data);
        
        if (data.success) {
            displayOrder(data.order, data.items);
            resultDiv.style.display = 'block';
            emptyDiv.style.display = 'none';
        } else {
            alert('Commande introuvable. Vérifiez le numéro saisi.');
            resetEmptyState();
        }
    })
    .catch(err => {
        console.error('❌ Error:', err);
        alert('Erreur de connexion. Veuillez réessayer.');
        resetEmptyState();
    });
}

function resetEmptyState() {
    const emptyDiv = document.getElementById('orderEmpty');
    const resultDiv = document.getElementById('orderResult');
    resultDiv.style.display = 'none';
    emptyDiv.style.display = 'block';
    emptyDiv.querySelector('h3').textContent = 'Recherchez votre commande';
}

function displayOrder(order, items) {
    console.log('📋 Displaying order:', order);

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
    badge.className = 'status-badge status-' + (order.order_status || 'pending');

    // Timeline Steps
    updateTimeline(order.order_status || 'pending');

    // Order Items — supports BOTH 'name' and 'product_name' from database
    const itemsList = document.getElementById('orderItemsList');
    if (items && items.length > 0) {
        itemsList.innerHTML = items.map(item => {
            const displayName = escapeHtml(item.product_name || item.name || 'Article');
            const qty = item.quantity || 0;
            const price = item.price_at_purchase || 0;
            return `
                <div class="summary-item">
                    <span>${displayName} × ${qty}</span>
                    <span>${formatPrice(price * qty)}</span>
                </div>
            `;
        }).join('');
    } else {
        itemsList.innerHTML = '<p style="color:#777;">Aucun article trouvé</p>';
    }

    // Total
    document.getElementById('resultTotal').textContent = formatPrice(order.total_amount || 0);
}

function getStatusText(status) {
    const map = {
        'pending': 'En attente',
        'processing': 'En traitement',
        'shipped': 'Expédiée',
        'delivered': 'Livrée',
        'cancelled': 'Annulée'
    };
    return map[status] || 'Inconnu';
}

function updateTimeline(status) {
    // Reset all steps first — match your HTML (step-pending, step-processing, step-delivered only)
    ['step-pending', 'step-processing', 'step-delivered'].forEach(id => {
        document.getElementById(id)?.classList.remove('active', 'completed');
    });

    const deliveredTitle = document.querySelector('#step-delivered h4');
    const deliveredDesc = document.querySelector('#step-delivered p');
    
    // Reset to default text
    if (deliveredTitle) deliveredTitle.textContent = 'Livrée';
    if (deliveredDesc) deliveredDesc.textContent = 'Votre commande a été livrée';

    switch (status) {
        case 'pending':
            document.getElementById('step-pending')?.classList.add('active');
            break;
        case 'processing':
            document.getElementById('step-pending')?.classList.add('completed');
            document.getElementById('step-processing')?.classList.add('active');
            break;
        case 'shipped':
            document.getElementById('step-pending')?.classList.add('completed');
            document.getElementById('step-processing')?.classList.add('completed');
            document.getElementById('step-delivered')?.classList.add('active');
            if (deliveredTitle) deliveredTitle.textContent = 'Expédiée';
            if (deliveredDesc) deliveredDesc.textContent = 'Votre commande est en cours de livraison';
            break;
        case 'delivered':
            document.getElementById('step-pending')?.classList.add('completed');
            document.getElementById('step-processing')?.classList.add('completed');
            document.getElementById('step-delivered')?.classList.add('completed');
            break;
        case 'cancelled':
            break;
    }
}

function formatPrice(amount) {
    return new Intl.NumberFormat('fr-FR').format(amount) + ' FCFA';
}

function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}
