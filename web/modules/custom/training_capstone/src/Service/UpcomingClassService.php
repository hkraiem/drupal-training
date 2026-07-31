<?php

namespace Drupal\training_capstone\Service;

use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\node\NodeInterface;

/**
 * Finds the next upcoming Cooking Class.
 */
class UpcomingClassService {

  public function __construct(
    protected EntityTypeManagerInterface $entityTypeManager,
  ) {}

  /**
   * Returns the soonest published Cooking Class node in the future.
   */
  public function getNextClass(): ?NodeInterface {
    $storage = $this->entityTypeManager->getStorage('node');
    $nids = $storage->getQuery()
      ->condition('type', 'cooking_class')
      ->condition('status', 1)
      ->condition('field_class_date.value', gmdate('Y-m-d\TH:i:s'), '>=')
      ->sort('field_class_date.value', 'ASC')
      ->range(0, 1)
      ->accessCheck(TRUE)
      ->execute();

    if (empty($nids)) {
      return NULL;
    }

    return $storage->load(reset($nids));
  }

}
