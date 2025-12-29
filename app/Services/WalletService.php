<?php

namespace App\Services;

use App\Models\Contract;
use App\Models\Dispute;
use App\Models\Milestone;
use App\Models\User;
use App\Models\Wallet;
use App\Models\WalletLedger;
use Illuminate\Support\Facades\DB;

class WalletService
{
    protected $gateway;

    public function __construct(PaymentGatewayMockService $gateway)
    {
        $this->gateway = $gateway;
    }

    /**
     * Get or create a wallet for a user.
     */
    public function getWallet($user)
    {
        return $user->wallet ?? $user->wallet()->create(['balance' => 0]);
    }

    /**
     * Place funds into Escrow when a milestone is created (or contract started).
     * This charges the client and holds the funds in their wallet (negative/hold) or system.
     * 
     * Strategy: Client "Pays" -> Wallet Balance DECREASES (Real money spent) -> Ledger "ESCROW_HOLD".
     */
    public function createEscrow(Contract $contract, Milestone $milestone)
    {
        $client = $contract->client;
        $amount = (float) $milestone->amount;

        // 1. Charge the Client via Gateway (External Money In)
        if (!$this->gateway->charge($client, $amount)) {
            throw new \Exception("Payment failed.");
        }

        // 2. Record the Escrow Hold in Client's Wallet
        // Even though they paid, we track it on their wallet to show "Where did money go?"
        // Or better: We assume "Balance" is store credit. If they pay via card, we Credit them first?
        // Let's simplify: 
        // A. External Charge -> Client Wallet Credit (Deposit)
        // B. Escrow Hold -> Client Wallet Debit (Hold)

        DB::transaction(function () use ($client, $amount, $milestone) {
            $wallet = $this->getWallet($client);

            // A. Deposit (Virtual Mock of the Charge)
            WalletLedger::create([
                'wallet_id' => $wallet->id,
                'type' => 'deposit',
                'amount' => $amount,
                'reference_type' => get_class($milestone),
                'reference_id' => $milestone->id,
                'meta' => json_encode(['note' => 'External Payment via Card']),
            ]);
            $wallet->increment('balance', $amount);

            // B. Escrow Hold
            WalletLedger::create([
                'wallet_id' => $wallet->id,
                'type' => 'escrow_hold',
                'amount' => -$amount,
                'reference_type' => get_class($milestone),
                'reference_id' => $milestone->id,
                'meta' => json_encode(['note' => 'Funds reserved for milestone']),
            ]);
            $wallet->decrement('balance', $amount);
        });
    }

    /**
     * Release funds from Escrow to Freelancer upon approval.
     */
    public function releaseEscrow(Milestone $milestone)
    {
        $contract = $milestone->contract;
        $freelancer = $contract->freelancer;
        $amount = $milestone->amount;
        $platformFeePercent = 0.10; // 10%
        $feeAmount = $amount * $platformFeePercent;
        $netAmount = $amount - $feeAmount;

        DB::transaction(function () use ($contract, $freelancer, $amount, $feeAmount, $netAmount, $milestone) {
            // 1. Client Wallet: Release Record (Information only, funds already gone from balance)
            // We could add a 'escrow_release' ledger just for history, 0 amount impact? 
            // Or maybe just leave it as is. The money is now moving to Freelancer.

            $clientWallet = $this->getWallet($contract->client);
            WalletLedger::create([
                'wallet_id' => $clientWallet->id,
                'type' => 'escrow_release',
                'amount' => 0, // No balance change for client, they already paid.
                'reference_type' => get_class($milestone),
                'reference_id' => $milestone->id,
                'meta' => json_encode(['note' => 'Funds released to freelancer']),
            ]);

            // 2. Freelancer Wallet: Credit
            $freelancerWallet = $this->getWallet($freelancer);

            // Credit Net Amount
            WalletLedger::create([
                'wallet_id' => $freelancerWallet->id,
                'type' => 'freelancer_credit',
                'amount' => $netAmount,
                'reference_type' => get_class($milestone),
                'reference_id' => $milestone->id,
                'meta' => json_encode(['total' => $amount, 'fee' => $feeAmount]),
            ]);
            $freelancerWallet->increment('balance', $netAmount);

            // 3. Platform Fee (Optional: Track in a system wallet or just logic)
            // For now, just logging it on freelancer side metadata is enough or a separate ledger?
            // Let's create a 'platform_fee' ledger on Freelancer wallet to show the deduction explicitly?
            // "You earned 100" then "Fee 10". Net 90.
            // My code above just credited 90. That's cleaner for MVP.
        });
    }
}
