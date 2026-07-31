<?php

namespace Drupal\training_hello\Controller;

use Drupal\Core\Controller\ControllerBase;

class HelloController extends ControllerBase {

  public function content() {
    $username = $this->currentUser()->getDisplayName();

    return [
      '#markup' => $this->t('Hello, @user! This page is rendered by a custom controller.', ['@user' => $username]),
    ];
  }

}
