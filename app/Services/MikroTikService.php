<?php

namespace App\Services;

use RouterOS\Client;
use RouterOS\Config;
use RouterOS\Query;

class MikroTikService
{
    protected $client;

    public function __construct()
    {
        $config = new Config([
            'host' => '192.168.56.2',
            'user' => 'admin',
            'pass' => 'admin',
            'port' => 8728,
        ]);

        $this->client = new Client($config);
    }

public function createVoucher(
    $code,
    $profile,
    $duration
)
{
    $query = (new Query('/ip/hotspot/user/add'))

        ->equal('server', 'all')

        ->equal('name', $code)

        ->equal('password', $code)

        ->equal('profile', $profile)

        ->equal('limit-uptime', $duration);

    $response = $this->client
        ->query($query)
        ->read();

    return $response;
}
public function activeUsers()
{
    $query = new Query('/ip/hotspot/active/print');

    return $this->client
        ->query($query)
        ->read();
}
public function disconnectUser($id)
{
    $query = (new Query('/ip/hotspot/active/remove'))
        ->equal('.id', $id);

    return $this->client
        ->query($query)
        ->read();
}
public function disableVoucher($username)
{
    $query = (new Query(
        '/ip/hotspot/user/set'
    ))
    ->equal('numbers', $username)

    ->equal('disabled', 'yes');

    return $this->client
        ->query($query)
        ->read();
}
}
