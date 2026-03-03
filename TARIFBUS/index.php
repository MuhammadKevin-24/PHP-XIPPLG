<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tarif Bus</title>
</head>
<body>
    <!-- <center> -->
        <h1>PROGRAM TARIF BUS</h1>
        <p>
            <form action="" method="post">
                Nama Bus: <input type="text" name="" id=""><br>
                Jurusan <select name="jurusan" id="">
                    <option value="Jakarta">Jakarta</option>
                    <option value="Medan">Medan</option>
                </select><br>
                <input type="submit" name="proses">
    
            </form>
            <?php
if(@$_POST['proses']){
    $nama_bus = @$_POST['nama'];
    $tarif = 750000;
    $jurusan = @$_POST['jurusan'];
    $tarif = 250000;
    

    if($jurusan =="Jakarta"){
        $tarif = 750000;
        echo "Nama Bus: $nama_bus <br>";
        echo "Jurusan: $jurusan <br>";
        echo "Tarif: Rp. $tarif <br>";
    } else if($jurusan =="Medan"){
        $tarif = 250000;
        echo "Nama Bus: $nama_bus <br>";
        echo "Jurusan: $jurusan <br>";
        echo "Tarif: Rp. $tarif <br>";
    }}

            ?>
        </p>
    
</body>
</html>