protected function schedule($schedule)
{
    $schedule->command('pembayaran:generate')->monthlyOn(1, '00:00');
}