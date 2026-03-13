#!/bin/bash
set -e
GREEN='\033[0;32m'; YELLOW='\033[1;33m'; RED='\033[0;31m'; NC='\033[0m'

echo ""
echo "========================================"
echo "   LENSIFY — Setup Otomatis"
echo "========================================"

echo -e "${YELLOW}[1/8]${NC} Install dependencies..."
composer install --no-interaction --prefer-dist --quiet

echo -e "${YELLOW}[2/8]${NC} Setup .env..."
[ ! -f .env ] && cp .env.example .env && echo "  → .env dibuat"

echo -e "${YELLOW}[3/8]${NC} Generate app key..."
php artisan key:generate --quiet

echo ""
echo -e "${RED}★ PENTING: Edit .env sekarang${NC}"
echo "   DB_DATABASE=lensify"
echo "   DB_USERNAME=root"  
echo "   DB_PASSWORD="
echo ""
read -p "   Sudah set DB di .env? (y/n): " ans
[[ "$ans" != [yY] ]] && echo "Edit .env dulu!" && exit 1

echo -e "${YELLOW}[4/8]${NC} Migrate + seed..."
php artisan migrate:fresh --seed

echo -e "${YELLOW}[5/8]${NC} Hapus semua cache (WAJIB)..."
php artisan route:clear
php artisan config:clear
php artisan view:clear
php artisan cache:clear
echo -e "  ${GREEN}✓ Semua cache bersih${NC}"

echo -e "${YELLOW}[6/8]${NC} Storage symlink (WAJIB untuk foto)..."
php artisan storage:link
mkdir -p storage/app/public/photos
chmod -R 775 storage bootstrap/cache 2>/dev/null || true
echo -e "  ${GREEN}✓ public/storage → storage/app/public${NC}"

echo -e "${YELLOW}[7/8]${NC} Verifikasi routes..."
php artisan route:list --path=photos --compact

echo -e "${YELLOW}[8/8]${NC} Cek storage link..."
[ -L public/storage ] && echo -e "  ${GREEN}✓ public/storage symlink OK${NC}" || echo -e "  ${RED}✗ public/storage symlink GAGAL — jalankan: php artisan storage:link${NC}"

echo ""
echo "========================================"
echo -e "  ${GREEN}✓ Selesai!${NC}"
echo "========================================"
echo ""
echo "  Jalankan: php artisan serve"
echo "  Buka:     http://localhost:8000"
echo ""
echo "  admin@lensify.com / password"
echo "  demo@lensify.com  / password"
echo ""
