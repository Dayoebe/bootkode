import assert from 'node:assert/strict';
import { captureFailure, createHarness } from './browser-harness.mjs';

let harness;
try {
    harness = await createHarness('learning-profile');
    const fixtures = harness.manifest.fixtures;
    const [business, communication] = fixtures.categories;

    for (const width of [390, 768, 1024, 1440]) {
        const { context, page } = await harness.newSession(width, fixtures.accounts[String(width)]);
        await page.goto(harness.base + fixtures.profile_path, { waitUntil: 'domcontentloaded' });
        await page.getByRole('heading', { name: 'What would you like to learn?' }).waitFor();

        await page.locator('#category-search').fill('Business practice');
        await page.getByRole('checkbox', { name: business.name, exact: true }).check();
        await page.locator('#category-search').fill('Communication');
        await page.getByRole('checkbox', { name: communication.name, exact: true }).check();
        await page.locator('#custom-topics').fill('Accounting\nPublic speaking');
        await harness.snapshot(page, width, 'interests');

        await page.getByRole('button', { name: 'Continue', exact: true }).click();
        await page.getByRole('heading', { name: 'Where are you starting from?' }).waitFor();
        await page.locator('#starting-level').selectOption('beginner');
        await page.locator('#skills').fill('Spreadsheets');
        await page.locator('#completed-courses').fill('Introductory accounting');
        await page.locator('#experience').fill('Helped prepare a budget');
        await page.locator('#practical-experience').fill('Organised a practice project');
        await harness.snapshot(page, width, 'starting-point');

        await page.getByRole('button', { name: 'Back', exact: true }).click();
        await page.getByRole('heading', { name: 'What would you like to learn?' }).waitFor();
        await page.locator('#category-search').fill('Business practice');
        assert(await page.getByRole('checkbox', { name: business.name, exact: true }).isChecked(), 'Back navigation preserves selected interests.');
        await page.getByRole('button', { name: 'Continue', exact: true }).click();
        assert.equal(await page.locator('#skills').inputValue(), 'Spreadsheets');
        await page.getByRole('button', { name: 'Continue', exact: true }).click();

        await page.getByRole('heading', { name: 'What would you like to achieve?' }).waitFor();
        await page.getByRole('button', { name: 'Save learning profile', exact: true }).click();
        await page.locator('#learning-goal-error').waitFor();
        assert.equal(await page.locator('#learning-goal').getAttribute('aria-invalid'), 'true');
        await harness.snapshot(page, width, 'validation');

        const goal = `Learn accounting and communication (${width})`;
        await page.locator('#learning-goal').fill(goal);
        await page.locator('#pace').selectOption('steady');
        await page.locator('#minutes-per-week').fill('120');
        await page.locator('#target-weeks').fill('12');
        await page.locator('#language').fill('English');
        await page.getByRole('checkbox', { name: 'Reading', exact: true }).check();
        await page.getByRole('checkbox', { name: 'Practical activities', exact: true }).check();
        await harness.snapshot(page, width, 'goal');

        await page.getByRole('button', { name: 'Save learning profile', exact: true }).click();
        await page.getByRole('heading', { name: 'Your profile is saved' }).waitFor();
        await harness.snapshot(page, width, 'saved');
        await page.getByRole('link', { name: 'Edit my profile', exact: true }).click();
        await page.getByRole('heading', { name: 'What would you like to learn?' }).waitFor();
        await page.waitForFunction(() => document.querySelector('#custom-topics')?.value === 'Accounting\nPublic speaking');
        assert.equal(await page.locator('#custom-topics').inputValue(), 'Accounting\nPublic speaking');
        await page.getByRole('button', { name: 'Continue', exact: true }).click();
        assert.equal(await page.locator('#skills').inputValue(), 'Spreadsheets');
        await page.getByRole('button', { name: 'Continue', exact: true }).click();
        assert.equal(await page.locator('#learning-goal').inputValue(), goal);
        await page.goto(harness.base + fixtures.dashboard_path, { waitUntil: 'domcontentloaded' });
        await page.getByRole('link', { name: 'Update learning profile', exact: true }).waitFor();
        await harness.snapshot(page, width, 'dashboard');
        await context.close();
    }

    await harness.saveResults('learning-profile', {
        limits: 'Generated loopback *_test records only; external assets, AI providers and production load are not exercised.',
    });
    console.log(`${harness.records.length} responsive learning-profile states passed with persistence and validation.`);
} catch (error) {
    await captureFailure(harness, 'learning-profile', error);
    throw error;
} finally {
    await harness?.close();
}
