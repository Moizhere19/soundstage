# SoundStage: Paper & Vinyl demo

A self-contained front-end portfolio demo inspired by the SoundStage PHP music app. Open **index.html** in a current browser and press **Play featured track**. No setup, keys, packages, server or network access is required. The file can also be served by a normal static host.

The demo includes a sample catalog, search and genre filters, a synchronized audio player with queue navigation, seek and mute, and browser-local favorites and theme preferences (Paper & Vinyl, Dark and Colorful). All catalog entries are fictional and clips are synthesized on demand by the included code. No commercial recordings, copied album art, or personal data are bundled.

## Scope before publication

This demo is not the full PHP/MariaDB application. Login, account data, saved favorites on the server, mail, admin, and the full music catalog are intentionally not included. Do not copy the original application directory over this demo. A public full-stack release should use schema-only migrations and fictional seed data, example-only configuration, and a fresh environment; exclude local configuration, backup/production dumps, unlicensed music, operational notes and unreviewed tools. Verify a fresh setup and the relevant licensing separately.

## Quick verification

1. Search for **Glass**, then clear the search and choose **Ambient**. The list should have one and then two tracks, respectively.
2. Save any song, choose **Favorites**, and confirm the saved track appears. Change theme and reload to verify both preferences persist where local storage is supported.
3. Play, pause, resume, seek and select Next. The bottom player and song cards should agree. Mute/Unmute toggles audio output.

Run the dependency-free script checks with Node 18+:

```sh
node test.cjs
```

An optional real-browser smoke suite is included as `smoke.cjs`. Install Playwright and its Chromium runtime in a local development copy, then run `node smoke.cjs`. That suite checks actual media progress and mobile layout; the dependency-free check uses a small DOM/media double.
