<?php

declare(strict_types=1);

namespace Drupal\Tests\yse_sageboy\Kernel;

use Drupal\KernelTests\KernelTestBase;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;
use PHPUnit\Framework\Attributes\TestWith;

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

    $this->assertSame('/', \Drupal::config('cas.settings')->get('error_handling.login_failure_page'));

    \Drupal::service('module_installer')->uninstall(['yse_sageboy']);
    $provider = \Drupal::service('router.route_provider');
    $this->assertFalse($provider->getRouteByName('user.login')->hasDefault('_controller'));
    $this->assertCount(1, $provider->getRoutesByNames(['user.login.http']));
    $this->assertCount(0, $provider->getRoutesByNames(['yse_sageboy.sageboy_login']));
  }

  /**
   * Tests that the update only changes the failure page if needed.
   */
  #[TestWith(['/user/login', '/'])]
  #[TestWith(['/login-help', '/login-help'])]
  #[TestWith(['', ''])]
  public function testUpdate(string $before, string $after): void {
    $this->enableModules(['externalauth', 'cas', 'yse_sageboy']);
    $this->installConfig(['cas']);
    $this->config('cas.settings')->set('error_handling.login_failure_page', $before)->save();

    $this->container->get('module_handler')->loadInclude('yse_sageboy', 'install');
    yse_sageboy_update_11001();
    $this->assertSame($after, \Drupal::config('cas.settings')->get('error_handling.login_failure_page'));
  }

}
