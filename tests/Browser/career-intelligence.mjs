import assert from 'node:assert/strict';
import { captureFailure, createHarness } from './browser-harness.mjs';

let harness;
try {
    harness = await createHarness('career-intelligence');
    const fixtures = harness.manifest.fixtures;

    for (const width of [390, 768, 1024, 1440]) {
        const set = fixtures.sets[String(width)];
        let session = await harness.newSession(width, set.learner);
        let { context, page } = session;
        await page.goto(`${harness.base}${fixtures.career_path}?job=${set.job.id}`, { waitUntil: 'domcontentloaded' });
        await page.getByRole('heading', { name: 'Career Centre', exact: true }).waitFor();
        await page.getByText('SQL — Mandatory · Evidence needed', { exact: true }).waitFor();
        await page.getByText('Python — Preferred · Evidence needed', { exact: true }).waitFor();
        await harness.snapshot(page, width, 'evidence-needed');

        await page.locator('#evidence-label').fill('SQL');
        await page.locator('#evidence-reference').fill('Synthetic SQL work sample created for this isolated browser review and independently checked by the reviewer.');
        await page.getByRole('button', { name: 'Request evidence review', exact: true }).click();
        await page.getByText('Evidence request saved for review.', { exact: false }).waitFor();
        await page.getByText('SQL', { exact: true }).last().waitFor();
        await harness.snapshot(page, width, 'pending-evidence');
        await context.close();

        session = await harness.newSession(width, set.reviewer);
        ({ context, page } = session);
        page.on('dialog', dialog => dialog.accept());
        await page.goto(harness.base + fixtures.review_path, { waitUntil: 'domcontentloaded' });
        await page.getByRole('heading', { name: 'Career requirements & evidence review', exact: true }).waitFor();
        await page.getByRole('button', { name: /Inspect evidence/ }).first().click();
        await page.locator('#career-evidence-review').waitFor();
        await page.locator('#evidence-review-reason').fill('Reviewed the isolated work-sample description and confirmed that it supports the named SQL competency.');
        await harness.snapshot(page, width, 'evidence-review');
        await page.getByRole('button', { name: 'Verify evidence', exact: true }).click();
        await page.getByText('Evidence decision recorded.', { exact: false }).waitFor();

        await page.getByRole('button', { name: new RegExp(`Review requirements for ${set.job.title}`) }).click();
        await page.locator('#career-requirements').waitFor();
        assert.equal(await page.locator('input[wire\\:model="items.1.mandatory"]').isChecked(), false, 'Preferred Python remains optional.');
        await page.locator('#requirements-reason').fill('Rechecked the saved vacancy source and confirmed its mandatory SQL and preferred Python distinction.');
        await harness.snapshot(page, width, 'requirements-review');
        await page.getByRole('button', { name: 'Publish reviewed requirements', exact: true }).click();
        await page.getByText('Reviewed requirements saved.', { exact: false }).waitFor();
        await context.close();

        session = await harness.newSession(width, set.learner);
        ({ context, page } = session);
        await page.goto(`${harness.base}${fixtures.career_path}?job=${set.job.id}`, { waitUntil: 'domcontentloaded' });
        await page.getByText('SQL — Mandatory · Supported', { exact: true }).waitFor();
        await page.getByText('Python — Preferred · Evidence needed', { exact: true }).waitFor();
        await page.getByRole('link', { name: 'Prepare application', exact: true }).waitFor();
        await harness.snapshot(page, width, 'reviewed-eligibility');
        await context.close();
    }

    await harness.saveResults('career-intelligence', {
        limits: 'Eligibility is derived from generated reviewed evidence in the *_test database; no hiring outcome, live provider or AI claim is made.',
    });
    console.log(`${harness.records.length} responsive career evidence and eligibility states passed.`);
} catch (error) {
    await captureFailure(harness, 'career-intelligence', error);
    throw error;
} finally {
    await harness?.close();
}
