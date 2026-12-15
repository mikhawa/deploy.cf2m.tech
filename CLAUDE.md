# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project status

This repo is at the very beginning. It holds only `README.md` and `.gitignore`. It has no Dockerfiles, compose file, PHP code or `public/` folder yet, so it has no build, lint or test commands. Update this file once they exist.

## Purpose (from README, written in French)

This is a sandbox for testing Docker deployment, for the `deploy.cf2m.tech` domain.

- **Dev mode:** two Docker images, one for **PHP 8.5** (PHP-FPM) and one for **nginx**. They serve files from the `public/` folder at the repo root, so nginx's document root is `public/`.
- **Prod mode:** the same images are used to test deployment from GitHub to a VPS running **Dokploy** (the README spells it "Dockploy").

Keep the dev and prod setups on the same images. The point of the project is to check that what runs locally is what gets deployed.

## Conventions

- The README is written in French. Commit messages so far are short and in English.
- Branches are named `feature/NN-description` (for example `feature/01-create-claude-init`), and PRs target `main`.
- The developer uses JetBrains PhpStorm (`.idea/` is gitignored) on WSL2. Watch line endings: the working copies of `README.md` and `.gitignore` have been converted to CRLF, while the committed versions use LF, so git shows every line as changed. Write new files with LF endings, especially shell scripts, Dockerfiles and nginx configs that run in Linux containers.
