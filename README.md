# Church Portals – Expo app

Native Android/iOS app that lists the churches on your ChurchesUS site and opens each portal inside the app.

## Setup
1. Edit `config.js` and set `SITE_URL` to your site address (with a trailing slash).
2. Make sure `churches.json` is on the site root (it comes from the `churchesus_pwa_update.zip` package).
3. Install and run:
   ```
   npm install
   npx expo start
   ```
   Scan the QR code with the Expo Go app, or press `a` for an Android emulator.

## Build for the stores / internal testing
```
npx eas-cli@latest login
npx eas-cli@latest build --platform android --profile preview
```
`eas.json` already includes the project ID `17173a3c-a581-4055-a1d7-315602e39958`.

## Adding a church
Add it to `churches.json` on the website. The app picks it up the next time it loads. No app update needed.

## Notes
- Replace `assets/icon.png` (1024×1024) before building. `app.json` points to it; add the file or remove the `icon` line.
- Portals open in a WebView. Each church's forms and admin pages work the same as in a browser.
- Remove the "Testing" entries from `churches.json` before release.
