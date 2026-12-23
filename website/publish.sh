#!/bin/sh
# Build the project website and push it to the gh-pages branch.
set -e
cd "$(dirname "$0")/.."
work=$(mktemp -d)
trap 'rm -rf "$work"; git worktree prune' EXIT

git fetch -q origin gh-pages
git worktree add -q --detach "$work/pages" origin/gh-pages
php website/build.php "$work/site"
git -C "$work/pages" rm -rqf .
cp -R "$work/site/." "$work/pages/"
git -C "$work/pages" add -A
git -C "$work/pages" diff --cached --quiet && { echo "Nothing changed."; exit 0; }
git -C "$work/pages" commit -qm "Publish website from $(git rev-parse --short HEAD)"
git -C "$work/pages" push -q origin HEAD:gh-pages
echo "Published."
