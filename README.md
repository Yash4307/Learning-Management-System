# Learning Management System

**[Open the live demo](https://campuslms.whf.bz/)** · **[Choose a role](https://campuslms.whf.bz/demo.php?p=roles)** · [Team repository](https://github.com/Yash4307/Learning-Management-System)

Four teammates built the original LMS during an internship. This portfolio edition lets visitors explore the workflow with fictional records. No sign-up, email or password is needed. Use **Explore Demo → Explore as Admin** to start at the **Faculty Management** dashboard, or choose HOD, Teacher or Student directly. Use the account menu to switch roles without losing your work.

| What you want to do | Where to start |
| --- | --- |
| View the hosted site | [Open the demo](https://campuslms.whf.bz/) in a browser. No installation is needed. |
| Run the ZIP on Windows | [Set up XAMPP and VS Code](#run-locally-on-windows) |
| Save the project to your GitHub account | [Fork the team repository or publish the ZIP](#put-the-project-on-your-github-account) |
| Walk through all four roles | [Try the guided tour](#try-the-guided-tour) |

If you are reading this from a ZIP, extract it first. In VS Code, open `README.md` and press **Ctrl+Shift+V** to preview this guide.

## Run locally on Windows

### 1. Install and open the project

- Install [XAMPP for Windows](https://www.apachefriends.org/download.html) with PHP 8.2 or newer, Apache, MySQL (MariaDB) and phpMyAdmin. The commands below assume the default `C:/xampp` location. Substitute your install path if different.
- Install [VS Code](https://code.visualstudio.com/) to edit the files. [Git for Windows](https://git-scm.com/downloads/win) is needed only for the Git commands below. You can run this project without WSL, Composer, Node.js or VS Code extensions.
- Extract the ZIP under your Documents folder, outside `htdocs`. In VS Code choose **File → Open Folder** and select the folder containing `schema.sql`, `private` and `public_html`. If you cloned a fork, open that folder instead.
- In VS Code choose **Terminal → New Terminal** and select **PowerShell**. Check that the terminal is in the project folder and PHP is ready.

```powershell
Get-ChildItem -Name
& "C:/xampp/php/php.exe" -v
& "C:/xampp/php/php.exe" -m | Select-String 'pdo_mysql|mbstring|session|json'
```

All four modules should appear. The app needs PHP 8.1 or later, those modules and a MySQL or MariaDB database with InnoDB. An existing PHP and database setup also works. Use `php` in place of `& "C:/xampp/php/php.exe"` if PHP is already on your PATH.

### 2. Create a local database and import the tables

1. Open the **XAMPP Control Panel**. Start **MySQL** and **Apache**. Apache serves phpMyAdmin. We will run the LMS separately using PHP.
2. Click **Admin** beside MySQL or open [local phpMyAdmin](http://localhost/phpmyadmin/). If Apache uses another port, include it in the URL.
3. Select **New** or **Databases**. Create an empty database called `campuslms_local` using `utf8mb4_unicode_ci`. If that name already contains data, choose a new name and use it in the next step too.
4. Select the new database in the left sidebar. Choose **Import → Choose File**, select the project's `schema.sql`, then click **Import** or **Go**. [phpMyAdmin import guide](https://docs.phpmyadmin.net/en/latest/import_export.html)
5. Check that you see **demo_workspaces** and **demo_limits**. The app creates sample records when you start a session. No college database dump is needed.
6. Use a local database account with SELECT, INSERT, UPDATE and DELETE on these tables. To create one, open **User accounts → Add user account** in phpMyAdmin. Use `campuslms_user`, a local host such as `127.0.0.1` and a fresh password. Under **Edit privileges → Database** grant those four permissions on `campuslms_local`. Leave global privileges unchecked. If the local database is already managed for you, use your assigned credentials.

### 3. Configure your own local copy

Run these commands once in the project folder. The first copies the template if you have no local config yet. The second generates a random 64-character application secret. Keep that value private.

```powershell
if (-not (Test-Path .\private\config.php)) {
    Copy-Item .\private\demo-src\config.example.php .\private\config.php
}
& "C:/xampp/php/php.exe" -r "echo bin2hex(random_bytes(32)), PHP_EOL;"
```

Open **`private/config.php`** in VS Code. Use the following settings for local development. Replace the password and the secret with your own values, keeping the single quotes. Adjust the database name, user and port if needed. Inside a single-quoted PHP string, write a literal apostrophe as `\'` and a backslash as `\\`.

```php
<?php
return [
    'dsn' => 'mysql:host=127.0.0.1;port=3306;dbname=campuslms_local;charset=utf8mb4',
    'user' => 'campuslms_user',
    'password' => 'YOUR_LOCAL_DATABASE_PASSWORD',
    'secret' => 'REPLACE_WITH_YOUR_GENERATED_64_CHARACTER_SECRET',
    'https' => false,
    'app_url' => 'http://127.0.0.1:8092',
    'staff' => false,
];
```

Save with **Ctrl+S**. Keep `private/config.php` outside `public_html` and out of Git. Leave `private/demo-src/config.example.php` unchanged. Use separate credentials for every installation. The HTTP setting above is for your own computer only.

### 4. Start the LMS and verify it

```powershell
& "C:/xampp/php/php.exe" -l .\private\config.php
& "C:/xampp/php/php.exe" -S 127.0.0.1:8092 -t public_html
```

Leave the terminal open and visit **[http://127.0.0.1:8092/](http://127.0.0.1:8092/)**. Select **Explore Demo → Explore as Admin**. Seeing **Faculty Management** confirms the app can start a database-backed session. The homepage alone does not test the database.

- Stop the local PHP server with **Ctrl+C**. For later visits, start MySQL and rerun the `-S` command. Apache is needed only when using phpMyAdmin.
- Use the [PHP development server](https://www.php.net/manual/en/features.commandline.webserver.php) for local testing only. VS Code Live Server and opening `index.php` directly cannot execute PHP.
- Optional tests require Python 3. With a fresh test database and the PHP server running, open another terminal and run `py -3 tests/preview.py 8092` on Windows or `python3 tests/preview.py 8092` on Linux.

### If something goes wrong

| Symptom | What to check |
| --- | --- |
| Could not find `php.exe` | Check the XAMPP install path. Keep the PowerShell `&` before a quoted executable path. |
| Apache or MySQL fails to start | Check the XAMPP log and port assignments. If another service occupies a port, use a free port and update the matching URL or DSN. |
| Private configuration required | Verify `private/config.php` is alongside `private/demo-src` and has no hidden `.txt` extension. |
| Configure the application secret | Paste the full output of the secret generator into `secret`. Save the file. |
| The homepage works but selecting a role fails | Check MySQL, the local user permissions, both tables, the DSN and the PHP modules. Review `private/application.log` locally. Keep credentials and log contents private. |
| Port 8092 is busy | Change both `app_url` and the `-S` command to the same free port, then open that URL. |

## Put the project on your GitHub account

Choose **one** approach. A fork preserves the team history. Starting from a ZIP creates a new history. Credit the team and describe your own contribution in your portfolio. Check that you have permission to publish any material you add.

### Option A. Fork the team repository

1. Sign in to GitHub. Open the [team repository](https://github.com/Yash4307/Learning-Management-System), click **Fork**, choose your account as owner and click **Create fork**. [GitHub fork guide](https://docs.github.com/en/pull-requests/how-tos/work-with-forks/fork-a-repo)
2. For your own edits, choose **Code → HTTPS** on your fork and copy its URL. In VS Code use **Ctrl+Shift+P → Git: Clone**, paste the URL, choose a destination and open the clone.
3. Confirm `git remote -v` shows your GitHub account as `origin`. Edit and save a file, then follow **Commit later edits** below. If you already edited the ZIP, copy only your intended source changes into this clone.

### Option B. Publish the extracted ZIP as a new repository

1. On GitHub [create an empty repository](https://github.com/new) under your account. Choose visibility and leave the initial README, license and .gitignore options unchecked. Copy its HTTPS URL.
2. In VS Code open the extracted project folder with `schema.sql` in it. In PowerShell, replace the sample name and email below with your own Git identity. You can use your GitHub-provided no-reply address.

```powershell
git init -b main
git config user.name "YOUR NAME"
git config user.email "YOUR GITHUB EMAIL"
git check-ignore -v private/config.php
```

3. Check that the last command shows the `/private/config.php` rule from `.gitignore`. If it prints nothing, restore the original `.gitignore` before continuing. Stage and review only the release files.

```powershell
git add -- .gitignore README.md DEPLOYMENT.md TESTING.md schema.sql private/.htaccess private/demo-src public_html tests/preview.py
git status --short
git diff --cached --stat
```

4. Check that the list excludes `private/config.php`, logs, local backups, credentials and personal data. Only the placeholder configuration example belongs in the source. Replace the URL below with your new repository's HTTPS URL.

```powershell
git commit -m "Add LMS team portfolio demo"
git remote add origin https://github.com/YOUR-USERNAME/YOUR-REPOSITORY.git
git remote -v
```

5. Confirm `origin` points to **your** account. Run `git push -u origin main` and sign in through the browser if prompted. Refresh your repository on GitHub and check that the README appears. [GitHub instructions for existing code](https://docs.github.com/en/migrations/importing-source-code/using-the-command-line-to-import-source-code/adding-locally-hosted-code-to-github)

### Commit later edits

In your clone or initialized project, replace `README.md` with the file you changed. If Git asks for your identity, use the two `git config` commands above.

```powershell
git add -- README.md
git diff --cached
git commit -m "Describe my contribution to the LMS"
git push
```

Your GitHub copy and the [shared live demo](https://campuslms.whf.bz/) are separate. Pushing to your repository leaves the hosted demo unchanged. See [Deployment](DEPLOYMENT.md) to host your own instance and [Verification](TESTING.md) for release checks.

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
