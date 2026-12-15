<?php

/**
 * Uninstalls the Editoria11y module before functional tests run.
 *
 * Editoria11y's Sa11y checker can open an error console
 * (<sa11y-console-error>) that covers the Layout Paragraphs dialog buttons.
 * WebDriver then fails with an ElementClickInterceptedException when a test
 * clicks "Save" in the ".ui-dialog-buttonpane". In CI the site is served over
 * plain http, so the checker's window.crypto.subtle call fails and the error
 * console opens. No test checks Editoria11y behavior, so the module is
 * uninstalled instead. See SOEOPS-1104.
 *
 * Each CI shard installs its own site, so the module stays uninstalled for the
 * rest of that shard. Running these tests against a local site uninstalls the
 * module there too. To restore it, run "drush en editoria11y" and re-import
 * the user role config.
 *
 * Usage: add "use DisableEditoria11yTrait;" to the Cest and call
 * $this->disableEditoria11y($I) from its _before() method.
 */
trait DisableEditoria11yTrait {

  /**
   * Whether this Cest has already made sure Editoria11y is uninstalled.
   *
   * @var bool
   */
  protected static $editoria11yDisabled = FALSE;

  /**
   * Uninstall Editoria11y and its submodules if they are enabled.
   *
   * This method is protected so Codeception does not run it as a test.
   *
   * @param \FunctionalTester $I
   *   Tester.
   */
  protected function disableEditoria11y(FunctionalTester $I) {
    if (static::$editoria11yDisabled) {
      return;
    }

    // Drush 13 pm:uninstall fails if a module is not installed, so only
    // uninstall the Editoria11y modules that are enabled.
    $enabled = (string) $I->runDrush('pm:list --type=module --status=enabled --field=name --filter=editoria11y');
    $modules = array_filter(array_map('trim', explode("\n", $enabled)), function ($module) {
      return (bool) preg_match('/^editoria11y(_\w+)?$/', $module);
    });

    if ($modules) {
      $I->runDrush('pm:uninstall ' . implode(' ', $modules));
    }
    static::$editoria11yDisabled = TRUE;
  }

}
