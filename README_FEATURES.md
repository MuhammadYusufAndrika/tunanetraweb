# TunaNetra E-Book - Platform Pembelajaran Accessible

Platform pembelajaran digital yang accessible untuk difabel netra dengan materi dan audio pembelajaran berkualitas tinggi.

## Fitur Utama

### 1. **Halaman Daftar Materi Pembelajaran**

-   Tampilan grid responsif dengan materi pembelajaran
-   Format file: .txt, .docx yang optimized untuk screen reader
-   Fitur download langsung
-   Informasi ukuran file dan tanggal upload
-   Pagination untuk navigasi yang mudah

### 2. **Halaman Audio Pembelajaran**

-   Koleksi audio MP3 berkualitas tinggi
-   Audio player HTML5 dengan kontrol keyboard
-   Fitur streaming dan download
-   Durasi audio dan ukuran file
-   Relasi dengan materi pembelajaran

### 3. **Fitur Pencarian Cerdas**

-   Pencarian global di seluruh platform
-   Hasil terpisah untuk materi dan audio
-   Pencarian berdasarkan judul, deskripsi, dan konten terkait
-   Interface yang accessible dan ramah screen reader

### 4. **Navigasi Accessible**

-   Struktur HTML semantik dengan proper headings
-   ARIA labels dan landmarks untuk screen reader
-   Skip links untuk navigasi cepat
-   Keyboard navigation dengan Tab, Enter, Space
-   Focus indicators yang jelas
-   Alt text untuk semua gambar dan ikon

### 5. **Panel Admin Modern**

-   Dashboard dengan statistik konten
-   Upload materi dengan validasi file
-   Upload audio dengan deteksi durasi otomatis
-   Manajemen konten (create, read, update, delete)
-   File management dengan storage Laravel
-   Flash messages untuk feedback user

## Teknologi yang Digunakan

-   **Framework**: Laravel 12.x
-   **Frontend**: Tailwind CSS 4.x dengan design system
-   **Database**: MySQL dengan proper indexing
-   **Authentication**: Laravel Auth untuk admin
-   **File Storage**: Laravel Storage dengan symbolic links
-   **Accessibility**: WCAG 2.1 AA compliance

## Setup dan Instalasi

### Prasyarat

-   PHP 8.2+
-   Composer
-   Node.js & NPM
-   MySQL/MariaDB
-   XAMPP (untuk development)

### Langkah Instalasi

1. **Clone dan Install Dependencies**

    ```bash
    cd c:\xampp\htdocs\tunanetra-laravel
    composer install
    npm install
    ```

2. **Environment Configuration**

    ```bash
    copy .env.example .env
    php artisan key:generate
    ```

3. **Database Setup**

    ```bash
    # Update .env dengan database credentials
    DB_CONNECTION=mysql
    DB_HOST=127.0.0.1
    DB_PORT=3306
    DB_DATABASE=tunanetra_ebook
    DB_USERNAME=root
    DB_PASSWORD=
    ```

4. **Migrate dan Seed Database**

    ```bash
    php artisan migrate:fresh --seed
    php artisan storage:link
    ```

5. **Build Assets**

    ```bash
    npm run build
    # atau untuk development
    npm run dev
    ```

6. **Start Development Server**
    ```bash
    php artisan serve
    # Server akan berjalan di http://127.0.0.1:8000
    ```

## Login Admin

### Default Admin Accounts

-   **Email**: admin@tunanetra.com  
    **Password**: password123

-   **Email**: content@tunanetra.com  
    **Password**: content123

### Akses Admin Panel

-   URL: `http://127.0.0.1:8000/admin/login`
-   Dashboard: `http://127.0.0.1:8000/admin/dashboard`

## File Uploads

### Materi Pembelajaran

-   **Format**: .txt, .doc, .docx
-   **Ukuran Maksimal**: 10MB
-   **Storage**: `storage/app/public/materials/`

### Audio Pembelajaran

-   **Format**: .mp3, .wav, .m4a
-   **Ukuran Maksimal**: 50MB
-   **Storage**: `storage/app/public/audios/`
-   **Auto-detection**: Durasi audio (jika getID3 tersedia)

## Struktur Database

### Tabel `materis`

```sql
- id (primary)
- title (varchar)
- description (text)
- file_path (varchar)
- file_type (varchar)
- file_size (bigint)
- is_active (boolean)
- created_at, updated_at
```

### Tabel `audios`

