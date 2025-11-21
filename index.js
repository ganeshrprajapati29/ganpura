require('dotenv').config();
const express = require('express');
const axios = require('axios');

const app = express();
const PORT = process.env.PORT || 3000;
app.use(express.json());

// In-memory OTP store (testing ke liye)
let otpStore = {};

// 1. OTP bhejne ka endpoint
app.post('/send-otp', async (req, res) => {
  try {
    const { mobileNumber, template_id } = req.body;
    const otp = Math.floor(100000 + Math.random() * 900000).toString();

    // OTP ko store karein (expiry logic bhi laga sakte hain)
    otpStore[mobileNumber] = { otp, expiresAt: Date.now() + 5 * 60 * 1000 };

    const apiUrl = 'https://www.fast2sms.com/dev/bulk';
    const response = await axios.get(apiUrl, {
      params: {
        authorization: process.env.FAST2SMS_API_KEY,
        message_id: template_id,
        variables_values: otp,
        mobile_number: mobileNumber
      }
    });

    res.json({ success: true, message: 'OTP sent successfully!' });
  } catch (error) {
    console.error('Error sending OTP:', error.response?.data || error.message);
    res.status(500).json({ success: false, message: 'Failed to send OTP.' });
  }
});

// 2. OTP verify karne ka endpoint
app.post('/verify-otp', (req, res) => {
  const { mobileNumber, otp } = req.body;
  const record = otpStore[mobileNumber];

  if (!record) {
    return res.status(400).json({ success: false, message: 'No OTP found or expired.' });
  }

  if (record.otp === otp && Date.now() < record.expiresAt) {
    // OTP valid hai
    delete otpStore[mobileNumber];
    return res.json({ success: true, message: 'OTP verified successfully!' });
  } else {
    return res.status(400).json({ success: false, message: 'Invalid or expired OTP.' });
  }
});

app.listen(PORT, () => {
  console.log(`Server is running at http://localhost:${PORT}`);
});
