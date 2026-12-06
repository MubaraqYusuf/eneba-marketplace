import { expect, test } from '@playwright/test'

/*
  The full purchase path, end to end:
  home loads, search for a game, open the product, add an offer to
  the cart, sign in as the demo user, check out, see a key.
  The local database must be migrated and seeded first, and the
  demo user comes from the seeder.
*/
test('buyer can search, add to cart, sign in, check out and get a key', async ({ page }) => {
  await page.goto('/')
  await expect(page.getByRole('heading', { name: 'Best sellers' })).toBeVisible()

  await page.getByLabel(/Search games/i).fill('witcher')
  await page.getByRole('button', { name: 'Search' }).click()
  await expect(page.getByRole('heading', { name: 'Search results' })).toBeVisible()
  await page.getByRole('link', { name: /The Witcher 3/i }).first().click()

  await expect(page.getByRole('heading', { name: /The Witcher 3/i })).toBeVisible()
  await expect(page.getByRole('heading', { name: 'Offers from sellers' })).toBeVisible()

  await page.getByRole('button', { name: 'Add' }).first().click()
  await expect(page.getByRole('dialog', { name: 'Shopping cart' })).toBeVisible()
  await page.getByRole('link', { name: 'Go to checkout' }).click()

  // Checkout is protected, so we land on the sign in page first.
  await expect(page.getByRole('heading', { name: 'Sign in' })).toBeVisible()
  await page.getByRole('button', { name: 'Sign in' }).click()
  await expect(page.getByRole('heading', { name: 'Checkout' })).toBeVisible()

  await page.getByRole('button', { name: /Pay EUR/i }).click()
  await expect(page.getByRole('heading', { name: /Payment went through/i })).toBeVisible()
  await expect(page.locator('text=ENEBA-').first()).toBeVisible()
})
