<?php

declare(strict_types=1);

final class ReportApp
{
    private array $orders;
    private string $file;
    private string $logFile;
    private int $validOrders = 0;
    private int $totalPaid = 0;
    private float $avgAmount = 0.0;

    public function __construct(
        array $orders,
        string $file
    )
    {
        $this->orders = $orders;
        $this->file = $file;
        $this->logFile = __DIR__ . '/app.log';

        $this->log('Start report');
    }

    public function process(): void
    {
        foreach ($this->orders as $order) {
            if ($this->isValidPaidOrder($order)) {
                $this->validOrders++;
                $this->totalPaid += (int) $order['amount'];
            }
        }

        $this->avgAmount = $this->validOrders > 0
            ? $this->totalPaid / $this->validOrders
            : 0.0;

        $this->log('Orders processed');
    }

    public function write(): void
    {
        $result = file_put_contents(
            $this->file,
            $this->summary(),
            LOCK_EX,
        );

        if ($result === false) {
            $this->log('Failed to write report file');
            throw new RuntimeException('Cannot write report file');
        }

        $this->log('Report written to ' . $this->file);
    }

    public function summary(): string
    {
        return
            'Start report' . PHP_EOL .
            'Valid orders: ' . $this->validOrders . PHP_EOL .
            'Total paid: ' . $this->totalPaid . PHP_EOL .
            'Avg amount: ' . number_format($this->avgAmount, 0, '.', '') . PHP_EOL .
            'File: ' . $this->file . PHP_EOL;
    }

    public function __destruct()
    {
        $this->log('Finish report');
    }

    private function isValidPaidOrder(array $order): bool
    {
        return isset($order['status'], $order['amount'])
            && $order['status'] === 'paid'
            && is_numeric($order['amount'])
            && (int) $order['amount'] > 0;
    }

    private function log(string $message): void
    {
        file_put_contents(
            $this->logFile,
            '[' . date('Y-m-d H:i:s') . '] ' . $message . PHP_EOL,
            FILE_APPEND | LOCK_EX
        );
    }
}

$orders = [
    ['id' => 1, 'user' => 'Ivan', 'amount' => 100, 'status' => 'paid'],
    ['id' => 2, 'user' => 'Oksana', 'amount' => -50, 'status' => 'paid'],
    ['id' => 3, 'user' => 'Ivan', 'amount' => 200, 'status' => 'pending'],
    ['id' => 4, 'user' => 'Petro', 'amount' => 300, 'status' => 'paid'],
];

try {
    $app = new ReportApp($orders, __DIR__ . '/report.txt');
    $app->process();
    $app->write();

    echo $app->summary();
} catch (Throwable $exception) {
    file_put_contents(
        __DIR__ . '/app.log',
        '[' . date('Y-m-d H:i:s') . '] ERROR: ' . $exception->getMessage() . PHP_EOL,
        FILE_APPEND | LOCK_EX
    );

    echo 'Error: ' . $exception->getMessage() . PHP_EOL;
    exit(1);
}