<?php

namespace Drupal\training_hello\Plugin\Block;

use Drupal\Core\Block\Attribute\Block;
use Drupal\Core\Block\BlockBase;
use Drupal\Core\Plugin\ContainerFactoryPluginInterface;
use Drupal\Core\StringTranslation\TranslatableMarkup;
use Drupal\training_hello\Service\RandomTipService;
use Symfony\Component\DependencyInjection\ContainerInterface;

/**
 * Provides a 'Random Cooking Tip' block.
 */
#[Block(
  id: 'training_hello_random_tip',
  admin_label: new TranslatableMarkup('Random Cooking Tip'),
)]
class RandomTipBlock extends BlockBase implements ContainerFactoryPluginInterface {

  public function __construct(
    array $configuration,
    $plugin_id,
    $plugin_definition,
    protected RandomTipService $randomTip,
  ) {
    parent::__construct($configuration, $plugin_id, $plugin_definition);
  }

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container, array $configuration, $plugin_id, $plugin_definition) {
    return new static(
      $configuration,
      $plugin_id,
      $plugin_definition,
      $container->get('training_hello.random_tip'),
    );
  }

  /**
   * {@inheritdoc}
   */
  public function build() {
    return [
      '#markup' => $this->randomTip->getRandomTip(),
    ];
  }

}
