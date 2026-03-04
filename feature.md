//CREATED BY ISMAEL HASSANE KARA reg: 25/27810 role: PRODUCT PLANNER and FLOW CONTROLLER
# Musanze Digital Service Desk – Feature Documentation

## Project Overview

The Musanze Digital Service Desk is a web-based system that allows users to:

* Select a service
* Enter client details
* Automatically calculate total cost (Live)
* Save records to database
* Display saved records in a table

The system follows a simple MVC structure and integrates Frontend, Backend, Database, and Git workflow.

## Implemented Features

### Responsive UI (CSS)

* Centered system card
* Clean and modern layout
* Fully responsive on mobile and desktop
* Styled records table

File:`assets/css/style.css`

---

### Live Total Calculation (JavaScript)

* Automatically calculates total
* Updates instantly when quantity or price changes
* Uses DOM event listeners

Formula:
Total = Quantity × Price

File:`app.js`

---

### Backend Form Processing (PHP)

* Handles form submission using POST
* Calculates total on server-side
* Inserts record into database
* Redirects with success message
* Uses prepared statements for security

Files:

* `create.php`
* `db.php`

---

### Database Integration (MySQL)

* Stores client records
* Auto timestamp for each record
* Displays records ordered by latest first

Table Structure:

* id (Primary Key)
* client
* service
* quantity
* price
* total
* created_at

File: `schema.sql`

### Records Display

* Shows all saved records
* Displays:

  * Client
  * Service
  * Total
  * Date
* Updates automatically after saving

File: `index.php`


## MVC STRUCTURE

project-root/
│
├── config/
│   └── db.php
│
├── database/
│   └── schema.sql
│
├── assets/
│   ├── style.css
│   └── app.js
│
└── public/
    ├── index.php
    └── create.php

## test Flow (As Required)

1. Select service
2. Enter values
3. See live total
4. Click Save
5. See success message
6. See record in table

If one step fails → system fails.

---

## Security Measures

* Prepared statements
* Server-side total calculation
* Basic input validation


## Team Contribution

Each role committed their work:

* CSS & Responsiveness Engineer
* JavaScript Interaction Engineer
* Backend PHP Engineer
* Database & Integration Engineer
