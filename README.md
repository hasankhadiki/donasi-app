# README.md

````md
# Crowdfunding PWA with Nuxt.js and Laravel Filament

Platform crowdfunding berbasis PWA (Progressive Web App) menggunakan:

- Frontend: Nuxt.js
- Backend: Laravel + Filament
- API: REST API
- Database: MySQL/PostgreSQL

Project ini dibuat untuk mendukung penggalangan dana, manajemen campaign, donasi, dan dashboard administrasi.

---

# Screenshot

## Mobile View
![Mobile View](docs/mobile-view/home.png)
![Mobile View](docs/mobile-view/campaign.png)
![Mobile View](docs/mobile-view/account.png)

## Admin Panel
![Admin Panel](docs/admin-panel/dashboard.png)
![Admin Panel](docs/admin-panel/campaigns.png)
![Admin Panel](docs/admin-panel/donations.png)
![Admin Panel](docs/admin-panel/categories.png)
![Admin Panel](docs/admin-panel/setting.png)

---

# Features

## Frontend (Nuxt.js PWA)

- Progressive Web App (PWA)
- Responsive mobile-first UI
- Authentication
- Campaign listing
- Campaign detail
- Donation flow
- User dashboard
- Offline capability (planned/on progress)

## Backend (Laravel Filament)

- Admin panel with Filament
- Campaign management
- User management
- Donation management
- Reporting
- Role & permission
- REST API

---

# Tech Stack

## Frontend

- Nuxt.js
- Vue.js
- TailwindCSS
- PWA

## Backend

- Laravel
- Filament
- MySQL/PostgreSQL
- Laravel Sanctum/JWT

---

# Project Structure

```bash
project-root/
├── frontend/    # Nuxt.js PWA
├── backend/     # Laravel Filament Dashboard + API
└── README.md
````

---

# Installation

## Clone Repository

```bash
git clone https://github.com/ulumsai/donasi-app.git
cd donasi-app
```

---

# Frontend Setup
cd frontend
follow the README in frontend/README.md for frontend setup and development instructions.

---

# Backend Setup
cd backend
follow the README in backend/README.md for backend setup and development instructions.

---

# Contribution

Contributions are welcome.

Steps:

1. Fork repository
2. Create feature branch
3. Commit changes
4. Push branch
5. Open Pull Request

Example:

```bash
git checkout -b feature/new-feature
```

---

# Roadmap

* [ ] Mobile first design
* [ ] Payment gateway integration
* [ ] Multi campaign category
* [ ] Real-time donation update
* [ ] Admin dashboard improvements

---

# Security

Please do not expose:

* `.env`
* API keys
* payment credentials
* production secrets

If you find security vulnerabilities, please create a private report first.

---

# License

This project is licensed under the MIT License.

---

# Author

Saiful Ulum - [GitHub](https://github.com/ulumsai) - [LinkedIn](https://linkedin.com/in/saiful-ulum-157639156)

````

