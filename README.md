# Learning Management System

Explore an academic workflow from four perspectives without registering or sharing a password. This repository contains the interactive public portfolio edition. It runs on PHP and MySQL or MariaDB, with server-rendered pages and a small amount of JavaScript.

## Try the guided tour

Choose **Start guided tour**. Meet the administrator, the department head, the teacher and the student. Submit a test as Anya Das, then open the teacher's analytics to see how the score changes.

For a complete workflow of your own, use **Explore Demo**.

1. As Admin, scroll to **Manage Faculty** and choose **Create department / Appoint HOD**.
2. Follow the shortcut to that HOD. Add a teacher. Select the same teacher in both fields when creating a class, or choose **Assign teacher to class** for an existing class. The mentor can also be its subject teacher.
3. As the mentor, enroll a student by name or paste a one-column CSV with a `name` header. The system generates an ID for each student.
4. Share a sample assignment or study notes. Under Tests, create a draft, enter four choices and the correct answer, and publish.
5. Switch to the new student. Submit the assignment and attempt the test. If results are delayed, switch to the teacher to release them.
6. Return feedback, review individual submissions and compare the question-level results.

Open the account menu in the dashboard header and choose **Switch role**. Use **View as** for a specific account or **All roles** to revisit the role picker. **Reset demo** replaces just your practice data. **Exit** discards it. Use fictional information only.

The HOD and teacher dashboards include **Backup & deletion**. These are browser-only examples with fixed sample text. They never read uploaded files, create archives or delete records. The separate **Reset demo** and **Exit** controls affect your own temporary workspace.

## Architecture

- `public_html` contains the only public entry points, styles, scripts, book logo and local Font Awesome Free assets. The original license files are included in each version directory under assets/roles.
- `private/demo-src` contains request handling, server-side permissions, fictional data, scoring and views. Copy its sample configuration into `private/config.php` locally. Keep the populated file private.
- `schema.sql` creates two InnoDB tables. A visitor has one temporary JSON workspace. Session cookies hold a PHP session ID. The workspace identifier stays server-side. Each request resolves the active actor and permitted classes on the server. Prepared queries and row locks serialize writes.
- Each new demo starts with one administrator, one HOD, one teacher, two students and a single class. One test, one attempt, one assignment and one set of notes demonstrate the workflow.
- Timed single-answer tests allow one to three attempts. Each correct answer earns one point. The analytics pass threshold is 50%. A student can review results after immediate or manual release.
- The practice inbox simulates OTP and recovery with short-lived, single-use values. The code expires in two minutes, three errors lock verification for 15 minutes and messages have a 30-second cooldown. The reset link expires after 15 minutes. Changes affect a fictional account only.
- No staff data, real mail delivery, private uploads or administrator credentials are distributed. This demo uses text coursework and safe sample content. The legacy staff application remains separate.

## Local setup

Use PHP 8.1 or newer with PDO MySQL, mbstring, sessions and JSON, and MySQL or MariaDB with InnoDB. Prefer an actively supported PHP version for hosting.

1. Import `schema.sql` into an empty test database. Give the app user SELECT, INSERT, UPDATE and DELETE access to these two tables.
2. Copy `private/demo-src/config.example.php` to `private/config.php`. Set the DSN, user and password. Generate a random 64-character secret with a password manager. Use a different value in each environment.
3. For loopback development only set `https` to false and `app_url` to `http://127.0.0.1:8092`. Keep `staff` false.
4. Run `php -S 127.0.0.1:8092 -t public_html` from the repository root. Visit [the local demo](http://127.0.0.1:8092/).
5. Run `python3 tests/preview.py 8092` in another terminal. It creates isolated fictional workspaces and deletes them on success. Python is only used for testing.

See [Deployment](DEPLOYMENT.md) for hosting and [Verification](TESTING.md) for the release checklist.
