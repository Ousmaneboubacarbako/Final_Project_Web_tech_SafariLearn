# 🔧 How to Fix the Database Error

## Problem
The profile page shows this error:
```
Database error: SQLSTATE[42S22]: Column not found: 1054 Unknown column 'total_points' in 'field list'
```

This happens because your database is missing the `total_points` column in the `users` table.

---

## ✅ Quick Fix (Recommended)

### Option 1: Use the Update Tool (Easiest)

1. **Make sure XAMPP is running** (Apache and MySQL services)

2. **Open your browser** and navigate to:
   ```
   http://localhost/Personal_Project/html/update_database.html
   ```

3. **Click the "Update Database Now" button**

4. **Wait for confirmation** - You should see a success message

5. **Refresh your profile page** - The error should be gone!

---

## 🔨 Alternative Methods

### Option 2: Run SQL Manually (phpMyAdmin)

1. Open **phpMyAdmin** in your browser:
   ```
   http://localhost/phpmyadmin
   ```

2. Select the **safarilearn_db** database from the left sidebar

3. Click on the **SQL** tab at the top

4. Paste this SQL code:
   ```sql
   ALTER TABLE users ADD COLUMN total_points INT DEFAULT 0 AFTER password_hash;
   
   UPDATE users u
   SET total_points = (
       SELECT COALESCE(SUM(score), 0)
       FROM user_quiz_attempts
       WHERE user_id = u.id
   );
   ```

5. Click **Go** to execute

6. You should see a success message

### Option 3: Run the SQL Script

1. Open **phpMyAdmin**

2. Select **safarilearn_db** database

3. Click **Import** tab

4. Choose the file: `sql/update_database.sql`

5. Click **Go**

---

## 🧪 Verify the Fix

After running the update, verify it worked:

1. Go to **phpMyAdmin** → **safarilearn_db** → **users** table

2. Click **Structure** tab

3. You should see a column named **total_points** with type **INT**

4. Go back to your **profile page** and refresh

5. The page should now load without errors!

---

## 📊 What This Update Does

The database update:

✅ Adds the `total_points` column to the `users` table  
✅ Initializes points based on existing quiz attempts  
✅ Sets default value to 0 for new users  
✅ Does NOT delete or modify any existing data  
✅ Safe to run multiple times (won't duplicate if already exists)

---

## ❓ Troubleshooting

### "Connection Error"
- Make sure **XAMPP** is running
- Check that **MySQL** service is started
- Verify database name is `safarilearn_db`

### "Column already exists"
- The update already ran successfully
- If profile page still has error, check your `db.php` configuration
- Try clearing browser cache and refresh

### "Access Denied"
- Check your database credentials in `php/db.php`
- Default should be:
  - Username: `root`
  - Password: `` (empty)
  - Database: `safarilearn_db`

### Still Having Issues?
1. Check that XAMPP is running properly
2. Verify your database connection in `php/db.php`
3. Make sure you're using the latest version of the code
4. Try running the SQL manually in phpMyAdmin

---

## 🎯 Next Steps After Fix

Once the database is updated:

1. ✅ **Visit your profile** - `html/profile.html`
2. ✅ **Take some quizzes** to earn points
3. ✅ **Earn badges** and watch your level increase
4. ✅ **Track your progress** on your dashboard

---

## 📝 Technical Details

**Column Added:**
- Name: `total_points`
- Type: `INT`
- Default: `0`
- Position: After `password_hash`

**Initialization:**
- Calculates existing points from `user_quiz_attempts` table
- Sums all `score` values for each user
- Sets to `0` if no attempts found

**Safety:**
- Uses `INFORMATION_SCHEMA` to check if column exists
- Only adds column if not present
- Preserves all existing data
- Rollback-safe transaction

---

**Created:** December 12, 2025  
**Status:** Ready to Run ✅
