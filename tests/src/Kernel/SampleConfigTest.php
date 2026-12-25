<?php

declare(strict_types=1);

namespace Drupal\Tests\yse_sageboy\Kernel;

use Drupal\Component\Serialization\Yaml;
use Drupal\KernelTests\KernelTestBase;
use Drupal\Tests\SchemaCheckTestTrait;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;
use PHPUnit\Framework\Attributes\TestWith;

/**
 * Tests the sample settings in etc/config/optional.
 */
#[Group('yse_sageboy')]
#[RunTestsInSeparateProcesses]
class SampleConfigTest extends KernelTestBase {

  use SchemaCheckTestTrait;

  /**
   * {@inheritdoc}
   */
  protected static $modules = [
    'system',
    'user',
    'externalauth',
    'cas',
    'cas_attributes',
  ];

  /**
   * Tests that a sample has the same settings as the installed module.
   */
  #[TestWith(['cas'])]
  #[TestWith(['cas_attributes'])]
  #[TestWith(['user'])]
  public function testSample(string $module): void {
    $this->installConfig([$module]);
    $name = $module . '.settings';
    $sample = Yaml::decode((string) file_get_contents(dirname(__DIR__, 3) . '/etc/config/optional/' . $name . '.yml'));
    $this->assertConfigSchema($this->container->get('config.typed'), $name, $sample);

    $default = $this->config($name)->getRawData();
    unset($default['_core']);
    $this->assertEqualsCanonicalizing(array_keys($default), array_keys($sample));
    foreach (['server', 'gateway', 'user_accounts', 'error_handling', 'field', 'role', 'notify'] as $group) {
      if (isset($default[$group])) {
        $this->assertEqualsCanonicalizing(array_keys($default[$group]), array_keys($sample[$group]));
      }
    }
  }

}
