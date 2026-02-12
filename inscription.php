<?php
include('config/db.php');
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>inscription des electeurs</title>

    <style>
        body {
            background-color: #f2f2f2;
            font-family: Arial, Helvetica, sans-serif;
            min-height: 100vh;

        }
        .containe {
            width: 30%;
            margin: 80px auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 30px rgba(0, 0, 0, 0.3);
        }
        h2 {
            text-align: center;
            color: black;
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            color: #555;
        }
        input,select,button,a {
            width: 100%;
            padding: 7px;
            margin-top: 10px;
            margin-bottom: 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            box-sizing: border-box;
            font-size: 14px;
        }
        input:focus, select:focus {
            outline: none;
            border-color: #4CAF50;
            box-shadow: 0 0 5px rgba(76, 175, 80, 0.5);
        }
        button {
            color: black;
            cursor: pointer;
            font-weight: bold;
        }
        button:hover {
            background: #45A049;
        }
        .success {
            margin-top: 15px;
            color: green;
            font-weight: bold;
        }
        .error {
            margin-top: 15px;
            color: red;
            font-weight: bold;
        
        }


    </style>
</head>

<body>

</div>
    <div class="containe">
        <h2>inscription d'un electeur</h2>

        <form method="post">
            <label>Nom complet:</label>
            <input type="text" name="Nom" required>

            <label>Date de naissance:</label>
            <input type="date" name="Date_naissance" required>

            <label>Region d'origine:</label>
            <input type="text" name="Region_origine" required>

            <label>Adresse</label>
            <input type="text" name="Adresse" required>
             
            <label>Sexe:</label>
            <select name="Sexe" required>
                <option value="">---Choisir---</option>
                <option value="Maxculin">Maxculin</option>
                <option value="Feminin">Feminin</option>
            </select>
             <label>Date inscription</label>
            <input type="Date" name="Date" required>

            <button type="submit" name="enregistrer">Enregistrer</button>
            <a href="index.html"
   target="_blank"
   onmouseover="
     this.style.transform='translateY(-3px)';
     this.style.boxShadow='0 18px 40px rgba(59,130,246,0.5)';
     this.style.background='linear-gradient(135deg,#2563eb,#1d4ed8)';
   "
   onmouseout="
     this.style.transform='none';
     this.style.boxShadow='0 10px 25px rgba(59,130,246,0.35)';
     this.style.background='linear-gradient(135deg,#4f46e5,#3b82f6)';
   "
   style="
     display:inline-flex;
     align-items:center;
     gap:10px;
     text-decoration:none;
     color:#ffffff;
     background:linear-gradient(135deg,#4f46e5,#3b82f6);
     padding:14px 28px;
     border-radius:40px;
     font-family:Segoe UI,Arial,sans-serif;
     font-size:16px;
     font-weight:600;
     box-shadow:0 10px 25px rgba(59,130,246,0.35);
     transition:all 0.3s ease;
   ">Page d'acceuil</a>
        </form>

        <?php
        if(isset($_POST['enregistrer'])) {
            $Nom = $_POST['Nom'];
            $Date_naissance = $_POST['Date_naissance'];
            $Region_origine = $_POST['Region_origine'];
            $Adresse = $_POST['Adresse'];
            $Sexe = $_POST['Sexe'];
            $Date_inscription = $_POST['Date'];

            $sql = "INSERT INTO electeur(Nom, Date_naissance, Region_origine, Adresse, Sexe, Date_inscription)
            VALUES ('$Nom', '$Date_naissance', '$Region_origine', '$Adresse', '$Sexe', '$Date_inscription')";

            if (mysqli_query($conn, $sql)) {
                echo "<div class='success'>Electeur enregistré avec succés.</div>";
            } else {
                echo "<div class='error'>Erreur:".mysql_error($conn)."</div>";
            }
        }

        ?>

    </div>
    
</body>
</html>