# 🖼️ Adding Custom Animal Images Guide

## ✅ Your Custom Images Are Ready!

I've successfully integrated your 5 custom animal images:

### Images Installed:
1. **Leopard Tortoise** → `images/animals/leopard_tortoise.jpg`
2. **Panther Chameleon** → `images/animals/chameleon.jpg`
3. **Shoebill Stork** → `images/animals/shoebill_stork.jpg`
4. **African Rock Python** → `images/animals/african_rock_python.jpg`
5. **Ostrich** → `images/animals/ostrich.jpg`

## 📝 How to Apply Your Images

### Option 1: Fresh Database Installation
If you haven't imported the database yet:
1. Open phpMyAdmin
2. Import `sql/database.sql` first
3. Then import `sql/update_animal_images.sql`
4. Done! Your custom images are now active

### Option 2: Update Existing Database
If you already have the database:
1. Open phpMyAdmin
2. Select your `safarilearn_db` database
3. Go to SQL tab
4. Import or paste the content of `sql/update_animal_images.sql`
5. Click "Go"
6. Done! Images updated

### Option 3: Manual SQL Update
Run this in phpMyAdmin SQL tab:
```sql
UPDATE animals SET image_url = '../images/animals/leopard_tortoise.jpg' WHERE name = 'Leopard Tortoise';
UPDATE animals SET image_url = '../images/animals/chameleon.jpg' WHERE name = 'Chameleon (Panther)';
UPDATE animals SET image_url = '../images/animals/shoebill_stork.jpg' WHERE name = 'Shoebill Stork';
UPDATE animals SET image_url = '../images/animals/african_rock_python.jpg' WHERE name = 'African Rock Python';
UPDATE animals SET image_url = '../images/animals/ostrich.jpg' WHERE name = 'Ostrich';
```

## 🎨 Adding More Custom Images in the Future

### Step 1: Prepare Your Image
- Recommended size: 800x600px or larger
- Format: JPG, PNG, or WebP
- File name: Use descriptive, lowercase names with underscores
  - Example: `african_elephant.jpg`, `zebra.jpg`

### Step 2: Add to Project
1. Copy your image file to: `c:\xampp_\htdocs\Personal_Project\images\animals\`
2. Name it descriptively (e.g., `lion.jpg`)

### Step 3: Update Database
Run SQL update in phpMyAdmin:
```sql
UPDATE animals 
SET image_url = '../images/animals/YOUR_IMAGE_NAME.jpg'
WHERE name = 'Animal Name';
```

**Example for Lion:**
```sql
UPDATE animals 
SET image_url = '../images/animals/lion.jpg'
WHERE name = 'African Lion';
```

## 📂 Image Path Reference

### In Database:
```
../images/animals/animal_name.jpg
```

### In File System:
```
c:\xampp_\htdocs\Personal_Project\images\animals\animal_name.jpg
```

### How It Works:
- The `..` means "go up one directory" from the HTML folder
- HTML files are in: `Personal_Project/html/`
- Images are in: `Personal_Project/images/animals/`
- Path from HTML: `../images/animals/animal_name.jpg` ✅

## 🔍 Verify Images Are Working

After updating:
1. Open your SafariLearn website
2. Go to the Animals page
3. Look for the 5 animals you updated
4. Images should display perfectly!

## 💡 Pro Tips

### Image Optimization:
- Keep file sizes under 500KB for fast loading
- Use tools like TinyPNG.com to compress images
- Maintain aspect ratio (landscape works best)

### Bulk Image Update:
If you have many images to add, you can batch update:
```sql
UPDATE animals SET image_url = '../images/animals/elephant.jpg' WHERE id = 1;
UPDATE animals SET image_url = '../images/animals/lion.jpg' WHERE id = 2;
UPDATE animals SET image_url = '../images/animals/rhino.jpg' WHERE id = 3;
-- Add more as needed
```

### Find Animal Names:
To see all animals in your database:
```sql
SELECT id, name FROM animals ORDER BY name;
```

## 🚨 Troubleshooting

### Image Not Showing?
1. **Check file path**: Make sure file is in `images/animals/` folder
2. **Check file name**: Must match exactly (case-sensitive on some servers)
3. **Check database**: Run `SELECT name, image_url FROM animals WHERE name = 'Your Animal';`
4. **Clear browser cache**: Ctrl + F5 to force refresh

### Still Not Working?
- Verify file permissions (images folder should be readable)
- Check if Apache is running
- Ensure path uses forward slashes: `../images/animals/name.jpg`

## 📋 Quick Reference Table

| Animal | Image File | Database Path |
|--------|-----------|---------------|
| Leopard Tortoise | `leopard_tortoise.jpg` | `../images/animals/leopard_tortoise.jpg` |
| Panther Chameleon | `chameleon.jpg` | `../images/animals/chameleon.jpg` |
| Shoebill Stork | `shoebill_stork.jpg` | `../images/animals/shoebill_stork.jpg` |
| African Rock Python | `african_rock_python.jpg` | `../images/animals/african_rock_python.jpg` |
| Ostrich | `ostrich.jpg` | `../images/animals/ostrich.jpg` |

---

**Need to add more images?** Just follow the 3 simple steps above! 🎉
