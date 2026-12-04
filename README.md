# SoundStage

A PHP and MariaDB music and video catalogue with a browser player, account favourites, reviews and an admin dashboard. **Paper & Vinyl** is the default visual direction.

This is a public source edition of the SoundStage project. It is not a deployment or copy of the live app's data. The production catalogue, uploads, artwork, private settings and user records are not included.

## Try the standalone preview

Open [demo/index.html](demo/index.html) from a local checkout and click **Play featured track**. This preview is a separate, client-only recreation using fictional titles and synthesized audio. It does not require PHP, a database or a network connection.

## Run the PHP app locally

1. Install PHP 8.2+ with `pdo_mysql`, `mbstring`, `fileinfo` and `openssl`, and MariaDB 10.4+ or MySQL 8. Create a new empty UTF-8 database and a dedicated user. Do not reuse or import over a live database.
2. Import [database/schema.sql](database/schema.sql) using your database client. It contains table definitions only. Copy `config/local.example.php` to `config/local.php`, then set the dedicated database name and login. Keep that file private.
3. Optional: import [database/seed-demo.sql](database/seed-demo.sql) into the empty database and run `python tools/generate_demo_audio.py`. This adds one fictional catalogue item and generates an original eight-second WAV locally. Skip both steps if you want an empty catalogue.
4. Run `php -S 127.0.0.1:8083 router.php` from the repository root and open `http://127.0.0.1:8083/`. Use the router and do not expose the PHP development server publicly.
5. To create a local admin, set the `SOUNDSTAGE_ADMIN_EMAIL` and `SOUNDSTAGE_ADMIN_PASSWORD` environment variables, run `php tools/create-admin.php`, then clear the variables. No admin account or password is shipped. Mail is optional and configured separately through `config/mail.example.php`.

## Verification and hosting

- Run `node demo/test.cjs` (Node 18+) for the preview's catalogue, player and generated-audio checks. This is not a browser or full-stack test.
- The source is intended for an isolated local evaluation first. Review configuration, authentication, upload protections, HTTPS, and real playback before hosting your own instance. GitHub Pages cannot execute the PHP application.
- Use only media and artwork you have permission to redistribute. This repository includes an original placeholder graphic but no production recordings, videos or artwork. The bundled PHPMailer files retain [their upstream license](mailer/PHPMailer/LICENSE).
