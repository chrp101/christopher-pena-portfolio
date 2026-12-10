# Project Packaging & Versioning Rules

- All packaged WordPress theme archives in `dist/` MUST include the version number in the filename: `christopher-pena-wp-theme-v<version>.zip` (for example, `christopher-pena-wp-theme-v1.2.0.zip`).
- `scripts/package-theme.ps1` reads `Version:` automatically from `wp-theme/christopher-pena/style.css` so the `.zip` filename always matches the active theme version.
