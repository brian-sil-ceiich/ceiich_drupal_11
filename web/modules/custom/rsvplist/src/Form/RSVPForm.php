<?php

/**
 * @file    
 * Archivo para mostrar el hook
 */

namespace Drupal\rsvplist\Form;

use Drupal\Core\Form\FormBase;
use Drupal\Core\Form\FormStateInterface;

class RSVPForm extends FormBase {

  /**
   * {@inheritdoc}
   */
  public function getFormId() {
    return 'rsvplist_email_form';
  }

  /**
   * {@inheritdoc}
   */
  public function buildForm(array $form, FormStateInterface $form_state) {
    $node = \Drupal::routeMatch()->getParameter('node');

    if (!(is_null($node))) {
      $nid = $node->id();
    }
    else {
      $nid = 0;
    }

    $form['email'] = [
      '#type' => 'email',
      '#title' => $this->t('Correo Electrónico'),
      '#size' => 30,
      '#description' => $this->t('Por favor ingresa tu correo electrónico para novedades.'),
      '#required' => TRUE,
    ];
    $form['submit'] = [
      '#type' => 'submit',
      '#value' => $this->t('Enviar RSVP'),
    ];
    $form['nid'] = [
      '#type' => 'hidden',
      '#value' => $nid,
    ];

    return $form;
  }

  public function validateForm(array &$form, FormStateInterface $form_state) {

    // if (!filter_var($form_state->getValue('email'), FILTER_VALIDATE_EMAIL)) {
    //   $form_state->setErrorByName('email', $this->t('El correo electrónico no es válido'));
    // }
    $value = $form_state->getValue('email');
    if (!\Drupal::service('email.validator')->isValid($value)) {
      $form_state->setErrorByName('email', $this->t('El correo electrónico %mail no es válido', 
        ['%mail' => $value]));
    }

  }

  /**
   * {@inheritdoc}
   */
  public function submitForm(array &$form, FormStateInterface $form_state) {
    // $mail = $form_state->getValue('email');
    // $this->messenger()->addMessage($this->t('Gracias por tu RSVP, @email!', 
    // ['@email' => $form_state->getValue('email')]));

    try{
        $uid = \Drupal::currentUser()->id();
        $nid = $form_state->getValue('nid');
        $mail = $form_state->getValue('email');
        $created = \Drupal::time()->getRequestTime();

        $query = \Drupal::database()->insert('rsvplist');
        $query->fields([
          'uid',
          'nid',
          'mail',
          'created',
        ]);
        $query->values([
          $uid,
          $nid,
          $mail,
          $created,
        ]);
        $query->execute();

        // \Drupal::messenger()->addMessage(t('Tu RSVP ha sido guardado exitosamente.'));

        $this->messenger()->addMessage($this->t('Gracias por tu RSVP, @email!', 
        ['@email' => $mail]));
    }
    catch (\Exception $e) {
      \Drupal::messenger()->addMessage(t('Ocurrió un error al guardar tu RSVP. Por favor intenta de nuevo.'), 'error');
      \Drupal::logger('rsvplist')->error($e->getMessage());
      return;
    }
  }

}