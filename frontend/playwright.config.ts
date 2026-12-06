import { defineConfig } from '@playwright/test'

/*
  Smoke tests run against the local stack by default:
  Laravel API on port 8000 and the Vite preview of the production
  build on port 4173. Start both before running npm run test:e2e.
  To run the same suite against the live site, set
  PLAYWRIGHT_BASE_URL to the live frontend URL, for example
  PLAYWRIGHT_BASE_URL=https://eneba-marketplace-mubaraqyusuf.vercel.app
*/
export default defineConfig({
  testDir: './e2e',
  timeout: 60_000,
  // The live API is served by php artisan serve on a small instance and
  // answers in seconds, not milliseconds. Local runs stay fast, live
  // runs need the longer assertion window.
  expect: { timeout: 30_000 },
  use: {
    baseURL: process.env.PLAYWRIGHT_BASE_URL ?? 'http://localhost:4173',
    trace: 'retain-on-failure',
    // Sandboxed build machines route web traffic through a proxy from
    // the environment. Real machines have no such variable and connect
    // directly. Cover art comes from the Steam CDN, so the browser
    // needs the proxy to load it in this environment.
    proxy: process.env.HTTPS_PROXY
      ? { server: process.env.HTTPS_PROXY, bypass: 'localhost,127.0.0.1' }
      : undefined,
    launchOptions: {
      // The build machine uses the system Chromium package. Set
      // PW_CHROMIUM_PATH to override, or remove this to use the
      // browser Playwright downloads itself.
      executablePath: process.env.PW_CHROMIUM_PATH ?? '/usr/bin/google-chrome-stable',
      args: ['--no-sandbox'],
    },
  },
  reporter: [['list']],
})
