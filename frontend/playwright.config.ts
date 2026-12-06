import { defineConfig } from '@playwright/test'

/*
  Smoke tests run against the local stack:
  Laravel API on port 8000 and the Vite preview of the production
  build on port 4173. Start both before running npm run test:e2e.
*/
export default defineConfig({
  testDir: './e2e',
  timeout: 60_000,
  use: {
    baseURL: 'http://localhost:4173',
    trace: 'retain-on-failure',
  },
  reporter: [['list']],
})
