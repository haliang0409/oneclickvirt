<?php

namespace App\Services;

use phpseclib3\Net\SSH2;
use phpseclib3\Crypt\PublicKeyLoader;

class SSHService
{
    protected $ssh;
    protected $host;
    protected $port;
    protected $username;
    protected $password;
    protected $privateKey;
    protected $timeout;

    public function __construct($host, $port = 22, $username = 'root', $password = null, $privateKey = null, $timeout = 30)
    {
        $this->host = $host;
        $this->port = $port;
        $this->username = $username;
        $this->password = $password;
        $this->privateKey = $privateKey;
        $this->timeout = $timeout;
    }

    public function connect()
    {
        $this->ssh = new SSH2($this->host, $this->port, $this->timeout);
        
        if ($this->privateKey) {
            $key = PublicKeyLoader::load($this->privateKey);
            if (!$this->ssh->login($this->username, $key)) {
                throw new \Exception("SSH Login failed with private key");
            }
        } elseif ($this->password) {
            if (!$this->ssh->login($this->username, $this->password)) {
                throw new \Exception("SSH Login failed with password");
            }
        } else {
             throw new \Exception("No credentials provided for SSH");
        }
    }

    public function exec($command)
    {
        if (!$this->ssh) {
            $this->connect();
        }
        return $this->ssh->exec($command);
    }

    public function disconnect()
    {
        if ($this->ssh) {
            $this->ssh->disconnect();
            $this->ssh = null;
        }
    }
}
