<?php

declare(strict_types=1);

namespace Drupal\yse_sageboy\Hook;

use Drupal\Core\Hook\Attribute\Hook;
use Drupal\Core\Routing\RouteMatchInterface;
use Drupal\Core\StringTranslation\StringTranslationTrait;
use Drupal\Core\Url;

/**
 * Hook implementations for yse_sageboy.
 */
class YseSageboyHooks {

  use StringTranslationTrait;

  /**
   * Implements hook_help().
   */
  #[Hook('help')]
  public function help(string $route_name, RouteMatchInterface $route_match): ?string {
    if ($route_name !== 'help.page.yse_sageboy') {
      return NULL;
    }
    $topic = Url::fromRoute('help.help_topic', ['id' => 'yse_sageboy.logging_in']);
    return '<h2>' . $this->t('About') . '</h2>'
      . '<p>' . $this->t('The YSE Sageboy module sends the login page to CAS, and shows the normal login form at another address. See <a href=":topic">Logging in with CAS or a Drupal password</a> for details.', [':topic' => $topic->toString()]) . '</p>';
  }

}
