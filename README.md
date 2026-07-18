# Virtual Science Experiment Simulation Platform

A Laravel-powered interactive science lab built for virtual experimentation in physics, chemistry, and electrical circuits.

## Project Description

This repository contains a small educational simulation platform that lets students explore science concepts through browser-based experiment controls. Each experiment page includes interactive sliders, custom input fields, dynamic unit selection, and live calculation results, making it easier to understand how variables affect outcomes.

Key capabilities:
- Secure experiment access behind authentication
- Custom input mode and adjustable min/max ranges
- Unit-aware input handling and conversions
- Visual result previews for experiment outcomes
- Mobile-friendly layout with polished Blade-based UI

## Tech Stack

- PHP 8.x
- Laravel framework
- Blade templates for server-side rendering
- JavaScript for interactive experiment controls
- CSS for styling and responsive layout
- SQLite for lightweight local database storage
- Composer for PHP dependency management
- Vite for frontend asset bundling

## Setup

1. Install PHP, Composer, and Node.js if not already installed.
2. Install PHP dependencies:
   ```powershell
   composer install
   ```
3. Install JavaScript dependencies:
   ```powershell
   npm install
   ```
4. Create the SQLite database file and run migrations:
   ```powershell
   php artisan migrate --seed
   ```
5. Start the development server:
   ```powershell
   php artisan serve
   ```
6. Open the app at `http://127.0.0.1:8000`

## Features

- Interactive virtual science experiments
- Experiment details, instructions, and guided steps
- Browser-side formula evaluation for instant feedback
- Configurable input modes, units, and range limits
- Secure access via Laravel authentication

## Notes

- The app is designed for local development and demo purposes.
- Default configuration is SQLite, so no external database is required.
- Update `.env` as needed for authentication or host settings.
