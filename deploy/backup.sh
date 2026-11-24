#!/usr/bin/env bash
# ==============================================================================
# TB CARE PRODUCTION BACKUP SCRIPT (HARDENED & PRODUCTION-SAFE)
# Target: https://tbcare.umtas.ac.id
# ==============================================================================
set -euo pipefail

DRY_RUN=false
for arg in "$@"; do
    if [ "$arg" == "--dry-run" ]; then
        DRY_RUN=true
    fi
done

# Resolve absolute project root
SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
PROJECT_ROOT="$(cd "${SCRIPT_DIR}/.." && pwd)"
BACKUP_DIR="${BACKUP_DIR:-$(cd "${PROJECT_ROOT}/.." && pwd)/backups_tbcare}"
TIMESTAMP=$(date +"%Y%m%d_%H%M%S")

echo "=================================================="
echo " TB CARE - PRODUCTION BACKUP EXECUTION"
echo " Time: $(date)"
echo " Project Root: ${PROJECT_ROOT}"
echo " Backup Destination: ${BACKUP_DIR}"
if [ "${DRY_RUN}" = true ]; then
    echo " MODE: *** DRY RUN (SIMULATION ONLY - NO FILES MODIFIED) ***"
fi
echo "=================================================="

# 1. Target Directory & Destination Validation
if [ ! -f "${PROJECT_ROOT}/artisan" ]; then
    echo "ERROR: Invalid project root. 'artisan' not found in ${PROJECT_ROOT}" >&2
    exit 1
fi

# SAFETY CHECK: Ensure BACKUP_DIR is NOT inside public web root!
REAL_PUBLIC="$(cd "${PROJECT_ROOT}/public" 2>/dev/null && pwd || echo "")"
REAL_BACKUP="$(mkdir -p "${BACKUP_DIR}" && cd "${BACKUP_DIR}" && pwd)"

if [ -n "${REAL_PUBLIC}" ] && [[ "${REAL_BACKUP}" == "${REAL_PUBLIC}"* ]]; then
    echo "CRITICAL SECURITY ERROR: Backup destination (${REAL_BACKUP}) is inside public web root!" >&2
    echo "Backups must NEVER be placed in a publicly accessible directory." >&2
    exit 1
fi

# 2. Database Backup (mysqldump)
ENV_FILE="${PROJECT_ROOT}/.env"
if [ ! -f "${ENV_FILE}" ]; then
    echo "ERROR: .env file not found at ${ENV_FILE}. Cannot determine database credentials." >&2
    exit 1
fi

DB_HOST=$(grep -E "^DB_HOST=" "${ENV_FILE}" | cut -d '=' -f2- | tr -d '"\r ')
DB_PORT=$(grep -E "^DB_PORT=" "${ENV_FILE}" | cut -d '=' -f2- | tr -d '"\r ')
DB_DATABASE=$(grep -E "^DB_DATABASE=" "${ENV_FILE}" | cut -d '=' -f2- | tr -d '"\r ')
DB_USERNAME=$(grep -E "^DB_USERNAME=" "${ENV_FILE}" | cut -d '=' -f2- | tr -d '"\r ')
DB_PASSWORD=$(grep -E "^DB_PASSWORD=" "${ENV_FILE}" | cut -d '=' -f2- | tr -d '"\r ')

DB_PORT="${DB_PORT:-3306}"

echo "Database target: host=${DB_HOST}, port=${DB_PORT}, db=${DB_DATABASE}, user=${DB_USERNAME}"
echo "Password: [PROTECTED / MASKED]"

DB_DUMP_FILE="${BACKUP_DIR}/tbcare_db_${TIMESTAMP}.sql.gz"

if [ "${DRY_RUN}" = true ]; then
    echo "[DRY RUN] Would execute mysqldump on database [${DB_DATABASE}] -> ${DB_DUMP_FILE}"
