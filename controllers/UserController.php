<?php
// controllers/UserController.php

require_once __DIR__ . '/../models/UserModel.php';

class UserController {

  public function index(): void {
    $model = new UserModel();
    $users = $model->findAll();
    require __DIR__ . '/../views/user/list.php';
  }
}