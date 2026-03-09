# 🏥 Doctor Appointment Booking System (PHP + Vapi)

## 📁 Project Structure

```
doctor-booking/
├── config/
│   └── database.php          ← DB credentials
├── api/
│   ├── book-appointment.php  ← Vapi tool webhook (main API)
│   └── appointments.php      ← List / cancel appointments
├── admin/
│   └── index.php             ← Admin dashboard (live serial view)
├── logs/                     ← Auto-created, stores Vapi request logs
├── setup.php                 ← Run once to create DB + tables
├── test.html                 ← Test your API without Vapi
├── vapi-assistant-config.json ← Copy to Vapi dashboard
└── README.md
```

---

## ✅ STEP 1 — Upload Files

Upload the entire `doctor-booking/` folder to your hosting:
- **cPanel hosting:** Upload to `public_html/doctor-booking/`
- **VPS:** Upload to `/var/www/html/doctor-booking/`

---

## ✅ STEP 2 — Configure Database

Edit `config/database.php`:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'your_mysql_user');
define('DB_PASS', 'your_mysql_password');
define('DB_NAME', 'doctor_booking');
```

---

## ✅ STEP 3 — Run Setup

Open in browser:
```
https://yourdomain.com/doctor-booking/setup.php
```
This creates the database and tables automatically.

---

## ✅ STEP 4 — Create Logs Directory

Make sure the `logs/` folder is writable:
```bash
mkdir -p logs
chmod 775 logs
```

---

## ✅ STEP 5 — Test API

Open in browser:
```
https://yourdomain.com/doctor-booking/test.html
```
Click **"Test book_appointment"** — you should get a serial number back.

---

## ✅ STEP 6 — Setup Vapi Assistant

1. Go to **https://vapi.ai** → Dashboard → Assistants → Create
2. Open `vapi-assistant-config.json`
3. Copy the `systemPrompt` into System Prompt field
4. Set model to **GPT-4o**
5. Set voice to **11labs**

### Add Tool:
- Name: `book_appointment`
- URL: `https://yourdomain.com/doctor-booking/api/book-appointment.php`
- Parameters: `name` (string), `phone` (string)

---

## ✅ STEP 7 — Attach Phone Number

1. Vapi → Phone Numbers → Buy/Use Free Trial Number
2. Attach your assistant to the number
3. Make a test call!

---

## ✅ STEP 8 — Admin Dashboard

View live appointments:
```
https://yourdomain.com/doctor-booking/admin/
```
- Auto-refreshes every 30 seconds
- Shows serial numbers, patient name, phone, status
- Cancel appointments with one click

---



## 🛠️ Troubleshooting

| Issue | Fix |
|-------|-----|
| DB connection failed | Check `config/database.php` credentials |
| Serial not returning | Check `logs/vapi_requests.log` |
| Vapi not calling tool | Check tool URL is public HTTPS |
| Duplicate booking | System auto-detects and returns existing serial |

---

## 📞 Support
Check `logs/vapi_requests.log` for all incoming Vapi requests.


vapi JSON অন্য account‑এ assistant recreate করতে কাজে লাগবে।

কিন্তু ১০০% না — কিছু জিনিস edit করতে হবে।

🔍 কী কী কাজ করবে সরাসরি
এই জিনিসগুলো directly reusable:

✅ firstMessage
✅ model.provider
✅ model.model
✅ model.messages (system prompt)
✅ temperature
✅ transcriber
✅ voice
✅ firstMessageMode
✅ speaking পরিকল্পনা
⚠️ কী কী কাজ করবে না
এইগুলো অন্য account‑এ copy করলে error দিবে:

❌ toolIds
Example:

json
Copy
"toolIds" ["fd0a3a5d-a569-4f4f-8093-72a671ca1d5e"]
এই ID নতুন account‑এ থাকবে না।

👉 নতুন account‑এ আগে tool create করতে হবে
👉 তারপর নতুন tool ID বসাতে হবে

❌ phoneNumberId
Phone number config assistant JSON এ থাকলে remove করতে হবে।

❌ credentialId
যদি server authentication ব্যবহার করো।

✅ Correct Migration Process
ধরো তুমি নতুন Vapi account এ যাচ্ছো।

Step 1️⃣
পুরনো assistant থেকে JSON copy করো।

Step 2️⃣
New account এ:

আগে book_appointment tool create করো
নতুন tool ID নাও
Step 3️⃣
JSON এ:

পুরনো toolId replace করো নতুন toolId দিয়ে

Step 4️⃣
POST /assistant দিয়ে create করো