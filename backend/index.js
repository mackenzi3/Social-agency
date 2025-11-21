const express = require('express');
const axios = require('axios');
require('dotenv').config();

const app = express();
const PORT = process.env.PORT || 3000;

app.use(express.json());

// Endpoint to initiate payment
app.post('/api/initiate-payment', async (req, res) => {
    const { amount, description, phone, orderId, type } = req.body;

    try {
        // Get Pesapal token
        const tokenResponse = await axios.post(
            `${process.env.PESAPAL_API_URL}/Auth/RequestToken`,
            {
                consumer_key: process.env.PESAPAL_CONSUMER_KEY,
                consumer_secret: process.env.PESAPAL_CONSUMER_SECRET
            },
            { headers: { 'Content-Type': 'application/json' } }
        );

        const token = tokenResponse.data.token;
        if (!token) {
            return res.status(400).json({ error: 'Failed to retrieve Pesapal token' });
        }

        // Submit payment order
        const paymentResponse = await axios.post(
            `${process.env.PESAPAL_API_URL}/Transactions/SubmitOrderRequest`,
            {
                id: orderId,
                currency: 'KES',
                amount: amount,
                description: description,
                callback_url: process.env.CALLBACK_URL,
                notification_id: process.env.NOTIFICATION_ID,
                billing_address: { phone_number: phone }
            },
            {
                headers: {
                    'Authorization': `Bearer ${token}`,
                    'Content-Type': 'application/json'
                }
            }
        );

        res.json(paymentResponse.data);
    } catch (error) {
        console.error('Payment initiation error:', error.response?.data || error.message);
        res.status(500).json({ error: 'Payment initiation failed', details: error.message });
    }
});

app.listen(PORT, () => {
    console.log(`Backend server running on port ${PORT}`);
});