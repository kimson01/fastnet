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

    'host' => setting(
    'mikrotik_host',
    env('MIKROTIK_HOST')
),

    'user' => setting(
    'mikrotik_user',
    env('MIKROTIK_USER')
),

    'pass' => setting(
    'mikrotik_pass',
    env('MIKROTIK_PASS')
),

    'port' => (int) setting(
    'mikrotik_port',
    8728
),

]);
        try {

    $this->client = new Client($config);

} catch (\Exception $e) {

    $this->client = null;

}
    }

    /*
    |--------------------------------------------------------------------------
    | CREATE HOTSPOT VOUCHER
    |--------------------------------------------------------------------------
    */

    public function createVoucher(
        $code,
        $profile,
        $duration
    ) {

        $query = (new Query('/ip/hotspot/user/add'))

            ->equal('server', 'all')

            ->equal('name', $code)

            ->equal('password', $code)

            ->equal('profile', $profile)

            ->equal('limit-uptime', $duration);

        if (!$this->client) {

    return [];

}

return $this->client
    ->query($query)
    ->read();
    }

    /*
    |--------------------------------------------------------------------------
    | ACTIVE HOTSPOT USERS
    |--------------------------------------------------------------------------
    */

    public function activeUsers()
    {
        $query = new Query(
            '/ip/hotspot/active/print'
        );

        if (!$this->client) {

    return [];

}

        return $this->client
            ->query($query)
            ->read();
    }

    /*
    |--------------------------------------------------------------------------
    | DISCONNECT HOTSPOT USER
    |--------------------------------------------------------------------------
    */

    public function disconnectUser($id)
    {
        $query = (new Query(
            '/ip/hotspot/active/remove'
        ))

        ->equal('.id', $id);

        if (!$this->client) {

    return [];

}

        return $this->client
            ->query($query)
            ->read();
    }

    /*
    |--------------------------------------------------------------------------
    | DISABLE HOTSPOT VOUCHER
    |--------------------------------------------------------------------------
    */

    public function disableVoucher($username)
    {
        $query = (new Query(
            '/ip/hotspot/user/set'
        ))

        ->equal('numbers', $username)

        ->equal('disabled', 'yes');

        if (!$this->client) {

    return [];

}

        return $this->client
            ->query($query)
            ->read();
    }

    /*
    |--------------------------------------------------------------------------
    | CREATE PPPoE SECRET
    |--------------------------------------------------------------------------
    */

    public function createPppoeSecret(
        $username,
        $password,
        $profile
    ) {

        $query = (new Query(
            '/ppp/secret/add'
        ))

        ->equal('name', $username)

        ->equal('password', $password)

        ->equal('service', 'pppoe')

        ->equal('profile', $profile);

        if (!$this->client) {

    return [];

}

        return $this->client
            ->query($query)
            ->read();
    }

    /*
    |--------------------------------------------------------------------------
    | ACTIVE PPPoE USERS
    |--------------------------------------------------------------------------
    */

    public function activePppoeUsers()
    {
        $query = new Query(
            '/ppp/active/print'
        );

        if (!$this->client) {

    return [];

}

        return $this->client
            ->query($query)
            ->read();
    }

    /*
    |--------------------------------------------------------------------------
    | DISCONNECT PPPoE USER
    |--------------------------------------------------------------------------
    */

    public function disconnectPppoeUser($id)
    {
        $query = (new Query(
            '/ppp/active/remove'
        ))

        ->equal('.id', $id);

        if (!$this->client) {

    return [];

}

        return $this->client
            ->query($query)
            ->read();
    }

  /*
|--------------------------------------------------------------------------
| DISABLE PPPoE SECRET
|--------------------------------------------------------------------------
*/

public function disablePppoeSecret($username)
{
    $query = (new Query(
        '/ppp/secret/set'
    ))

    ->equal('numbers', $username)

    ->equal('disabled', 'yes');

    if (!$this->client) {

    return [];

}

    return $this->client
        ->query($query)
        ->read();
}

    /*
    |--------------------------------------------------------------------------
    | ENABLE PPPoE SECRET
    |--------------------------------------------------------------------------
    */

    public function enablePppoeSecret($username)
    {
        $query = (new Query(
            '/ppp/secret/set'
        ))

        ->equal('numbers', $username)

        ->equal('disabled', 'no');

        if (!$this->client) {

    return [];

}

        return $this->client
            ->query($query)
            ->read();
    }

    /*
    |--------------------------------------------------------------------------
    | REMOVE PPPoE SECRET
    |--------------------------------------------------------------------------
    */

    public function removePppoeSecret($username)
    {
        $query = (new Query(
            '/ppp/secret/remove'
        ))

        ->equal('numbers', $username);

        if (!$this->client) {

    return [];

}

        return $this->client
            ->query($query)
            ->read();
    }

    /*
    |--------------------------------------------------------------------------
    | PPPoE SECRETS LIST
    |--------------------------------------------------------------------------
    */

    /*
|--------------------------------------------------------------------------
| PPP SECRETS
|--------------------------------------------------------------------------
*/

