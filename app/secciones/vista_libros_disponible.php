 <?php include('../templates/cabecera.php');?>
<?php include('../secciones/libros.php'); ?>

 <div
    class="table-md-7"
 >
    <table
        class="table"
    >
        <thead>
            <tr>
                <th>ID</th>
                <th>Titulo</th>
                <th>Editorial</th>
                <th>Año</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($listalibro as $libros){ ?>
            <tr class="">
                <td><?php echo $libros ['LibroID'];?></td>
                <td><?php echo $libros ['Titulo'];?></td>
                <td><?php echo $libros ['EditorialID'];?></td>
                <td><?php echo $libros ['AnioPublicacion'];?></td>
                <?php }?>

            </tr>
        </tbody>
    </table>
 </div>
 
 <?php include('../templates/pie.php');?>