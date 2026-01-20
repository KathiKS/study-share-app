# StudyShare - Study Material Sharing Web App

A simple full-stack prototype web application for sharing study materials.
Users can upload files with metadata, view shared files, and comment on them.
Built with HTML, CSS, JavaScript (Vanilla) for frontend and PHP + MySQL for backend.

---

## Folder Structure

```
studyshare/
- index.html          # Home / Shared Materials page
- upload.html         # Upload page
- style.css           # Common styles
- script.js           # Shared JS functions
- /uploads/           # Folder to store uploaded files
- /api/
   - db.php         # Database connection
   - upload.php     # File upload handling
   - list.php       # Fetch all files
   - comments.php   # Fetch/Add comments
- studyshare.sql      # SQL file to import database and tables
- README.md           # Instructions
```

---

## Step-by-Step Setup

1. **Install XAMPP**

   - Download from [https://www.apachefriends.org/download.html](https://www.apachefriends.org/download.html)
   - Install XAMPP (default settings)

2. **Start Apache and MySQL**

   - Open XAMPP Control Panel → Start Apache and MySQL

3. **Copy Project Folder**

   - Paste `studyshare/` into `C:\xampp\htdocs\`

4. **Import Database**

   - Open [http://localhost/phpmyadmin](http://localhost/phpmyadmin)
   - Import `studyshare.sql`

5. **Make Uploads Folder Writable**

   - Windows: Right-click `uploads` → Properties → Security → Allow write
   - Linux: `chmod 777 uploads`

6. **Open the Website**

   - Home: [http://localhost/studyshare/index.html](http://localhost/studyshare/index.html)
   - Upload: [http://localhost/studyshare/upload.html](http://localhost/studyshare/upload.html)

7. **Using the App**

   - Upload file → fill all fields → click Upload
   - View files → filter by subject / search → click View File
   - Add comments under each file

8. **Troubleshooting**

   - Files don’t upload → check `/uploads/` folder permissions
   - Pages not loading → make sure Apache is running
   - Database error → check `db.php` credentials (default: root / no password)

---

## Notes

- Currently no login system; all uploads/comments are “Anonymous”
- Prototype only; can be extended with authentication, user accounts, etc.
