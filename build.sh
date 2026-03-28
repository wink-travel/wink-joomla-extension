#!/usr/bin/env bash
# =============================================================================
# build.sh — Packages the Wink Travel Joomla extension into installable ZIPs.
#
# Usage:
#   ./build.sh [version]
#
# Example:
#   ./build.sh 1.0.0
#
# Output:
#   dist/
#     plg_system_wink.zip
#     plg_content_wink.zip
#     com_wink.zip
#     pkg_wink-<version>.zip   ← install this via Joomla Extension Manager
# =============================================================================

set -euo pipefail

VERSION="${1:-1.0.0}"
DIST_DIR="dist"
TMP_DIR="${DIST_DIR}/tmp"

echo "Building Wink Travel Joomla extension v${VERSION}..."

# Clean previous build artifacts.
rm -rf "${DIST_DIR}"
mkdir -p "${DIST_DIR}" "${TMP_DIR}"

# ---------------------------------------------------------------------------
# 1. System plugin — plg_system_wink.zip
# ---------------------------------------------------------------------------
echo "  Packaging system plugin..."
PLG_SYS_TMP="${TMP_DIR}/plg_system_wink"
mkdir -p "${PLG_SYS_TMP}"
cp -r plugins/system/wink/. "${PLG_SYS_TMP}/"
(cd "${TMP_DIR}" && zip -rq "${OLDPWD}/${DIST_DIR}/plg_system_wink.zip" plg_system_wink)
rm -rf "${PLG_SYS_TMP}"

# ---------------------------------------------------------------------------
# 2. Content plugin — plg_content_wink.zip
# ---------------------------------------------------------------------------
echo "  Packaging content plugin..."
PLG_CNT_TMP="${TMP_DIR}/plg_content_wink"
mkdir -p "${PLG_CNT_TMP}"
cp -r plugins/content/wink/. "${PLG_CNT_TMP}/"
(cd "${TMP_DIR}" && zip -rq "${OLDPWD}/${DIST_DIR}/plg_content_wink.zip" plg_content_wink)
rm -rf "${PLG_CNT_TMP}"

# ---------------------------------------------------------------------------
# 3. Component — com_wink.zip
# ---------------------------------------------------------------------------
echo "  Packaging component..."
COM_TMP="${TMP_DIR}/com_wink"
mkdir -p "${COM_TMP}"
cp -r components/com_wink/. "${COM_TMP}/"
(cd "${TMP_DIR}" && zip -rq "${OLDPWD}/${DIST_DIR}/com_wink.zip" com_wink)
rm -rf "${COM_TMP}"

# ---------------------------------------------------------------------------
# 4. Package — pkg_wink-<version>.zip
#    Bundles the three ZIPs above plus the package manifest and language files.
# ---------------------------------------------------------------------------
echo "  Packaging main package..."
PKG_TMP="${TMP_DIR}/pkg_wink"
mkdir -p "${PKG_TMP}/packages" "${PKG_TMP}/language/en-GB"

# Copy package manifest and install script.
cp packages/pkg_wink/pkg_wink.xml "${PKG_TMP}/"
cp packages/pkg_wink/pkg_wink.php "${PKG_TMP}/"

# Copy package language files.
cp packages/pkg_wink/language/en-GB/pkg_wink.ini "${PKG_TMP}/language/en-GB/"

# Copy the individual extension ZIPs into the packages/ sub-directory.
cp "${DIST_DIR}/plg_system_wink.zip"  "${PKG_TMP}/packages/"
cp "${DIST_DIR}/plg_content_wink.zip" "${PKG_TMP}/packages/"
cp "${DIST_DIR}/com_wink.zip"         "${PKG_TMP}/packages/"

PACKAGE_ZIP="${DIST_DIR}/pkg_wink-${VERSION}.zip"
(cd "${TMP_DIR}" && zip -rq "${OLDPWD}/${PACKAGE_ZIP}" pkg_wink)
rm -rf "${PKG_TMP}"

# ---------------------------------------------------------------------------
# Cleanup temporary directory.
# ---------------------------------------------------------------------------
rm -rf "${TMP_DIR}"

echo ""
echo "Build complete!"
echo ""
echo "Installable package: ${PACKAGE_ZIP}"
echo ""
echo "Individual extension ZIPs (for standalone installation):"
echo "  ${DIST_DIR}/plg_system_wink.zip"
echo "  ${DIST_DIR}/plg_content_wink.zip"
echo "  ${DIST_DIR}/com_wink.zip"
