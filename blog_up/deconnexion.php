<?php
require_once 'config.php';
session_destroy();
rediriger(SITE_URL.'/index.php');
