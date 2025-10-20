<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class Pusher extends BaseConfig
{
    public $appId;
    public $key;
    public $secret;
    public $cluster;
    public $useTLS = true;

    public function __construct()
    {
        parent::__construct();

        $this->appId = getenv('pusher.app_id');
        $this->key = getenv('pusher.key');
        $this->secret = getenv('pusher.secret');
        $this->cluster = getenv('pusher.cluster') ?: 'us2';
    }
}