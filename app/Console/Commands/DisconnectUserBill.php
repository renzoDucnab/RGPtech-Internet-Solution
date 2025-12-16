<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Carbon\Carbon;
use App\Models\Client;

class DisconnectUserBill extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:disconnect-user-bill';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Disconnect a user if bill is not paid';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $clients = Client::select(
            'clients.due_date',
            'clients.days_cut_due',
            'clients.auto_disconnect',
            'clients.email_address',
            'clients.cp_number',
            'client_bill.status as bill_status'
        )->leftJoin('client_bill', function ($join) {
            $join->on('clients.id', '=', 'client_bill.client_id')
                ->where('client_bill.status', 2);
        })->get();

        $today = Carbon::today()->format('Y-m-d');
        $manualCurrentDate = Carbon::create(2024, 1, 21)->format('Y-m-d');

        foreach ($clients as $client) {
            $dateDisconnect = Carbon::parse($client->due_date)->addDays($client->days_cut_due)->format('Y-m-d');

            if ($dateDisconnect == $today && $client->bill_status == 2 && $client->auto_disconnect == 1) {

                $ch = curl_init();

                $parameters = array(
                    'apikey' => 'e7c0b8412e20cb4a3af34f6f3d8b9433',
                    'number' =>  $client->cp_number,
                    'message' => 'Hi Thank you for paying your purchase lot with the total amount of  Always check your payment list to monitor your payment. Message from Sta. Rosa Memorial Chapel',
                    'sendername' => 'SEMAPHORE'
                );
                curl_setopt($ch, CURLOPT_URL, 'https://api.semaphore.co/api/v4/messages');
                curl_setopt($ch, CURLOPT_POST, 1);

                //Send the parameters set above with the request
                curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($parameters));

                // Receive response from server
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                $output = curl_exec($ch);

                if ($output === false) {
                    $this->error('cURL Error: ' . curl_error($ch));
                } else {
                    $this->info('SMS Sent Successfully');
                }

                curl_close($ch);

                //$this->info("Client with date cut {$dateDisconnect} you have been disconnect");
            }
        }
    }
}
