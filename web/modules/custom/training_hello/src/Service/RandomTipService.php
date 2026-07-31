<?php

namespace Drupal\training_hello\Service;

/**
 * Provides a random cooking tip.
 */
class RandomTipService {

  /**
   * Cooking tips to choose from.
   *
   * @var string[]
   */
  protected array $tips = [
    'Always read the whole recipe before you start cooking.',
    'Taste as you go — seasoning is easier to add than to remove.',
    'Let meat rest a few minutes after cooking for juicier results.',
  ];

  /**
   * Returns a random cooking tip.
   */
  public function getRandomTip(): string {
    return $this->tips[array_rand($this->tips)];
  }

}
