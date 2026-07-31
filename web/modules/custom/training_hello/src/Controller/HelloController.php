<?php

namespace Drupal\training_hello\Controller;

use Drupal\Core\Controller\ControllerBase;
use Drupal\training_hello\Service\RandomTipService;
use Symfony\Component\DependencyInjection\ContainerInterface;

class HelloController extends ControllerBase {

  public function __construct(
    protected RandomTipService $randomTip,
  ) {}

  public static function create(ContainerInterface $container) {
    return new static(
      $container->get('training_hello.random_tip'),
    );
  }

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
