<?php
namespace App\Console\Commands;

use App\Notifications\GenerateBillNotification;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\Client;

class GenerateBills extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:generate-bills';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate bills for clients';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting to generate bills...');

        $clients = Client::leftjoin('client_bill','clients.id', 'client_bill.client_id')
                        ->select('client_bill.month_pay', 'client_bill.gen_before_due', 'clients.email_address', 'clients.cp_number')
                        ->where('client_bill.status', 0)
                        ->get();
        
        $today = Carbon::today()->format('Y-m-d');
        $manualCurrentDate = Carbon::create(2024, 03, 10)->format('Y-m-d');

        foreach ($clients as $client) {
            $dateGenerate = Carbon::parse($client->gen_before_due)->format('Y-m-d');
            
            if ($today ==  $dateGenerate) {
                $this->info('Sending bill for client: ' . $client->email_address);

               $ch = curl_init();
                    
                    $semaphore = DB::table('semaphore')->first();

                    $parameters = array(
                        'apikey' => $semaphore->api_key,
                        'number' =>  $client->cp_number,
                        'message' => $semaphore->generatebill_message,
                        'sendername' => ''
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

                $this->info('Bill sent successfully for client: ' . $client->email_address);
            }
        }

        $this->info('Bills generation completed.');
    }
}

