const express = require('express');
const axios = require('axios');
const cors = require('cors');

const app = express();
const port = 3000;

// Middleware to parse JSON and enable CORS
app.use(express.json());
app.use(cors()); // Allows requests from Postman or other clients

// Fast2SMS API key (provided by user)
const FAST2SMS_API_KEY = 'BmFcW9gfeaoxqfvaQYKoU9WicFwq6cympDS3OJoUoxz353ge8dxaXS413oTa';

// Store OTPs in memory (use Redis or a database for production)
const otpStore = {};

// Endpoint to send OTP
app.post('/send-otp', async (req, res) => {
    const { mobile } = req.body;

    // Validate mobile number
    if (!/^[6-9]\d{9}$/.test(mobile)) {
        return res.status(400).json({ message: 'Invalid mobile number. Must be 10 digits starting with 6-9.' });
    }

    // Generate 6-digit OTP
    const otp = Math.floor(100000 + Math.random() * 900000).toString();

    try {
        // Send OTP via Fast2SMS
        const response = await axios.get('https://www.fast2sms.com/dev/bulkV2', {
            params: {
                authorization: FAST2SMS_API_KEY,
                variables_values: otp,
                route: 'otp',
                numbers: mobile,
            },
        });

        // Check Fast2SMS response
        if (response.data.return) {
            // Store OTP with mobile number (expires in 5 minutes)
            otpStore[mobile] = { otp, expires: Date.now() + 5 * 60 * 1000 };
            res.status(200).json({ message: 'OTP sent successfully!', request_id: response.data.request_id });
        } else {
            res.status(400).json({ message: 'Failed to send OTP', error: response.data.message });
        }
    } catch (error) {
        // Provide detailed error from Axios
        const errorMessage = error.response?.data?.message || error.message;
        res.status(500).json({ message: `Error sending OTP: ${errorMessage}` });
    }
});

// Endpoint to verify OTP
app.post('/verify-otp', (req, res) => {
    const { mobile, otp } = req.body;

    // Check if OTP exists for the mobile number
    if (!otpStore[mobile]) {
        return res.status(400).json({ message: 'No OTP found for this number' });
    }

    const storedOtp = otpStore[mobile];

    // Check if OTP is expired
    if (Date.now() > storedOtp.expires) {
        delete otpStore[mobile];
        return res.status(400).json({ message: 'OTP has expired' });
    }

    // Verify OTP
    if (storedOtp.otp === otp) {
        delete otpStore[mobile]; // Clear OTP after successful verification
        res.status(200).json({ message: 'OTP verified successfully!' });
    } else {
        res.status(400).json({ message: 'Invalid OTP' });
    }
});

// Start the server
app.listen(port, () => {
    console.log(`Server running at http://localhost:${port}`);
});