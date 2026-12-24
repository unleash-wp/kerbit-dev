#!/bin/bash
# WordPress coding standards. Set PHPCS when phpcs is not in your PATH.
exec "${PHPCS:-phpcs}" -q --standard=phpcs.xml "$@"
