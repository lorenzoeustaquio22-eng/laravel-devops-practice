<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use App\Models\Verse;
use App\Mail\VerseMail;

class SendVerseEmail extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:send-verse-email';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        try {
                // $verse = Verse::inRandomOrder()->first();

                // select only unsent verses
                $verse = Verse::whereNull('sent_at')->inRandomOrder()->first();

                if (!$verse) {

                    // midnight reset
                    Verse::query()->update(['sent_at' => null]);
                    $verse = Verse::inRandomOrder()->first();
                }

                // mark as sent
                $verse->sent_at = now();
                $verse->save();

                Mail::raw($verse->message, function ($mail) {
                    $mail->to('dummyaquila123@gmail.com')
                        ->subject('Test Verse');
                });

                $this->info('Email sent');

            } catch (\Exception $e) {
                dd($e->getMessage()); // FORCE SHOW ERROR
              }

        // get random verse
        // $verse = Verse::inRandomOrder()->first();

        // if ($verse) {
        //     // Mail::to('dummyaquila123@gmail.com')->send(new VerseMail($verse->message));
        //      Mail::to('christiangalsim26@gmail.com')->send(new VerseMail($verse->message));
        // }

        // return 0;
    }
}
