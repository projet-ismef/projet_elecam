<?php include('../config/db.php');?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des électeurs</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #927d7dff;
        }
        .container {
            width: 90%;
            margin: 50px auto;
            background: white;
            padding: 20px;
            border-radius: 5px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        th, td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: center;
        }
        th {
            background: #007BFF;
            color: white;
        }
        tr:nth-child(even) {
            background: #f9f9f9;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Liste des électeurs inscrits</h2>
    <input type=search> rechecher </input>


    <table>
        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Date de naissance</th>
            <th>Région d'origine</th>
            <th>Adresse</th>
            <th>Sexe</th>
            <th>Date d'inscription</th>
        </tr>


        <?php
// Requête de sélection
$sql = "SELECT * FROM electeur ";
$result = mysqli_query($conn, $sql);
?>

        <?php
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>
                        <td>{$row['Id_electeur']}</td>
                        <td>{$row['Nom']}</td>
                        <td>{$row['Date_naissance']}</td>
                        <td>{$row['Region_origine']}</td>
                        <td>{$row['Adresse']}</td>
                        <td>{$row['Sexe']}</td>
                        <td>{$row['Date_inscription']}</td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='7'>Aucun électeur enregistré</td></tr>";
        }
        ?>
    </table>

     <a href="../index.html"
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
     transition:all 0.3s ease;">Revenir a la page d'acceuil</a><br>

</div>


</body>
</html>

<?php
// Fermeture de la connexion
mysqli_close($conn);
?>
