<?php

declare(strict_types=1);

namespace Drupal\Tests\yse_sageboy\Kernel;

use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Psr7\Response as ServerResponse;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;

/**
 * Tests that the normal login page goes to CAS.
 */
#[Group('yse_sageboy')]
#[RunTestsInSeparateProcesses]
class CasLoginTest extends SageboyTestBase {

  /**
   * Tests that anonymous visitors are sent to the CAS server.
   */
  public function testLoginGoesToCas(): void {
    $this->assertCasRedirect($this->request('/user/login'));
  }

  /**
   * Tests that visitors come back to the page they wanted.
   */
  public function testDestinationIsKept(): void {
    $this->assertCasRedirect(
      $this->request('/user/login?destination=/node/5'),
      ['destination' => '/node/5'],
    );
  }

  /**
   * Tests that users who are logged in go to the page they wanted.
   */
  public function testLoggedInUserWithDestination(): void {
    $this->setUpCurrentUser();
    $response = $this->request('/user/login?destination=/node/5');
    $this->assertSame(302, $response->getStatusCode());
    $this->assertStringEndsWith('/node/5', (string) $response->headers->get('Location'));
  }

  /**
   * Tests that users who are logged in go to their profile, as in core.
   */
  public function testLoggedInUser(): void {
    $account = $this->setUpCurrentUser();
    $response = $this->request('/user/login');
    $this->assertSame(302, $response->getStatusCode());
    $this->assertStringEndsWith('/user/' . $account->id(), (string) $response->headers->get('Location'));
  }

  /**
   * Tests that a password can't be sent to core's JSON login address.
   */
  public function testJsonLoginIsRemoved(): void {
    $routes = $this->container->get('router.route_provider')->getRoutesByNames(['user.login', 'user.login.http']);
    $this->assertSame(['user.login'], array_keys($routes));
    $this->assertCasRedirect($this->request('/user/login?_format=json', 'POST'), ['_format' => 'json']);
  }

  /**
   * Tests a visitor who has a CAS account but no account on the site.
   */
  public function testCasUserWithoutAccount(): void {
    $xml = '<cas:serviceResponse xmlns:cas="http://www.yale.edu/tp/cas"><cas:authenticationSuccess><cas:user>stranger</cas:user></cas:authenticationSuccess></cas:serviceResponse>';
    $this->container->set('http_client', new Client([
      'handler' => HandlerStack::create(new MockHandler([new ServerResponse(200, [], $xml)])),
    ]));
    $this->container->get('module_handler')->loadInclude('yse_sageboy', 'install');
    yse_sageboy_install(FALSE);

    $response = $this->request('/casservice?ticket=ST-1');
    $this->assertSame(302, $response->getStatusCode());
    // The login page would lead straight back to the CAS server.
    $this->assertSame('/', $response->headers->get('Location'));
    $this->assertCount(1, $this->container->get('messenger')->messagesByType('error'));
  }

}
