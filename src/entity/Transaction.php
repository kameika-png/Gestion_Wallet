<?php
require_once dirname(__DIR__)."/entity/TypeTransaction.php";
class TransactionEntity{

    private static int $counter=0;

    private int $id;
    private string $code;
    private float $montant;
    private string $dateHeure;
    private string $type;
    private TypeTransactionEnum $typeEnum;

    public function __construct(
        string $code,
        float $montant,
        string $dateHeure,
        string $type,
        int|null $id=null,
        TypeTransactionEnum $typeEnum=null
    ){

        if($id===null){
            TransactionEntity::$counter++;
            $this->id=TransactionEntity::$counter;
        }else{
            $this->id=$id;
        }

        $this->code=$code;
        $this->montant=$montant;
        $this->dateHeure=$dateHeure;
        $this->type=$type;
        $this->typeEnum=$typeEnum;
    }

    public function getId():int{
        return $this->id;
    }

    public function getCode():string{
        return $this->code;
    }

    public function getMontant():float{
        return $this->montant;
    }

    public function getDateHeure():string{
        return $this->dateHeure;
    }

    public function getType():string{
        return $this->type;
    }


    public function __toString(){
        return "Id=".$this->id.
               ", Code=".$this->code.
               ", Montant=".$this->montant.
               ", Date=".$this->dateHeure.
               ", Type=".$this->type;
               ", TypeEnum=".$this->typeEnum;
    }
}