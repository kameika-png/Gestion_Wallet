<?php
require_once dirname(__DIR__)."/entity/TransactionEntity.php";
require_once dirname(__DIR__)."/repositories/TransactionRepository.php";
require_once dirname(__DIR__)."/repositories/WalletRepository.php";

final class TransactionService
{
    private function __construct()
    {
        throw new \Exception('Not implemented');
    }

    public static function enregistrerTransaction(TransactionEntity $transaction): bool
    {
        if ($transaction->getMontant() <= 0) {
            return false;
        }

        return TransactionRepository::insert($transaction) != 0;
    }


    public static function listerTransactions(): array
    {
        return TransactionRepository::selectAll();
    }

    public static function rechercherTransactionParId(int $id): ?TransactionEntity
    {
        return TransactionRepository::selectById($id);
    }

    public static function deposer(int $walletId, float $montant): bool
    {
        if ($montant <= 0) {
            return false;
        }

        $wallet = WalletRepository::selectById($walletId);
        if ($wallet == null) {
            return false;
        }

        $nouveauSolde = $wallet->getSolde() + $montant;

        $okWallet = WalletRepository::updateSolde($walletId, $nouveauSolde);


        $transaction = new TransactionEntity();
        $transaction->setWalletId($walletId);
        $transaction->setType("DEPOT");
        $transaction->setMontant($montant);

        $okTransaction = TransactionRepository::insert($transaction);

        return $okWallet != 0 && $okTransaction != 0;
    }

    public static function retirer(int $walletId, float $montant): bool
    {
        if ($montant <= 0) {
            return false;
        }

        $wallet = WalletRepository::selectById($walletId);
        if ($wallet == null) {
            return false;
        }

        if ($wallet->getSolde() < $montant) {
            return false;
        }

        $nouveauSolde = $wallet->getSolde() - $montant;

 
        $okWallet = WalletRepository::updateSolde($walletId, $nouveauSolde);

        $transaction = new TransactionEntity();
        $transaction->setWalletId($walletId);
        $transaction->setType("RETRAIT");
        $transaction->setMontant($montant);

        $okTransaction = TransactionRepository::insert($transaction);

        return $okWallet != 0 && $okTransaction != 0;
    }
}