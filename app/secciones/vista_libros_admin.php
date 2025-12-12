 <?php include('../templates/cabecera.php');?>
<?php include('../secciones/libros.php'); ?>

<div class="col-md-5">
<form action="" method="post">
<div class="card">
    <div class="card-header">Agregar Libros Basico</div>
    <div class="card-body">
        <div class="mb-3">
    <label for="" class="form-label">ID</label>
    <input
        type="text"
        class="form-control"
        name="id"
        id="id"
        aria-describedby="helpId"
        placeholder="ID"
    />
</div>

<div class="mb-3">
    <label for="nombre_libro" class="form-label">Nombre</label>
    <input
        type="text"
        class="form-control"
        name="nombre_libro"
        id="nombre_libro"
        aria-describedby="helpId"
        placeholder="Nombre del libro"
    />
    
</div>


<div class="mb-3">
    <label for="Editorial_libro" class="form-label">Editorial</label>
    <input
        type="text"
        class="form-control"
        name="Editorial_libro"
        id="Editorial_libro"
        aria-describedby="helpId"
        placeholder="Editorial del libro"
    />
</div>


<div class="mb-3">
    <label for="Año_libro" class="form-label">Año</label>
    <input
        type="text"
        class="form-control"
        name="Año_libro"
        id="Año_libro"
        aria-describedby="helpId"
        placeholder="Año del libro"
    />
    
</div>
<div class="btn-group" role="group" aria-label="Button group name">
    <button
        type="submit"
        name="accion"
        value="agregar"
        class="btn btn-success" 
    >
        Agregar
    </button>
    <button
        type="submit"
        name="accion"
        value="eliminar"
        class="btn btn-danger"
    >
        Eliminar
    </button>
</div>

    </div>
</form>
<div class="col-md-7">


 <?php include('../templates/pie.php');?>

 <div
    class="col-md-7"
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
                <th>Accionar</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($listalibro as $libros){ ?>
            <tr class="">
                <td><?php echo $libros ['LibroID'];?></td>
                <td><?php echo $libros ['Titulo'];?></td>
                <td><?php echo $libros ['EditorialNombre'];?></td>
                <td><?php echo $libros ['AnioPublicacion'];?></td>
                <td>Editar</td>
                <?php }?>

            </tr>
        </tbody>
    </table>
 </div>