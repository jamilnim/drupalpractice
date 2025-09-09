<?php

namespace Drupal\hellomyname\Controller;

use Drupal\Core\Controller\ControllerBase;

class HelloNameController extends ControllerBase {

  public function content() {
    return [
      '#markup' => $this->t('Hello, James Bond'),
    ];
  }

  public function greeting($name) {
    return [
      '#markup' => $this->t('hello, @name!', ['@name' => $name]),
    ];
  }
}