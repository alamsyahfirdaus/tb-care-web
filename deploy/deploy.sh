#!/usr/bin/env bash
# ==============================================================================
# TB CARE CONTROLLED PRODUCTION DEPLOYMENT SCRIPT (HARDENED & FAIL-SAFE)
# Target: https://tbcare.umtas.ac.id
# ==============================================================================
set -euo pipefail

DRY_RUN=false
SKIP_BACKUP=false

for arg in "$@"; do
    case "$arg" in
        --dry-run)
            DRY_RUN=true
            ;;
        --skip-backup)
            # CAUTION: Only for emergency debugging when backup was already confirmed
            SKIP_BACKUP=true
            ;;
        *)
            ;;
    esac
done

SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
PROJECT_ROOT="$(cd "${SCRIPT_DIR}/.." && pwd)"
cd "${PROJECT_ROOT}"

echo "=================================================="
echo " TB CARE - CONTROLLED PRODUCTION DEPLOYMENT"
echo " Target Domain: https://tbcare.umtas.ac.id"
echo " Project Root: ${PROJECT_ROOT}"
echo " Time: $(date)"
if [ "${DRY_RUN}" = true ]; then
    echo " MODE: *** DRY RUN (PRE-FLIGHT VALIDATION ONLY) ***"
fi
echo "=================================================="

# ------------------------------------------------------------------------------
# STEP 1: VALIDATE TARGET DIRECTORY & ESSENTIAL FILES
# ------------------------------------------------------------------------------
echo ">>> [1/10] Validating target directory..."
if [ ! -f "artisan" ] || [ ! -f "composer.json" ]; then
    echo "CRITICAL ERROR: Not a valid Laravel root! 'artisan' or 'composer.json' missing." >&2
    exit 1
fi

if [ ! -f ".env" ]; then
    echo "CRITICAL ERROR: .env file missing in ${PROJECT_ROOT}!" >&2
    exit 1
fi

# ------------------------------------------------------------------------------
# STEP 2: VALIDATE ENVIRONMENT & DEPENDENCIES
# ------------------------------------------------------------------------------
echo ">>> [2/10] Validating environment & system requirements..."

# 2a. PHP CLI Check
if ! command -v php &>/dev/null; then
    echo "CRITICAL ERROR: 'php' CLI not found in system PATH!" >&2
    exit 1
fi
PHP_VER=$(php -r "echo PHP_VERSION;")
echo "PHP Version: ${PHP_VER}"

# 2b. Composer CLI Check
if ! command -v composer &>/dev/null; then
    echo "CRITICAL ERROR: 'composer' CLI not found in system PATH!" >&2
    exit 1
fi

# 2c. PHP Required Extensions Check
REQUIRED_EXTS=("pdo_mysql" "openssl" "mbstring" "fileinfo" "gd" "zip" "xml")
MISSING_EXTS=()
for ext in "${REQUIRED_EXTS[@]}"; do
    if ! php -m | grep -qi "^${ext}$"; then
        MISSING_EXTS+=("${ext}")
    fi
done

