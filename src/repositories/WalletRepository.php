<?php

require_once dirname(__DIR__)."/entity/WalletEntity.php";

final class WalletRepository{

    const TABLENAME="wallets";

    private function __construct()
    {

    }

    public static function insert(WalletEntity $wallet):int
    {

        $sql="INSERT INTO ".self::TABLENAME."
        (nom,prenom,telephone,code,solde)
        VALUES(
        '{$wallet->getNom()}',
        '{$wallet->getPrenom()}',
        '{$wallet->getTelephone()}',
        '{$wallet->getCode()}',
        {$wallet->getSolde()}
        )";

        $sgbd="mysql";
        $host="127.0.0.1";
        $dbname="gestion_wallet";
        $username="root";
        $password="root";
        $port="8889";

        try{
            $pdo=new PDO(
                "$sgbd:host=$host;dbname=$dbname;port=$port",
                $username,
                $password
            );

            return $pdo->exec($sql);

        }catch(PDOException $e){

            echo $e->getMessage();
            return 0;
        }
    }

    public static function selectAll():array
    {

        $sql="SELECT * FROM ".self::TABLENAME;

        $sgbd="mysql";
        $host="127.0.0.1";
        $dbname="gestion_wallet";
        $username="root";
        $password="root";
        $port="8889";

        try{

            $pdo=new PDO(
                "$sgbd:host=$host;dbname=$dbname;port=$port",
                $username,
                $password
            );

            $stmt=$pdo->query($sql);

            $wallets=[];

            while($row=$stmt->fetch(PDO::FETCH_OBJ)){

                $wallets[]=new WalletEntity(
                    $row->nom,
                    $row->prenom,
                    $row->telephone,
                    $row->code,
                    $row->solde,
                    $row->id
                );
            }

            return $wallets;

        }catch(PDOException $e){

            echo $e->getMessage();
            return [];
        }
    }

    public static function selectByTelephone(string $telephone):WalletEntity|null
    {

        $sql="SELECT * FROM ".self::TABLENAME."
              WHERE telephone='$telephone'";

        // même connexion PDO

        return null;
    }

}