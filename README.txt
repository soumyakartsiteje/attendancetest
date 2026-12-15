INFINITYFREE PAR UPLOAD KAISE KAREIN
1. InfinityFree me login > Control Panel > "MySQL Databases" me ek database banayein (naam: attendance).
   Wahan se Hostname, DB Name, Username, Password note karein.
2. config.php kholkar ye 4 values bharein (DB_HOST, DB_NAME, DB_USER, DB_PASS).
3. File Manager / FTP se "htdocs" folder me ye upload karein:
      index.html, api.php, config.php, setup.php, uploads/ (andar .htaccess ke saath)
4. Free SSL (HTTPS) enable karein (Control Panel > Free SSL) - camera & GPS ke liye zaroori hai.
5. https://aapkadomain.rf.gd/ kholein. Admin login: rohitsingh / 22447695
   LOGIN SE PEHLE: https://aapkadomain.rf.gd/setup.php ek baar kholein. Ye tables + admin bana dega
   aur agar koi galti hai (jaise galat DB details) to wahi screen par likh dega. Kaam ke baad setup.php DELETE kar dein.
NOTE: Login ke baad admin password badalne ke liye config.php me ADMIN_PASS badal kar users table se admin row delete karke dobara kholein.
