<?php

require_once dirname(__DIR__)."/entity/TransactionEntity.php";

class WalletEntity{

    private static int $counter=0;

    private int $id;
    private string $nom;
    private string $prenom;
    private string $telephone;
    private string $code;
    private float $solde;

    private array $transactions;

    public function __construct(
        string $nom,
        string $prenom,
        string $telephone,
        string $code,
        float $solde,
        int|null $id=null
    ){

        if($id===null){
            WalletEntity::$counter++;
            $this->id=WalletEntity::$counter;
        }else{
            $this->id=$id;
        }

        $this->nom=$nom;
        $this->prenom=$prenom;
        $this->telephone=$telephone;
        $this->code=$code;
        $this->solde=$solde;

        $this->transactions=[];
    }

    public function enregistrerTransaction(TransactionEntity $transaction):void{
        $this->transactions[]=$transaction;
    }

    public function mesTransactions():array{
        return $this->transactions;
    }

    public function getId():int{
        return $this->id;
    }

    public function getNom():string{
        return $this->nom;
    }

    public function getPrenom():string{
        return $this->prenom;
    }

    public function getTelephone():string{
        return $this->telephone;
    }

    public function getCode():string{
        return $this->code;
    }

    public function getSolde():float{
        return $this->solde;
    }

    public function setSolde(float $solde):void{
        $this->solde=$solde;
    }

    public function __toString(){
        return "Id=".$this->id.
               ", Nom=".$this->nom.
               ", Prenom=".$this->prenom.
               ", Telephone=".$this->telephone.
               ", Code=".$this->code.
               ", Solde=".$this->solde;
    }
}