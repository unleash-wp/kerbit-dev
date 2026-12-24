#!/bin/bash
# Builds ../kerbit-dev.zip from the last commit. .gitattributes names what stays out.
set -e
cd "$(dirname "$0")/.."
npm run --silent build
if [ -n "$(git status --porcelain)" ]; then
	echo 'Commit your changes first. The ZIP is made from the last commit.'
	exit 1
fi
git archive --format=zip --prefix=kerbit-dev/ --output=../kerbit-dev.zip HEAD -- . ':!.claude'
for file in LICENSE.md licenses/GPL-2.0.txt THIRD-PARTY.md; do
	unzip -Z1 ../kerbit-dev.zip | grep -x "kerbit-dev/$file" >/dev/null || { echo "$file is missing in the ZIP."; exit 1; }
done
echo "Built $(cd .. && pwd)/kerbit-dev.zip"
