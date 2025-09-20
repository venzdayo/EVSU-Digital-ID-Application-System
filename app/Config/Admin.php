<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class Admin extends BaseConfig
{
    public string $username = 'admin';
    public string $password = 'admin12345'; // Store hashed if you want security
}
