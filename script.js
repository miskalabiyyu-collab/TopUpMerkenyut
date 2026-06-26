document.addEventListener('DOMContentLoaded', () => {
    // --- Modals Logic ---
    const qrisModal = document.getElementById('qrisModal');
    const invoiceModal = document.getElementById('invoiceModal');
    const closeQris = document.getElementById('closeQris');
    const closeInvoice = document.getElementById('closeInvoice');
    const btnQrisPaid = document.getElementById('btnQrisPaid');

    if (closeQris && qrisModal) closeQris.addEventListener('click', () => qrisModal.style.display = 'none');
    if (closeInvoice && invoiceModal) closeInvoice.addEventListener('click', () => invoiceModal.style.display = 'none');

    // --- Top Up Page Logic ---
    const urlParams = new URLSearchParams(window.location.search);
    const gameId = urlParams.get('game');
    
    if (window.location.pathname.includes('topup.html')) {
        const gameTitle = document.getElementById('gameTitle');
        const gameBanner = document.getElementById('gameBanner');
        
        // Define Complete Game Data
        const gamesData = {
            'mlbb': {
                title: 'Mobile Legends',
                image: 'images/moba.jpg',
                currency: '',
                items: [
                    { amount: '5 Diamonds', price: 'Rp 1.500', isPass: false },
                    { amount: '50 Diamonds', price: 'Rp 15.000', isPass: false },
                    { amount: '250 Diamonds', price: 'Rp 75.000', isPass: false },
                    { amount: '1000 Diamonds', price: 'Rp 290.000', isPass: false },
                    { amount: 'Weekly Diamond Pass', price: 'Rp 28.000', isPass: true },
                    { amount: 'Twilight Pass', price: 'Rp 140.000', isPass: true },
                    { amount: 'Starlight Member', price: 'Rp 150.000', isPass: true }
                ]
            },
            'pubg': {
                title: 'PUBG Mobile',
                image: 'images/shooter.jpg',
                currency: 'UC',
                items: [
                    { amount: '60 UC', price: 'Rp 14.000', isPass: false },
                    { amount: '325 UC', price: 'Rp 70.000', isPass: false },
                    { amount: '660 UC', price: 'Rp 140.000', isPass: false },
                    { amount: '1800 UC', price: 'Rp 350.000', isPass: false },
                    { amount: 'Royale Pass (RP)', price: 'Rp 140.000', isPass: true },
                    { amount: 'Elite Pass Plus', price: 'Rp 350.000', isPass: true }
                ]
            },
            'ff': {
                title: 'Free Fire',
                image: 'images/battle_royale.jpg',
                currency: 'Diamonds',
                items: [
                    { amount: '70 Diamonds', price: 'Rp 10.000', isPass: false },
                    { amount: '140 Diamonds', price: 'Rp 20.000', isPass: false },
                    { amount: '355 Diamonds', price: 'Rp 50.000', isPass: false },
                    { amount: '720 Diamonds', price: 'Rp 100.000', isPass: false },
                    { amount: 'Member Mingguan', price: 'Rp 30.000', isPass: true },
                    { amount: 'Member Bulanan', price: 'Rp 100.000', isPass: true }
                ]
            },
            'valorant': {
                title: 'Valorant',
                image: 'images/shooter.jpg',
                currency: 'VP',
                items: [
                    { amount: '420 VP', price: 'Rp 50.000', isPass: false },
                    { amount: '700 VP', price: 'Rp 80.000', isPass: false },
                    { amount: '1375 VP', price: 'Rp 150.000', isPass: false },
                    { amount: '2400 VP', price: 'Rp 250.000', isPass: false },
                    { amount: 'Battlepass', price: 'Rp 120.000', isPass: true }
                ]
            },
            'delta_force': {
                title: 'Delta Force',
                image: 'images/battle_royale.jpg',
                currency: 'DF Points',
                items: [
                    { amount: '100 DF Points', price: 'Rp 15.000', isPass: false },
                    { amount: '500 DF Points', price: 'Rp 70.000', isPass: false },
                    { amount: '1000 DF Points', price: 'Rp 135.000', isPass: false },
                    { amount: '2500 DF Points', price: 'Rp 320.000', isPass: false },
                    { amount: 'Monthly Supply', price: 'Rp 80.000', isPass: true }
                ]
            }
        };

        const currentGame = gamesData[gameId] || gamesData['mlbb'];
        
        // Set Header
        gameTitle.textContent = currentGame.title;
        gameBanner.src = currentGame.image;

        // Render Items
        const itemGrid = document.getElementById('itemGrid');
        currentGame.items.forEach((item, index) => {
            const div = document.createElement('div');
            div.className = 'item-card';
            div.dataset.index = index;
            div.dataset.amount = item.amount;
            div.dataset.price = item.price;
            
            div.innerHTML = `
                <div class="item-amount">${item.amount}</div>
                <div class="item-price">${item.price}</div>
            `;
            
            div.addEventListener('click', () => {
                document.querySelectorAll('.item-card').forEach(c => c.classList.remove('selected'));
                div.classList.add('selected');
                checkFormCompletion();
            });
            
            itemGrid.appendChild(div);
        });

        // Payment Selection
        document.querySelectorAll('.payment-method').forEach(method => {
            method.addEventListener('click', () => {
                document.querySelectorAll('.payment-method').forEach(m => m.classList.remove('selected'));
                method.classList.add('selected');
                checkFormCompletion();
            });
        });

        // Validation
        const userIdInput = document.getElementById('userId');
        userIdInput.addEventListener('input', checkFormCompletion);

        const btnBuy = document.getElementById('btnBuy');

        function checkFormCompletion() {
            const hasUserId = userIdInput.value.trim().length >= 4;
            const hasItem = document.querySelector('.item-card.selected') !== null;
            const hasPayment = document.querySelector('.payment-method.selected') !== null;

            btnBuy.disabled = !(hasUserId && hasItem && hasPayment);
        }

        // Handle Buy Logic
        function generateOrderId() {
            return 'NXG-' + Math.floor(Math.random() * 1000000);
        }

        function showInvoice() {
            const selectedItem = document.querySelector('.item-card.selected');
            const selectedPayment = document.querySelector('.payment-method.selected');
            
            document.getElementById('invOrderId').textContent = generateOrderId();
            document.getElementById('invGame').textContent = currentGame.title;
            document.getElementById('invUserId').textContent = userIdInput.value;
            document.getElementById('invItem').textContent = selectedItem.dataset.amount;
            document.getElementById('invPayment').textContent = selectedPayment.dataset.method;
            document.getElementById('invTotal').textContent = selectedItem.dataset.price;
            
            invoiceModal.style.display = 'flex';
        }

        btnBuy.addEventListener('click', () => {
            if(btnBuy.disabled) return;

            const selectedPayment = document.querySelector('.payment-method.selected').dataset.method;
            const selectedItemPrice = document.querySelector('.item-card.selected').dataset.price;

            if (selectedPayment === 'QRIS') {
                document.getElementById('qrisAmount').textContent = 'Total Tagihan: ' + selectedItemPrice;
                qrisModal.style.display = 'flex';
            } else {
                showInvoice();
            }
        });

        // Handle QRIS Paid Button
        if (btnQrisPaid) {
            btnQrisPaid.addEventListener('click', () => {
                qrisModal.style.display = 'none';
                showInvoice();
            });
        }
    }
});
