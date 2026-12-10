# Online Chat App (Laravel + MySQL + AJAX)

## Setup (XAMPP)
1. Start **Apache** and **MySQL** in XAMPP. In phpMyAdmin create a database named `chat_app`.
2. In `C:\xampp\htdocs` run:
       composer create-project laravel/laravel chat-app
3. Copy everything from this folder into `chat-app`, overwriting `routes/web.php` and `app/Models/User.php`.
4. Edit `chat-app/.env`:
       APP_TIMEZONE=Asia/Phnom_Penh
       DB_CONNECTION=mysql
       DB_HOST=127.0.0.1
       DB_PORT=3306
       DB_DATABASE=chat_app
       DB_USERNAME=root
       DB_PASSWORD=
5. In `chat-app` run:
       php artisan migrate
       php artisan storage:link      (needed so profile pictures show up)
       php artisan serve
6. Open http://127.0.0.1:8000 and register two accounts (use two browsers) to test.

## Rules implemented
- Chat pages need login (`auth` middleware).
- Group: creator = admin; admin adds/removes members; max 100 members; members can leave.
- A member who leaves (or is removed) loses access immediately.
- If the admin leaves, the oldest member is promoted. If the last member leaves, the group is deleted.
- Users delete only their own messages; group admins can also delete any message in their group (moderation).
- 1-to-1 chats are visible only to the two participants.

## New in this version
- Blue "cool" UI (gradient nav, bubbles, avatars, toasts).
- Profile picture upload (JPG/PNG/WEBP, max 2 MB) with initials fallback; shown in nav, lists, chat and profiles.
- Seen status: 1-to-1 shows "Sent" then "Seen HH:MM"; groups show "Seen by N".
- Alert when you send a message (toast), and an error toast if sending fails.
- Notifications: toast + sound + bell counter + unread badges on Home + browser notification (when the tab is in background and you allowed it).
- Migration `2024_01_02_000002_add_avatar_seen_notifications` adds `profiles.avatar`, `chat_messages.read_at` and the `message_reads` table.
