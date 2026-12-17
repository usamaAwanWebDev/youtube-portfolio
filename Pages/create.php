<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
  <link rel="stylesheet" href="../assets/bootstrap-5.3.8-dist/css/bootstrap.min.css">
  <style>
    .create {
      border: 1px solid black;
      padding: 2rem;
      margin-top: 10px;
    }

    .create h3 {
      color: rgb(212, 73, 22);
      text-align: center;
    }
    .create {
      padding: 2rem;
    }
    .create button {
        background-color:rgb(212, 73, 22);
        color: white;
    }
  </style>
</head>

<body>
  <div class="container">
    <div class="row">
      <form>
        <div class="col-md-6 create m-auto mt-5">
          <div class="mb-3">
            <h3>Create Your Account</h3>
             <label for="exampleInputName" class="form-label">Name</label>
            <input type="text" class="form-control" id="exampleInputName" aria-describedby="namelHelp">
            <label for="exampleInputEmail1" class="form-label">Email address</label>
            <input type="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">

          </div>
          <div class="mb-3">
            <label for="exampleInputPassword1" class="form-label">Password</label>
            <input type="password" class="form-control" id="exampleInputPassword1">
          </div>
          <div class="mb-3">
            <label for="exampleInputConfirmPassword1" class="form-label">Confirm Password</label>
            <input type="password" class="form-control" id="exampleInputConfirmPassword1">
          </div>
          <button type="submit" class="btn  form-control">Create</button>
      </form>
    </div>
  </div>
  </div>

</body>

</html>