```sql
- id (primary)
- title (varchar)
- description (text)
- file_path (varchar)
- file_size (bigint)
- duration (integer, seconds)
- materi_id (foreign key)
- is_active (boolean)
- created_at, updated_at
```

### Tabel `admins`

```sql
- id (primary)
- name (varchar)
- email (varchar, unique)
- password (varchar, hashed)
- is_active (boolean)
- remember_token
- created_at, updated_at
```

## Accessibility Features

### Screen Reader Support

-   Semantic HTML structure
-   Proper heading hierarchy (h1-h6)
-   ARIA landmarks (main, navigation, banner, contentinfo)
-   ARIA labels untuk interactive elements
-   Alt text untuk semua media

### Keyboard Navigation

-   Tab order yang logis
-   Skip links untuk main content
-   Keyboard shortcuts untuk audio player
-   Focus indicators yang visible
-   Escape untuk close modals/dropdowns

### Visual Design

-   High contrast colors
-   Minimum 16px font size
-   Clear typography dengan Inter font
-   Sufficient color contrast ratios
-   Responsive design untuk semua screen sizes

### Audio Accessibility

-   HTML5 audio controls
-   Keyboard shortcuts (Space: play/pause, Arrow keys: seek)
-   Transcript dan description support
-   Multiple format support
-   Download option untuk offline access

## Routes Structure

### Public Routes

```
GET  /                     -> Home page
GET  /search               -> Search results
GET  /materi               -> Materials index
GET  /materi/{id}          -> Material detail
GET  /materi/{id}/download -> Download material
GET  /audio                -> Audio index
GET  /audio/{id}           -> Audio detail
GET  /audio/{id}/download  -> Download audio
GET  /audio/{id}/stream    -> Stream audio
```

### Admin Routes

```
GET  /admin/login          -> Admin login
POST /admin/login          -> Admin authenticate
POST /admin/logout         -> Admin logout
GET  /admin/dashboard      -> Admin dashboard

Materi Management:
GET    /admin/materi       -> List materials
GET    /admin/materi/create -> Create form
POST   /admin/materi       -> Store material
GET    /admin/materi/{id}/edit -> Edit form
PUT    /admin/materi/{id}  -> Update material
DELETE /admin/materi/{id}  -> Delete material

Audio Management:
GET    /admin/audio        -> List audios
GET    /admin/audio/create -> Create form
POST   /admin/audio        -> Store audio
GET    /admin/audio/{id}/edit -> Edit form
PUT    /admin/audio/{id}   -> Update audio
DELETE /admin/audio/{id}   -> Delete audio
```

## Security Features

-   CSRF Protection pada semua forms
-   File upload validation
-   File type restrictions
-   File size limits
-   XSS protection
-   SQL injection prevention via Eloquent ORM
-   Secure file storage di luar public directory
-   Admin authentication dengan guards

## Performance Optimizations

-   Database indexing pada search fields
-   Pagination untuk large datasets
-   Lazy loading untuk relationships
-   File streaming untuk large audio files
-   Image optimization dan lazy loading
-   CSS/JS minification untuk production

## Future Enhancements

1. **User Registration**: Allow public users to create accounts
2. **Progress Tracking**: Track learning progress
3. **Categories**: Organize content by subjects
4. **Bookmarks**: Save favorite materials
5. **Comments**: User feedback system
6. **Search Filters**: Advanced filtering options
7. **Analytics**: Usage statistics dashboard
8. **API**: RESTful API untuk mobile apps
9. **Offline Support**: PWA capabilities
10. **Multi-language**: Indonesian/English support

## Troubleshooting

### Common Issues

1. **Storage Permission**

    ```bash
    chmod 755 storage/
    chmod 755 bootstrap/cache/
    ```

2. **Missing Storage Link**

    ```bash
    php artisan storage:link
    ```

3. **Database Connection**

    - Check MySQL service is running
    - Verify database credentials in .env
    - Create database if not exists

4. **File Upload Issues**
    - Check PHP upload limits in php.ini
    - Verify storage directory permissions
    - Check disk space

### PHP Configuration

```ini
upload_max_filesize = 50M
post_max_size = 52M
max_execution_time = 300
memory_limit = 256M
```

## Contact & Support

Platform ini dikembangkan dengan fokus pada accessibility dan user experience untuk komunitas difabel netra. Untuk pertanyaan teknis atau feedback, silakan hubungi tim development.

---

**© 2025 TunaNetra E-Book Platform** - Designed with accessibility in mind.
