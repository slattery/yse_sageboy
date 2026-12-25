<?php

declare(strict_types=1);

namespace Drupal\Tests\yse_sageboy\Kernel;

use Drupal\KernelTests\KernelTestBase;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;

/**
 * Tests installing and uninstalling the module.
 */
#[Group('yse_sageboy')]
#[RunTestsInSeparateProcesses]
class InstallTest extends KernelTestBase {

  /**
   * {@inheritdoc}
   */
  protected static $modules = ['system', 'user'];

  /**
   * Tests that uninstalling brings back the normal login page.
   */
  public function testInstallUninstall(): void {
    $this->installEntitySchema('user');
    $this->installSchema('user', ['users_data']);

    $this->container->get('module_installer')->install(['yse_sageboy']);
    $this->assertTrue(\Drupal::moduleHandler()->moduleExists('cas'));
    $provider = \Drupal::service('router.route_provider');
    $this->assertTrue($provider->getRouteByName('user.login')->hasDefault('_controller'));
    $this->assertCount(1, $provider->getRoutesByNames(['yse_sageboy.sageboy_login']));

    \Drupal::service('module_installer')->uninstall(['yse_sageboy']);
    $provider = \Drupal::service('router.route_provider');
    $this->assertFalse($provider->getRouteByName('user.login')->hasDefault('_controller'));
    $this->assertCount(1, $provider->getRoutesByNames(['user.login.http']));
    $this->assertCount(0, $provider->getRoutesByNames(['yse_sageboy.sageboy_login']));
  }

}
