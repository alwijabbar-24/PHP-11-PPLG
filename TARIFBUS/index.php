<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TARIF BUS</title>
</head>
<body>
    <center>
        <h1 class="center">PROGRAM TARIF BUS</h1>
        <hr>
        <p>
            <form action=""method= "POST">
                NamaBus <input type="text" name="nama"></br>
                Jurusan <select name="jurusan" id="">
                    <option value="JAKARTA">JAKARTA</option>
                    <option value="Medan">Medan</option>
                </select>
                <br>
                <input type="submit" value="Proses"
                name="Proses">
            </form> 
            <?php
            if (@$_POST['proses']) {
                $Namabus = $POST ['nama'];
                $Jurusan = $POST ['jurusan'];

                echo $Namabus.$Jurusan;
                if ( 
                    $Jurusan == "JAKARTA") {
                        echo "Tarif Bus Rp. 100.000";
                    } else if ($Jurusan == "Medan") {
                        echo "Tarif Bus Rp. 150.000";
                    }
                        echo "Nama Bus = ".$Namabus;
                        echo "<br>";
                        echo  "Jurusan = ".$Jurusan;
                        echo  "<br>";
                        echo  "Tarif =".$tarif;
                        echo "<br>";
                        echo "=============================";
            }
            ?>
        </p>
    </center>
    
</body>
</html>