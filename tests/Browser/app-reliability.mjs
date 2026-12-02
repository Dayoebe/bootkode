import assert from 'node:assert/strict';
import { captureFailure, createHarness } from './browser-harness.mjs';

let harness;
try {
    harness = await createHarness('app-reliability');
    const fixtures = harness.manifest.fixtures;

    for (const width of [390, 768, 1024, 1440]) {
        let session = await harness.newSession(width, fixtures.learner);
        let { context, page } = session;
        await page.goto(harness.base + fixtures.dashboard_path, { waitUntil: 'domcontentloaded' });
        await page.getByRole('heading').first().waitFor();
        await harness.snapshot(page, width, 'student-dashboard');

        await page.evaluate(() => { window.__bootkodeNavigationMarker = 'same-realm'; });
        await page.evaluate(path => window.Livewire.navigate(path), fixtures.profile_path);
        await page.waitForURL(harness.base + fixtures.profile_path);
        assert.equal(await page.evaluate(() => window.__bootkodeNavigationMarker), 'same-realm', 'Livewire navigation keeps the JavaScript realm.');
        await harness.snapshot(page, width, 'profile');
        await page.goBack({ waitUntil: 'domcontentloaded' });
        await page.waitForURL(harness.base + fixtures.dashboard_path);
        await harness.snapshot(page, width, 'history-restored');

        await page.goto(harness.base + fixtures.course.path, { waitUntil: 'domcontentloaded' });
        await page.getByText(fixtures.course.title, { exact: true }).first().waitFor();
        await page.getByRole('heading', { name: fixtures.course.lesson_titles[0], exact: true }).waitFor();
        await harness.snapshot(page, width, 'course-workspace');
        if (width === 1440) {
            await page.getByRole('button', { name: 'Next Lesson', exact: true }).click();
            await page.getByRole('heading', { name: fixtures.course.lesson_titles[1], exact: true }).waitFor();
            await page.waitForTimeout(500);
            assert.deepEqual(harness.errors, [], 'A lesson without an assessment advances without browser errors.');
            await harness.snapshot(page, width, 'course-next-lesson');
        }
        await context.close();

        session = await harness.newSession(width, fixtures.administrator);
        ({ context, page } = session);
        await page.goto(harness.base + fixtures.settings_path, { waitUntil: 'domcontentloaded' });
        const body = await page.locator('body').innerText();
        assert(!/\b(rand|randomly generated|sample revenue)\b/i.test(body), 'Settings do not advertise fabricated analytics.');
        assert(/unavailable|not configured|setup|required|readiness/i.test(body), 'Settings expose an honest readiness or unavailable state.');
        await harness.snapshot(page, width, 'content-settings');
        await context.close();
    }

    await harness.saveResults('app-reliability', {
        limits: 'Authenticated loopback *_test UI and navigation only; no field performance, production traffic, live analytics or provider claim.',
    });
    console.log(`${harness.records.length} authenticated responsive reliability states passed.`);
} catch (error) {
    await captureFailure(harness, 'app-reliability', error);
    throw error;
} finally {
    await harness?.close();
}
