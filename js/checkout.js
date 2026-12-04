// ==========================================
// CHECKOUT — CLAP SHOPPING
// Flow: Info → Payment → Confirmation → WhatsApp to Seller
// ==========================================

let cart = JSON.parse(localStorage.getItem('clapCart')) || [];
let currentOrderId = null;
let totalAmount = 0;

// Calculate & display order summary
function renderOrderSummary() {
    const itemsContainer = document.getElementById('order-items');
    const totalEl = document.getElementById('checkout-total');

    if (!itemsContainer || !totalEl) return;

    if (cart.length === 0) {
        itemsContainer.innerHTML = '<p style="color:#888;">Votre panier est vide</p>';
        totalEl.textContent = '0 FCFA';
        return;
    }

    itemsContainer.innerHTML = cart.map(item => `
        <div class="summary-item">
            <span>${escapeHtml(item.name)} × ${item.quantity}</span>
            <span>${formatPrice(item.price * item.quantity)}</span>
        </div>
    `).join('');

    totalAmount = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
    totalEl.textContent = formatPrice(totalAmount);
}

function formatPrice(amount) {
    return new Intl.NumberFormat('fr-FR').format(amount) + ' FCFA';
}

function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

// Step 1 → Step 2: Validate info & go to payment
function goToPayment() {
    const name = document.getElementById('customer_name').value.trim();
    const phone = document.getElementById('customer_phone').value.trim();
    const address = document.getElementById('customer_address').value.trim();

    if (!name || !phone || !address) {
        alert('Veuillez remplir tous les champs obligatoires.');
        return;
    }

    // Switch to step 2
    document.getElementById('form-step-1').style.display = 'none';
    document.getElementById('form-step-2').style.display = 'block';
    document.getElementById('step1').classList.remove('active');
    document.getElementById('step2').classList.add('active');
}

// Step 2 → Step 1: Go back
function goBackToInfo() {
    document.getElementById('form-step-2').style.display = 'none';
    document.getElementById('form-step-1').style.display = 'block';
    document.getElementById('step2').classList.remove('active');
    document.getElementById('step1').classList.add('active');
}

// Show payment instructions based on selected method
document.addEventListener('change', function(e) {
    if (e.target.name === 'payment_method') {
        const details = document.getElementById('payment-details');
        const instructions = document.getElementById('payment-instructions');
        const txnRef = document.getElementById('transaction-ref');
        const method = e.target.value;

        details.style.display = 'block';

        if (method === 'airtel_money') {
            instructions.innerHTML = `
                <strong>Airtel Money Gabon</strong><br>
                Compte marchand : <strong>+241 04 XX XXX XXX</strong><br>
                Montant à payer : <strong>${formatPrice(totalAmount)}</strong><br>
                1. Composez *123# → Paiement → Marchand<br>
                2. Entrez le numéro du marchand<br>
                3. Entrez le montant : ${totalAmount.toLocaleString('fr-FR')}<br>
                4. Confirmez avec votre code secret
            `;
            txnRef.style.display = 'block';
        } else if (method === 'moov_money') {
            instructions.innerHTML = `
                <strong>Moov Money Gabon</strong><br>
                Compte marchand : <strong>+241 05 XX XXX XXX</strong><br>
                Montant à payer : <strong>${formatPrice(totalAmount)}</strong><br>
                1. Composez *555# → Paiement<br>
                2. Entrez le numéro du marchand<br>
                3. Entrez le montant : ${totalAmount.toLocaleString('fr-FR')}<br>
                4. Confirmez la transaction
            `;
            txnRef.style.display = 'block';
        } else if (method === 'paypal') {
            instructions.innerHTML = `
                <strong>PayPal</strong><br>
                Effectuer vous paiement à cette email: test@mail.test.<br>
                Montant à payer : <strong>${formatPrice(totalAmount)}</strong>
            `;
            txnRef.style.display = 'none';
        }
    }
});

// Confirm Payment & Submit Order
async function confirmPayment(btnElement) {
    const paymentMethod = document.querySelector('input[name="payment_method"]:checked');
    if (!paymentMethod) {
        alert('Veuillez choisir un mode de paiement.');
        return;
    }

    const customerName = document.getElementById('customer_name').value.trim();
    const customerPhone = document.getElementById('customer_phone').value.trim();
    const customerAddress = document.getElementById('customer_address').value.trim();
    const customerEmail = document.getElementById('customer_email')?.value?.trim() || '';
    const transactionRef = document.getElementById('transaction_ref')?.value?.trim() || '';

    btnElement.disabled = true;
    btnElement.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Traitement en cours...';

    const formData = {
        customerName: customerName,
        customerPhone: customerPhone,
        customerAddress: customerAddress,
        customerEmail: customerEmail,
        paymentMethod: paymentMethod.value,
        transactionRef: transactionRef,
        cart: cart
    };

    try {
        const response = await fetch('checkout.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(formData)
        });

        const result = await response.json();

        if (result.success) {
            currentOrderId = result.orderId;

            // Send WhatsApp notification to seller
            sendWhatsAppNotification(result.orderId, formData, result.totalAmount);

            // Clear cart
            localStorage.removeItem('clapCart');

            // Show confirmation step
            document.getElementById('form-step-2').style.display = 'none';
            document.getElementById('form-step-3').style.display = 'block';
            document.getElementById('step2').classList.remove('active');
            document.getElementById('step3').classList.add('active');

            // Display order info
            document.getElementById('final-order-id').textContent = result.orderId;
            document.getElementById('final-amount').textContent = formatPrice(result.totalAmount);
        } else {
            alert('Erreur : ' + (result.error || 'Impossible de créer la commande'));
        }
    } catch (err) {
        console.error('Error:', err);
        alert('Erreur réseau. Veuillez réessayer.');
    }

    btnElement.disabled = false;
    btnElement.innerHTML = '<i class="fas fa-lock"></i> Payer et confirmer la commande';
}

// Send WhatsApp message to seller
function sendWhatsAppNotification(orderId, formData, totalAmountVal) {
    const itemsList = cart.map(i => `• ${i.name} × ${i.quantity} = ${(i.price * i.quantity).toLocaleString('fr-FR')} FCFA`).join('\n');

    const message = `🔔 NOUVELLE COMMANDE — CLAP SHOPPING

📦 N° Commande : ${orderId}
👤 Client : ${formData.customerName}
📞 Téléphone : ${formData.customerPhone}
📍 Adresse : ${formData.customerAddress}
📧 Email : ${formData.customerEmail || 'Non renseigné'}
💳 Paiement : ${formData.paymentMethod.replace('_', ' ').toUpperCase()}
${formData.transactionRef ? '📝 Réf. Transaction : ' + formData.transactionRef : ''}

📋 Articles :
${itemsList}

💰 TOTAL : ${totalAmountVal.toLocaleString('fr-FR')} FCFA

---
À traiter dès que possible !`;

    // ⚠️ REPLACE WITH YOUR WHATSAPP NUMBER (no spaces, no + sign)
    const sellerPhone = '9963696114'; // Update this!
    const whatsappUrl = `https://wa.me/${sellerPhone}?text=${encodeURIComponent(message)}`;

    // Opens WhatsApp in new tab
    window.open(whatsappUrl, '_blank');
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    renderOrderSummary();
});
