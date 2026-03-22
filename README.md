# Aavishkar Events Dashboard

A full-stack MVC PHP event management website designed for the "Aavishkar" college technical event.

## 🚀 Features Highlights
- **Stunning UI/UX**: Premium dark theme design, glassmorphism UI, smooth scroll animations.
- **MVC Architecture**: Custom lightweight PHP framework (Model-View-Controller) pattern.
- **Robust Authentication**: Session management, secure login/registration, password hashing via bcrypt.
- **Event Registration System**: Browse workshops and competitions, mock secure payment gateway integration, individual user dashboards.
- **Admin Panel**: Manage users, events, view registrations, manual database tracking.
- **Contact Management**: Integrated contact form.
- **Secure**: Prepared statements preventing SQL injecton. Input sanitization algorithms on form endpoints. 

---

## 💻 Tech Stack
- Frontend: HTML5, CSS3, JavaScript (Vanilla), Bootstrap 5 (Styling layout engine)
- Backend: PHP Vanilla MVC
- Database: MySQL

---

## 🛠️ Instructions to Run Locally (via XAMPP / WAMP)
1. **Move Project**: Ensure this entire directory (`Avishkar`) is placed inside `htdocs` (for XAMPP) or `www` (for WAMP).
   > **Path should look like:** `C://xampp/htdocs/Avishkar/`

2. **Database Setup**:
   - Open your local phpMyAdmin (typically at http://localhost/phpmyadmin/).
   - Import the `database.sql` file provided in the root folder.
   *(This automatically creates the database setup `aavishkar_db` and seeds the admin default user).*

3. **Configure URL Root (Optional Check)**:
   - Open `app/config/config.php`
   - Adjust `URLROOT` if your folder name or path varies: 
   ```php
   define('URLROOT', 'http://localhost/Avishkar');
   ```

4. **Run Application**:
   - Visit the main entrypoint: `http://localhost/Avishkar`
   - Test out registration or log into the preset Admin control dashboard.

### 🔑 Test Credentials
**Admin Dashboard Login:**
- **Email:** admin@aavishkar.com
- **Password:** admin123

*(You can also optionally create an account from the interactive registration front-engine).*

---

## 📂 Project Structure Overview
- `/app/` - The Core MVC logic pipeline
   - `/config/` - `config.php`: Stores global references.
   - `/controllers/` - Translates parameters between app model interactions.
   - `/models/` - Represents data schema relationships to SQL Database PDO.
   - `/views/` - Render endpoints handling frontend templating.
- `/public/` - Static assets (`/css`, `/js`, `/img`).
- `/index.php` - Primary Gateway Dispatcher mapping `.htaccess` routes natively.
