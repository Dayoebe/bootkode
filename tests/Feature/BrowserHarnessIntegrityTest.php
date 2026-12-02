<?php

namespace Tests\Feature;

use Tests\TestCase;

class BrowserHarnessIntegrityTest extends TestCase
{
    public function test_browser_harness_is_self_contained_guarded_and_responsive(): void
    {
        $directory = base_path('tests/Browser');
        $runners = [
            'app-reliability.mjs' => 'app-reliability',
            'career-intelligence.mjs' => 'career-intelligence',
            'complete-learning-journey.mjs' => 'complete-learning-journey',
            'learning-profile.mjs' => 'learning-profile',
        ];

        $seed = file_get_contents($directory.'/seed-learning-journey.php');
        $helper = file_get_contents($directory.'/browser-harness.mjs');

        $this->assertStringContainsString("environment('testing')", $seed);
        $this->assertStringContainsString("str_ends_with(\$database, '_test')", $seed);
        $this->assertStringContainsString("str_ends_with(\$database, '_testing')", $seed);
        $this->assertStringContainsString('sys_get_temp_dir()', $seed);
        $this->assertStringContainsString("'cleanup'", $seed);
        $this->assertStringNotContainsString("'password' => \$password", $seed);
        $this->assertStringContainsString("runFixture('setup'", $helper);
        $this->assertStringContainsString("runFixture('cleanup'", $helper);
        $this->assertStringContainsString("['127.0.0.1', 'localhost', '::1', '[::1]']", $helper);

        foreach ($runners as $file => $scenario) {
            $source = file_get_contents($directory.'/'.$file);
            $this->assertStringContainsString("createHarness('{$scenario}')", $source);
            foreach ([390, 768, 1024, 1440] as $width) {
                $this->assertStringContainsString((string) $width, $source);
            }
            $this->assertStringContainsString('harness?.close()', $source);
            $this->assertStringNotContainsString('learner@example.test', $source);
            $this->assertStringNotContainsString('reviewer@example.test', $source);
        }
    }
}
