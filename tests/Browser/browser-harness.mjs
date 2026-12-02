import assert from 'node:assert/strict';
import { randomBytes } from 'node:crypto';
import { mkdir, mkdtemp, readFile, rm, writeFile } from 'node:fs/promises';
import { tmpdir } from 'node:os';
import { join } from 'node:path';
import { fileURLToPath, pathToFileURL } from 'node:url';
import { spawnSync } from 'node:child_process';

const seedScript = fileURLToPath(new URL('./seed-learning-journey.php', import.meta.url));
const loopbackHosts = new Set(['127.0.0.1', 'localhost', '::1', '[::1]']);

function runFixture(action, scenario, manifestPath, password) {
    const result = spawnSync(process.env.PHP_PATH || '/opt/lampp/bin/php', [
        seedScript,
        action,
        scenario,
        manifestPath,
    ], {
        encoding: 'utf8',
        env: {
            ...process.env,
            APP_ENV: 'testing',
            BROWSER_TEST_PASSWORD: password,
        },
    });

    if (result.status !== 0) {
        throw new Error(`${scenario} fixture ${action} failed.\n${result.stdout}\n${result.stderr}`.trim());
    }
}

export async function createHarness(scenario) {
    const base = (process.env.BROWSER_BASE_URL || '').replace(/\/$/, '');
    const output = process.env.BROWSER_OUTPUT_DIR;
    const playwrightPath = process.env.PLAYWRIGHT_CORE_PATH;
    assert(base && output && playwrightPath, 'Provide BROWSER_BASE_URL, BROWSER_OUTPUT_DIR and PLAYWRIGHT_CORE_PATH.');
    assert(loopbackHosts.has(new URL(base).hostname), 'Browser acceptance may run only against a loopback test server.');

    const fixtureDirectory = await mkdtemp(join(tmpdir(), `bootkode-${scenario}-`));
    const manifestPath = join(fixtureDirectory, 'manifest.json');
    const password = `Browser-${randomBytes(18).toString('base64url')}!`;
    let seeded = false;
    let browser;

    try {
        runFixture('setup', scenario, manifestPath, password);
        seeded = true;
        const manifest = JSON.parse(await readFile(manifestPath, 'utf8'));
        const { chromium } = await import(pathToFileURL(`${playwrightPath}/index.mjs`).href);
        browser = await chromium.launch({
            executablePath: process.env.CHROME_PATH || '/usr/bin/google-chrome',
            headless: true,
            args: ['--no-sandbox', '--disable-dev-shm-usage', '--disable-gpu', '--disable-background-networking'],
        });
        await mkdir(output, { recursive: true });

        const errors = [];
        const records = [];
        let currentPage;

        const newSession = async (width, account) => {
            const context = await browser.newContext({
                viewport: { width, height: width < 768 ? 844 : 1000 },
                reducedMotion: 'reduce',
                serviceWorkers: 'block',
            });
            const page = await context.newPage();
            currentPage = page;
            page.setDefaultTimeout(30000);
            page.on('pageerror', error => errors.push({ width, type: 'pageerror', message: error.message, stack: error.stack }));
            page.on('response', response => {
                if (response.url().startsWith(base) && response.status() >= 500) {
                    errors.push({ width, type: 'response', status: response.status(), url: response.url() });
                }
            });
            await page.route('**/*', route => {
                const request = route.request();
                if (loopbackHosts.has(new URL(request.url()).hostname)) {
                    return route.continue();
                }
                const contentType = request.resourceType() === 'stylesheet' ? 'text/css' : 'application/javascript';
                return route.fulfill({ status: 200, contentType, body: '' });
            });
            await page.goto(`${base}/login`, { waitUntil: 'domcontentloaded' });
            await page.locator('#email').fill(account.email);
            await page.locator('#password').fill(password);
            await page.getByRole('button', { name: 'Sign in', exact: false }).click();
            await page.waitForURL(url => url.pathname !== '/login');
            await page.locator('meta[name="bootkode-user-id"]').waitFor({ state: 'attached' });
            assert.equal(
                await page.locator('meta[name="bootkode-user-id"]').getAttribute('content'),
                String(account.id),
                `${width}: authenticated page belongs to the generated fixture account`,
            );
            return { context, page };
        };

        const snapshot = async (page, width, state) => {
            await page.locator('h1:visible').first().waitFor();
            assert.equal(await page.locator('h1:visible').count(), 1, `${width}/${state}: one visible primary heading`);
            const bounds = await page.evaluate(() => ({
                viewport: document.documentElement.clientWidth,
                content: document.documentElement.scrollWidth,
            }));
            if (bounds.content > bounds.viewport + 1) {
                const overflow = await page.evaluate(() => [...document.querySelectorAll('body *')]
                    .filter(element => {
                        const rect = element.getBoundingClientRect();
                        return rect.width > 0 && (rect.right > document.documentElement.clientWidth + 1 || rect.left < -1);
                    })
                    .slice(0, 12)
                    .map(element => {
                        const rect = element.getBoundingClientRect();
                        return { tag: element.tagName, id: element.id, className: String(element.className).slice(0, 180), left: rect.left, right: rect.right, width: rect.width };
                    }));
                assert.fail(`${width}/${state}: horizontal overflow ${JSON.stringify({ bounds, overflow })}`);
            }
            await page.evaluate(() => window.scrollTo(0, 0));
            await page.screenshot({ path: join(output, `${width}-${state}.png`), animations: 'disabled' });
            records.push({ width, state, ...bounds });
            process.stdout.write(`${width}: ${state}\n`);
        };

        const saveResults = async (name, extra = {}) => {
            assert.deepEqual(errors, [], 'No uncaught JavaScript or local server errors.');
            await writeFile(join(output, `${name}-results.json`), JSON.stringify({ records, errors, ...extra }, null, 2));
        };

        return {
            base,
            output,
            manifest,
            errors,
            records,
            newSession,
            snapshot,
            saveResults,
            currentPage: () => currentPage,
            async close() {
                await browser?.close();
                browser = undefined;
                if (seeded) {
                    runFixture('cleanup', scenario, manifestPath, password);
                    seeded = false;
                }
                await rm(fixtureDirectory, { recursive: true, force: true });
            },
        };
    } catch (error) {
        await browser?.close().catch(() => {});
        if (seeded) {
            try {
                runFixture('cleanup', scenario, manifestPath, password);
            } catch (cleanupError) {
                error.message += `\nCleanup also failed: ${cleanupError.message}`;
            }
        }
        await rm(fixtureDirectory, { recursive: true, force: true });
        throw error;
    }
}

export async function captureFailure(harness, name, error) {
    const page = harness?.currentPage();
    if (page && !page.isClosed()) {
        await page.screenshot({ path: join(harness.output, `${name}-failure.png`), animations: 'disabled' }).catch(() => {});
        await writeFile(join(harness.output, `${name}-failure.html`), await page.content()).catch(() => {});
    }
    if (harness) {
        await writeFile(join(harness.output, `${name}-failure.json`), JSON.stringify({
            records: harness.records,
            errors: harness.errors,
            failure: error.stack,
        }, null, 2)).catch(() => {});
    }
}
