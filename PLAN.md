# PLAN.md - Group 8 Task Distribution Plan

Project: Book Management System (Git and GitHub team lab)
Repository: book-management-group8

## Task Distribution Plan

| Member name | Role | Assigned tasks / features | Branch name(s) | Target date |
|---|---|---|---|---|
| Nathaniel E. Gana | Project Lead / Repo Maintainer | Repo setup, PLAN.md, Issues, Projects board, merging PRs, Categories (add / list) | `feature/categories` | --- |
| Cyrus Ken D. Orillenedo | Database Engineer | `database/init.sql` (tables + seed data), `src/config/db.php`, Add book | `feature/database`, `feature/add-book` | --- |
| Crystller B. Ortiz | Backend Developer | List books, Search / filter, Edit book | `feature/list-books`, `feature/search-filter`, `feature/edit-book` | --- |
| Rhyvac Lawrence B. Hassan | Frontend / UI Developer | Layout, forms, tables, CSS, form validation | `feature/ui-layout`, `feature/form-validation` | --- |
| John Isidore S. Granada | DevOps / Docker Engineer | Dockerfile, docker-compose.yml, `.env.example`, one-command startup | `feature/docker-setup` | --- |
| Mikaela Denisse J. Del Rosario | QA / Documentation | Delete book (with confirmation), testing, bug Issues, README | `feature/delete-book`, `docs/readme` | --- |

Every member owns at least one feature and writes code that gets merged.


## Team agreements

- **Branch naming:** `feature/<short-name>`, `fix/<short-name>`, `docs/<short-name>` (example: `feature/add-book`).
- **Commit messages:** short and verb-first (example: `Add search by author on book list`). Every member makes at least 5 meaningful commits under their own GitHub account.
- **Pull Requests:** write `Closes #<issue-number>` in the description and add a screenshot when the change is visible.
- **Review rule:** every Pull Request needs at least 1 approval from another member before merging. The reviewer leaves at least one comment on the code.
- **Review rotation:** Gana reviews Del Rosario, Del Rosario reviews Ortiz, Ortiz reviews Hassan, Hassan reviews Cyrus, Cyrus reviews Granada, Granada reviews Gana.
- **No one pushes directly to `main`.** Only the Project Lead merges, using the normal "Merge pull request" button.
- **Projects board:** move your card To Do, In Progress, In Review, Done as you work.
- **Passwords:** never commit `.env` or real passwords. Only `.env.example` is committed.
- **Communication:** group chat, plus a short check-in before each lab session.


## Who Reviews and Merges PRs

| Author | Reviewer | Merged by |
|---|---|---|
| Gana | Granada | Gana |
| Del Rosario | Gana | Gana |
| Ortiz | Del Rosario | Gana |
| Hassan | Ortiz | Gana |
| Orillenedo | Hassan | Gana |
| Granada | Orillenedo | Gana |


## Tasks (one GitHub Issue each)

| # | Issue title | Assignee |
|---|---|---|
| 1 | Set up repository, collaborators and branch protection | Gana |
| 2 | Write PLAN.md and create the Projects board | Gana |
| 3 | Categories: add and list | Gana |
| 4 | Database: init.sql with categories and books tables + sample data | Cyrus |
| 5 | Database connection: config/db.php | Cyrus |
| 6 | Add book: form and insert query | Cyrus |
| 7 | List books: table of all books | Ortiz |
| 8 | Search by title/author and filter by category | Ortiz |
| 9 | Edit book | Ortiz |
| 10 | Layout, forms and CSS | Hassan |
| 11 | Form validation (client side) | Hassan |
| 12 | Docker: Dockerfile, docker-compose.yml, .env.example | Granada |
| 13 | Check that one command runs the app on another machine | Granada |
| 14 | Delete book with confirmation prompt | Del Rosario |
| 15 | Test every feature and file bug Issues | Del Rosario |
| 16 | README: description, setup, screenshots, members, Merge Conflict Log | Del Rosario |
| 17 | Merge conflict exercise and screenshots | Hassan + Gana |
