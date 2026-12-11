import { test, expect } from '@playwright/test';
import {
  newAuthenticatedPage,
  createPageWithBlocks,
  deleteTestPages,
  WPPage,
} from '../fixtures/test-helpers';
import { NESTED_RENDER } from '../fixtures/block-fixtures';

/**
 * Nested Webentor blocks render once, from WordPress's own pass. Guards the
 * parent hand-off (item classes) and the children-only innerBlocksContent.
 */
test.describe('nested block rendering', () => {
  let testPage: WPPage;

  test.beforeAll(async ({ browser }) => {
    const page = await newAuthenticatedPage(browser);
    testPage = await createPageWithBlocks(
      page,
      'E2E Nested Render',
      NESTED_RENDER.content,
    );
    await page.close();
  });

  test.afterAll(async ({ browser }) => {
    if (!testPage) return;
    const page = await newAuthenticatedPage(browser);
    await deleteTestPages(page, [testPage.id]);
    await page.close();
  });

  test('nested children get item classes from their parent', async ({
    page,
  }) => {
    await page.goto(testPage.link);
    const grid = page.locator('#e2e-nested-grid');
    const item = page.locator('#e2e-nested-grid-item');
    await expect(item).toBeVisible();

    const gridClass = (await grid.getAttribute('class')) ?? '';
    const itemClass = (await item.getAttribute('class')) ?? '';
    for (const cls of NESTED_RENDER.gridClasses) {
      expect(gridClass.split(/\s+/), `"${cls}" on grid`).toContain(cls);
    }
    for (const cls of NESTED_RENDER.gridItemClasses) {
      expect(itemClass.split(/\s+/), `"${cls}" on grid item`).toContain(cls);
    }
  });

  test('inner content is children only and rendered once', async ({ page }) => {
    await page.goto(testPage.link);
    const item = page.locator('#e2e-nested-grid-item');

    // Both children sit in the item with no whitespace text node between them (saved markup has a blank line there).
    await expect(item.locator('p')).toHaveCount(2);
    const adjacent = await item.evaluate((el) => {
      const [first, second] = el.querySelectorAll('p');
      return first.nextSibling === second;
    });
    expect(adjacent).toBe(true);

    await expect(page.getByText('Nested first', { exact: true })).toHaveCount(
      1,
    );
    await expect(page.getByText('Nested second', { exact: true })).toHaveCount(
      1,
    );
  });

  // The DOM looks the same when a discarded extra pass runs, so count the renders themselves.
  test('each nested block renders exactly once', async ({ page }) => {
    const url = new URL(testPage.link);
    url.searchParams.set('e2e_render_count', '1');
    await page.goto(url.toString());

    const counts = page.locator('#e2e-render-count');
    await expect(
      counts,
      'render counter missing: re-run `pnpm test:setup` to install tests/e2e/mu-plugins',
    ).toHaveCount(1);
    expect(JSON.parse((await counts.textContent()) ?? '{}')).toMatchObject({
      'e2e-nested-grid': 1,
      'e2e-nested-grid-item': 1,
    });
  });
});
