<?php

/**
 * @file
 * Archivo para mostrar el hook
 */

namespace Drupal\rsvplist\Controller;

use Drupal\Core\Controller\ControllerBase;
use Drupal\Core\Database\Database;

class ReportController extends ControllerBase {

    //   protected $database;

    //   public function __construct() {
    //     $this->database = \Drupal::database();
    //   }
  
    /**
     * Loads RSVP entries from the database.
     * @return array|null
     *   An array of RSVP entries or NULL on failure.
     */
    protected function load(){
      try{
        $database = \Drupal::database();
        $select_query = $database->select('rsvplist', 'r');
        $select_query->join('users_field_data', 'u', 'r.uid = u.uid');
        $select_query->join('node_field_data', 'n', 'r.nid = n.nid');

        $select_query->fields('u', ['name'], 'user_name');
        $select_query->fields('n', ['title']);
        $select_query->fields('r', ['mail']);

        $entries = $select_query->execute()->fetchAll(\PDO::FETCH_ASSOC);

        return $entries;
      }
      catch (\Exception $e) {
        \Drupal::messenger()->addStatus(t('Error loading RSVP entries: @message', ['@message' => $e->getMessage()]));   
        return NULL;
      }

    }

    /**
     * Displays the RSVP report.
     * 
     * @return array
     *   A renderable array.
     */
    public function report() {
      $content = [];

      $content['message'] = [
        '#markup' => $this->t('Lista de usuarios que han hecho RSVP'),
      ];

      $headers = [
        t('Username'),
        t('Event'),
        t('Email'),
      ];

      $table_rows = $this->load();

      $content['table'] = [
        '#type' => 'table',
        '#header' => $headers,
        '#rows' => $table_rows,
        '#empty' => $this->t('No hay entradas de RSVP.'),
      ];

      $content['#cache']['max-age'] = 0;

      return $content;

    }

}
