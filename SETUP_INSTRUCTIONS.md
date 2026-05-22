# Laravel Property Management System - Setup Instructions

## Quick Setup (Recommended)

### For Windows:
1. Extract the zip file
2. Open Command Prompt in the project directory
3. Run: `setup.bat`

### For Mac/Linux:
1. Extract the zip file
2. Open Terminal in the project directory
3. Run: `chmod +x setup.sh && ./setup.sh`

## Manual Setup

If the automated setup doesn't work, follow these steps:

### 1. Install Dependencies
```bash
composer install
npm install
```

### 2. Environment Setup
```bash
cp .env.example .env
php artisan key:generate
```

### 3. Database Setup
- Update `.env` file with your database credentials
- Run migrations: `php artisan migrate`
- Seed the database: `php artisan db:seed`

### 4. Storage Setup (IMPORTANT!)
```bash
php artisan storage:link
```

### 5. Build Assets
```bash
npm run build
```

### 6. Start Server
```bash
php artisan serve
```

## Common Issues

### Images Not Loading
If images don't load after setup:
1. Make sure you ran `php artisan storage:link`
2. Check that the `public/storage` directory exists
3. Verify file permissions on the storage directory

### Folder Name Issues
- The project folder name doesn't affect functionality
- All paths are relative to the project root
- Make sure to run commands from the project directory

### Database Issues
- Ensure your database server is running
- Check database credentials in `.env`
- Run `php artisan migrate:fresh --seed` to reset database

## File Structure
```
project/
├── app/                 # Application code
├── public/             # Web-accessible files
│   ├── storage/        # Symbolic link to storage/app/public
│   └── images/         # Static images
├── storage/            # File storage
│   └── app/public/     # Uploaded files
├── setup.bat          # Windows setup script
├── setup.sh           # Mac/Linux setup script
└── README.md          # This file
```

## Support
If you encounter issues:
1. Check the Laravel logs in `storage/logs/laravel.log`
2. Ensure all dependencies are installed
3. Verify file permissions
4. Make sure the storage link is created properly
