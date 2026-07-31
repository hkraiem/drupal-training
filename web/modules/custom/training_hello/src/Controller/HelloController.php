<?php

namespace Drupal\training_hello\Controller;

use Drupal\Core\Controller\ControllerBase;
use Drupal\training_hello\Service\RandomTipService;
use Symfony\Component\DependencyInjection\ContainerInterface;

/**
 * Returns responses for Training Hello routes.
 */
class HelloController extends ControllerBase {

  public function __construct(
    protected RandomTipService $randomTip,
  ) {}

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container) {
    return new static(
      $container->get('training_hello.random_tip'),
    );
  }

  /**
   * Builds the Hello page.
   */
  public function content() {
    $username = $this->currentUser()->getDisplayName();

    return [
      '#markup' => $this->t('Hello, @user! Tip: @tip', [
        '@user' => $username,
        '@tip' => $this->randomTip->getRandomTip(),
      ]),
    ];
  }

}
