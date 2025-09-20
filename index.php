<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    
    
  </head>
  <body>
  
    <body>
    <div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="staticBackdropLabel">Modal title</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
      <form action="add.php" method="post">

       <div class="mb-3 row">
          <label  class="col-sm-2 col-form-label">Inginer name</label>
          <div class="col-sm-10">
            <input type="text" class="form-control" id="inputPassword">
          </div>
        </div>
        
        <div class="mb-3 row">
          <label class="col-sm-2 col-form-label">Inginer adderss</label>
          <div class="col-sm-10">
            <input type="text" class="form-control" id="inputPassword">
          </div>
        </div>

        <div class="mb-3 row">
          <label  class="col-sm-2 col-form-label">Inginer mobile nube</label>
          <div class="col-sm-10">
            <input type="text" class="form-control" id="inputPassword">
          </div>
        </div>

        <div class="mb-3 row">
          <label  class="col-sm-2 col-form-label">Inginer mobile nube</label>
          <div class="col-sm-10">
          <select class="form-control"id="com" name="genter">
          <option value="Male">Male</option>
          <option value="Female">Female</option>
                </select>
          </div>
        </div>
        

        <input type="submit" class=" btn-primary" name="submit" value="Register">
        </form>


              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary">Understood</button>
              </div>
            </div>
          </div>
        </div>
<div class="container">
<div class="row">
<div class="col-md-9">
<div class="card">
<div class="card-header">
<h1  > IT Inginers Iist </h1>
</div>
<div class="card-body">
<br/>

<button type="button" class="btn btn-primary " data-bs-toggle="modal" data-bs-target="#staticBackdrop">
  Add anew data
</button>

<table class="table">
<thead>
<tr>
<th scope="col">id</th>
<th scope="col">Inginer name</th>
<th scope="col">Inginer address</th>
<th scope="col">Inginer mobile number</th>
<th scope="col">Genter</th>
<th scope="col">Option</th>
</tr>
</thead>
<tbody>
<?php
                                $connection = mysqli_connect("localhost","root","");
                                $db = mysqli_select_db($connection,"dbcrud");

                                $sql = "select * from student";
                                $run = mysqli_query($connection, $sql);
                                $id= 1;

                                while($row = mysqli_fetch_array($run))
                                {
                                    $uid = $row['id'];
                                    $name = $row['name'];
                                    $address = $row['address'];
                                    $mobile = $row['mobile'];
                                    $genter = $row['genter'];
                                ?>

<tr>
<td><?php echo $id ?></td>
<td><?php echo $name ?></td>
<td><?php echo $address ?></td>
<td><?php echo $mobile ?></td>
<td><?php echo $genter ?></td>

<td>
<button class="btn-success"><a href='edite.php?edit=<?php echo $uid ?>' class="text-light"> Edit </a></button>&nbsp;
<button class="btn-danger"><a href='delete.php?del=<?php echo $uid ?>' class="text-light"> Delete </a></button>
</td>
</tr>
<?php $id++; } ?>
</tbody>
</table>
</div>
</div>
</div>
</div>
</div>


    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>

   
  </body>
</html>