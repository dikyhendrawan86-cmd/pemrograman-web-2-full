<html>
    <head>
        <title>Penggunaan List</title>
    </head>
    <body>
        <?php
        $program= array ('bobo','doraemon','spiderman');
        list ($majalah, $komik, $film)=$program;
        echo "Jenis Buku & Hiburan:";
        echo "<br>";
        echo "Cerpen : $majalah";
        echo "<br>";
        echo "Cerita Bergambar : $komik";
        echo "<br>";
        echo "Bioskop : $film";
        ?>
    </body>
</html>