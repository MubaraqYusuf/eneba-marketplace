#!/usr/bin/env bash
# Sync the Laravel backend into a checked out Hugging Face Space repo.
# Usage: bash deploy/hf/sync.sh /path/to/space-repo
# Run it from the root of the eneba-marketplace repo.
set -euo pipefail

if [ $# -ne 1 ]; then
  echo "Usage: bash deploy/hf/sync.sh /path/to/space-repo"
  exit 1
fi

SPACE_DIR="$1"
REPO_ROOT="$(cd "$(dirname "$0")/../.." && pwd)"

if [ ! -d "$SPACE_DIR" ]; then
  echo "Space folder not found: $SPACE_DIR"
  exit 1
fi

# Copy the backend app files into the Space root.
# vendor is never copied, Composer installs it in the Docker build.
# .env is never copied, real values live in the Space settings as secrets.
if command -v rsync >/dev/null 2>&1; then
  rsync -a --exclude vendor --exclude .env "$REPO_ROOT/backend/" "$SPACE_DIR/"
else
  cp -a "$REPO_ROOT/backend/." "$SPACE_DIR/"
  rm -rf "$SPACE_DIR/vendor"
fi
rm -f "$SPACE_DIR/.env"

# The Space README carries the Hugging Face frontmatter, it wins over the
# backend README from the copy above.
cp "$REPO_ROOT/deploy/hf/README.md" "$SPACE_DIR/README.md"

echo "Synced backend into $SPACE_DIR"
echo "Next: set the secrets and variables in the Space settings, then commit and push the Space repo."
