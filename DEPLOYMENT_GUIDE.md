# 🚀 PANDUAN DEPLOYMENT KASIR WEB APP

## 📋 CHECKLIST SEBELUM DEPLOY

### ✅ Persiapan Lokal
- [ ] Test semua fitur di localhost
- [ ] Jalankan `hash_passwords.php` untuk hash password
- [ ] Jalankan `database/security_update.sql`
- [ ] Backup database dan files
- [ ] Hapus file development (`hash_passwords.php`, `deploy.php`)

### ✅ Persiapan Hosting
- [ ] Pilih hosting provider (shared/VPS/cloud)
- [ ] Beli domain name
- [ ] Setup SSL certificate
- [ ] Akses cPanel/admin panel

## 🌐 PILIHAN HOSTING

### 1. **Shared Hosting (Pemula)**
**Rekomendasi:** Hostinger, Niagahoster, Dewaweb
- **Harga:** 50-150rb/bulan
- **Pros:** Mudah setup, murah, support Indonesia
- **Cons:** Resource terbatas, tidak bisa custom server

**Spesifikasi Minimum:**
- PHP 7.4+
- MySQL 5.7+
- SSL Certificate
- 1GB Storage
- Unlimited Bandwidth

### 2. **VPS (Advanced)**
**Rekomendasi:** DigitalOcean, Vultr, AWS EC2
- **Harga:** 100-500rb/bulan
- **Pros:** Full control, scalable, performa tinggi
- **Cons:** Butuh skill server management

### 3. **Cloud Hosting**
**Rekomendasi:** AWS, Google Cloud, Azure
- **Harga:** Pay per use
- **Pros:** Auto scaling, high availability
- **Cons:** Kompleks setup, biaya bisa mahal

## 📦 LANGKAH DEPLOYMENT

### **STEP 1: Upload Files**
```bash
# Via FTP/SFTP
1. Compress semua file (kecuali node_modules, .git)
2. Upload ke public_html atau www folder
3. Extract files di server
4. Set permission folder 755, files 644
```

### **STEP 2: Database Setup**
```sql
-- 1. Buat database di cPanel/phpMyAdmin
CREATE DATABASE kasir_production;

-- 2. Import database
mysql -u username -p kasir_production < kasir_db.sql

-- 3. Jalankan security updates
mysql -u username -p kasir_production < security_update.sql

-- 4. Buat user database khusus (jangan pakai root)
CREATE USER 'kasir_user'@'localhost' IDENTIFIED BY 'strong_password_here';
GRANT SELECT, INSERT, UPDATE, DELETE ON kasir_production.* TO 'kasir_user'@'localhost';
FLUSH PRIVILEGES;
```

### **STEP 3: Environment Configuration**
```bash
# 1. Copy .env.production ke .env
cp .env.production .env

# 2. Edit .env dengan data production
nano .env
```

**Contoh .env Production:**
```env
DB_HOST=localhost
DB_NAME=kasir_production
DB_USER=kasir_user
DB_PASS=your_strong_password

JWT_SECRET=your_32_char_secret_key_here_change_this
APP_ENV=production
APP_DEBUG=false
APP_URL=https://yourdomain.com
```

### **STEP 4: Security Setup**
```bash
# 1. Jalankan deployment script
php deploy.php

# 2. Set file permissions
chmod 600 .env
chmod 755 api/
chmod 755 logs/
chmod 700 backup/

# 3. Hapus file development
rm deploy.php hash_passwords.php

# 4. Test security
curl -I https://yourdomain.com/.env  # Should return 403/404
```

### **STEP 5: Web Server Configuration**

#### **Apache (.htaccess sudah ada)**
```apache
# Pastikan mod_rewrite enabled
# File .htaccess sudah dikonfigurasi
```

#### **Nginx (jika pakai VPS)**
```nginx
server {
    listen 80;
    server_name yourdomain.com;
    return 301 https://$server_name$request_uri;
}

server {
    listen 443 ssl http2;
    server_name yourdomain.com;
    
    root /var/www/html/kasir;
    index index.html index.php;
    
    ssl_certificate /path/to/certificate.crt;
    ssl_certificate_key /path/to/private.key;
    
    location / {
        try_files $uri $uri/ =404;
    }
    
    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php7.4-fpm.sock;
        fastcgi_index index.php;
        include fastcgi_params;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
    }
    
    location ~ /\. {
        deny all;
    }
    
    location ~* \.(env|sql)$ {
        deny all;
    }
}
```

