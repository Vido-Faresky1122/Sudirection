# ✈️ Sudirection

<p align="left">
  <strong>Discover places. Find stays. Plan your next journey.</strong>
</p>

<p align="left">
  Sudirection is a travel and destination discovery website built by Sudirection Team, a group of web developers from Indonesia 🇮🇩.
</p>

<p align="left">
  <img src="https://img.shields.io/badge/Laravel-13.x-FF2D20?logo=laravel&logoColor=white" alt="Laravel 13" />
  <img src="https://img.shields.io/badge/PHP-8.3%2B-777BB4?logo=php&logoColor=white" alt="PHP 8.3+" />
  <img src="https://img.shields.io/badge/Tailwind%20CSS-4.x-06B6D4?logo=tailwindcss&logoColor=white" alt="Tailwind CSS 4" />
  <img src="https://img.shields.io/badge/Database-MySQL%20%7C%20MariaDB-4479A1?logo=mysql&logoColor=white" alt="MySQL or MariaDB" />
</p>

---

## 📚 Table of Contents

- [English](#english)
  - [About the Project](#-about-the-project)
  - [Features](#-features)
  - [Technology Stack](#-technology-stack)
  - [Requirements](#-requirements)
  - [Installation and Setup](#-installation-and-setup)
  - [Demo Accounts](#-demo-accounts)
  - [How to Use the Website](#-how-to-use-the-website)
  - [Application Routes](#-application-routes)
  - [Database Overview](#-database-overview)
  - [Project Structure](#-project-structure)
  - [AI Assistant Configuration](#-ai-assistant-configuration)
  - [Useful Commands](#-useful-commands)
  - [Troubleshooting](#-troubleshooting)
  - [Security Notes](#-security-notes)
  - [Developers](#-developers)
- [Bahasa Indonesia](#bahasa-indonesia)
  - [Tentang Proyek](#-tentang-proyek)
  - [Fitur](#-fitur)
  - [Teknologi yang Digunakan](#-teknologi-yang-digunakan)
  - [Persyaratan](#-persyaratan)
  - [Instalasi dan Konfigurasi](#-instalasi-dan-konfigurasi)
  - [Akun Demo](#-akun-demo)
  - [Cara Menggunakan Website](#-cara-menggunakan-website)
  - [Daftar Route](#-daftar-route)
  - [Gambaran Database](#-gambaran-database)
  - [Struktur Proyek](#-struktur-proyek)
  - [Konfigurasi AI Assistant](#-konfigurasi-ai-assistant)
  - [Perintah yang Berguna](#-perintah-yang-berguna)
  - [Solusi Masalah Umum](#-solusi-masalah-umum)
  - [Catatan Keamanan](#-catatan-keamanan)
  - [Pengembang](#-pengembang)

---

# 🇬🇧 English

## 🚀 About the Project

Sudirection is a travel and destination discovery platform designed to help users explore countries, discover destinations, find accommodation options, and get AI-assisted information related to places and travel.

The application provides separate access for regular users and administrators. Users can explore destination and accommodation details, save favorites, and review their browsing history. Administrators can manage destination and accommodation records through the website.

✨ Creating bugs since 2025  
📚 Learning web development, back-end development, and UI/UX  
🎯 Goal: Build an intuitive, elegant, and interactive travel discovery experience  
🎲 Fun fact: We sometimes spend more time fixing bugs than writing code 😅

## ✨ Features

### 🌍 Destination Discovery

- Browse a collection of countries and their destination counts.
- Filter destinations by country.
- Open destination detail pages containing descriptions, images, and country information.
- Load additional country and destination cards without manually opening another page.
- Explore related destination suggestions from a detail page.
- Open a destination search in Google Maps from its detail page.

### 🏨 Accommodation Directory

- Browse accommodation options registered in the application.
- Filter accommodation listings by destination.
- View accommodation details, including type, price information, description, image, email, and phone number.
- Contact an accommodation using its email or phone link when the information is available.
- Open an accommodation search in Google Maps.
- Discover other accommodation listings from a detail page.

### ❤️ Favorites and Browsing History

- Save or remove destinations and accommodations from Favorites.
- Automatically record a destination or accommodation when its detail page is opened while logged in.
- View Favorites and Histories from the user profile.
- Separate saved and viewed items by Places and Accommodations.
- Remove individual history records or clear the complete browsing history.

### 👤 Authentication and User Profiles

- Register a new account and sign in using an email address and password.
- Log out securely through the application.
- Update account name, email address, and password from the profile editor.
- Newly registered accounts receive the regular `user` role by default.

### 🛡️ Administrator Features

- Access an administrator profile/dashboard.
- View the registered user list.
- Create, edit, and delete destination records.
- Create, edit, and delete accommodation records.
- Administrator-only actions are protected by role middleware.

### 🤖 Sudirection AI (DirectionAI)

- Ask questions related to destinations, locations, navigation, and travel recommendations.
- Receive AI-generated answers using Google Gemini through Laravel AI.
- Location recommendations can be presented in a structured location-card format.
- The assistant is instructed to respond in the same language as the user's message.

> **AI information:** AI-generated recommendations are not a live map, GPS tracker, or verified real-time travel service. Always confirm addresses, routes, opening hours, prices, ratings, and availability with reliable sources before making a trip.

### 🎨 Interface and Experience

- Responsive layouts for desktop and mobile screens.
- Destination and accommodation cards with image-focused presentation.
- Interactive page elements and asynchronous “load more” interactions.
- Dedicated About Us page with project information and team introduction.

## 🛠️ Technology Stack

| Technology | Purpose |
|---|---|
| PHP 8.3+ | Back-end programming language |
| Laravel 13 | Web application framework |
| Laravel AI | Integration layer for the AI assistant |
| Google Gemini | AI model provider used by DirectionAI |
| Blade | Server-rendered interface and templates |
| Tailwind CSS 4 | Styling and responsive UI |
| JavaScript | Client-side interactions and asynchronous requests |
| Vite 8 | Front-end asset development and bundling |
| MySQL / MariaDB | Relational database |
| Composer | PHP dependency management |
| Node.js and npm | JavaScript tooling and dependency management |

<div align="left">
  <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/laravel/laravel-original.svg" height="40" alt="Laravel logo" />
  <img width="12" />
  <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/php/php-original.svg" height="40" alt="PHP logo" />
  <img width="12" />
  <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/tailwindcss/tailwindcss-original.svg" height="40" alt="Tailwind CSS logo" />
  <img width="12" />
  <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/javascript/javascript-original.svg" height="40" alt="JavaScript logo" />
  <img width="12" />
  <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/mysql/mysql-original.svg" height="40" alt="MySQL logo" />
  <img width="12" />
  <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/vitejs/vitejs-original.svg" height="40" alt="Vite logo" />
</div>

## 📋 Requirements

Make sure the following software is installed before setting up the project:

- **PHP 8.3 or later** with the PHP extensions required by Laravel and the installed Composer packages.
- **Composer** for installing PHP dependencies.
- **Node.js and npm** for installing and compiling front-end assets.
- **MySQL or MariaDB** for the application database.
- A code editor, such as Visual Studio Code.
- A modern web browser.

[Laragon](https://laragon.org/) or [XAMPP](https://www.apachefriends.org/) can be used to run the local database. When using Laravel's built-in development server, Apache is not required; make sure the MySQL/MariaDB service is running.

## ⚙️ Installation and Setup

Follow these steps to run Sudirection locally, starting from the downloaded ZIP file.

### 1. Extract the Project ZIP

1. Locate the downloaded `Sudirection-main.zip` file.
2. Right-click the ZIP file and choose **Extract All** (Windows), or extract it using your preferred archive tool.
3. Open the extracted `Sudirection-main` folder.
4. Confirm that the folder contains `artisan`, `composer.json`, `package.json`, and the `app` directory.

> Open the terminal in the project root folder—the same folder that contains `artisan` and `composer.json`. Do not run the following commands from the `public` directory.

### 2. Start the Database Service

- Open Laragon or XAMPP.
- Start the **MySQL** service.
- Keep the database service running while setting up and using the website.

### 3. Install PHP Dependencies

Open a terminal in the project root and run:

```bash
composer install
```

### 4. Install JavaScript Dependencies

```bash
npm install
```

### 5. Create the Environment File

For **Windows PowerShell**:

```powershell
Copy-Item .env.example .env
```

For **Windows Command Prompt**:

```cmd
copy .env.example .env
```

For **macOS/Linux**:

```bash
cp .env.example .env
```

### 6. Create the Database

Create a new database named `sudirection` using phpMyAdmin, HeidiSQL, Laragon's database tool, or another MySQL client.

You can also run this SQL statement:

```sql
CREATE DATABASE sudirection
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;
```

### 7. Configure the `.env` File

Open `.env` in your code editor. Update the application and database settings to match your local environment:

```env
APP_NAME=Sudirection
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sudirection
DB_USERNAME=root
DB_PASSWORD=
```

Change `DB_USERNAME` and `DB_PASSWORD` if your MySQL installation uses different credentials. The example above assumes a local MySQL account named `root` with an empty password.

To enable DirectionAI, add your Gemini API key to the same `.env` file:

```env
GEMINI_API_KEY=your_gemini_api_key
```

Keep the API key private. It is not required for ordinary login, destination browsing, accommodation browsing, Favorites, or Histories; it is required for AI responses.

### 8. Generate the Application Key

```bash
php artisan key:generate
```

### 9. Run Database Migrations and Seeders

```bash
php artisan migrate --seed
```

This command creates the application tables and inserts the initial data, including:

- 59 countries.
- 100 destinations.
- 100 accommodation records.
- 1 administrator demo account.
- 1 regular-user demo account.

Run the seeders on a fresh database. Some content seeders use fixed IDs and are not intended to be executed repeatedly on top of the same data.

> **Important:** `php artisan migrate:fresh --seed` deletes all existing tables and data before rebuilding the database. Use it only when you intentionally want to reset your local database.

### 10. Create the Public Storage Link

Run:

```bash
php artisan storage:link
```

This allows uploaded destination and accommodation images stored on Laravel's public disk to be served by the application. If Laravel reports that the link already exists, you do not need to create it again.

### 11. Start the Development Environment

```bash
composer run dev
```

This project command starts the Laravel development server, queue listener, and Vite development server together. Keep this terminal open while using the website.

### 12. Open the Website

Open your browser and visit:

```text
http://127.0.0.1:8000
```

You can also open the login page directly:

```text
http://127.0.0.1:8000/login
```

### 13. Log In

Use one of the demo accounts listed below. The administrator account is recommended for testing the management features.

After successful login, you will be redirected into the application. You can then open the Home, Places, Accommodations, DirectionAI, and Profile sections from the navigation menu.

## 🔐 Demo Accounts

The following accounts are created by `UserSeeder` when `php artisan migrate --seed` runs:

| Role | Name | Email | Password |
|---|---|---|---|
| Admin | Davin Aurelio Yu | `davinadmin123@gmail.com` | `admin123` |
| User | Amos Mikhael | `amosuser1234@gmail.com` | `user1234` |

> These are development/demo credentials. Do not use the default accounts or passwords in a public production deployment. Change or remove them before deploying the application.

You can also create an account from the **Register** page. Registration requires a name, a unique email address, a password of at least 8 characters, and password confirmation. A newly registered account is assigned the `user` role by default. To use administrator-only features, sign in with the seeded administrator account or assign the role securely through the database.

## 🧭 How to Use the Website

### 1. Sign In or Register

1. Open `http://127.0.0.1:8000/login`.
2. Enter the email address and password of a demo account, or select **Register** to create a new account.
3. When registering, fill in your name, email, password, and password confirmation.
4. After registering, return to the Login page and sign in with the account you created.

### 2. Explore the Home Page

After signing in, the Home page is the main entry point. It presents selected destination and accommodation content. Use the navigation menu to move between the available sections.

### 3. Explore Places

1. Open **Places** from the website navigation.
2. Browse the country cards under the country discovery section.
3. Select a country card to filter the destination list by that country.
4. Use **View more places** or the corresponding load-more control to display additional cards.
5. Select a destination card to open its detail page.
6. Review the destination description and country information. Use the Google Maps link on the detail page to open a map search for the destination.
7. Select the Favorite control to save or remove the destination from your Favorites.

### 4. Explore Accommodations

1. Open **Accommodations** from the website navigation.
2. Browse the available destination cards.
3. Select a destination to filter the accommodation listings for that location.
4. Use the load-more controls to display additional destinations or accommodation cards.
5. Open an accommodation card to see its detail page.
6. Review its type, price information, description, contact email, and phone number when available.
7. Use the email or phone link to contact the accommodation, or open its Google Maps search.
8. Use the Favorite control to save or remove the accommodation from your Favorites.

### 5. Use Favorites and Histories

1. Open **Profile** from the navigation menu.
2. In the user profile, choose **Favorites** to see saved items or **Histories** to see previously opened details.
3. Switch between **Places** and **Accommodations** to change the item category.
4. Open a card to revisit its detail page.
5. Remove a saved item or an individual history entry using the controls shown in the interface. The history section also provides an option to clear all history.

A history entry is created when a signed-in user opens a destination or accommodation detail page.

### 6. Manage Your Profile

1. Open **Profile**.
2. Select **Customize**.
3. Update the account name, email address, or password.
4. Save the changes.

The password field can be left empty when you only want to change the name or email address.

### 7. Use the Administrator Features

Sign in using the administrator demo account:

- Email: `davinadmin123@gmail.com`
- Password: `admin123`

Administrators can:

- Open the **Profile** section to see the administrator dashboard and registered users.
- Open **Places** and use the create action to add a destination.
- Open an existing destination to edit or delete it.
- Open **Accommodations** and use the create action to add an accommodation.
- Open an existing accommodation to edit or delete it.

The destination form requires a name, country, tagline, description, and image. The accommodation form requires a destination, name, tagline, type, price, email, phone number, description, and image. Supported accommodation types are `Hotel`, `Resort`, `Villas`, and `Apartment`.

### 8. Use DirectionAI

1. Make sure `GEMINI_API_KEY` is configured in `.env`.
2. Open **DirectionAI** from the navigation menu.
3. Enter a question about a destination, location, navigation, or travel recommendation.
4. Send the message and read the generated response.

The chat endpoint accepts messages up to 2,000 characters and applies a short per-IP sending interval. If a request is sent too quickly, wait a few seconds and try again. AI requests also require an internet connection and an available Gemini API quota.

### 9. Log Out

Open **Profile** and select **Logout**. You will be returned to the login page.

## 🗺️ Application Routes

The main routes available in the application are listed below. Pages marked as protected require the user to sign in.

| Method | Path | Description | Access |
|---|---|---|---|
| `GET` | `/` | Home page | Authenticated |
| `GET` | `/about-us` | About Us page | Public |
| `GET` | `/login` | Login page | Guest |
| `POST` | `/login` | Submit login form | Guest |
| `GET` | `/register` | Registration page | Guest |
| `POST` | `/register` | Create a regular user account | Guest |
| `POST` | `/logout` | Sign out | Authenticated |
| `GET` | `/places` | Browse and filter destinations | Authenticated |
| `GET` | `/places/{id}` | Destination details | Authenticated |
| `GET` | `/places/create` | Create a destination | Admin |
| `GET` | `/accommodations` | Browse and filter accommodation | Authenticated |
| `GET` | `/accommodations/{id}` | Accommodation details | Authenticated |
| `GET` | `/accommodations/create` | Create an accommodation | Admin |
| `GET` | `/chat` | DirectionAI page | Authenticated |
| `POST` | `/chat/send` | Send a message to DirectionAI | Authenticated |
| `GET` | `/profile/user/{id}` | User profile, Favorites, and Histories | User role |
| `GET` | `/profile/admin/{id}` | Administrator profile/dashboard | Admin |
| `GET` | `/profile/edit/{id}` | Edit profile form | Authenticated |

The Places and Accommodations sections also provide `POST`, `PUT`, and `DELETE` routes for administrator-managed records. Favorite and history actions are available through authenticated routes.

## 🗃️ Database Overview

The main application data is organized into the following tables:

| Table | Description |
|---|---|
| `users` | User identity, email, password hash, role, and profile data |
| `countries` | Country name, tagline, and image |
| `places` | Destination name, country relationship, tagline, description, and image |
| `accomodations` | Accommodation details, destination relationship, type, price, contact information, description, and image |
| `favorites` | User-saved places or accommodations |
| `histories` | Places or accommodations previously opened by a user, including view time |
| `agent_conversations` and related AI message table | Tables provided for Laravel AI conversation support |

The application uses the `country_id` relationship between `places` and `countries`, and `place_id` between `accomodations` and `places`. The database table and model currently use the spelling `accomodations` / `Accomodation` (one **m**) in the source code; keep this spelling when writing queries or migrations that refer to the existing table/model.

## 📁 Project Structure

```text
Sudirection-main/
├── app/
│   ├── Ai/Agents/             # DirectionAI agent configuration and instructions
│   ├── Http/Controllers/      # Authentication, places, accommodations, AI, profile, etc.
│   ├── Http/Middleware/       # Role-based access middleware
│   ├── Http/Requests/         # Login and registration validation
│   └── Models/                # Eloquent models
├── bootstrap/                 # Laravel application bootstrap
├── config/                    # Application, database, AI, and service configuration
├── database/
│   ├── migrations/            # Database schema migrations
│   └── seeders/               # Demo users, countries, places, and accommodations
├── public/
│   └── assets/images/         # Public image assets
├── resources/
│   ├── css/                   # Tailwind CSS entry point
│   ├── js/                    # Front-end JavaScript
│   └── views/                 # Blade pages and components
├── routes/
│   └── web.php                # Web application routes
├── storage/                   # Logs, cache, and uploaded files
├── .env.example               # Environment configuration template
├── artisan                    # Laravel command-line entry point
├── composer.json              # PHP dependencies and Composer scripts
├── package.json               # JavaScript dependencies and npm scripts
└── vite.config.js             # Vite configuration
```

## 🤖 AI Assistant Configuration

DirectionAI is implemented with Laravel AI and configured to use Google Gemini. The provider key is read from the `GEMINI_API_KEY` environment variable.

1. Obtain a Gemini API key from [Google AI Studio](https://aistudio.google.com/app/apikey).
2. Add the key to `.env`:

   ```env
   GEMINI_API_KEY=your_gemini_api_key
   ```

3. Clear cached configuration after changing environment values:

   ```bash
   php artisan config:clear
   ```

4. Restart `composer run dev` if it is already running.

Do not commit `.env` or share the API key publicly. AI availability depends on the provider, network connectivity, API limits, and account quota.

## 🧰 Useful Commands

| Command | Description |
|---|---|
| `composer install` | Install PHP dependencies |
| `npm install` | Install JavaScript dependencies |
| `php artisan key:generate` | Generate the application encryption key |
| `php artisan migrate` | Run database migrations |
| `php artisan migrate --seed` | Run migrations and insert demo data |
| `php artisan migrate:fresh --seed` | Rebuild the database and run all seeders (**deletes existing data**) |
| `php artisan storage:link` | Create the public storage symlink |
| `composer run dev` | Start Laravel, queue listener, and Vite development servers |
| `npm run dev` | Start the Vite development server separately |
| `npm run build` | Build front-end assets for deployment |
| `php artisan test` | Run the automated test suite |
| `php artisan config:clear` | Clear cached application configuration |

For a production asset build, run `npm run build`. The local `composer run dev` command is intended for development, not production hosting.

## 🧯 Troubleshooting

| Problem | Suggested solution |
|---|---|
| `composer` or `php` is not recognized | Install PHP/Composer or add their executable folders to the system `PATH`, then reopen the terminal. |
| `npm` is not recognized | Install Node.js with npm, then reopen the terminal. |
| Database connection refused | Start MySQL/MariaDB and verify `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD` in `.env`. |
| `Access denied for user` | Check the MySQL username and password in `.env`. |
| `could not find driver` | Enable/install the PHP `pdo_mysql` extension and restart the terminal or PHP service. |
| `No application encryption key has been specified` | Run `php artisan key:generate`. |
| Vite manifest or front-end assets are missing | Run `npm install`, then `npm run build`, or use `composer run dev` during local development. |
| Uploaded images are not displayed | Run `php artisan storage:link` and check that the `storage` directory is writable. |
| DirectionAI cannot answer | Check `GEMINI_API_KEY`, internet access, provider availability, and API quota. Run `php artisan config:clear` after changing the key. |
| DirectionAI says to wait | The endpoint applies a short sending interval per IP. Wait a few seconds before sending another request. |

## 🔒 Security Notes

- Never commit the `.env` file or expose API keys, database passwords, or other secrets.
- Change the demo administrator password before using the project beyond local testing.
- Do not expose the development server as a public production service.
- For production, configure `APP_ENV=production`, set `APP_DEBUG=false`, use secure credentials, configure HTTPS, and follow the official Laravel deployment guidance.
- Review and validate AI-generated location information before relying on it.

## 👨‍💻 Developers

**Sudirection Team**  
Web developers from Indonesia 🇮🇩

---

# 🇮🇩 Bahasa Indonesia

## 🚀 Tentang Proyek

Sudirection adalah platform website eksplorasi destinasi dan perjalanan yang membantu pengguna menjelajahi negara, menemukan tempat wisata, mencari pilihan akomodasi, serta mendapatkan informasi perjalanan dengan bantuan AI.

Aplikasi ini memiliki akses untuk pengguna biasa dan administrator. Pengguna dapat melihat detail destinasi dan akomodasi, menyimpan favorit, serta melihat riwayat kunjungan. Administrator dapat mengelola data destinasi dan akomodasi melalui website.

✨ Membuat bug sejak 2025  
📚 Saat ini kami sedang mempelajari web development, back-end development, dan UI/UX  
🎯 Tujuan: Membangun pengalaman eksplorasi wisata yang intuitif, elegan, dan interaktif  
🎲 Fakta unik: Terkadang kami lebih sering memperbaiki bug daripada menulis kode 😅

## ✨ Fitur

### 🌍 Eksplorasi Destinasi

- Menjelajahi kumpulan negara beserta jumlah destinasi yang tersedia.
- Memfilter destinasi berdasarkan negara.
- Membuka halaman detail destinasi yang berisi deskripsi, gambar, dan informasi negara.
- Memuat lebih banyak kartu negara dan destinasi tanpa harus berpindah halaman secara manual.
- Melihat rekomendasi destinasi terkait dari halaman detail.
- Membuka pencarian lokasi destinasi melalui Google Maps dari halaman detail.

### 🏨 Direktori Akomodasi

- Menjelajahi daftar akomodasi yang tersedia di aplikasi.
- Memfilter daftar akomodasi berdasarkan destinasi.
- Melihat detail akomodasi, seperti tipe, informasi harga, deskripsi, gambar, email, dan nomor telepon.
- Menghubungi pihak akomodasi melalui tautan email atau telepon apabila informasinya tersedia.
- Membuka pencarian lokasi akomodasi melalui Google Maps.
- Melihat rekomendasi akomodasi lain dari halaman detail.

### ❤️ Favorit dan Riwayat Penelusuran

- Menambahkan atau menghapus destinasi dan akomodasi dari daftar Favorites.
- Mencatat destinasi atau akomodasi secara otomatis ketika pengguna yang sudah login membuka halaman detail.
- Melihat Favorites dan Histories melalui halaman profil pengguna.
- Memisahkan daftar berdasarkan kategori Places dan Accommodations.
- Menghapus satu catatan riwayat atau membersihkan seluruh riwayat penelusuran.

### 👤 Autentikasi dan Profil Pengguna

- Membuat akun baru dan login menggunakan email serta password.
- Logout dari aplikasi.
- Mengubah nama akun, alamat email, dan password melalui halaman profil.
- Akun yang baru didaftarkan otomatis mendapatkan role `user`.

### 🛡️ Fitur Administrator

- Mengakses halaman profil/dashboard administrator.
- Melihat daftar pengguna yang terdaftar.
- Menambah, mengubah, dan menghapus data destinasi.
- Menambah, mengubah, dan menghapus data akomodasi.
- Aksi khusus administrator dilindungi oleh middleware berdasarkan role.

### 🤖 Sudirection AI (DirectionAI)

- Mengajukan pertanyaan tentang destinasi, lokasi, navigasi, dan rekomendasi perjalanan.
- Mendapatkan jawaban yang dibuat oleh AI menggunakan Google Gemini melalui Laravel AI.
- Rekomendasi lokasi dapat ditampilkan dalam bentuk kartu lokasi terstruktur.
- Assistant diarahkan untuk menjawab menggunakan bahasa yang sama dengan pesan pengguna.

> **Informasi AI:** Rekomendasi AI bukan layanan peta langsung, pelacak GPS, atau layanan perjalanan real-time yang terverifikasi. Pastikan kembali alamat, rute, jam buka, harga, rating, dan ketersediaan melalui sumber tepercaya sebelum melakukan perjalanan.

### 🎨 Tampilan dan Pengalaman Pengguna

- Tampilan responsif untuk desktop dan perangkat mobile.
- Kartu destinasi dan akomodasi dengan tampilan yang berfokus pada gambar.
- Elemen halaman interaktif dan fitur “load more” secara asynchronous.
- Halaman About Us yang berisi informasi proyek dan pengenalan tim.

## 🛠️ Teknologi yang Digunakan

| Teknologi | Kegunaan |
|---|---|
| PHP 8.3+ | Bahasa pemrograman back-end |
| Laravel 13 | Framework aplikasi web |
| Laravel AI | Integrasi untuk fitur AI assistant |
| Google Gemini | Penyedia model AI DirectionAI |
| Blade | Template dan tampilan yang dirender oleh server |
| Tailwind CSS 4 | Styling dan pembuatan UI responsif |
| JavaScript | Interaksi pada sisi pengguna dan request asynchronous |
| Vite 8 | Pengembangan dan bundling asset front-end |
| MySQL / MariaDB | Database relasional |
| Composer | Manajemen dependency PHP |
| Node.js dan npm | Tooling dan manajemen dependency JavaScript |

<div align="left">
  <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/laravel/laravel-original.svg" height="40" alt="Logo Laravel" />
  <img width="12" />
  <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/php/php-original.svg" height="40" alt="Logo PHP" />
  <img width="12" />
  <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/tailwindcss/tailwindcss-original.svg" height="40" alt="Logo Tailwind CSS" />
  <img width="12" />
  <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/javascript/javascript-original.svg" height="40" alt="Logo JavaScript" />
  <img width="12" />
  <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/mysql/mysql-original.svg" height="40" alt="Logo MySQL" />
  <img width="12" />
  <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/vitejs/vitejs-original.svg" height="40" alt="Logo Vite" />
</div>

## 📋 Persyaratan

Pastikan perangkat sudah memiliki software berikut sebelum menjalankan proyek:

- **PHP 8.3 atau lebih baru** dengan ekstensi PHP yang dibutuhkan Laravel dan package Composer.
- **Composer** untuk menginstal dependency PHP.
- **Node.js dan npm** untuk menginstal serta melakukan build asset front-end.
- **MySQL atau MariaDB** sebagai database aplikasi.
- Code editor, misalnya Visual Studio Code.
- Web browser modern.

[Laragon](https://laragon.org/) atau [XAMPP](https://www.apachefriends.org/) dapat digunakan untuk menjalankan database lokal. Jika menggunakan server development bawaan Laravel, Apache tidak wajib dijalankan; pastikan layanan MySQL/MariaDB aktif.

## ⚙️ Instalasi dan Konfigurasi

Ikuti langkah-langkah berikut untuk menjalankan Sudirection secara lokal, mulai dari file ZIP yang sudah diunduh.

### 1. Ekstrak File ZIP Proyek

1. Cari file `Sudirection-main.zip` yang sudah diunduh.
2. Klik kanan file ZIP, lalu pilih **Extract All** (Windows), atau ekstrak menggunakan aplikasi arsip yang tersedia.
3. Buka folder hasil ekstraksi dengan nama `Sudirection-main`.
4. Pastikan folder tersebut berisi file `artisan`, `composer.json`, `package.json`, dan folder `app`.

> Buka terminal pada folder utama proyek, yaitu folder yang berisi file `artisan` dan `composer.json`. Jangan menjalankan perintah instalasi dari dalam folder `public`.

### 2. Jalankan Layanan Database

- Buka Laragon atau XAMPP.
- Jalankan layanan **MySQL**.
- Pastikan database tetap aktif selama proses konfigurasi dan penggunaan website.

### 3. Install Dependency PHP

Buka terminal pada folder utama proyek, lalu jalankan:

```bash
composer install
```

### 4. Install Dependency JavaScript

```bash
npm install
```

### 5. Buat File Environment

Untuk **Windows PowerShell**:

```powershell
Copy-Item .env.example .env
```

Untuk **Windows Command Prompt**:

```cmd
copy .env.example .env
```

Untuk **macOS/Linux**:

```bash
cp .env.example .env
```

### 6. Buat Database

Buat database baru dengan nama `sudirection` menggunakan phpMyAdmin, HeidiSQL, database manager Laragon, atau aplikasi MySQL lainnya.

Database juga dapat dibuat dengan menjalankan SQL berikut:

```sql
CREATE DATABASE sudirection
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;
```

### 7. Atur File `.env`

Buka file `.env` menggunakan code editor. Sesuaikan pengaturan aplikasi dan database seperti contoh berikut:

```env
APP_NAME=Sudirection
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sudirection
DB_USERNAME=root
DB_PASSWORD=
```

Ubah `DB_USERNAME` dan `DB_PASSWORD` jika instalasi MySQL menggunakan akun yang berbeda. Contoh di atas menganggap akun MySQL lokal bernama `root` tidak menggunakan password.

Untuk mengaktifkan fitur DirectionAI, tambahkan API key Gemini pada file `.env` yang sama:

```env
GEMINI_API_KEY=your_gemini_api_key
```

Jaga kerahasiaan API key tersebut. API key tidak diperlukan untuk login biasa, melihat destinasi, melihat akomodasi, Favorites, atau Histories. API key hanya diperlukan untuk mendapatkan jawaban dari AI.

### 8. Generate Application Key

```bash
php artisan key:generate
```

### 9. Jalankan Migration dan Seeder Database

```bash
php artisan migrate --seed
```

Perintah ini membuat tabel database dan memasukkan data awal, yaitu:

- 59 negara.
- 100 destinasi.
- 100 data akomodasi.
- 1 akun demo administrator.
- 1 akun demo pengguna biasa.

Jalankan seeder pada database yang masih baru. Beberapa content seeder menggunakan ID tetap sehingga tidak ditujukan untuk dijalankan berulang kali di atas data yang sama.

> **Penting:** `php artisan migrate:fresh --seed` akan menghapus seluruh tabel dan data yang sudah ada sebelum membangun ulang database. Gunakan hanya saat memang ingin mereset database lokal.

### 10. Buat Storage Link

Jalankan perintah berikut:

```bash
php artisan storage:link
```

Perintah ini memungkinkan gambar destinasi dan akomodasi yang diunggah melalui public disk Laravel ditampilkan oleh aplikasi. Jika Laravel memberi tahu bahwa link sudah tersedia, langkah ini tidak perlu diulang.

### 11. Jalankan Website dalam Mode Development

```bash
composer run dev
```

Perintah ini akan menjalankan Laravel development server, queue listener, dan Vite development server secara bersamaan. Biarkan terminal tetap terbuka selama website digunakan.

### 12. Buka Website

Buka browser, lalu akses alamat berikut:

```text
http://127.0.0.1:8000
```

Untuk langsung membuka halaman login, gunakan:

```text
http://127.0.0.1:8000/login
```

### 13. Login ke Website

Gunakan salah satu akun demo yang tersedia pada bagian berikut. Akun administrator disarankan untuk mencoba fitur pengelolaan data.

Setelah login berhasil, pengguna akan diarahkan ke dalam aplikasi. Selanjutnya, buka bagian Home, Places, Accommodations, DirectionAI, atau Profile melalui menu navigasi.

## 🔐 Akun Demo

Akun berikut dibuat oleh `UserSeeder` ketika perintah `php artisan migrate --seed` dijalankan:

| Role | Nama | Email | Password |
|---|---|---|---|
| Admin | Davin Aurelio Yu | `davinadmin123@gmail.com` | `admin123` |
| User | Amos Mikhael | `amosuser1234@gmail.com` | `user1234` |

> Akun tersebut hanya untuk kebutuhan development/demo. Jangan gunakan akun atau password default pada deployment production yang dapat diakses publik. Ganti atau hapus akun tersebut sebelum aplikasi dipublikasikan.

Pengguna juga dapat membuat akun melalui halaman **Register**. Pendaftaran membutuhkan nama, email yang belum digunakan, password minimal 8 karakter, dan konfirmasi password. Akun yang baru didaftarkan otomatis mendapatkan role `user`. Untuk menggunakan fitur administrator, login dengan akun admin dari seeder atau atur role melalui database dengan cara yang aman.

## 🧭 Cara Menggunakan Website

### 1. Login atau Register

1. Buka `http://127.0.0.1:8000/login`.
2. Masukkan email dan password dari akun demo, atau pilih **Register** untuk membuat akun baru.
3. Jika mendaftar, isi nama, email, password, dan konfirmasi password.
4. Setelah registrasi selesai, kembali ke halaman Login dan masuk menggunakan akun yang baru dibuat.

### 2. Menjelajahi Halaman Home

Setelah berhasil login, halaman Home menjadi halaman utama aplikasi. Halaman ini menampilkan konten destinasi dan akomodasi pilihan. Gunakan menu navigasi untuk berpindah ke bagian yang tersedia.

### 3. Menjelajahi Places

1. Pilih menu **Places** pada navigasi website.
2. Jelajahi kartu negara pada bagian eksplorasi negara.
3. Pilih salah satu negara untuk memfilter daftar destinasi berdasarkan negara tersebut.
4. Gunakan tombol **View more places** atau tombol load more yang tersedia untuk menampilkan kartu tambahan.
5. Pilih kartu destinasi untuk membuka halaman detail.
6. Baca deskripsi dan informasi negara. Gunakan tautan Google Maps pada halaman detail untuk membuka pencarian peta destinasi tersebut.
7. Tekan tombol Favorite untuk menyimpan atau menghapus destinasi dari daftar Favorites.

### 4. Menjelajahi Accommodations

1. Pilih menu **Accommodations** pada navigasi website.
2. Jelajahi kartu destinasi yang tersedia.
3. Pilih destinasi untuk memfilter daftar akomodasi pada lokasi tersebut.
4. Gunakan tombol load more untuk menampilkan destinasi atau kartu akomodasi lainnya.
5. Buka salah satu kartu akomodasi untuk melihat halaman detail.
6. Periksa tipe, informasi harga, deskripsi, email kontak, dan nomor telepon apabila tersedia.
7. Gunakan tautan email atau telepon untuk menghubungi pihak akomodasi, atau buka pencarian Google Maps.
8. Gunakan tombol Favorite untuk menyimpan atau menghapus akomodasi dari daftar Favorites.

### 5. Menggunakan Favorites dan Histories

1. Buka menu **Profile** pada navigasi website.
2. Pada profil pengguna, pilih **Favorites** untuk melihat item tersimpan atau **Histories** untuk melihat detail yang pernah dibuka.
3. Pindah antara tab **Places** dan **Accommodations** untuk mengganti kategori.
4. Pilih kartu untuk membuka kembali halaman detail.
5. Hapus item favorit atau satu catatan riwayat menggunakan kontrol yang tersedia. Bagian riwayat juga menyediakan opsi untuk menghapus seluruh riwayat.

Riwayat akan dibuat ketika pengguna yang sudah login membuka halaman detail destinasi atau akomodasi.

### 6. Mengelola Profil

1. Buka menu **Profile**.
2. Pilih **Customize**.
3. Ubah nama akun, alamat email, atau password.
4. Simpan perubahan.

Kolom password boleh dikosongkan apabila hanya ingin mengubah nama atau alamat email.

### 7. Menggunakan Fitur Administrator

Login menggunakan akun demo administrator:

- Email: `davinadmin123@gmail.com`
- Password: `admin123`

Administrator dapat:

- Membuka bagian **Profile** untuk melihat dashboard administrator dan daftar pengguna yang terdaftar.
- Membuka **Places** dan menggunakan fitur create untuk menambahkan destinasi.
- Membuka destinasi yang sudah ada untuk mengubah atau menghapus datanya.
- Membuka **Accommodations** dan menggunakan fitur create untuk menambahkan akomodasi.
- Membuka akomodasi yang sudah ada untuk mengubah atau menghapus datanya.

Form destinasi membutuhkan nama, negara, tagline, deskripsi, dan gambar. Form akomodasi membutuhkan destinasi, nama, tagline, tipe, harga, email, nomor telepon, deskripsi, dan gambar. Tipe akomodasi yang didukung adalah `Hotel`, `Resort`, `Villas`, dan `Apartment`.

### 8. Menggunakan DirectionAI

1. Pastikan `GEMINI_API_KEY` sudah diatur pada file `.env`.
2. Buka menu **DirectionAI** pada navigasi.
3. Masukkan pertanyaan seputar destinasi, lokasi, navigasi, atau rekomendasi perjalanan.
4. Kirim pesan dan baca jawaban yang dihasilkan AI.

Endpoint chat menerima pesan maksimal 2.000 karakter dan menerapkan jeda pengiriman berdasarkan IP. Apabila pesan dikirim terlalu cepat, tunggu beberapa detik sebelum mencoba kembali. Permintaan AI juga membutuhkan koneksi internet dan kuota Gemini API yang tersedia.

### 9. Logout

Buka menu **Profile**, kemudian pilih **Logout**. Setelah logout, pengguna akan diarahkan kembali ke halaman login.

## 🗺️ Daftar Route

Daftar route utama yang tersedia pada aplikasi. Halaman yang ditandai sebagai protected hanya dapat diakses setelah pengguna login.

| Method | Path | Keterangan | Akses |
|---|---|---|---|
| `GET` | `/` | Halaman Home | Authenticated |
| `GET` | `/about-us` | Halaman About Us | Public |
| `GET` | `/login` | Halaman login | Guest |
| `POST` | `/login` | Mengirim form login | Guest |
| `GET` | `/register` | Halaman registrasi | Guest |
| `POST` | `/register` | Membuat akun pengguna biasa | Guest |
| `POST` | `/logout` | Keluar dari aplikasi | Authenticated |
| `GET` | `/places` | Melihat dan memfilter destinasi | Authenticated |
| `GET` | `/places/{id}` | Detail destinasi | Authenticated |
| `GET` | `/places/create` | Menambah destinasi | Admin |
| `GET` | `/accommodations` | Melihat dan memfilter akomodasi | Authenticated |
| `GET` | `/accommodations/{id}` | Detail akomodasi | Authenticated |
| `GET` | `/accommodations/create` | Menambah akomodasi | Admin |
| `GET` | `/chat` | Halaman DirectionAI | Authenticated |
| `POST` | `/chat/send` | Mengirim pesan ke DirectionAI | Authenticated |
| `GET` | `/profile/user/{id}` | Profil pengguna, Favorites, dan Histories | User role |
| `GET` | `/profile/admin/{id}` | Profil/dashboard administrator | Admin |
| `GET` | `/profile/edit/{id}` | Form edit profil | Authenticated |

Bagian Places dan Accommodations juga menyediakan route `POST`, `PUT`, dan `DELETE` untuk pengelolaan data oleh administrator. Aksi Favorites dan Histories tersedia melalui route yang memerlukan autentikasi.

## 🗃️ Gambaran Database

Data utama aplikasi dikelompokkan ke dalam tabel berikut:

| Tabel | Keterangan |
|---|---|
| `users` | Identitas pengguna, email, password yang sudah di-hash, role, dan data profil |
| `countries` | Nama negara, tagline, dan gambar |
| `places` | Nama destinasi, relasi negara, tagline, deskripsi, dan gambar |
| `accomodations` | Detail akomodasi, relasi destinasi, tipe, harga, informasi kontak, deskripsi, dan gambar |
| `favorites` | Destinasi atau akomodasi yang disimpan pengguna |
| `histories` | Destinasi atau akomodasi yang pernah dibuka pengguna, termasuk waktu kunjungan |
| `agent_conversations` dan tabel pesan AI terkait | Tabel yang disediakan untuk dukungan percakapan Laravel AI |

Aplikasi menggunakan relasi `country_id` antara tabel `places` dan `countries`, serta `place_id` antara tabel `accomodations` dan `places`. Nama tabel dan model akomodasi pada source code menggunakan ejaan `accomodations` / `Accomodation` (satu huruf **m**). Pertahankan ejaan ini ketika membuat query atau migration yang mengacu pada tabel/model yang sudah ada.

## 📁 Struktur Proyek

```text
Sudirection-main/
├── app/
│   ├── Ai/Agents/             # Konfigurasi dan instruksi agent DirectionAI
│   ├── Http/Controllers/      # Controller autentikasi, destinasi, akomodasi, AI, profil, dll.
│   ├── Http/Middleware/      # Middleware akses berdasarkan role
│   ├── Http/Requests/        # Validasi login dan registrasi
│   └── Models/               # Model Eloquent
├── bootstrap/                 # Bootstrap aplikasi Laravel
├── config/                    # Konfigurasi aplikasi, database, AI, dan service
├── database/
│   ├── migrations/            # Migration struktur database
│   └── seeders/               # Data demo user, negara, destinasi, dan akomodasi
├── public/
│   └── assets/images/         # Asset gambar publik
├── resources/
│   ├── css/                   # Entry point Tailwind CSS
│   ├── js/                    # JavaScript front-end
│   └── views/                 # Halaman dan komponen Blade
├── routes/
│   └── web.php                # Route aplikasi web
├── storage/                   # Log, cache, dan file yang diunggah
├── .env.example               # Template konfigurasi environment
├── artisan                    # Entry point command-line Laravel
├── composer.json              # Dependency dan script Composer
├── package.json               # Dependency dan script npm
└── vite.config.js             # Konfigurasi Vite
```

## 🤖 Konfigurasi AI Assistant

DirectionAI dibuat menggunakan Laravel AI dan dikonfigurasi untuk memakai Google Gemini. API key provider dibaca melalui environment variable `GEMINI_API_KEY`.

1. Dapatkan Gemini API key melalui [Google AI Studio](https://aistudio.google.com/app/apikey).
2. Tambahkan key pada file `.env`:

   ```env
   GEMINI_API_KEY=your_gemini_api_key
   ```

3. Bersihkan cache konfigurasi setelah mengubah nilai environment:

   ```bash
   php artisan config:clear
   ```

4. Restart `composer run dev` apabila server sudah berjalan.

Jangan commit file `.env` atau membagikan API key secara publik. Ketersediaan AI bergantung pada provider, koneksi internet, batas penggunaan API, dan kuota akun.

## 🧰 Perintah yang Berguna

| Perintah | Keterangan |
|---|---|
| `composer install` | Menginstal dependency PHP |
| `npm install` | Menginstal dependency JavaScript |
| `php artisan key:generate` | Membuat application encryption key |
| `php artisan migrate` | Menjalankan migration database |
| `php artisan migrate --seed` | Menjalankan migration dan memasukkan data demo |
| `php artisan migrate:fresh --seed` | Membangun ulang database dan menjalankan semua seeder (**menghapus data lama**) |
| `php artisan storage:link` | Membuat symbolic link public storage |
| `composer run dev` | Menjalankan Laravel, queue listener, dan Vite development server |
| `npm run dev` | Menjalankan Vite development server secara terpisah |
| `npm run build` | Build asset front-end untuk deployment |
| `php artisan test` | Menjalankan automated test |
| `php artisan config:clear` | Membersihkan cache konfigurasi aplikasi |

Untuk build asset production, jalankan `npm run build`. Perintah `composer run dev` ditujukan untuk pengembangan lokal, bukan untuk server production.

## 🧯 Solusi Masalah Umum

| Masalah | Solusi yang disarankan |
|---|---|
| `composer` atau `php` tidak dikenali | Install PHP/Composer atau tambahkan folder executable ke system `PATH`, lalu buka ulang terminal. |
| `npm` tidak dikenali | Install Node.js beserta npm, lalu buka ulang terminal. |
| Database connection refused | Jalankan MySQL/MariaDB dan periksa `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, serta `DB_PASSWORD` di `.env`. |
| `Access denied for user` | Periksa username dan password MySQL pada `.env`. |
| `could not find driver` | Aktifkan atau install ekstensi PHP `pdo_mysql`, lalu restart terminal atau layanan PHP. |
| `No application encryption key has been specified` | Jalankan `php artisan key:generate`. |
| Vite manifest atau asset front-end tidak ditemukan | Jalankan `npm install`, lalu `npm run build`, atau gunakan `composer run dev` untuk pengembangan lokal. |
| Gambar hasil upload tidak tampil | Jalankan `php artisan storage:link` dan periksa izin tulis folder `storage`. |
| DirectionAI tidak memberikan jawaban | Periksa `GEMINI_API_KEY`, koneksi internet, ketersediaan provider, dan kuota API. Jalankan `php artisan config:clear` setelah mengganti key. |
| DirectionAI meminta menunggu | Endpoint memiliki jeda pengiriman berdasarkan IP. Tunggu beberapa detik sebelum mengirim pesan selanjutnya. |

## 🔒 Catatan Keamanan

- Jangan commit file `.env` atau membagikan API key, password database, maupun secret lainnya.
- Ganti password administrator demo sebelum menggunakan proyek di luar kebutuhan testing lokal.
- Jangan menggunakan development server sebagai server production yang terbuka untuk publik.
- Untuk production, atur `APP_ENV=production`, gunakan `APP_DEBUG=false`, gunakan kredensial yang aman, aktifkan HTTPS, dan ikuti panduan deployment resmi Laravel.
- Periksa kembali informasi lokasi yang dihasilkan AI sebelum menggunakannya sebagai acuan perjalanan.

## 👨‍💻 Pengembang

**Sudirection Team**  
Pengembang web dari Indonesia 🇮🇩
