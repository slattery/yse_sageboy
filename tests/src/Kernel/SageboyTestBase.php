<?php

declare(strict_types=1);

namespace Drupal\Tests\yse_sageboy\Kernel;

use Drupal\KernelTests\KernelTestBase;
use Drupal\Tests\user\Traits\UserCreationTrait;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Base class for tests that request the login pages.
 */
abstract class SageboyTestBase extends KernelTestBase {

  use UserCreationTrait;

  /**
   * {@inheritdoc}
   */
  protected static $modules = [
    'system',
    'user',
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
    $this->installSchema('user', ['users_data']);
    $this->installSchema('externalauth', ['authmap']);
    $this->installSchema('cas', ['cas_login_data']);
    $this->installConfig(['system', 'user', 'cas']);
    $this->config('cas.settings')
      ->set('server.hostname', 'cas.example.edu')
      ->set('server.path', '/cas')
      ->save();
    // Create the anonymous user and user 1, so that no test user is user 1.
    $this->setUpCurrentUser(['uid' => 0]);
    $this->createUser(values: ['uid' => 1]);
  }

  /**
   * Sends a request to the site.
   */
  protected function request(string $path, string $method = 'GET', array $data = []): Response {
    return $this->container->get('http_kernel')->handle(Request::create($path, $method, $data));
  }

  /**
   * Asserts that a response redirects to the CAS server.
   *
   * @param \Symfony\Component\HttpFoundation\Response $response
   *   The response.
   * @param array $service_query
   *   The query that the CAS server should send back to the site.
   */
  protected function assertCasRedirect(Response $response, array $service_query = []): void {
    $this->assertSame(302, $response->getStatusCode());
    $location = (string) $response->headers->get('Location');
    $this->assertStringStartsWith('https://cas.example.edu/cas/login?', $location);
    parse_str((string) parse_url($location, PHP_URL_QUERY), $query);
    $service = (string) $query['service'];
    $this->assertSame('/casservice', parse_url($service, PHP_URL_PATH));
    parse_str((string) parse_url($service, PHP_URL_QUERY), $actual);
    $this->assertSame($service_query, $actual);
  }

}
