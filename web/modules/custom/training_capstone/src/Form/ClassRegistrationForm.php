<?php

namespace Drupal\training_capstone\Form;

use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\Core\Form\FormBase;
use Drupal\Core\Form\FormStateInterface;
use Symfony\Component\DependencyInjection\ContainerInterface;

/**
 * Provides a form for registering for a Cooking Class.
 */
class ClassRegistrationForm extends FormBase {

  public function __construct(
    protected EntityTypeManagerInterface $entityTypeManager,
  ) {}

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container) {
    return new static(
      $container->get('entity_type.manager'),
    );
  }

  /**
   * {@inheritdoc}
   */
  public function getFormId() {
    return 'training_capstone_class_registration_form';
  }

  /**
   * {@inheritdoc}
   */
  public function buildForm(array $form, FormStateInterface $form_state) {
    $storage = $this->entityTypeManager->getStorage('node');
    $nids = $storage->getQuery()
      ->condition('type', 'cooking_class')
      ->condition('status', 1)
      ->accessCheck(TRUE)
      ->execute();

    $options = [];
    foreach ($storage->loadMultiple($nids) as $node) {
      $options[$node->id()] = $node->label();
    }

    $form['name'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Your name'),
      '#required' => TRUE,
    ];

    $form['email'] = [
      '#type' => 'email',
      '#title' => $this->t('Your email'),
      '#required' => TRUE,
    ];

    $form['class'] = [
      '#type' => 'select',
      '#title' => $this->t('Class'),
      '#options' => $options,
      '#required' => TRUE,
    ];

    $form['actions']['submit'] = [
      '#type' => 'submit',
      '#value' => $this->t('Register'),
    ];

    return $form;
  }

  /**
   * {@inheritdoc}
   */
  public function submitForm(array &$form, FormStateInterface $form_state) {
    $node = $this->entityTypeManager->getStorage('node')->load($form_state->getValue('class'));

    $this->messenger()->addStatus($this->t('Thanks @name, you are registered for @class!', [
      '@name' => $form_state->getValue('name'),
      '@class' => $node ? $node->label() : $this->t('the selected class'),
    ]));
  }

}
