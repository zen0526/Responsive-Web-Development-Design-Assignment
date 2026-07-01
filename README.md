# Eco-Ride: Peer-to-Peer Carpooling Web Application 🚗🌱

Eco-Ride is a custom, fully responsive web application built to facilitate a localized campus ride-sharing model for the university community. The platform is designed from scratch using native web technologies to minimize transport emissions, optimize route logistics, and track carbon footprint milestones without relying on third-party UI frameworks.

---

## 🛠️ Project Structure & Architectural Layers

The repository is divided into specific structural modules representing distinct access boundaries, database assets, and style templates:

### 🌐 Central Entry & Authentication Engine
* `index.html` - The public landing page welcoming users to the sustainability challenge.
* `login/` - Gateway portal handling core secure registration and credential checking layouts:
  * `login.html` / `register.html` - Base structural interfaces for standard entry.
  * `driver_login.php` / `driver_register.php` - Dedicated server-side logic for vehicle operators.
  * `passenger_login.php` / `passenger_register.php` - Dedicated authentication routes for commuters.
  * `admin.php` - Secure entry path reserved for administrative management.

### 👑 Admin Module (`/Admin`)
* `Admin_Dashboard.php` - Master metric overview pane tracking total users, system health, and carpool performance.
* `Admin_Bookings.php` / `Admin_Rides.php` - Global administrative control monitors to oversee live travel routes and active bookings.
* `Admin_Users.php` - User management panel for viewing credentials, roles, and handling registrations.
* `Admin_Leaderboards.php` - Displays sustainability milestones and campus performance metrics.

### 🚙 Driver Module (`/Driver`)
* `index.php` - Principal operating workspace for active drivers.
* `driver_2PostARide.php` / `driver_ridePosted.php` - Front-end scheduling engines allowing drivers to input pickups, destinations, and available car seats.
* `driver_manageRide.php` - Route panel used to accept passenger requests, update travel statuses, or cancel operations.
* `driver_4Profile.php` / `driver_3Leaderboards.php` - Displays personal driver ratings, vehicle profiles, and point tallies.
* `assets/conn.php` - Standardized localized database connection hub.

### 🎒 Passenger Module (`/passengers`)
* `homepage.php` - Main interactive matching dashboard enabling passengers to view active route listings.
* `bookings.php` / `process_booking.php` - Staging utilities handling ticket generation, queue requests, and historical ride tallies.
* `confirm_booking.php` / `cancel_booking.php` - Confirmation parameters allowing riders to lock or dissolve travel agreements.
* `view_details.php` / `driver_profile.php` - Inspects individual vehicle attributes, target checkpoints, and driver history.
* `submit_review.php` - Facilitates qualitative user feedback and scoring modules post-ride.

### 🗄️ Database & Configuration
* `apu_eco_ride (3).sql` - Central relational schema file outlining entities, user privileges, relationships, and data dictionary normalization matrices.

---

## 🚀 Technical Core Implementations

* **Vanilla Responsive UI Layouts:** Built entirely using semantic HTML5 structures styled natively via vanilla CSS3 media queries (`style.css`, `general.css`), strictly avoiding external layout dependencies like Bootstrap.
* **Client-Side Validation & Dynamics:** Employs optimized, raw JavaScript modules (`sidebar.js`, `manageRide.js`, `bookings.js`) to handle live menu transitions and clean user inputs prior to form dispatch.
* **Secure Server-Side CRUD Processing:** Deploys structured procedural PHP backend systems managing robust query parameters tied directly to relational MySQL tables.

---

## 💻 Environment Setup & Run Instructions

### Prerequisites
* Local Web Hosting Stack (XAMPP / WAMP / MAMP) with PHP 7.4+ and MySQL server enabled.

### Deployment Actions
1. Move the complete project directory inside your local root environment folder (e.g., `/xampp/htdocs/`).
2. Launch your local administration control panel (such as `phpMyAdmin`).
3. Create a fresh relational framework target named `apu_eco_ride`.
4. Import the schema blueprint asset file directly into your setup:
   ```bash
   apu_eco_ride (3).sql