if [ ${#MISSING_EXTS[@]} -ne 0 ]; then
    echo "CRITICAL ERROR: Missing required PHP extensions: ${MISSING_EXTS[*]}" >&2
    exit 1
fi

# 2d. Check .env production configuration
APP_ENV=$(grep -E "^APP_ENV=" .env | cut -d '=' -f2- | tr -d '"\r ')
APP_DEBUG=$(grep -E "^APP_DEBUG=" .env | cut -d '=' -f2- | tr -d '"\r ')

if [ "${APP_ENV}" != "production" ]; then
    echo "WARNING: APP_ENV is set to '${APP_ENV}', expected 'production'!" >&2
    if [ "${DRY_RUN}" = false ]; then
        read -p "Are you sure you want to deploy with APP_ENV=${APP_ENV}? (y/N): " CONFIRM_ENV
        if [[ ! "${CONFIRM_ENV}" =~ ^[Yy]$ ]]; then
            echo "Deployment aborted by user."
            exit 1
        fi
    fi
fi

if [ "${APP_DEBUG}" != "false" ]; then
    echo "SECURITY WARNING: APP_DEBUG is set to '${APP_DEBUG}'!" >&2
    echo "In production, APP_DEBUG MUST be 'false' to prevent sensitive data leaks." >&2
    if [ "${DRY_RUN}" = false ]; then
        read -p "Force APP_DEBUG to false now? (Y/n): " FIX_DEBUG
        if [[ ! "${FIX_DEBUG}" =~ ^[Nn]$ ]]; then
            sed -i.bak 's/^APP_DEBUG=.*/APP_DEBUG=false/' .env && rm -f .env.bak
            echo "APP_DEBUG updated to false."
        fi
    fi
fi

# 2e. Directory Writable Permissions
WRITABLE_DIRS=("storage" "storage/app" "storage/framework" "storage/logs" "bootstrap/cache")
for wdir in "${WRITABLE_DIRS[@]}"; do
    if [ -d "${wdir}" ] && [ ! -w "${wdir}" ]; then
        echo "WARNING: Directory '${wdir}' is not writable by current user." >&2
    fi
done

# ------------------------------------------------------------------------------
# STEP 3: MANDATORY PRE-DEPLOYMENT BACKUP
# ------------------------------------------------------------------------------
echo ">>> [3/10] Executing mandatory pre-deployment backup..."
if [ "${SKIP_BACKUP}" = true ]; then
    echo "WARNING: Backup skipped by operator flag (--skip-backup). PROCEED AT YOUR OWN RISK!" >&2
else
    BACKUP_SCRIPT="${SCRIPT_DIR}/backup.sh"
    if [ -f "${BACKUP_SCRIPT}" ]; then
        if [ "${DRY_RUN}" = true ]; then
            echo "[DRY RUN] Would execute ${BACKUP_SCRIPT}"
            "${BACKUP_SCRIPT}" --dry-run
        else
            echo "Running backup script: ${BACKUP_SCRIPT}..."
            if ! bash "${BACKUP_SCRIPT}"; then
                echo "CRITICAL ERROR: Backup failed! Deployment ABORTED to protect existing data." >&2
                exit 1
            fi
            echo "Backup successfully verified."
        fi
    else
        echo "CRITICAL ERROR: Backup script (${BACKUP_SCRIPT}) missing! Cannot proceed without backup." >&2
        exit 1
    fi
fi

# ------------------------------------------------------------------------------
# STEP 4: ENTER MAINTENANCE MODE
# ------------------------------------------------------------------------------
echo ">>> [4/10] Enabling maintenance mode..."
MAINTENANCE_SECRET=$(head /dev/urandom 2>/dev/null | tr -dc A-Za-z0-9 | head -c 24 || echo "tbcaredeploy$(date +%s)")

if [ "${DRY_RUN}" = true ]; then
    echo "[DRY RUN] Would activate maintenance mode: php artisan down --secret=[MASKED] --render=errors::503"
else
    php artisan down --secret="${MAINTENANCE_SECRET}" --render="errors::503" || true
    echo "Maintenance mode active. Bypass URL: https://tbcare.umtas.ac.id/${MAINTENANCE_SECRET}"
fi

# ------------------------------------------------------------------------------
# STEP 5: SYNC / UPDATE APPLICATION CODE
# ------------------------------------------------------------------------------
echo ">>> [5/10] Updating codebase..."
if [ -d ".git" ]; then
    if [ "${DRY_RUN}" = true ]; then
        echo "[DRY RUN] Would fetch and fast-forward merge from origin main"
    else
        # SAFE FAST-FORWARD: Never use git reset --hard in production deployment script!
        echo "Fetching updates from git remote..."
        git fetch origin main
        CURRENT_COMMIT=$(git rev-parse HEAD)
        TARGET_COMMIT=$(git rev-parse origin/main)
        echo "Current commit: ${CURRENT_COMMIT} | Target commit: ${TARGET_COMMIT}"
        
        if [ "${CURRENT_COMMIT}" != "${TARGET_COMMIT}" ]; then
            git merge --ff-only origin/main || {
                echo "CRITICAL ERROR: Fast-forward git merge failed! Manual intervention required." >&2
                exit 1
            }
        else
            echo "Repository already at latest commit."
        fi
    fi
else
    echo "Non-git directory detected. Assuming archive/SFTP extracted code."
fi

# ------------------------------------------------------------------------------
# STEP 6: INSTALL PRODUCTION DEPENDENCIES
# ------------------------------------------------------------------------------
echo ">>> [6/10] Installing production dependencies via Composer..."
if [ "${DRY_RUN}" = true ]; then
    echo "[DRY RUN] Would run: composer install --no-dev --prefer-dist --optimize-autoloader --no-interaction"
else
    composer install --no-dev --prefer-dist --optimize-autoloader --no-interaction
fi

# ------------------------------------------------------------------------------
# STEP 7: EXECUTE SAFE NON-DESTRUCTIVE DATABASE MIGRATIONS
# ------------------------------------------------------------------------------
echo ">>> [7/10] Executing database migrations..."
if [ "${DRY_RUN}" = true ]; then
    echo "[DRY RUN] Would check migration status: php artisan migrate:status"
    php artisan migrate:status
    echo "[DRY RUN] Would execute: php artisan migrate --force"
else
    echo "Pending migrations:"
    php artisan migrate:status

    # Execute with fail-safe trap
    if ! php artisan migrate --force; then
        echo "CRITICAL ERROR: Database migration failed!" >&2
        echo "MAINTENANCE MODE REMAINS ACTIVE TO PREVENT INCONSISTENCY." >&2
        echo "Review logs at storage/logs/laravel.log immediately." >&2
        exit 1
    fi
    echo "Migrations completed successfully."
fi

# ------------------------------------------------------------------------------
# STEP 8: VERIFY STORAGE SYMBOLIC LINK
# ------------------------------------------------------------------------------
echo ">>> [8/10] Verifying storage symbolic link..."
if [ "${DRY_RUN}" = true ]; then
    echo "[DRY RUN] Would verify public/storage symlink"
else
    if [ ! -L "public/storage" ] && [ ! -d "public/storage" ]; then
        echo "Creating storage symlink..."
        php artisan storage:link
    else
        echo "Storage symlink / directory already exists."
    fi
fi

# ------------------------------------------------------------------------------
# STEP 9: OPTIMIZE FRAMEWORK CACHES & EXIT MAINTENANCE MODE
# ------------------------------------------------------------------------------
echo ">>> [9/10] Warming up caches & restoring application availability..."
if [ "${DRY_RUN}" = true ]; then
    echo "[DRY RUN] Would optimize caches: config:cache, route:cache, view:cache"
    echo "[DRY RUN] Would disable maintenance mode: php artisan up"
else
    php artisan cache:clear || true
    php artisan config:cache
    php artisan route:cache
    php artisan view:cache

    echo "Disabling maintenance mode..."
    php artisan up
fi

# ------------------------------------------------------------------------------
# STEP 10: PRODUCTION SMOKE TEST / HEALTHCHECK
# ------------------------------------------------------------------------------
echo ">>> [10/10] Performing post-deployment smoke test..."
HEALTHCHECK_URL="https://tbcare.umtas.ac.id/"

if [ "${DRY_RUN}" = true ]; then
    echo "[DRY RUN] Smoke test check simulated on ${HEALTHCHECK_URL}"
else
    if command -v curl &>/dev/null; then
        HTTP_STATUS=$(curl -k -s -o /dev/null -w "%{http_code}" "${HEALTHCHECK_URL}" || echo "000")
        echo "Healthcheck Response Code: ${HTTP_STATUS}"

        if [ "${HTTP_STATUS}" == "200" ]; then
            echo "=================================================="
            echo " PRODUCTION DEPLOYMENT SUCCESSFUL (200 OK)!"
            echo "=================================================="
        else
            echo "CRITICAL WARNING: Healthcheck returned unexpected HTTP status ${HTTP_STATUS}!" >&2
            echo "Please inspect storage/logs/laravel.log and web server logs immediately!" >&2
            exit 1
        fi
    else
        echo "NOTE: curl not found in PATH. Please verify website manually in browser."
    fi
fi
