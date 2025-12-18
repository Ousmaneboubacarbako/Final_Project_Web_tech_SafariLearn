# SafariLearn

SafariLearn is an interactive web platform for learning about African wildlife, featuring quizzes, animal profiles, badges, and more.

## Features
- User authentication (login/signup)
- Animal profiles with images and videos
- Interactive quizzes
- Badges and achievements
- Admin panel for managing content
- Fully responsive design

## Getting Started

### Prerequisites
- PHP 7+
- MySQL
- Web server (Apache recommended)

### Installation
1. **Clone the repository:**
   ```bash
   git clone https://github.com/yourusername/SafariLearn.git
   ```
2. **Copy `.env.example` to `.env` and set your credentials:**
   ```bash
   cp .env.example .env
   # Or manually create .env and fill in DB credentials
   ```
3. **Import the database:**
   - Use the SQL files in the `sql/` folder to set up your database.

4. **Configure your web server:**
   - Set the document root to the `html/` folder or access via `html/Index.html`.

### Environment Variables
Create a `.env` file in the project root:
```
DB_HOST=localhost
DB_NAME=your_db_name
DB_USER=your_db_user
DB_PASS=your_db_password
```

**Never commit your real credentials!**

## Security
- The `.env` file is included in `.gitignore` and will not be pushed to GitHub.
- All sensitive credentials are loaded from environment variables.

## License
MIT
