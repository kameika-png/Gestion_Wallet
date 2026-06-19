<?php
require_once dirname(__DIR__)."/entity/WalletEntity.php";
require_once dirname(__DIR__)."/repositories/WalletRepository.php";

final class WalletService
{
    private function __construct()
    {
        throw new \Exception('Not implemented');
    }

    public static function creerWallet(WalletEntity $wallet): bool
    {

        if ($wallet->getSolde() < 0) {
            return false;
        }

        return WalletRepository::insert($wallet) != 0;
    }


    public static function listerWallets(): array
    {
        return WalletRepository::selectAll();
    }


    public static function rechercherWalletParId(int $id): ?WalletEntity
    {
        return WalletRepository::selectById($id);
    }

    public static function deposer(int $idWallet, float $montant): bool
    {
        if ($montant <= 0) {
            return false;
        }

        $wallet = WalletRepository::selectById($idWallet);
        if ($wallet == null) {
            return false;
        }

        $nouveauSolde = $wallet->getSolde() + $montant;

        return WalletRepository::updateSolde($idWallet, $nouveauSolde) != 0;
    }

    public static function retirer(int $idWallet, float $montant): bool
    {

        if ($montant <= 0) {
            return false;
        }

        $wallet = WalletRepository::selectById($idWallet);
        if ($wallet == null) {
            return false;
        }

        if ($wallet->getSolde() < $montant) {
            return false;
        }

        $nouveauSolde = $wallet->getSolde() - $montant;

        return WalletRepository::updateSolde($idWallet, $nouveauSolde) != 0;
    }
}