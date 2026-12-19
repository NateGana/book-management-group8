# Book Management System

**Group 8** - Repository: `book-management-group8`

## Project Description

A small web app for a librarian or admin to keep a record of books: add, view, search, update and delete them, and manage categories. It is built with PHP, MySQL and Docker as a Git and GitHub teamwork lab.

## Tech Stack

- PHP 8 (Apache)
- MySQL 8
- Docker and Docker Compose
- Git and GitHub (Issues, Projects, Pull Requests)

## Team Members and Roles

| Member | Role |
|---|---|
| Nathaniel E. Gana | Project Lead / Repo Maintainer |
| Cyrus Ken D. Orillenedo | Database Engineer |
| Crystller B. Ortiz | Backend Developer |
| Rhyvac Lawrence B. Hassan | Frontend / UI Developer |
| John Isidore S. Granada | DevOps / Docker Engineer |
| Mikaela Denisse J. Del Rosario | QA / Documentation |

The full task list is in [PLAN.md](PLAN.md).

## How to Run

You need Git and Docker Desktop.

```
git clone https://github.com/NateGana/book-management-group8.git
cd book-management-group8
cp .env.example .env
docker compose up -d --build
```

On Windows Command Prompt, use `copy .env.example .env` instead of `cp`.

- App: http://localhost:8080
- phpMyAdmin: http://localhost:8081

The database host inside Docker is `db`, not `localhost`.

To stop everything: `docker compose down`.
To reset the database (re-runs `database/init.sql`): `docker compose down -v` and then `docker compose up -d --build`.

If port 8080 or 8081 is already in use, stop the other containers first.

## Folder Structure

```
book-management-group8/
├── docker-compose.yml
├── Dockerfile
├── .env.example
├── .gitignore
├── PLAN.md
├── README.md
├── database/
│   └── init.sql
└── src/
    ├── config/db.php
    ├── books/        (add, list, edit, delete)
    ├── categories/
    ├── assets/       (css, js)
    └── index.php
```

## Features

- [ ] Add book
- [ ] List books
- [ ] Search / filter
- [ ] Edit book
- [ ] Delete book (with confirmation)
- [ ] Categories (add / list)
- [ ] Docker setup

## Git Workflow

1. Pick an Issue and move its card to In Progress.
2. `git checkout main`, `git pull origin main`, then `git checkout -b feature/<short-name>`.
3. Commit small changes often and push your branch.
4. Open a Pull Request into `main` with `Closes #<issue-number>`.
5. A teammate reviews it and leaves at least one comment, then approves.
6. The Project Lead merges it. No one pushes directly to `main`.

## Screenshots

TODO (Granada): add screenshots of every feature once they work.

## Merge Conflict Log

TODO (Hassan and Gana): describe the merge conflict exercise and add screenshots of the conflict and its resolution.
