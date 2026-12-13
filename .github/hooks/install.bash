#!/usr/bin/env bash
set -euo pipefail
if [ -d .git/hooks ]; then
  echo "Installing Git hooks..."
  cp -f .github/hooks/pre-commit .git/hooks/
  chmod +x .git/hooks/pre-commit
else
  echo "Cannot install Git hooks, init repository first"
fi
