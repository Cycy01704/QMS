<?php

namespace App\Services;

use App\Models\Queue;
use App\Models\Setting;
use Exception;
use Illuminate\Support\Facades\Log;
use Mike42\Escpos\PrintConnectors\WindowsPrintConnector;
use Mike42\Escpos\Printer;

class PrintService
{
    public function printTicket(Queue $queue)
    {
        $printerName = Setting::get('printer_name');

        if (!$printerName) {
            Log::warning('Printer name not configured. Skipping print.');
            return false;
        }

        try {
            $connector = new WindowsPrintConnector($printerName);
            $printer = new Printer($connector);

            $siteName = Setting::get('site_name', 'QMS');

            // Header
            $printer->setJustification(Printer::JUSTIFY_CENTER);
            $printer->setEmphasis(true);
            $printer->setTextSize(2, 2);
            $printer->text($siteName . "\n");
            $printer->setEmphasis(false);
            $printer->setTextSize(1, 1);
            $printer->text("--------------------------------\n");

            // Queue Number
            $printer->feed(1);
            $printer->setTextSize(4, 4);
            $printer->setEmphasis(true);
            $printer->text($queue->queue_number . "\n");
            $printer->setEmphasis(false);
            $printer->setTextSize(1, 1);
            
            // Service Name
            $printer->feed(1);
            $printer->setEmphasis(true);
            $printer->text($queue->transaction->name . "\n");
            $printer->setEmphasis(false);
            
            // Footer
            $printer->feed(1);
            $printer->text("--------------------------------\n");
            $printer->text($queue->created_at->format('F j, Y h:i A') . "\n");
            $printer->feed(2);

            // Cut the paper
            $printer->cut();
            $printer->close();

            return true;
        } catch (Exception $e) {
            Log::error('Failed to print ticket: ' . $e->getMessage());
            return false;
        }
    }
}