public function pppoeSecrets()
{
    if (!$this->client) {

        return [];

    }

    $query = new Query(
        '/ppp/secret/print'
    );

    if (!$this->client) {

    return [];

}
}

/*
|--------------------------------------------------------------------------
| HOTSPOT USERS
|--------------------------------------------------------------------------
*/

public function hotspotUsers()
{
    if (!$this->client) {

        return [];

    }

    $query = new Query(
        '/ip/hotspot/user/print'
    );

   if (!$this->client) {

    return [];

}


}
/*
|--------------------------------------------------------------------------
| CONNECTION STATUS
|--------------------------------------------------------------------------
*/

public function connected()
{
    return $this->client !== null;
}
/*
|--------------------------------------------------------------------------
| CREATE PPP PROFILE
|--------------------------------------------------------------------------
*/

public function createPppProfile(
    $name,
    $rate
)
{
    if (!$this->client) {

        return [];

    }

    $query = (new Query(
        '/ppp/profile/add'
    ))

    ->equal(
        'name',
        $name
    )

    ->equal(
        'rate-limit',
        $rate
    );

   return $this->safeQuery(
    $query
);
}
/*
|--------------------------------------------------------------------------
| HOTSPOT PROFILE
|--------------------------------------------------------------------------
*/

public function createHotspotProfile(
    $name,
    $rate
)
{
    if (!$this->client) {

        return [];

    }

    $query = (new Query(
        '/ip/hotspot/user/profile/add'
    ))

    ->equal(
        'name',
        $name
    )

    ->equal(
        'rate-limit',
        $rate
    );

    return $this->safeQuery(
    $query
);
}
public function pppProfileExists($name)
{
    if (!$this->client) {

        return false;

    }

    $query = (new Query(
        '/ppp/profile/print'
    ))

    ->where(
        'name',
        $name
    );

    $result = $this->safeQuery(
        $query
    );

    return !empty($result);
}
/*
|--------------------------------------------------------------------------
| PPP PROFILES
|--------------------------------------------------------------------------
*/

public function pppProfiles()
{
    if (!$this->client) {

        return [];

    }

    $query = new Query(
        '/ppp/profile/print'
    );

    return $this->client
        ->query($query)
        ->read();
}
/*
|--------------------------------------------------------------------------
| PPP SECRET EXISTS
|--------------------------------------------------------------------------
*/

public function pppSecretExists(
    $username
)
{
    if (!$this->client) {

        return false;

    }

    $query = (new Query(
        '/ppp/secret/print'
    ))

    ->where(
        'name',
        $username
    );

    $result = $this->client
        ->query($query)
        ->read();

    return !empty($result);
}
/*
|--------------------------------------------------------------------------
| HOTSPOT PROFILES
|--------------------------------------------------------------------------
*/

public function hotspotProfiles()
{
    if (!$this->client) {

        return [];

    }

    $query = new Query(
        '/ip/hotspot/user/profile/print'
    );

    return $this->client
        ->query($query)
        ->read();
}
/*
|--------------------------------------------------------------------------
| HOTSPOT USER EXISTS
|--------------------------------------------------------------------------
*/

public function hotspotUserExists(
    $username
)
{
    if (!$this->client) {

        return false;

    }

    $query = (new Query(
        '/ip/hotspot/user/print'
    ))

    ->where(
        'name',
        $username
    );

    $result = $this->client
        ->query($query)
        ->read();

    return !empty($result);
}
   /*
|--------------------------------------------------------------------------
| HOTSPOT PROFILE EXISTS
|--------------------------------------------------------------------------
*/

public function hotspotProfileExists(
    $name
)
{
    if (!$this->client) {

        return false;

    }

    $query = (new Query(
        '/ip/hotspot/user/profile/print'
    ))

    ->where(
        'name',
        $name
    );

    $result = $this->client
        ->query($query)
        ->read();

    return !empty($result);
}



/*
|--------------------------------------------------------------------------
| SAFE QUERY WITH RETRIES
|--------------------------------------------------------------------------
*/

protected function safeQuery(
    $query,
    $retries = 3
)
{
    if (!$this->client) {

        return [];

    }

    $attempt = 0;

    while ($attempt < $retries)
    {
        try {

            return $this->client
                ->query($query)
                ->read();

        } catch (\Exception $e) {

            $attempt++;

            sleep(1);

            if (
                $attempt >= $retries
            ) {
                return [];
            }
        }
    }

    return [];
}
}