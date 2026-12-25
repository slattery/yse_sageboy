<?php

declare(strict_types=1);

namespace Drupal\Tests\yse_sageboy\Kernel;

use Drupal\KernelTests\KernelTestBase;
use Drupal\Tests\user\Traits\UserCreationTrait;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;
use Symfony\Component\HttpFoundation\Request;

/**
 * Tests the module's help page and help topic.
 */
#[Group('yse_sageboy')]
#[RunTestsInSeparateProcesses]
class HelpTest extends KernelTestBase {

  use UserCreationTrait;

  /**
   * {@inheritdoc}
   */
  protected static $modules = [
    'system',
    'user',
    'help',
    'externalauth',
    'cas',
    'yse_sageboy',
  ];

  /**
   * {@inheritdoc}
   */
  protected function setUp(): void {
    parent::setUp();
    $this->installEntitySchema('user');
    $this->installConfig(['system', 'user', 'cas']);
    $this->setUpCurrentUser([], ['access help pages']);
  }

  /**
   * Requests a page and returns its HTML.
   */
  protected function getPage(string $path): string {
    $response = $this->container->get('http_kernel')->handle(Request::create($path));
    $this->assertSame(200, $response->getStatusCode());
    return (string) $response->getContent();
  }

  /**
   * Tests that the help page links to the help topic.
   */
  public function testHelpPage(): void {
    $this->assertStringContainsString(
      'href="/admin/help/topic/yse_sageboy.logging_in"',
      $this->getPage('/admin/help/yse_sageboy'),
    );
  }

  /**
   * Tests the help topic.
   */
  public function testHelpTopic(): void {
    $html = $this->getPage('/admin/help/topic/yse_sageboy.logging_in');
    $this->assertStringContainsString('Logging in with CAS or a Drupal password', $html);
    $this->assertStringContainsString('/sageboy/accessform', $html);
    $this->assertStringContainsString('/admin/config/people/cas', $html);
  }

}
