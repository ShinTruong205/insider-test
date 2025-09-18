# ⚽ Football League Simulator  

A Laravel + Vue.js project that simulates a mini football league with:  

- Standings table (team points, goals, goal difference)  
- Match results by week  
- Championship prediction table (after Week 4)  
- Interactive controls: **Play Next Week**, **Play All**, **Reset**  
- Fully OOP structured backend with clean separation of models, controllers, and services  
- Frontend styled with **vanilla CSS** (no dependency on Tailwind/Bootstrap)  

---

## 🚀 Features
- **Step-by-step simulation**: Play one week at a time or run the full season automatically.  
- **Dynamic league standings**: Updates live as matches are played.  
- **Realistic championship prediction**: Probabilities are recalculated after Week 4.  
- **Reset button**: Restart the entire league instantly.  

---

## 🛠️ Tech Stack
- **Backend**: [Laravel 11](https://laravel.com/)  
- **Frontend**: [Vue.js 3](https://vuejs.org/) with Vite  
- **Database**: SQLite (lightweight, auto-configured)  
- **Styling**: Vanilla CSS  

---

## 📂 Project Structure
```
shin-test/
├── app/
│   ├── Http/Controllers/LeagueController.php   # Main simulation logic
│   ├── Models/Team.php                         # Team model
│   ├── Models/Match.php                        # Match model
│   └── Services/LeagueService.php              # OOP business logic
├── resources/
│   ├── js/components/LeagueApp.vue             # Vue.js main component
│   ├── views/league/index.blade.php            # Blade entry point
│   └── css/league.css                          # Styling
├── routes/web.php                              # Routes definition
└── tests/Feature/LeagueTest.php                # Unit tests
```

---

## ⚙️ Installation

### 1. Clone the repo
```bash
git clone https://github.com/yourusername/insider-test.git
cd insider-test
```

### 2. Install PHP dependencies
```bash
composer install
```

### 3. Install Node.js dependencies
```bash
npm install
```

### 4. Configure environment
```bash
cp .env.example .env
php artisan key:generate
```

Set database to SQLite in `.env`:
```
DB_CONNECTION=sqlite
DB_DATABASE=database/database.sqlite
```

Create the SQLite file:
```bash
mkdir -p database
touch database/database.sqlite
```

### 5. Run migrations
```bash
php artisan migrate
```

### 6. Start the dev server
```bash
php artisan serve
npm run dev
```

Now visit: **http://127.0.0.1:8000/league** 🎉  

---

## 🧪 Running Tests
```bash
php artisan test
```

---

## 📸 Screenshots
![League Simulator Screenshot]

---

## 👨‍💻 Author
Developed by **Shin** — PHP/Laravel Developer  
