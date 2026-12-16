<?php

/**
 * Stops the Editoria11y checker from loading before functional tests run.
 *
 * Editoria11y's Sa11y checker can open an error console
 * (<sa11y-console-error>) that covers the Layout Paragraphs dialog buttons.
 * WebDriver then fails with an ElementClickInterceptedException when a test
 * clicks "Save" in the ".ui-dialog-buttonpane". In CI the site is served over
 * plain http, so the checker's window.crypto.subtle call fails and the error
 * console opens. See SOEOPS-1104.
 *
 * The module must stay installed: its CKEditor 5 plugin info alter hook sets
 * the table plugin's default headings from editoria11y.settings
 * ck5_table_headers, and WYSIWYGCest::testWysiwygButtons relies on those
 * default headings. Instead, "no_load" ("Do not check on pages with these
 * elements") is set to "body", so the checker returns before it starts on
 * every page.
 *
 * Each CI shard installs its own site, so the setting stays in place for the
 * rest of that shard. Running these tests against a local site changes the
 * setting there too. To restore it, run
 * "drush config:set editoria11y.settings no_load ''" or re-import config.
 *
 * Usage: add "use DisableEditoria11yCheckerTrait;" to the Cest and call
 * $this->disableEditoria11yChecker($I) from its _before() method.
 */
trait DisableEditoria11yCheckerTrait {

  /**
   * Whether this Cest has already stopped the Editoria11y checker.
   *
   * @var bool
   */
  protected static $editoria11yCheckerDisabled = FALSE;

  /**
   * Set Editoria11y's no_load selector to "body" so the checker never runs.
   *
   * This method is protected so Codeception does not run it as a test.
   *
   * @param \FunctionalTester $I
   *   Tester.
   */
  protected function disableEditoria11yChecker(FunctionalTester $I) {
    if (static::$editoria11yCheckerDisabled) {
      return;
    }

    // runDrush() splits the command on spaces, so no argument may contain
    // one. It appends --no-interaction, which accepts the confirmation.
    $I->runDrush('config:set editoria11y.settings no_load body');
    static::$editoria11yCheckerDisabled = TRUE;
  }

}
