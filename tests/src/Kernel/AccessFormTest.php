<?php

declare(strict_types=1);

namespace Drupal\Tests\yse_sageboy\Kernel;

use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;
use Symfony\Component\HttpFoundation\Response;

/**
 * Tests the page with Drupal's own login form.
 */
#[Group('yse_sageboy')]
#[RunTestsInSeparateProcesses]
class AccessFormTest extends SageboyTestBase {

  /**
   * Logs in with a name and a password.
   */
  protected function logIn(string $name, string $password): Response {
    return $this->request('/sageboy/accessform', 'POST', [
      'form_id' => 'user_login_form',
      'name' => $name,
      'pass' => $password,
      'op' => 'Log in',
    ]);
  }

  /**
   * Tests that the page shows the form with the module's heading.
   */
  public function testForm(): void {
    $response = $this->request('/sageboy/accessform');
    $this->assertSame(200, $response->getStatusCode());
    $this->setRawContent((string) $response->getContent());
    $this->assertCount(1, $this->cssSelect('div.grid-container form.user-login-form input[name="pass"]'));
    $this->assertSame('Værsågod, Sageboy Kroonsdòttir.', (string) $this->cssSelect('div.grid-container > h3')[0]);
  }

  /**
   * Tests that the page works in maintenance mode.
   */
  public function testMaintenanceMode(): void {
    $this->container->get('state')->set('system.maintenance_mode', TRUE);
    $this->assertSame(200, $this->request('/sageboy/accessform')->getStatusCode());
  }

  /**
   * Tests logging in with a Drupal password.
   */
  public function testPasswordLogin(): void {
    $account = $this->createUser(name: 'sageboy');
    $response = $this->logIn('sageboy', $account->pass_raw);
    $this->assertSame(303, $response->getStatusCode());
    $this->assertStringContainsString('/user/' . $account->id() . '?', (string) $response->headers->get('Location'));
    $this->assertEquals($account->id(), $this->container->get('current_user')->id());
  }

  /**
   * Tests logging in with a wrong password.
   */
  public function testWrongPassword(): void {
    $this->createUser(name: 'sageboy');
    $response = $this->logIn('sageboy', 'wrong');
    $this->assertSame(200, $response->getStatusCode());
    $this->assertStringContainsString('Unrecognized username or password.', (string) $response->getContent());
    $this->assertTrue($this->container->get('current_user')->isAnonymous());
  }

  /**
   * Tests that accounts linked to CAS can't use the form.
   */
  public function testCasAccount(): void {
    $account = $this->createUser(name: 'casuser');
    $this->container->get('externalauth.authmap')->save($account, 'cas', 'netid');
    $this->assertSame(200, $this->logIn('casuser', $account->pass_raw)->getStatusCode());
    $this->assertTrue($this->container->get('current_user')->isAnonymous());
  }

  /**
   * Tests that users who are logged in can't open the page.
   */
  public function testLoggedInUser(): void {
    $this->setUpCurrentUser();
    $this->assertSame(403, $this->request('/sageboy/accessform')->getStatusCode());
  }

}
