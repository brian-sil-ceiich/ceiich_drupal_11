<?php

/**
 * @file
 * Archivo para mostrar el hook
 * enlazado a Drupal en mymodule.routing.yml.
 */

namespace Drupal\mymodule\Controller;

use Drupal\Core\Controller\ControllerBase;

class FirstController extends ControllerBase {
 
  public function simpleContent() {
    return [
      '#type' => 'markup',
      '#markup' => t(string:'Hola Mundo de Drupal
                        , este es el texto de Brian :) ;)'),
    ];
  }

  public function variableContent($name_1, $name_2) {
    return [
      '#type' => 'markup',
      '#markup' => t('Hola @name1: tu nombre es @name2', 
        ['@name1' => $name_1, '@name2' => $name_2]),
    ];
  }
}