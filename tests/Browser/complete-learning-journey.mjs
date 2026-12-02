import assert from 'node:assert/strict';
import { captureFailure, createHarness } from './browser-harness.mjs';

let harness;
try {
    harness = await createHarness('complete-learning-journey');
    const fixtures = harness.manifest.fixtures;

    const widths = process.env.BROWSER_WIDTHS ? process.env.BROWSER_WIDTHS.split(',').map(Number) : [390, 768, 1024, 1440];
    for (const width of widths) {
        const set = fixtures.sets[String(width)];
        const { context, page } = await harness.newSession(width, set.learner);
        await page.goto(harness.base + set.course.path, { waitUntil: 'domcontentloaded' });
        await page.getByText(set.course.title, { exact: true }).first().waitFor();
        await page.getByRole('heading', { name: set.course.lesson_titles[0], exact: true }).waitFor();

        const note = `Browser journey ${width}: verify server boundaries.`;
        await page.getByLabel('Private note', { exact: true }).fill(note);
        await page.getByRole('button', { name: 'Save note', exact: true }).click();
        await page.getByText('Private note saved.', { exact: true }).waitFor();
        await page.getByRole('button', { name: 'Bookmark this lesson', exact: true }).click();
        await page.getByRole('button', { name: 'Remove lesson bookmark', exact: true }).waitFor();
        await harness.snapshot(page, width, 'lesson-tools');

        await page.getByRole('button', { name: 'Start assessment', exact: true }).click();
        await page.getByLabel(set.correct_answer, { exact: true }).check();
        await page.getByText('Answer saved.', { exact: true }).waitFor();
        await page.reload({ waitUntil: 'domcontentloaded' });
        await page.getByRole('button', { name: 'Resume attempt', exact: true }).click();
        assert(await page.getByLabel(set.correct_answer, { exact: true }).isChecked(), 'Saved assessment answer survives reload.');
        await page.getByRole('button', { name: 'Review submission', exact: true }).click();
        await page.getByRole('dialog', { name: 'Submit lesson assessment' }).getByRole('button', { name: 'Submit assessment', exact: true }).click();
        await page.getByText('Passed', { exact: true }).waitFor();
        await harness.snapshot(page, width, 'assessment-passed');
        await page.waitForTimeout(500);
        assert.deepEqual(harness.errors, [], `${width}: assessment completion has no browser errors.`);

        const firstNoteId = await page.getByLabel('Private note', { exact: true }).getAttribute('id');
        await page.getByRole('link', { name: 'Next Lesson', exact: true }).click();
        await page.getByRole('heading', { name: set.course.lesson_titles[1], exact: true }).waitFor();
        await page.waitForFunction(id => document.querySelector('textarea[id^="lesson-notes-"]')?.id !== id, firstNoteId);
        assert.equal(await page.getByLabel('Private note', { exact: true }).inputValue(), '', 'Private notes remain scoped to their lesson.');
        assert.deepEqual(harness.errors, [], `${width}: next-lesson navigation has no browser errors.`);
        await page.getByRole('button', { name: 'Complete Course', exact: true }).click();
        await page.getByRole('heading', { name: 'Course completion saved', exact: true }).waitFor();
        await page.getByRole('link', { name: 'Open my certificates', exact: true }).click();
        await page.waitForURL(url => url.pathname === fixtures.certificates_path);
        await page.getByRole('heading', { name: 'My Certificates', exact: true }).waitFor();
        await page.getByText(set.course.title, { exact: true }).waitFor();
        await harness.snapshot(page, width, 'certificate');
        await context.close();
    }

    await harness.saveResults('complete-learning-journey', {
        limits: 'Generated loopback *_test learning records only; live email, payment, AI and production load are not exercised.',
    });
    console.log(`${harness.records.length} responsive learning states passed through persisted certificate completion.`);
} catch (error) {
    await captureFailure(harness, 'complete-learning-journey', error);
    throw error;
} finally {
    await harness?.close();
}
