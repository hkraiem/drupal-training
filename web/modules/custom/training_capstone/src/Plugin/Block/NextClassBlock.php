<?php

namespace Drupal\training_capstone\Plugin\Block;

use Drupal\Core\Block\Attribute\Block;
use Drupal\Core\Block\BlockBase;
use Drupal\Core\Plugin\ContainerFactoryPluginInterface;
use Drupal\Core\StringTranslation\TranslatableMarkup;
use Drupal\training_capstone\Service\UpcomingClassService;
use Symfony\Component\DependencyInjection\ContainerInterface;

/**
 * Provides a 'Next Cooking Class' block.
 */
#[Block(
  id: 'training_capstone_next_class',
  admin_label: new TranslatableMarkup('Next Cooking Class'),
)]
class NextClassBlock extends BlockBase implements ContainerFactoryPluginInterface {

  public function __construct(
    array $configuration,
    $plugin_id,
    $plugin_definition,
    protected UpcomingClassService $upcomingClass,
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
      $container->get('training_capstone.upcoming_class'),
    );
  }

  /**
   * {@inheritdoc}
   */
  public function build() {
    $class = $this->upcomingClass->getNextClass();

    if (!$class) {
      return [
        '#markup' => $this->t('No upcoming classes scheduled.'),
      ];
    }

    return [
      '#markup' => $this->t('Next class: @title', ['@title' => $class->label()]),
      '#cache' => [
        'tags' => $class->getCacheTags(),
      ],
    ];
  }

}
