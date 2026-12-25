<?php

declare(strict_types=1);

namespace Drupal\yse_sageboy\EventSubscriber;

use Drupal\Core\Routing\RouteMatch;
use Drupal\Core\Session\AccountInterface;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpKernel\Event\ResponseEvent;
use Symfony\Component\HttpKernel\KernelEvents;

/**
 * Lets the login page go to CAS if its address has a destination.
 *
 * Drupal replaces the target of a redirect with the destination in the address,
 * so visitors would go there without logging in. The CAS module prevents this
 * for its own login routes only. The destination is not lost: it is part of the
 * address that the CAS server sends the visitor back to.
 *
 * @see \Drupal\cas\Subscriber\CasLoginRedirectSubscriber
 */
class LoginDestinationSubscriber implements EventSubscriberInterface {

  public function __construct(
    protected AccountInterface $currentUser,
  ) {}

  /**
   * {@inheritdoc}
   */
  public static function getSubscribedEvents(): array {
    // Act before RedirectResponseSubscriber::checkRedirectUrl(), which has
    // priority 0.
    return [KernelEvents::RESPONSE => ['onResponse', 5]];
  }

  /**
   * Removes the destination from requests for the login page.
   */
  public function onResponse(ResponseEvent $event): void {
    $request = $event->getRequest();
    // Users who are logged in are not sent to CAS, so they keep theirs.
    if ($this->currentUser->isAnonymous() && RouteMatch::createFromRequest($request)->getRouteName() === 'user.login') {
      $request->query->remove('destination');
    }
  }

}
