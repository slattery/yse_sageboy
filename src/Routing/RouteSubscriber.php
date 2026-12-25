<?php

declare(strict_types=1);

namespace Drupal\yse_sageboy\Routing;

use Drupal\cas\Controller\ForceLoginController;
use Drupal\Core\Routing\RouteSubscriberBase;
use Symfony\Component\Routing\RouteCollection;

/**
 * Sends the login page to CAS.
 */
class RouteSubscriber extends RouteSubscriberBase {

  /**
   * {@inheritdoc}
   */
  protected function alterRoutes(RouteCollection $collection): void {
    $collection->get('user.login')?->setDefault('_controller', ForceLoginController::class . '::forceLogin');
    // Bots could use the JSON login address to try passwords.
    $collection->remove('user.login.http');
  }

}
