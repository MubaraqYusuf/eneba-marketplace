import { test } from '@playwright/test'

/*
  Screenshot pass at the three widths from DESIGN.md breakpoints.
  Output goes to docs/screenshots in the repo root.
*/
const widths = [
  { name: '360', width: 360, height: 800 },
  { name: '768', width: 768, height: 1024 },
  { name: '1440', width: 1440, height: 1000 },
]

for (const w of widths) {
  test(`screenshot home at ${w.name}`, async ({ page }) => {
    await page.setViewportSize({ width: w.width, height: w.height })
    await page.goto('/')
    await page.waitForSelector('text=Best sellers', { timeout: 30_000 })
    await page.waitForTimeout(2500)
    await page.screenshot({ path: `../docs/screenshots/home-${w.name}.png`, fullPage: w.name === '1440' })
  })
}

test('screenshot store desktop', async ({ page }) => {
  await page.setViewportSize({ width: 1440, height: 1000 })
  await page.goto('/store')
  await page.waitForSelector('text=games', { timeout: 30_000 })
  await page.waitForTimeout(2000)
  await page.screenshot({ path: '../docs/screenshots/store-1440.png' })
})

test('screenshot product desktop', async ({ page }) => {
  await page.setViewportSize({ width: 1440, height: 1000 })
  await page.goto('/product/the-witcher-3-wild-hunt')
  await page.waitForSelector('text=Offers from sellers', { timeout: 30_000 })
  await page.waitForTimeout(2000)
  await page.screenshot({ path: '../docs/screenshots/product-1440.png' })
})
