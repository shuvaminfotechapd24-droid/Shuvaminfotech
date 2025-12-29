# GitHub Setup Guide for IPTV Player

## Step 1: Install Git (if not already installed)

Download Git from: https://git-scm.com/download/win

## Step 2: Initialize Git Repository

Open PowerShell or Command Prompt in your project directory and run:

```bash
cd c:\xampp\htdocs\github
git init
```

## Step 3: Configure Git (First time only)

```bash
git config --global user.name "Your Name"
git config --global user.email "your.email@example.com"
```

## Step 4: Create a GitHub Repository

1. Go to https://github.com and sign in (or create an account)
2. Click the "+" icon in the top right → "New repository"
3. Name it (e.g., "iptv-player")
4. **Don't** initialize with README, .gitignore, or license (we already have files)
5. Click "Create repository"

## Step 5: Connect Local Repository to GitHub

After creating the repository on GitHub, you'll see commands. Run these in your project directory:

```bash
# Add all files to git
git add .

# Create your first commit
git commit -m "Initial commit: IPTV Player project"

# Add GitHub as remote (replace YOUR_USERNAME with your GitHub username)
git remote add origin https://github.com/YOUR_USERNAME/iptv-player.git

# Push to GitHub
git branch -M main
git push -u origin main
```

## Common Git Commands

### Daily Workflow

```bash
# Check status of your files
git status

# Add specific file
git add filename.php

# Add all changed files
git add .

# Commit changes
git commit -m "Description of what you changed"

# Push to GitHub
git push

# Pull latest changes from GitHub
git pull
```

### Viewing Changes

```bash
# See what files changed
git status

# See detailed changes
git diff

# View commit history
git log
```

### Branching (Advanced)

```bash
# Create a new branch
git checkout -b feature-name

# Switch branches
git checkout main

# Merge branch
git merge feature-name
```

## Troubleshooting

### If you get authentication errors:
- Use GitHub Personal Access Token instead of password
- Generate token: GitHub → Settings → Developer settings → Personal access tokens → Generate new token
- Use token as password when pushing

### If files are too large:
- Check `.gitignore` file
- Large files should not be committed

### Undo changes:
```bash
# Unstage files
git reset

# Discard changes to a file
git checkout -- filename.php
```

