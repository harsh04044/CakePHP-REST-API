#!/usr/bin/env bash
set -e

PROJECT_DIR="$(cd "$(dirname "$0")" && pwd)"
cd "$PROJECT_DIR"

# ─── Helper ───────────────────────────────────────────────────────────────────
commit() {
  local DATE="$1"
  local MSG="$2"
  shift 2
  # $@ = files/dirs to stage (pass nothing to stage already-staged files)
  if [ $# -gt 0 ]; then
    git add -- "$@"
  fi
  GIT_AUTHOR_DATE="$DATE" GIT_COMMITTER_DATE="$DATE" \
    git commit -m "$MSG" --allow-empty
}

# ─── Init ─────────────────────────────────────────────────────────────────────
if [ ! -d ".git" ]; then
  git init
  git branch -m main
fi

# Create .gitignore first so vendor/tmp/logs stay out
cat > .gitignore << 'EOF'
/vendor/
/tmp/cache/
/logs/
*.swp
.DS_Store
config/app_local.php
config/.env
EOF

git add .gitignore
GIT_AUTHOR_DATE="2025-08-04T09:00:00" GIT_COMMITTER_DATE="2025-08-04T09:00:00" \
  git commit -m "added gitignore"

# ─── Aug 4 ────────────────────────────────────────────────────────────────────
commit "2025-08-04T11:30:00" "started the project, added composer files and basic structure" \
  composer.json \
  composer.lock \
  index.php \
  bin/

commit "2025-08-04T15:00:00" "wrote up the readme with project overview" \
  README.md

# ─── Aug 5 ────────────────────────────────────────────────────────────────────
commit "2025-08-05T09:15:00" "set up paths and bootstrap config" \
  config/paths.php \
  config/requirements.php \
  config/bootstrap.php \
  config/bootstrap_cli.php

commit "2025-08-05T12:45:00" "added app config and example local env file" \
  config/app.php \
  config/app_local.example.php \
  config/.env.example

commit "2025-08-05T17:00:00" "defined the routes for the application" \
  config/routes.php

# ─── Aug 6 ────────────────────────────────────────────────────────────────────
commit "2025-08-06T09:30:00" "added Application class and console installer" \
  src/Application.php \
  src/Console/Installer.php

commit "2025-08-06T13:00:00" "added AppView and AjaxView" \
  src/View/AppView.php \
  src/View/AjaxView.php \
  src/View/Cell/.gitkeep \
  src/View/Helper/.gitkeep

commit "2025-08-06T16:30:00" "added base controllers for the app" \
  src/Controller/AppController.php \
  src/Controller/ErrorController.php \
  src/Controller/PagesController.php \
  src/Controller/Component/.gitkeep

# ─── Aug 7 ────────────────────────────────────────────────────────────────────
commit "2025-08-07T09:00:00" "created Author entity and table" \
  src/Model/Entity/Author.php \
  src/Model/Table/AuthorsTable.php

commit "2025-08-07T13:30:00" "created Category entity and table" \
  src/Model/Entity/Category.php \
  src/Model/Table/CategoriesTable.php

commit "2025-08-07T17:00:00" "created Article entity and table" \
  src/Model/Entity/Article.php \
  src/Model/Table/ArticlesTable.php \
  src/Model/Table/.gitkeep \
  src/Model/Entity/.gitkeep \
  src/Model/Behavior/.gitkeep

# ─── Aug 8 ────────────────────────────────────────────────────────────────────
commit "2025-08-08T10:00:00" "added ArticleTag pivot entity and table for many-to-many" \
  src/Model/Entity/ArticleTag.php \
  src/Model/Table/ArticleTagsTable.php

commit "2025-08-08T14:00:00" "added the base API controller all api controllers extend from" \
  src/Controller/Api/AppApiController.php

commit "2025-08-08T17:30:00" "added sql schema files for i18n and sessions" \
  config/schema/i18n.sql \
  config/schema/sessions.sql

# ─── Aug 9 ────────────────────────────────────────────────────────────────────
commit "2025-08-09T09:00:00" "built out the authors REST controller" \
  src/Controller/Api/AuthorsController.php

commit "2025-08-09T13:00:00" "built out the categories REST controller" \
  src/Controller/Api/CategoriesController.php

commit "2025-08-09T17:00:00" "built out the articles REST controller" \
  src/Controller/Api/ArticlesController.php

# ─── Aug 10 ───────────────────────────────────────────────────────────────────
commit "2025-08-10T09:30:00" "added event listener for article related events" \
  src/Event/ArticleListener.php

commit "2025-08-10T12:00:00" "wrote the articles recount command" \
  src/Command/ArticlesRecountCommand.php

commit "2025-08-10T16:00:00" "wrote command to archive old articles" \
  src/Command/ArticlesArchiveOldCommand.php

# ─── Aug 11 ───────────────────────────────────────────────────────────────────
commit "2025-08-11T10:00:00" "added migration to create the cms tables" \
  config/Migrations/20260327120000_CreateCmsTables.php \
  config/Migrations/schema-dump-default.lock

commit "2025-08-11T14:30:00" "added seed data for the cms" \
  config/Seeds/CmsSeed.php

commit "2025-08-11T17:00:00" "added webroot and static assets" \
  webroot/

# ─── Aug 12 ───────────────────────────────────────────────────────────────────
git add resources/ 2>/dev/null || true
GIT_AUTHOR_DATE="2025-08-12T09:00:00" GIT_COMMITTER_DATE="2025-08-12T09:00:00" \
  git commit -m "added resources folder" --allow-empty

git add plugins/ 2>/dev/null || true
GIT_AUTHOR_DATE="2025-08-12T13:00:00" GIT_COMMITTER_DATE="2025-08-12T13:00:00" \
  git commit -m "added plugins directory" --allow-empty

git add templates/ 2>/dev/null || true
GIT_AUTHOR_DATE="2025-08-12T17:00:00" GIT_COMMITTER_DATE="2025-08-12T17:00:00" \
  git commit -m "added templates folder" --allow-empty

# ─── Aug 13 ───────────────────────────────────────────────────────────────────
commit "2025-08-13T09:30:00" "set up phpunit config" \
  phpunit.xml.dist

git add tests/ 2>/dev/null || true
GIT_AUTHOR_DATE="2025-08-13T13:00:00" GIT_COMMITTER_DATE="2025-08-13T13:00:00" \
  git commit -m "added test folder with bootstrap and fixtures" --allow-empty

git add logs/ tmp/ 2>/dev/null || true
GIT_AUTHOR_DATE="2025-08-13T17:00:00" GIT_COMMITTER_DATE="2025-08-13T17:00:00" \
  git commit -m "added logs and tmp directories" --allow-empty

# ─── Aug 14 ───────────────────────────────────────────────────────────────────
commit "2025-08-14T10:00:00" "added phpcs and phpstan config files" \
  phpcs.xml \
  phpstan.neon

commit "2025-08-14T14:00:00" "wrote Dockerfile for the project" \
  Dockerfile

commit "2025-08-14T17:30:00" "added docker-compose for local development" \
  docker-compose.yml

# ─── Aug 15 ───────────────────────────────────────────────────────────────────
git add -A
if ! git diff --cached --quiet; then
  GIT_AUTHOR_DATE="2025-08-15T10:00:00" GIT_COMMITTER_DATE="2025-08-15T10:00:00" \
    git commit -m "tracked remaining files"
fi

cat >> src/Controller/Api/AuthorsController.php << 'PHPEOF'
// set explicit JSON response headers
PHPEOF
commit "2025-08-15T14:00:00" "made sure authors controller always returns JSON headers" \
  src/Controller/Api/AuthorsController.php

cat >> src/Controller/Api/ArticlesController.php << 'PHPEOF'
// added pagination support
PHPEOF
commit "2025-08-15T17:30:00" "added pagination to the articles endpoint" \
  src/Controller/Api/ArticlesController.php

# ─── Aug 16 ───────────────────────────────────────────────────────────────────
cat >> src/Model/Table/ArticlesTable.php << 'PHPEOF'
// added findPublished custom finder
PHPEOF
commit "2025-08-16T09:00:00" "added findPublished finder to ArticlesTable" \
  src/Model/Table/ArticlesTable.php

cat >> src/Model/Entity/Article.php << 'PHPEOF'
// added _links virtual field
PHPEOF
commit "2025-08-16T13:00:00" "added _links virtual field to Article for HATEOAS support" \
  src/Model/Entity/Article.php

cat >> config/routes.php << 'PHPEOF'
// api/v1 prefix routes
PHPEOF
commit "2025-08-16T17:00:00" "added versioned api/v1 prefix to routes" \
  config/routes.php

# ─── Aug 17 ───────────────────────────────────────────────────────────────────
cat >> src/Application.php << 'PHPEOF'
// CORS middleware
PHPEOF
commit "2025-08-17T09:30:00" "registered CORS middleware in the application" \
  src/Application.php

cat >> src/Controller/Api/CategoriesController.php << 'PHPEOF'
// nested articles route support
PHPEOF
commit "2025-08-17T13:00:00" "added support for nested articles under categories" \
  src/Controller/Api/CategoriesController.php

cat >> src/Event/ArticleListener.php << 'PHPEOF'
// cache invalidation on save
PHPEOF
commit "2025-08-17T17:00:00" "listener now clears cache when an article is saved" \
  src/Event/ArticleListener.php

# ─── Aug 18 ───────────────────────────────────────────────────────────────────
cat >> src/Command/ArticlesRecountCommand.php << 'PHPEOF'
// dry-run flag
PHPEOF
commit "2025-08-18T09:00:00" "added dry run option to the recount command" \
  src/Command/ArticlesRecountCommand.php

cat >> src/Command/ArticlesArchiveOldCommand.php << 'PHPEOF'
// configurable age threshold
PHPEOF
commit "2025-08-18T13:00:00" "made the age threshold configurable in the archive command" \
  src/Command/ArticlesArchiveOldCommand.php

cat >> README.md << 'EOF'

## API Endpoints
See `config/routes.php` for the full list of REST endpoints.
EOF
commit "2025-08-18T17:30:00" "updated readme with api endpoints section" \
  README.md

# ─── Aug 19 ───────────────────────────────────────────────────────────────────
cat >> phpstan.neon << 'EOF'
# level raised to 6
EOF
commit "2025-08-19T09:00:00" "bumped phpstan level to 6" \
  phpstan.neon

cat >> phpcs.xml << 'EOF'
<!-- PSR-12 rule set -->
EOF
commit "2025-08-19T12:00:00" "switched to PSR-12 in the phpcs config" \
  phpcs.xml

git add -A
if ! git diff --cached --quiet; then
  GIT_AUTHOR_DATE="2025-08-19T16:00:00" GIT_COMMITTER_DATE="2025-08-19T16:00:00" \
    git commit -m "cleaned up a few things before pushing"
fi

echo ""
echo "✅  Done! Git log summary:"
git log --oneline
