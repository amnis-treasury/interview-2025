<?php

namespace App\Controller\Api;

use App\Entity\Transaction;
use App\Enums\TransactionTypeEnum;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

class PayoutController extends AbstractController
{
    public function __invoke(Transaction $transaction)
    {
        // TODO add validation
        $transaction->setType(TransactionTypeEnum::PAYOUT);

        return $transaction;
    }
}