### **STEP 6: SSL Certificate**

#### **Shared Hosting**
- Aktifkan SSL di cPanel
- Atau gunakan Let's Encrypt (gratis)

#### **VPS/Cloud**
```bash
# Install Certbot
sudo apt install certbot python3-certbot-apache

# Generate certificate
sudo certbot --apache -d yourdomain.com

# Auto renewal
sudo crontab -e
0 12 * * * /usr/bin/certbot renew --quiet
```

### **STEP 7: Backup Setup**
```bash
# Setup cron job untuk backup otomatis
crontab -e

# Backup harian jam 2 pagi
0 2 * * * /usr/bin/php /path/to/backup.php

# Backup mingguan (Minggu jam 3 pagi)
0 3 * * 0 /usr/bin/php /path/to/backup.php
```

## 🔒 SECURITY CHECKLIST

### ✅ Wajib Dilakukan
- [ ] Ganti semua password default
- [ ] Aktifkan HTTPS only
- [ ] Hide .env dan file sensitive
- [ ] Update PHP ke versi terbaru
- [ ] Install security plugin/firewall
- [ ] Setup monitoring uptime
- [ ] Regular backup otomatis
- [ ] Update dependencies berkala

### ✅ Recommended
- [ ] Setup CDN (Cloudflare)
- [ ] Enable rate limiting
- [ ] Setup fail2ban (VPS)
- [ ] Database connection pooling
- [ ] Redis/Memcached caching
- [ ] Log monitoring
- [ ] Performance monitoring

## 🧪 TESTING PRODUCTION

### **Functional Testing**
```bash
# Test endpoints
curl -X POST https://yourdomain.com/api/login.php \
  -H "Content-Type: application/json" \
  -d '{"email":"demo@kasir.com","password":"demo123"}'

# Test security headers
curl -I https://yourdomain.com/

# Test file protection
curl https://yourdomain.com/.env  # Should be 403/404
```

### **Performance Testing**
- Google PageSpeed Insights
- GTmetrix
- Pingdom Tools
- Load testing dengan Apache Bench

## 🚨 TROUBLESHOOTING

### **Common Issues**

#### **Database Connection Error**
```php
// Check .env configuration
// Verify database credentials
// Check MySQL service status
```

#### **Permission Denied**
```bash
# Fix file permissions
find . -type f -exec chmod 644 {} \;
find . -type d -exec chmod 755 {} \;
chmod 600 .env
```

#### **SSL Issues**
```bash
# Check certificate
openssl x509 -in certificate.crt -text -noout

# Test SSL
curl -I https://yourdomain.com/
```

## 📞 SUPPORT

### **Hosting Support**
- Shared hosting: Contact provider support
- VPS: Check server logs, restart services
- Cloud: Use provider monitoring tools

### **Application Support**
- Check `logs/` directory
- Enable debug mode temporarily
- Check database connectivity
- Verify file permissions

## 🎯 POST-DEPLOYMENT

### **Monitoring Setup**
1. **Uptime Monitoring:** UptimeRobot, Pingdom
2. **Error Tracking:** Sentry, Rollbar
3. **Analytics:** Google Analytics
4. **Performance:** New Relic, DataDog

### **Maintenance Schedule**
- **Daily:** Check logs, monitor performance
- **Weekly:** Review security logs, backup verification
- **Monthly:** Update dependencies, security patches
- **Quarterly:** Full security audit, performance review

---

## 🎉 SELAMAT!

Aplikasi kasir Anda sekarang sudah live dan aman! 

**Next Steps:**
1. Monitor performa 24-48 jam pertama
2. Setup monitoring alerts
3. Dokumentasi untuk tim
4. Training user
5. Plan untuk fitur selanjutnya

**Remember:** Security is ongoing process, bukan one-time setup!