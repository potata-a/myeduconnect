// MyEduConnect REST API
// DELIBERATE VULNERABILITIES: no auth on most endpoints, SQL injection in search
const express = require('express');
const mysql   = require('mysql2');
const cors    = require('cors');

const app = express();
app.use(cors());
app.use(express.json());

const db = mysql.createConnection({
    host: 'localhost', user: 'eduuser',
    password: 'password123', database: 'myeduconnect'
});
db.connect(err => {
    if (err) console.error('DB error:', err);
    else console.log('MyEduConnect API connected to MySQL');
});

// No auth - deliberate
app.get('/api/courses', (req, res) => {
    db.query('SELECT * FROM courses WHERE status="active"', (err, rows) => {
        if (err) return res.status(500).json({ error: err.message });
        res.json({ courses: rows });
    });
});

// SQL injection - deliberate
app.get('/api/courses/search', (req, res) => {
    const q = req.query.q || '';
    db.query(`SELECT * FROM courses WHERE title LIKE '%${q}%'`, (err, rows) => {
        if (err) return res.status(500).json({ error: err.message });
        res.json({ results: rows });
    });
});

// Exposes all users - deliberate
app.get('/api/users', (req, res) => {
    db.query('SELECT id, username, email, full_name, role FROM users', (err, rows) => {
        if (err) return res.status(500).json({ error: err.message });
        res.json({ users: rows });
    });
});

// IDOR - deliberate
app.get('/api/user/:id', (req, res) => {
    db.query(`SELECT * FROM users WHERE id=${req.params.id}`, (err, rows) => {
        if (err) return res.status(500).json({ error: err.message });
        if (!rows.length) return res.status(404).json({ error: 'Not found' });
        res.json(rows[0]);
    });
});

// Exposes payments with card data - deliberate
app.get('/api/payments', (req, res) => {
    db.query('SELECT * FROM payments', (err, rows) => {
        if (err) return res.status(500).json({ error: err.message });
        res.json({ payments: rows });
    });
});

app.listen(8080, '0.0.0.0', () => console.log('API running on port 8080'));
