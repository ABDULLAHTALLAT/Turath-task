# تراث تسك
التشغيل (PHP 8.2+):
```
composer install
cp .env.example .env && php artisan key:generate
# أنشئ قاعدة MySQL باسم turath_task واملأ REVERB_APP_ID/KEY/SECRET بقيم عشوائية
# وشغّل في نافذة ثانية: php artisan reverb:start
# أضف ADMIN_EMAIL و ADMIN_PASSWORD (12 حرفاً على الأقل) في .env
php artisan migrate --seed && php artisan serve
```
الإنتاج: APP_DEBUG=false و HTTPS و SESSION_SECURE_COOKIE=true و SESSION_ENCRYPT=true.
للملفات الكبيرة ارفع upload_max_filesize و post_max_size في php.ini.
