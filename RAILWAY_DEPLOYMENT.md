# Deploy ke Railway

Repository ini sudah memiliki `Dockerfile` untuk PHP 8.2 + Apache dan
`railway.toml` untuk deployment.

## 1. Buat project Railway

1. Buka Railway dan buat project baru.
2. Pilih **Deploy from GitHub repo**.
3. Pilih repository `Sucixx/CLIENT-SERVER`.
4. Railway akan membangun container menggunakan `Dockerfile`.

## 2. Tambahkan MySQL

1. Di project Railway, pilih **Add** -> **Database** -> **MySQL**.
2. Buka service aplikasi, lalu buka bagian **Variables**.
3. Tambahkan variabel berikut. Ganti `MySQL` jika nama service database berbeda.

```text
DB_HOST=${{MySQL.MYSQLHOST}}
DB_PORT=${{MySQL.MYSQLPORT}}
DB_NAME=${{MySQL.MYSQLDATABASE}}
DB_USER=${{MySQL.MYSQLUSER}}
DB_PASSWORD=${{MySQL.MYSQLPASSWORD}}
```

Railway akan menyisipkan nilai dari service MySQL secara otomatis.

## 3. Import database

File `database/budaya_pulihan.sql` berisi schema dan data budaya. Akun login
lokal sengaja tidak disertakan.

Cara paling mudah:

1. Install Railway CLI dan login:

```powershell
railway login
```

2. Hubungkan terminal ke project Railway:

```powershell
railway link
```

3. Pilih service MySQL, lalu jalankan:

```powershell
railway connect mysql
```

4. Di prompt MySQL, jalankan:

```sql
source C:/xampp/htdocs/budaya indonesia/database/budaya_pulihan.sql
```

Jika Railway CLI tidak dapat membuka MySQL, gunakan terminal lokal dengan
MySQL client dan nilai variabel yang ditampilkan Railway.

## 4. Buat domain

Di service aplikasi:

1. Buka tab **Networking**.
2. Pilih **Generate Domain**.
3. Buka domain tersebut dan tes:
   - `/login.php`
   - `/register.php`
   - `/cek_koneksi.php`

Setelah import database, buat akun baru melalui `/register.php`.
