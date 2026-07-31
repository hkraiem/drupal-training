<?php

namespace Drupal\training_hello\Service;

class RandomTipService {

  protected array $tips = [
    'Always read the whole recipe before you start cooking.',
    'Taste as you go — seasoning is easier to add than to remove.',
    'Let meat rest a few minutes after cooking for juicier results.',
  ];

  public function getRandomTip(): string {
    return $this->tips[array_rand($this->tips)];
  }

}
