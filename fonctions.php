<?php

require_once("connexion.php");

function getLesContacts(){
    try {

        global $conn;
        $sql = "SELECT * FROM salaries";
        $stmt = $conn->prepare($sql);
        $stmt->execute();

        $resultat = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $resultat;

    }

    catch(PDOException $e){
        echo "Erreur : " . $e->getMessage();
    }
}




function getNbSalaries(){
    global $conn;

    $sql = "SELECT COUNT(*) AS nb FROM salaries";
    $stmt = $conn->prepare($sql);
    $stmt->execute();

    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    return $result['nb'];
}

function getSalaireMoyen(){
    global $conn;

    $sql = "SELECT AVG(salaire) AS moyenne FROM salaries";
    $stmt = $conn->prepare($sql);
    $stmt->execute();

    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    return $result['moyenne'];
}

function getSalaireMinMax(){
    global $conn;

    $sql = "SELECT MIN(salaire) AS minSalaire, MAX(salaire) AS maxSalaire FROM salaries";
    $stmt = $conn->prepare($sql);
    $stmt->execute();

    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function getNbParService(){
    global $conn;

    $sql = "SELECT service, COUNT(*) AS nb FROM salaries GROUP BY service";
    $stmt = $conn->prepare($sql);
    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

?>