<?php

/**
 * @file
 * Archivo para mostrar el hook
 */

namespace Drupal\rsvplist;

use Drupal\Core\Database\Connection;
use Drupal\node\Entity\Node;

class EnablerService {

  protected $database;

  public function __construct(Connection $connection) {
    $this->database = $connection;
  }

  /**
   * Checks if RSVP is enabled for a given content type.
   *
   * @param Node $node
   *   The machine name of the content type.
   *
   * @return bool
   *   TRUE if RSVP is enabled for the content type, FALSE otherwise.
   */
  public function isEnabled(Node &$node) {
    if ($node->isNew()) {
      return FALSE;
    }   
    try{
        $select_query = $this->database->select('rsvplist_enabled', 'r');
        $select_query->fields('r', ['nid']);
        $select_query->condition('nid', $node->id());
        $enabled = $select_query->execute();
        
        return !(empty($enabled->fetchCol()));


        }
        catch (\Exception $e) {
        \Drupal::messenger()->addError(t('Error checking RSVP status: @message', ['@message' => $e->getMessage()]));   
        return NULL;
    }
  }

    /**
     * Enables RSVP for a given content type.
     *
     * @param Node $node
     * @throws \Exception
     *   The machine name of the content type.
     */
  public function setEnabled(Node &$node) {
    try{
        if(!($this->isEnabled($node))) 
            {
                $insert = $this->database->insert('rsvplist_enabled');
                $insert->fields(['nid']);
                $insert->values([$node->id()]);
                $insert->execute();
            }
        }
        catch (\Exception $e) {
        \Drupal::messenger()->addError(t('Error enabling RSVP: @message', ['@message' => $e->getMessage()]));   
        return NULL;
    }
  }

    /**
     * Enables RSVP for a given content type.
     *
     * @param Node $node
     * @throws \Exception
     *   The machine name of the content type.
     */
  public function delEnabled(Node &$node) {
    try{
            $delete = $this->database->delete('rsvplist_enabled');
            $delete->condition('nid', $node->id());
            $delete->execute();
        }
        catch (\Exception $e) {
        \Drupal::messenger()->addError(t('Error enabling RSVP: @message', ['@message' => $e->getMessage()]));   
        return NULL;
    }
  }

}