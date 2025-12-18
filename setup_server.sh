#!/bin/bash
# SafariLearn Database Setup Script for School Server

echo "========================================="
echo "SafariLearn Database Setup"
echo "========================================="
echo ""

# Check MySQL instructions
echo "Step 1: First, you need to set your MySQL password"
echo "Run this command to see the instructions:"
echo "cat ~/mysql_instructions.txt"
echo ""
echo "Press Enter after you've set your MySQL password..."
read

echo ""
echo "Step 2: Creating database..."
echo "Enter your MySQL password when prompted:"

# Create database
mysql -u ousmane.bako -p << EOF
CREATE DATABASE IF NOT EXISTS ousmane_bako_safarilearn;
USE ousmane_bako_safarilearn;
SOURCE ~/public_html/SafariLearn/sql/database.sql;
SOURCE ~/public_html/SafariLearn/sql/add_video_url.sql;
EOF

if [ $? -eq 0 ]; then
    echo "✓ Database created successfully!"
    echo ""
    echo "Step 3: Updating database configuration..."
    
    echo "Enter your MySQL password:"
    read -s MYSQL_PASSWORD
    
    # Update db.php with the password
    sed -i "s/YOUR_MYSQL_PASSWORD/$MYSQL_PASSWORD/g" ~/public_html/SafariLearn/php/db.php
    
    echo "✓ Configuration updated!"
    echo ""
    echo "========================================="
    echo "Setup Complete!"
    echo "========================================="
    echo "Access your app at:"
    echo "http://169.239.251.102:341/~ousmane.bako/SafariLearn/html/Index.html"
else
    echo "✗ Database setup failed. Please check your MySQL password."
fi
