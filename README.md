# Leaked Passwords Detection (Didactic)

`local_didactic_leakedpasswords`

A Moodle local plugin that allows site administrators to audit user accounts against a list of known weak or leaked passwords. When a match is detected, the scheduled task can securely reset the user's password, force a password change on next login, notify the user via a customizable HTML email template, and record the action in an audit log.

---

## Features

- **Automated Password Audit:** Scheduled background task (`check_leaked_passwords_task`) auditing internal authentication accounts (`manual`, `email`).
- **Flexible Configuration:** Configure and maintain custom list of weak/leaked passwords directly in Moodle admin settings.
- **Enable / Disable Switches:** Independent controls to enable/disable the background task and email notifications.
- **Rich HTML Email Notifications:** Customizable email subject and body template with WYSIWYG HTML editor and placeholders (`{firstname}`, `{lastname}`, `{username}`, `{newpassword}`, `{link}`, `{sitename}`).
- **Comprehensive Audit Log:** Admin report with filtering by username, email, and date ranges (From - To).
- **Excel Export:** One-click export of audit logs to `.xlsx` format preserving current filters.
- **Full Privacy API (GDPR) Support:** Compliant with Moodle Privacy Subsystem for user data export and deletion.

---

## Requirements

- **Moodle:** 4.1 or higher (Compatible with Moodle 4.1, 4.2, 4.3, 4.4, 4.5+).
- **PHP:** 8.0, 8.1, 8.2 or higher.

---

## Installation

1. Copy the plugin folder into your Moodle installation under `local/didactic_leakedpasswords`.
2. Visit **Site Administration > Notifications** to complete the database upgrade.
3. Go to **Site Administration > Plugins > Local plugins > Leaked Passwords Detection (Didactic)** to configure your settings.

---

## Privacy API (GDPR)

This plugin implements the Moodle Privacy API (`\core_privacy\local\metadata\provider`, `\core_privacy\local\request\core_userlist_provider`, `\core_privacy\local\request\plugin\provider`). User audit records can be exported and deleted through Moodle's native Data Privacy tool.

---

## Support & Contact

For support, questions, or to report issues with this plugin, please contact:

- **Email:** tecnologia@labtica.com

---

## License

This program is free software: you can redistribute it and/or modify it under the terms of the GNU General Public License as published by the Free Software Foundation, either version 3 of the License, or (at your option) any later version.

See the [LICENSE.txt](LICENSE.txt) file for more details.
