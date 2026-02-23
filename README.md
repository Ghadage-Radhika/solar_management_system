# solar_management_system
Fully functional, role based solar management system using PHP laravel framework, MySQL database, and blade templating engine.
1. Project Overview
You are required to develop a fully functional, role-based Solar Management System (SMS) using the PHP Laravel framework, MySQL database, and Blade templating engine. This system must support multi-role access control, complete CRUD operations for solar plant/site management, report generation with export functionality, and a role-aware dashboard.
This task evaluates your ability to build secure, structured, and maintainable web applications within a professional deadline.

2. Technology Stack
Technology Details
Backend
PHP 8.x with Laravel 10.x Framework
Database
MySQL 8.x
Frontend
Blade Templating Engine (Bootstrap recommended)
Authentication
Laravel Auth/ Breeze / Jetstream
Authorization
Laravel Middleware & Gate/Policy

3. User Roles & Access Control
The system must implement a multi-login architecture with three distinct user roles. Role-based access must be enforced using Laravel Middleware on all protected routes.
Role                      |                             Permissions                         |                      Restrictions
Admin                     |                 View, Edit, Delete all solar records;           |                 None full system access 
                          |                       manage users; full dashboard              |
Accountant                |                     View reports; view system data;             |          Cannot add, edit, or delete plant records      
                          |                       export reports (CSV/PDF/Excel)            |
User                      |                        Add new plant/site records;              |                 Cannot edit/delete records; 
                          |                   view only their own assigned records          |            no access to reports or other users' data


4. Authentication & Authorization
Implement a secure authentication system with the following requirements:
Login page with email & password (all roles use the same login page)
Registration for new users with role assignment
Password hashing using Laravel's built-in bcrypt (Hash::make)
Secure logout with session destruction
Middleware protection on all authenticated routes
Role-based redirect after login (Admin Admin Dashboard, etc.)

5. Solar Management Module (CRUD)
Build a complete Solar Plant/Site Management module with the following database fields:

All forms must include server-side validation using Laravel's Validator or Form Request classes. The following validation rules are mandatory:
All required fields must be validated with the required rule
Capacity (kW) and Energy Generated fields must use numeric and min:0 rules
Installation Date must use the date rule with before or_equal today
Maintenance Status must use the in rule with allowed values
Display clear, user-friendly error messages below each field using Blade
Old input must be retained on validation failure using old() helper

7. Reports & Export Module
Implement a reporting module accessible to Admin and Accountant roles. Reports must support the following:

7.1 Filters
Date Range Filter (from date - to date)
Filter by Plant/Site Name
Filter by Maintenance Status

7.2 Export Formats
CSV Export- using Laravel's response()->streamDownload()
PDF Export using DomPDF (barryvdh/laravel-dompdf)
Excel Export using Maatwebsite Laravel Excel package
Print View-browser-friendly print stylesheet

8. Dashboard Requirements
Each role must see a customised dashboard upon login. The dashboard must display the following widgets/cards based on the logged-in role:
Admin Dashboard
Accountant Dashboard
User Dashboard
My recent records

Add new plant/site quick button
