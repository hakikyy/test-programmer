<?php

namespace App\Console\Commands;

use App\Models\Kategori;
use App\Models\Produk;
use App\Models\Status;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class FetchApiData extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'api:fetch';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Fetch data from external API and sync to database';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Fetching data from API...');

        $url = 'https://recruitment.fastprint.co.id/tes/api_tes_programmer';

        try {
            // Get date in format DD-MM-YY
            $today = now();
            $day = $today->format('d');
            $month = $today->format('m');
            $year = $today->format('y');

            // Generate credentials
            $username = 'tesprogrammer' . $day . $month . $year . 'C23';
            $passwordRaw = 'bisacoding-' . $day . '-' . $month . '-' . $year;
            $password = md5($passwordRaw);

            // First GET request to get session cookie
            $getResponse = Http::withOptions([
                'verify' => false,
            ])->get($url);

            $cookies = $getResponse->cookies();
            $sessionCookie = null;

            foreach ($cookies as $cookie) {
                if (strpos($cookie, 'ci_session') !== false) {
                    preg_match('/ci_session=([^;]+)/', $cookie, $matches);
                    if (isset($matches[1])) {
                        $sessionCookie = 'ci_session=' . $matches[1];
                    }
                }
            }

            // POST request with credentials
            $response = Http::withOptions([
                'verify' => false,
            ])->asForm()->withHeaders([
                'Cookie' => $sessionCookie,
            ])->post($url, [
                'username' => $username,
                'password' => $password,
            ]);

            if ($response->status() !== 200) {
                $this->error('Failed to fetch data. Status: ' . $response->status());
                return;
            }

            $data = $response->json();

            if ($data['error'] !== 0) {
                $this->error('API Error: ' . $data['ket']);
                return;
            }

            $this->info('✓ Successfully fetched ' . count($data['data']) . ' products from API');

            // Start syncing data
            $this->syncData($data['data']);
        } catch (\Exception $e) {
            $this->error('Error: ' . $e->getMessage());
            $this->error($e->getTraceAsString());
        }
    }

    private function syncData($apiData)
    {
        $bar = $this->output->createProgressBar(count($apiData));
        $bar->start();

        $createdCount = 0;
        $updatedCount = 0;

        foreach ($apiData as $item) {
            // Save or create kategori
            $kategori = Kategori::firstOrCreate(
                ['nama_kategori' => trim($item['kategori'])],
                ['nama_kategori' => trim($item['kategori'])]
            );

            // Save or create status
            $status = Status::firstOrCreate(
                ['nama_status' => trim($item['status'])],
                ['nama_status' => trim($item['status'])]
            );

            // Save or update produk
            $produk = Produk::updateOrCreate(
                ['id_produk' => $item['id_produk']],
                [
                    'nama_produk' => trim($item['nama_produk']),
                    'harga' => (int)$item['harga'],
                    'kategori_id' => $kategori->id_kategori,
                    'status_id' => $status->id_status,
                ]
            );

            if ($produk->wasRecentlyCreated) {
                $createdCount++;
            } else {
                $updatedCount++;
            }

            $bar->advance();
        }

        $bar->finish();
        $this->line('');
        $this->info('✓ Created: ' . $createdCount . ' produk');
        $this->info('✓ Updated: ' . $updatedCount . ' produk');
        $this->info('✓ Sync selesai!');
    }
}