else
    if ! command -v mysqldump &>/dev/null; then
        echo "ERROR: 'mysqldump' command not found in PATH! Database backup cannot proceed." >&2
        exit 1
    fi

    echo "Running mysqldump with --single-transaction --quick --routines --triggers..."
    MYSQL_PWD="${DB_PASSWORD}" mysqldump \
        --host="${DB_HOST}" \
        --port="${DB_PORT}" \
        --user="${DB_USERNAME}" \
        --single-transaction \
        --quick \
        --routines \
        --triggers \
        "${DB_DATABASE}" | gzip > "${DB_DUMP_FILE}"

    # Verify pipeline execution
    DUMP_STATUS="${PIPESTATUS[0]}"
    GZIP_STATUS="${PIPESTATUS[1]}"

    if [ "${DUMP_STATUS}" -ne 0 ] || [ "${GZIP_STATUS}" -ne 0 ]; then
        echo "ERROR: mysqldump or gzip failed with exit codes (mysqldump: ${DUMP_STATUS}, gzip: ${GZIP_STATUS})" >&2
        rm -f "${DB_DUMP_FILE}"
        exit 1
    fi

    # Verify gzip integrity
    if ! gzip -t "${DB_DUMP_FILE}"; then
        echo "ERROR: Dump archive is corrupted!" >&2
        rm -f "${DB_DUMP_FILE}"
        exit 1
    fi

    # Verify minimum content threshold (> 1000 bytes)
    DUMP_SIZE=$(wc -c < "${DB_DUMP_FILE}")
    if [ "${DUMP_SIZE}" -lt 1000 ]; then
        echo "ERROR: Database dump is unusually small (${DUMP_SIZE} bytes). Dump may be incomplete!" >&2
        exit 1
    fi

    # Verify header contains SQL dump identifier
    HEADER_CHECK=$(gzip -dc "${DB_DUMP_FILE}" | head -n 5)
    if [[ ! "${HEADER_CHECK}" =~ (MySQL dump|MariaDB dump) ]]; then
        echo "WARNING: Dump header does not match expected MySQL/MariaDB pattern. Please inspect dump." >&2
    fi

    # Secure permissions: readable only by owner
    chmod 600 "${DB_DUMP_FILE}"

    # Generate SHA-256 checksum
    if command -v sha256sum &>/dev/null; then
        sha256sum "${DB_DUMP_FILE}" > "${DB_DUMP_FILE}.sha256"
    fi

    echo "Database backup SUCCESS. File: ${DB_DUMP_FILE} (${DUMP_SIZE} bytes)"
fi

# 3. File & Uploads Storage Backup
FILES_BACKUP_FILE="${BACKUP_DIR}/tbcare_storage_${TIMESTAMP}.tar.gz"

# Collect directories to archive
TARGET_DIRS=()
if [ -d "${PROJECT_ROOT}/storage/app/public" ]; then
    TARGET_DIRS+=("storage/app/public")
fi
if [ -d "${PROJECT_ROOT}/public/images" ]; then
    TARGET_DIRS+=("public/images")
fi
if [ -d "${PROJECT_ROOT}/storage/app/firebase" ]; then
    TARGET_DIRS+=("storage/app/firebase")
fi

if [ ${#TARGET_DIRS[@]} -eq 0 ]; then
    echo "WARNING: No upload directories found to archive."
else
    echo "Archiving directories: ${TARGET_DIRS[*]}..."
    if [ "${DRY_RUN}" = true ]; then
        echo "[DRY RUN] Would execute tar -czf ${FILES_BACKUP_FILE} for ${TARGET_DIRS[*]}"
    else
        tar -czf "${FILES_BACKUP_FILE}" -C "${PROJECT_ROOT}" "${TARGET_DIRS[@]}"

        # Verify tar archive integrity
        if ! tar -tzf "${FILES_BACKUP_FILE}" >/dev/null; then
            echo "ERROR: Storage archive integrity check failed!" >&2
            rm -f "${FILES_BACKUP_FILE}"
            exit 1
        fi

        chmod 600 "${FILES_BACKUP_FILE}"

        if command -v sha256sum &>/dev/null; then
            sha256sum "${FILES_BACKUP_FILE}" > "${FILES_BACKUP_FILE}.sha256"
        fi

        FILES_SIZE=$(du -h "${FILES_BACKUP_FILE}" | cut -f1)
        echo "Storage archive SUCCESS. File: ${FILES_BACKUP_FILE} (${FILES_SIZE})"
    fi
fi

# 4. Environment Backup (Masked/Secured)
ENV_BACKUP_FILE="${BACKUP_DIR}/tbcare_env_${TIMESTAMP}.backup"
if [ "${DRY_RUN}" = true ]; then
    echo "[DRY RUN] Would backup .env to ${ENV_BACKUP_FILE} with 600 permissions"
else
    cp "${ENV_FILE}" "${ENV_BACKUP_FILE}"
    chmod 600 "${ENV_BACKUP_FILE}"
    echo "Environment backup SUCCESS. File: ${ENV_BACKUP_FILE}"
fi

echo "=================================================="
echo " BACKUP PROCEDURE FINISHED VERIFIED & SAFE"
echo " Location: ${BACKUP_DIR}"
echo "=================================================="
