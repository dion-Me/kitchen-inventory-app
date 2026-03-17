# Kitchen Inventory Management System with Sales and Movement Audit

"A web-based system that manages kitchen inventory, tracks ingredient usage, and calculate stock based on stock-in/stock out and menu sales using a recipe-driven approach"

This project showcase a system that can manage inventory of a warehouse using structured backend system.
This project designed with how Inventory flows from in - out with full traceability.

## Overview
In real kitchen operations, tracking ingredient usage is inefficient and time consuming.
This system automates inventory tracking by linking menu with sales that can affect the system stock automatically.
This project ensure:
- Accurate stock tracking
- Full auditable history Movement
- Prevention of duplicate and invalid operations (negative stock)

## System Architecture
```
System Stock:
Stock in/out -> Ingredient -> Menu -> Recipe -> Sales

History Movement:
Sale → Trigger Recipe → Ingredients → Record Movement
```

## Core Features
1. Ingredients Management
- Create, update, delete
- Track current stock

2. Inventory Control
- Stock in, stock out

3. Menu and Recipe Management
- Create and manage menu items
- Create, update recipe per menu
- Quantity based recipe 

4. Sales System
- Simulate Real-world Sales
- Automatic ingredient usage based on recipe

5. Stock Movement history
- Fully tracked inventory changes
- Track IN/OUT with timestamp

## Sample Flow
Menu: Ayam goreng

Recipe: Ayam x1, Minyak x1

if sales 3 Ayam Goreng:
1. the system will do: -3 Ayam and -3 Minyak from Ingredient Stock
2. Record in movement history

## Sample UI
- Ingredient List

<p align="center">
  <img src="/public/ingredients.png" width="600">
</p>

- Menu

<p align="center">
  <img src="/public/menu.png" width="600">
</p>

- History Movement

<p align="center">
  <img src="/public/stockmovement.png" width="600">
</p>

## Project Structure
```
kitchen-app/
|-app/
	|-Http/
		|-Controllers/
	|-Models/
|-resources/
	|-views/
		|-ingredients/
		|-menus/
		|-recipes/
		|-stock/
		|-sales/
		|-layouts/
	|-css/
		|-app.css
	|-js/
|-routes/
	|-web.php
|-public/
	|-logo.png
|-database/
|-README.md
```

## How to Run
1. Clone this repo
```
git clone https://github.com/dion-Me/kitchen-inventory-app.git
cd kitchen-app
```

2. Install dependencies

backend laravel:
```
composer install
```
frontend tailwind
```
npm install 
```

3. Setup environtment

create/configure your .env file
```
DB_DATABASE=kitchen_inventory
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

4. Prepare database

run XAMPP Apache & MySQL if using XAMPP
create database then connect to .env named: kitchen_inventory

5. Run the app

Start backend
```
php artisan serve
```
Start frontend
```
npm run dev
```

6. Open in browser

http://localhost:8000/


If you encounter this error when running `npm run dev`: npm.ps1 cannot be loaded because running scripts is disabled on this system
run this in powershell as admin:
```
Set-ExecutionPolicy RemoteSigned
```

to turn it back off:
```
Set-ExecutionPolicy Restricted
```

## Database design
Tables:
### ingredients
- id
- name
- stock
- created_at

### menus
- id
- name

### recipes
- id
- menu_id
- ingredient_id
- qty

### stock_movements
- id
- ingredient_id
- type (IN / OUT)
- qty
- note
- created_at

### sales
- id
- menu_id
- qty
- created_at

## Key Highlight
- Real-world inventory system logic
- Recipe-driven stock design
- Complete CRUD system with relational data
- Transaction-safe operation (validation for minus and duplicate)
- Auditable stock Movement
- Clean MVC architecture (laravel)
- Modern UI using tailwind

## Tech Stack
- Backend : PHP Laravel 
- Frontend : Blade + TailwindCSS
- Database : MySQL
- Tools : XAMPP, Composer, Node.js, Visual Studio Code

## Closing
This project simulate a real kitchen management inventory system with ability to:
- This project translate business process into actual usable system
- Using CRUD and relational data to keep system clean and maintain data integrity
- Scalable backend Architecture (MVC laravel)
- Modern and engaging UI (TailwindCSS)
- Usable and structured web application

## Limitation
- No authentication / user roles
- No API layer

## Future Improvement
- Add authentication / user admin, staff, etc
- Add API
- Add Opening / Closing logic for Audit
- Add export / report feature
- Add Ingredient Cost and Profit Calculation
