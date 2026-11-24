#!/usr/bin/env bash
# ==============================================================================
# TB CARE CONTROLLED PRODUCTION ROLLBACK SCRIPT (FAIL-SAFE)
# Target: https://tbcare.umtas.ac.id
# ==============================================================================
set -euo pipefail

DRY_RUN=false
TARGET_REF=""

for arg in "$@"; do
    case "$arg" in
        --dry-run)
            DRY_RUN=true
            ;;
        *)
            if [ -z "${TARGET_REF}" ]; then
                TARGET_REF="$arg"
            fi
            ;;
    esac
done

SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
PROJECT_ROOT="$(cd "${SCRIPT_DIR}/.." && pwd)"
cd "${PROJECT_ROOT}"

echo "=================================================="
echo " TB CARE - CONTROLLED PRODUCTION ROLLBACK"
echo " Time: $(date)"
echo " Project Root: ${PROJECT_ROOT}"
if [ "${DRY_RUN}" = true ]; then
    echo " MODE: *** DRY RUN (ROLLBACK SIMULATION ONLY) ***"
fi
echo "=================================================="

# 1. Target Validation
if [ ! -f "artisan" ]; then
    echo "CRITICAL ERROR: Not a valid Laravel root! 'artisan' missing." >&2
    exit 1
fi

if [ -d ".git" ]; then
    if [ -z "${TARGET_REF}" ]; then
        echo "Defaulting rollback target to previous commit (HEAD~1)..."
        TARGET_REF="HEAD~1"
    fi

    if ! git rev-parse --verify "${TARGET_REF}" &>/dev/null; then
        echo "CRITICAL ERROR: Target git reference '${TARGET_REF}' does not exist!" >&2
        exit 1
    fi
    RESOLVED_COMMIT=$(git rev-parse "${TARGET_REF}")
    echo "Rollback Target: ${TARGET_REF} (${RESOLVED_COMMIT})"
else
    echo "NOTE: Non-git installation. Manual archive restore will be required."
fi

# 2. Maintenance Mode
echo ">>> [1/5] Enabling maintenance mode..."
if [ "${DRY_RUN}" = true ]; then
    echo "[DRY RUN] Would enable maintenance mode: php artisan down --render=errors::503"
else
    php artisan down --render="errors::503" || true
fi

# 3. Code Rollback
echo ">>> [2/5] Rolling back application code..."
if [ -d ".git" ]; then
    if [ "${DRY_RUN}" = true ]; then
        echo "[DRY RUN] Would checkout ${RESOLVED_COMMIT}"
    else
        git checkout "${RESOLVED_COMMIT}"
        echo "Code checked out to ${RESOLVED_COMMIT}"
        
        # Reinstall matching dependencies
        if command -v composer &>/dev/null; then
            echo "Re-installing matching Composer dependencies..."
            composer install --no-dev --prefer-dist --optimize-autoloader --no-interaction
        fi
    fi
fi

# 4. Database Rollback Policy (Conservative & Safe)
echo ">>> [3/5] Evaluating database rollback policy..."
echo "------------------------------------------------------------------------"
echo "POLICY NOTICE: The 3 migrations in Phase 1-4 are purely ADDITIVE:"
echo "1. 2026_11_22_000001_add_min_android_version_to_app_versions_table"
echo "2. 2026_11_22_000002_create_landing_cms_tables"
echo "3. 2026_11_22_000003_add_canonical_url_to_landing_articles_table"
echo ""
echo "RECOMMENDATION: DO NOT ROLL BACK DATABASE SCHEMA!"
echo "Leaving these tables and nullable columns causes ZERO conflict with"
echo "older application code, whereas rolling back schema will DROP all CMS"
echo "tables, destroying newly created articles, FAQs, and settings."
echo "------------------------------------------------------------------------"

if [ "${DRY_RUN}" = true ]; then
    echo "[DRY RUN] Default policy: Skip database rollback (schema retained)."
else
    echo "Do you explicitly require rolling back the latest database migration batch?"
    echo "To confirm schema rollback, type 'CONFIRM_ROLLBACK_SCHEMA'. Any other input will skip:"
    read -r CONFIRM_SCHEMA

    if [ "${CONFIRM_SCHEMA}" == "CONFIRM_ROLLBACK_SCHEMA" ]; then
        echo "WARNING: Rolling back 1 migration batch..."
        php artisan migrate:rollback --step=1 --force
        echo "Database migration rollback executed."
    else
        echo "Schema rollback SKIPPED. Database tables preserved safely."
    fi
fi

# 5. Framework Cache Rebuild
echo ">>> [4/5] Re-optimizing framework caches..."
if [ "${DRY_RUN}" = true ]; then
    echo "[DRY RUN] Would clear and rebuild caches"
else
    php artisan cache:clear || true
    php artisan config:cache
    php artisan route:cache
    php artisan view:cache
fi

# 6. Restore Application Availability
echo ">>> [5/5] Disabling maintenance mode..."
if [ "${DRY_RUN}" = true ]; then
    echo "[DRY RUN] Would run: php artisan up"
else
    php artisan up
    echo "Maintenance mode disabled."

    # Verification healthcheck
    if command -v curl &>/dev/null; then
        HTTP_STATUS=$(curl -k -s -o /dev/null -w "%{http_code}" https://tbcare.umtas.ac.id/ || echo "000")
        echo "Rollback Healthcheck Status: ${HTTP_STATUS}"
    fi
fi

echo "=================================================="
echo " ROLLBACK PROCEDURE COMPLETED"
echo " Verify application health immediately!"
echo "=================================================="
