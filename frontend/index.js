const express = require('express');
const axios = require('axios');
require('dotenv').config();

const app = express();
const PORT = process.env.PORT || 4000;

app.set('view engine', 'ejs');
app.use(express.static('public'));
app.use(express.urlencoded({ extended: true }));
app.use(express.json());

const API_BASE_URL = process.env.FRONTEND_API_BASE_URL || 'https://social-agency.onrender.com/api/';

// Home page
app.get('/', (req, res) => {
    res.render('index');
});

// Checkout page
app.get('/checkout', (req, res) => {
    const type = req.query.type === 'custom' ? 'custom' : 'batch';
    const amount = type === 'batch' ? 50 : 100;
    res.render('checkout', { type, amount });
});

// Handle payment initiation
app.post('/checkout', async (req, res) => {
    const { type, whatsapp, username, platform } = req.body;
    const amount = type === 'batch' ? 50 : 100;
    const orderId = `order_${Date.now()}`;
    const description = type === 'batch' ? 'Batch of 20 Social Media Accounts' : 'Custom Account Request';

    try {
        const response = await axios.post(`${API_BASE_URL}initiate-payment`, {
            amount,
            description,
            phone: whatsapp,
            orderId,
            type
        }, {
            headers: { 'Content-Type': 'application/json' }
        });

        const data = response.data;
        if (data.redirect_url) {
            res.redirect(data.redirect_url);
        } else {
            res.render('checkout', { type, amount, error: 'Payment initiation failed. Try again.' });
        }
    } catch (error) {
        console.error('Error initiating payment:', error.message);
        res.render('checkout', { 
            type, 
            amount, 
            error: error.response?.data?.error || 'Payment initiation failed. Try again.' 
        });
    }
});

// Callback page for payment response
app.get('/callback', (req, res) => {
    const status = req.query.status || 'Unknown';
    res.render('callback', { status });
});

app.listen(PORT, () => {
    console.log(`Frontend server running on port ${PORT}`);
});