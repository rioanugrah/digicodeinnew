<?php

namespace App\Services;

use App\Models\Mikrotik\Voucher;
use App\Models\Mikrotik\VoucherProfile;
use Illuminate\Support\Facades\Log;
use RouterOS\Client;
use RouterOS\Config;
use RouterOS\Query;
use Throwable;

class MikrotikService
{
    private function client(): Client
    {
        $config = new Config([
            'host' => config('mikrotik.host'),
            'user' => config('mikrotik.username'),
            'pass' => config('mikrotik.password'),
            'port' => config('mikrotik.port'),
            'ssl' => config('mikrotik.ssl'),
            'timeout' => config('mikrotik.timeout'),
            'attempts' => 1,
        ]);

        return new Client($config);
    }

    public function testConnection(): array
    {
        try {
            $client = $this->client();
            $identity = $client->query('/system/identity/print')->read();
            return ['connected' => true, 'identity' => $identity[0]['name'] ?? 'MikroTik'];
        } catch (Throwable $e) {
            Log::warning('MikroTik connection failed', ['message' => $e->getMessage()]);
            return ['connected' => false, 'message' => 'Tidak dapat terhubung ke MikroTik. Periksa host, port, firewall, dan kredensial API.'];
        }
    }

    public function createVoucher(Voucher $voucher, VoucherProfile $profile): void
    {
        $client = $this->client();

        if ($voucher->type === 'hotspot') {
            $query = (new Query('/ip/hotspot/user/add'))
                ->equal('name', $voucher->username)
                ->equal('password', $voucher->password)
                ->equal('profile', $profile->router_profile)
                ->equal('comment', 'Voucher Manager #' . $voucher->id);

            if ($profile->duration_minutes) {
                $query->equal('limit-uptime', $profile->duration_minutes . 'm');
            }
            $client->query($query)->read();
            return;
        }

        $query = (new Query('/ppp/secret/add'))
            ->equal('name', $voucher->username)
            ->equal('password', $voucher->password)
            ->equal('service', 'pppoe')
            ->equal('profile', $profile->router_profile)
            ->equal('comment', 'Voucher Manager #' . $voucher->id);

        $client->query($query)->read();
    }

    public function removeVoucher(Voucher $voucher): void
    {
        $client = $this->client();
        $path = $voucher->type === 'hotspot' ? '/ip/hotspot/user/print' : '/ppp/secret/print';
        $rows = $client->query($path)->read();

        foreach ($rows as $row) {
            if (($row['name'] ?? null) === $voucher->username && !empty($row['.id'])) {
                $removePath = $voucher->type === 'hotspot'
                    ? '/ip/hotspot/user/remove'
                    : '/ppp/secret/remove';
                $client->query((new Query($removePath))->equal('.id', $row['.id']))->read();
                return;
            }
        }
    }

    public function activeHotspotUsers(): array
    {
        return $this->client()->query('/ip/hotspot/active/print')->read();
    }

    public function activePppUsers(): array
    {
        return $this->client()->query('/ppp/active/print')->read();
    }
}
