<?php

namespace Drupal\training_hello\Form;

use Drupal\Core\Form\FormBase;
use Drupal\Core\Form\FormStateInterface;

/**
 * Provides a form for suggesting a cooking tip.
 */
class TipSuggestionForm extends FormBase {

  /**
   * {@inheritdoc}
   */
  public function getFormId() {
    return 'training_hello_tip_suggestion_form';
  }

  /**
   * {@inheritdoc}
   */
  public function buildForm(array $form, FormStateInterface $form_state) {
    $form['tip'] = [
      '#type' => 'textarea',
      '#title' => $this->t('Your cooking tip'),
      '#required' => TRUE,
      '#description' => $this->t('Keep it under 200 characters.'),
    ];

    $form['actions']['submit'] = [
      '#type' => 'submit',
      '#value' => $this->t('Submit tip'),
    ];

    return $form;
  }

  /**
   * {@inheritdoc}
   */
  public function validateForm(array &$form, FormStateInterface $form_state) {
    if (strlen($form_state->getValue('tip')) > 200) {
      $form_state->setErrorByName('tip', $this->t('Your tip is too long - keep it under 200 characters.'));
    }
  }

  /**
   * {@inheritdoc}
   */
  public function submitForm(array &$form, FormStateInterface $form_state) {
    $this->messenger()->addStatus($this->t('Thanks! Your tip was received: @tip', [
      '@tip' => $form_state->getValue('tip'),
    ]));
  }

}
