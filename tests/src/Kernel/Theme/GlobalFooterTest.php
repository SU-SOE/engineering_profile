<?php

namespace Drupal\Tests\engineering_profile\Kernel\Theme;

use Drupal\KernelTests\KernelTestBase;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;

/**
 * Tests the global footer in the engineering theme's page template.
 *
 * @group engineering_profile
 */
#[Group('engineering_profile')]
#[RunTestsInSeparateProcesses]
class GlobalFooterTest extends KernelTestBase {

  /**
   * {@inheritdoc}
   */
  protected static $modules = [
    'system',
    'user',
    'block',
    'breakpoint',
    'components',
    'jumpstart_ui',
    'path_alias',
    'ui_patterns',
  ];

  /**
   * {@inheritdoc}
   */
  protected function setUp(): void {
    parent::setUp();
    $this->installConfig(['system']);
    // Themes inside a profile are only found when that profile is active.
    $this->setInstallProfile('engineering_profile');
    // Installing a theme rebuilds the container, so don't use $this->container.
    \Drupal::service('theme_installer')->install(['engineering']);
    $theme = \Drupal::service('theme.initialization')->initTheme('engineering');
    \Drupal::theme()->setActiveTheme($theme);
  }

  /**
   * The external link text is screen reader markup, not visible escaped tags.
   */
  public function testExternalLinkTextIsNotEscaped(): void {
    $build = ['#theme' => 'page', '#title' => 'Test page', 'content' => []];
    $this->setRawContent(\Drupal::service('renderer')->renderRoot($build));

    $links = $this->cssSelect('.su-global-footer__menu a');
    $this->assertNotEmpty($links);
    $this->assertNoRaw('&lt;span');
    foreach ($links as $link) {
      $this->assertCount(1, $link->span, (string) $link['href']);
      $this->assertSame('su-global-footer__link-a11y', (string) $link->span['class']);
      $this->assertSame(' (link is external)', (string) $link->span);
    }
  }

}
