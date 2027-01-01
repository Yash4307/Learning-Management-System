# Release checklist

Run `python3 tests/preview.py 8092` against the local PHP preview on port 8092. The suite accepts a loopback port only. Use a fresh test database. Each run uses three workspace creations per IP and counts towards the 16 per hour limit.

- Verify the landing page, role picker, guided tour and direct role shortcuts on desktop and mobile.
- Complete department, HOD, teacher, class and student creation. A teacher assigned only to a subject cannot enroll students. A mentor can enroll students, including when that mentor also teaches the subject.
- Check both data previews on the HOD and teacher dashboards. Verify that expanding or confirming a preview sends no requests and does not affect submissions.
- Test CSV enrollment, a rejected invalid row, assignment submission and grading.
- Add a question, publish a test, check scoring, attempt limits and manual release. Check teacher and student views independently.
- Open a separate browser profile or private window. Verify that names, grades and practice messages never appear in the other visitor's workspace. Check that resetting one visitor leaves the other intact.
- Confirm the one-time code, lockout, message cooldown, reset and replay checks. Use fictional practice passwords.
- Confirm missing form tokens are rejected. Confirm a student cannot open teacher reports. After Exit the previous dashboard requires selecting a role again.
- On the host, verify the final domain, SSL, redirects, private configuration placement, runtime PHP version, clock, session persistence and resource limits. No external service is required to send demo email.

## Bounds

Each workspace allows up to three additional departments, three HODs, five teachers, six classes, twenty students and five new tests. Each test permits up to twenty questions, sixty minutes and three attempts. Assignment uploads are replaced by text responses and samples. For privacy use fictional information only.

At most 500 practice workspaces can be active. Serialized state is limited to 380,000 bytes per visitor. The server limits new workspaces and resets to 16 per hour per IP, with a global hourly cap of 1,000. IP rate limits can affect people sharing a network. Session regeneration invalidates old forms after switching roles. Reload the current dashboard before using another tab.
