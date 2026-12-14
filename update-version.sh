#!/usr/bin/env bash
set -euo pipefail

# ==============================================================================
# AP Checkout - Version Update, Git Tag & Release Script (Bash / Linux / macOS)
# Usage:
#   ./update-version.sh [patch|minor|major|X.Y.Z] [--push]
# ==============================================================================

SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
cd "$SCRIPT_DIR"

if ! command -v git >/dev/null 2>&1; then
  echo "[ERROR] git is not installed." >&2
  exit 1
fi

if [[ ! -f VERSION ]]; then
  echo "1.0.0" > VERSION
fi

CURRENT_VER="$(tr -d '[:space:]' < VERSION)"
[[ -z "$CURRENT_VER" ]] && CURRENT_VER="1.0.0"

IFS='.' read -r MAJOR MINOR PATCH <<< "$CURRENT_VER"

BUMP_ARG=""
PUSH_FLAG="false"

for arg in "$@"; do
  if [[ "$arg" == "--push" ]]; then
    PUSH_FLAG="true"
  elif [[ -z "$BUMP_ARG" ]]; then
    BUMP_ARG="$arg"
  fi
done

echo "========================================================"
echo " AP Checkout - Release & Version Manager"
echo " Current Version: v${CURRENT_VER}"
echo "========================================================"

if [[ -z "$BUMP_ARG" ]]; then
  echo "Select version bump:"
  echo "  [1] Patch (bug fixes)    -> ${MAJOR}.${MINOR}.$((PATCH + 1))"
  echo "  [2] Minor (new features) -> ${MAJOR}.$((MINOR + 1)).0"
  echo "  [3] Major (breaking)     -> $((MAJOR + 1)).0.0"
  echo "  [4] Custom (enter X.Y.Z)"
  read -rp "Enter choice [1-4]: " CHOICE
  case "$CHOICE" in
    1) BUMP_ARG="patch" ;;
    2) BUMP_ARG="minor" ;;
    3) BUMP_ARG="major" ;;
    4) read -rp "Enter custom version (e.g. 1.2.0): " BUMP_ARG ;;
    *) echo "[ERROR] Invalid selection." >&2; exit 1 ;;
  esac
fi

case "$BUMP_ARG" in
  patch) NEW_VER="${MAJOR}.${MINOR}.$((PATCH + 1))" ;;
  minor) NEW_VER="${MAJOR}.$((MINOR + 1)).0" ;;
  major) NEW_VER="$((MAJOR + 1)).0.0" ;;
  *) NEW_VER="${BUMP_ARG#v}" ;;
esac

if [[ ! "$NEW_VER" =~ ^[0-9]+\.[0-9]+\.[0-9]+$ ]]; then
  echo "[ERROR] Invalid semantic version: '${NEW_VER}'. Expected X.Y.Z" >&2
  exit 1
fi

if git rev-parse -q --verify "refs/tags/v${NEW_VER}" >/dev/null 2>&1; then
  echo "[ERROR] Git tag v${NEW_VER} already exists!" >&2
  exit 1
fi

if [[ -n "$(git status --porcelain)" ]]; then
  echo "[ERROR] Working tree has uncommitted changes. Please commit or stash them first." >&2
  git status --short
  exit 1
fi

TODAY="$(date +%Y-%m-%d)"
PREV_TAG="$(git describe --tags --abbrev=0 2>/dev/null || true)"

mkdir -p releases
REL_NOTES="releases/RELEASE-v${NEW_VER}.md"
REL_ZIP="releases/ap-checkout-v${NEW_VER}.zip"

{
  echo "## [v${NEW_VER}] - ${TODAY}"
  echo ""
  echo "### Changes"
  if [[ -n "$PREV_TAG" ]]; then
    CHANGES="$(git log "${PREV_TAG}..HEAD" --pretty=format:"- %s (%h)")"
    if [[ -n "$CHANGES" ]]; then
      echo "$CHANGES"
    else
      echo "- Version bump and release maintenance"
    fi
  else
    git log -n 20 --pretty=format:"- %s (%h)"
  fi
  echo ""
} > "$REL_NOTES"

if [[ -f CHANGELOG.md ]]; then
  TMP_CL="$(mktemp)"
  awk -v notes_file="$REL_NOTES" '
    BEGIN {
      inserted = 0
      while ((getline line < notes_file) > 0) {
        notes = notes line "\n"
      }
      close(notes_file)
    }
    /^## \[/ && !inserted {
      printf "%s\n", notes
      inserted = 1
    }
    { print }
    END {
      if (!inserted) {
        printf "\n%s", notes
      }
    }
  ' CHANGELOG.md > "$TMP_CL"
  mv "$TMP_CL" CHANGELOG.md
else
  {
    echo "# Changelog"
    echo ""
    cat "$REL_NOTES"
  } > CHANGELOG.md
fi

echo "$NEW_VER" > VERSION

git add VERSION CHANGELOG.md
git commit -m "chore(release): bump version to v${NEW_VER}"
git tag -a "v${NEW_VER}" -F "$REL_NOTES"
git archive --format=zip --output="$REL_ZIP" "v${NEW_VER}"

echo ""
echo "[OK] Created commit and annotated tag v${NEW_VER}"
echo "[OK] Updated VERSION and CHANGELOG.md"
echo "[OK] Release notes: ${REL_NOTES}"
echo "[OK] Release archive: ${REL_ZIP}"

if [[ "$PUSH_FLAG" != "true" ]]; then
  read -rp "Push branch and tag v${NEW_VER} to origin? [y/N]: " DO_PUSH
  [[ "$DO_PUSH" =~ ^[Yy]$ ]] && PUSH_FLAG="true"
fi

if [[ "$PUSH_FLAG" == "true" ]]; then
  CURRENT_BRANCH="$(git rev-parse --abbrev-ref HEAD)"
  git push origin "$CURRENT_BRANCH" --follow-tags
  if command -v gh >/dev/null 2>&1; then
    gh release create "v${NEW_VER}" "$REL_ZIP" \
      --title "AP Checkout v${NEW_VER}" \
      --notes-file "$REL_NOTES"
  else
    echo "[INFO] GitHub CLI (gh) not found. Tag pushed; create GitHub Release from v${NEW_VER} on GitHub or install gh."
  fi
fi
