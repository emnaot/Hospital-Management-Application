# 🏥 Hospital Management Application

A comprehensive hospital patient management system built with Laravel 12 and Vue.js 3, designed to streamline patient data management and provide a robust REST API for healthcare applications.

## 📋 Project Overview

**Author:** Emna Othmen  
**Repository:** https://github.com/emnaot/Hospital-Management-Application  
**Framework:** Laravel 12 + Vue.js 3 + Tailwind CSS  
**Database:** MySQL  
**Architecture:** MVC with RESTful API  

### Key Features

- **Patient Management**: Complete CRUD operations for patient records
- **Social Security Integration**: Handles French social security numbers and insurance providers
- **RESTful API**: Full REST API with JSON responses
- **Modern Frontend**: Vue.js 3 components with Tailwind CSS styling
- **Database Seeding**: Pre-populated with sample patient data
- **Responsive Design**: Mobile-friendly interface

### Patient Data Structure

The system manages comprehensive patient information including:
- Social Security Number (unique identifier)
- Insurance Provider (CPAM, MSA, MGEN, etc.)
- Personal Details (name, surname, marital status)
- Contact Information (address, phone)
- Birth Date

## 🚀 Installation & Setup

### Prerequisites

- PHP 8.2+
- Composer
- Node.js & npm
- MySQL/MariaDB
- Web server (Apache/Nginx) or use Laravel's built-in server

### Quick Start

```bash
# 1. Clone the repository
git clone https://github.com/emnaot/Hospital-Management-Application.git
cd Hospital-Management-Application

# 2. Install PHP dependencies
composer install

# 3. Install JavaScript dependencies
npm install --legacy-peer-deps

# 4. Environment configuration
cp .env.example .env
php artisan key:generate

# 5. Configure database in .env file
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=hospital_management_db
DB_USERNAME=root
DB_PASSWORD=

# 6. Create database
mysql -u root -p
CREATE DATABASE hospital_management_db;

# 7. Run migrations and seed data
php artisan migrate --seed

# 8. Build frontend assets
npm run build

# 9. Start the development server
php artisan serve
```

### Alternative Setup (Using SQL Import)

If you prefer to import the database directly:

```bash
# Import the provided SQL file
mysql -u root -p hospital_management_db < Mini_projet_emna_othmen.sql
```

## 🌐 Application Access

### Web Interface
- **Patient List**: http://127.0.0.1:8000/patients/liste
- **Main Dashboard**: http://127.0.0.1:8000

### API Endpoints
- **Base API URL**: http://127.0.0.1:8000/api/patients

## 📡 REST API Documentation

### Endpoints

| Method | Endpoint | Description | Parameters |
|--------|----------|-------------|------------|
| `GET` | `/api/patients` | Retrieve all patients | - |
| `POST` | `/api/patients` | Create new patient | JSON body with patient data |
| `GET` | `/api/patients/{id}` | Get specific patient | Patient ID |
| `PUT` | `/api/patients/{id}` | Update patient | Patient ID + JSON body |
| `DELETE` | `/api/patients/{id}` | Delete patient | Patient ID |

### Sample API Request

```bash
# Create a new patient
curl -X POST http://127.0.0.1:8000/api/patients \
  -H "Content-Type: application/json" \
  -d '{
    "num_securite_sociale": "123456789012345",
    "caisse": "CPAM - Caisse Primaire d'\''Assurance Maladie",
    "nom": "MARTIN",
    "prenom": "Sophie",
    "etat_civile": "Célibataire",
    "date_naiss": "1985-03-15",
    "adresse": "45 Rue de la République, 75011 Paris",
    "tel": "0123456789"
  }'
```

## 🏗️ Project Structure

```
├── app/
│   ├── Http/Controllers/
│   │   └── PatientController.php      # Main patient controller
│   └── Models/
│       └── Patient.php                # Patient model
├── database/
│   ├── migrations/
│   │   └── create_patients_table.php  # Patient table schema
│   └── seeders/
│       └── PatientSeeder.php          # Sample data seeder
├── resources/
│   ├── js/
│   │   └── components/               # Vue.js components
│   └── views/
│       └── patients/                # Blade templates
├── routes/
│   ├── web.php                      # Web routes
│   └── api.php                      # API routes
└── public/                          # Public assets
```

## 🛠️ Development

### Running in Development Mode

```bash
# Start all development services (server, queue, logs, vite)
composer run dev

# Or start services individually:
php artisan serve          # Laravel server
npm run dev               # Vite development server
php artisan queue:work    # Queue worker
php artisan pail          # Log viewer
```

### Testing

```bash
# Run tests
composer run test
# or
php artisan test
```

### Code Style

The project uses Laravel Pint for code formatting:

```bash
./vendor/bin/pint
```

## 🗄️ Database Schema

### Patients Table

| Column | Type | Description |
|--------|------|-------------|
| `id` | BIGINT | Primary key |
| `num_securite_sociale` | VARCHAR(15) | Social security number (unique) |
| `caisse` | VARCHAR(100) | Insurance provider |
| `nom` | VARCHAR(100) | Last name |
| `prenom` | VARCHAR(100) | First name |
| `etat_civile` | VARCHAR(50) | Marital status |
| `date_naiss` | DATE | Birth date |
| `adresse` | TEXT | Address |
| `tel` | VARCHAR(20) | Phone number |
| `created_at` | TIMESTAMP | Creation timestamp |
| `updated_at` | TIMESTAMP | Last update timestamp |

## 🔧 Technology Stack

- **Backend**: Laravel 12 (PHP 8.2+)
- **Frontend**: Vue.js 3 + Tailwind CSS 4
- **Database**: MySQL/MariaDB
- **Build Tool**: Vite
- **Package Manager**: Composer (PHP) + npm (JavaScript)
- **Testing**: PHPUnit

## 📝 License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## 👥 Contributing

1. Fork the repository
2. Create your feature branch (`git checkout -b feature/amazing-feature`)
3. Commit your changes (`git commit -m 'Add some amazing feature'`)
4. Push to the branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

## 📞 Support

For support and questions, please open an issue in the repository or contact the development team.
