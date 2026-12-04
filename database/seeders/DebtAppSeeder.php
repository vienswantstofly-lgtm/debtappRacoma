<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DebtAppSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();
        $first = ['Juan', 'Maria', 'Pedro', 'Ana', 'Jose', 'Rosa'];
        $last = ['Dela Cruz', 'Santos', 'Reyes', 'Garcia', 'Lopez'];
        $towns = ['Clarin', 'Tubigon', 'Loon', 'Calape', 'Inabanga'];
        $types = ['Personal', 'Business', 'Salary'];

        // 30 debtors so you can also test pagination (25 per page)
        for ($i = 1; $i <= 30; $i++) {
            $fname = $first[$i % 6];
            $lname = $last[$i % 5];

            $debtorId = DB::table('debtors')->insertGetId([
                'fname' => $fname,
                'lname' => $lname,
                'barangay' => 'Barangay ' . $i,
                'town' => $towns[$i % 5],
                'province' => 'Bohol',
                'email' => "debtor{$i}@example.com",
                'cel_no' => '0917' . str_pad($i, 7, '0', STR_PAD_LEFT),
                'reference' => 'Reference ' . $i,
                'reference_no' => '0918' . str_pad($i, 7, '0', STR_PAD_LEFT),
                'occupation' => 'Occupation ' . $i,
                'credit_limit' => 20000 + ($i * 1000),
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            // The last debtor gets no loan, to test the "No loans" message
            if ($i === 30) {
                continue;
            }

            $principal = 5000 * (1 + $i % 5);
            $terms = 3;
            $start = now()->subMonths(3)->startOfMonth();

            $loanId = DB::table('loans')->insertGetId([
                'debtor_id' => $debtorId,
                'type' => $types[$i % 3],
                'principal' => $principal,
                'terms' => $terms,
                'interest_rate' => 5,
                'start_date' => $start->toDateString(),
                'end_date' => $start->copy()->addMonths($terms)->toDateString(),
                'status' => 'Active',
                'release_date' => $start->toDateString(),
                'remarks' => 'Sample loan',
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            $principalPart = round($principal / $terms, 2);
            $interest = round($principal * 0.05, 2);

            for ($m = 1; $m <= $terms; $m++) {
                $dueDate = $start->copy()->addMonths($m)->toDateString();

                $scheduleId = DB::table('payment_schedules')->insertGetId([
                    'loan_id' => $loanId,
                    'date' => $dueDate,
                    'payable' => $principalPart + $interest,
                    'principal' => $principalPart,
                    'interest' => $interest,
                    'balance' => max(0, $principal - ($principalPart * $m)),
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);

                // The first 2 schedules are already paid
                if ($m <= 2) {
                    $paymentId = DB::table('payments')->insertGetId([
                        'receipt_no' => ($i * 10) + $m,
                        'paid_at' => $dueDate . ' 09:00:00',
                        'method' => 'Cash',
                        'amount' => $principalPart + $interest,
                        'payer' => "$fname $lname",
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);

                    DB::table('paid_payment_schedules')->insert([
                        'payment_id' => $paymentId,
                        'payment_schedule_id' => $scheduleId,
                        'amount' => $principalPart + $interest,
                        'principal' => $principalPart,
                        'interest' => $interest,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                }
            }
        }
    }
}