<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>INPUT FILED</title>
  <link rel="stylesheet" href="css/bootstrap.min.css" />
  <link rel="stylesheet" href="css/style.css" />
</head>

<body class="bg-success">
  <div class="container bg-white shadow-lg py-1 px-3 mt-4 rounded">
    <h2 class="text-center my-4 text-capitalize">
      add & remove multiple input field using php-ajax
    </h2>
    <hr />

    <div class="row my-3 mt-4">
      <div class="col-md-12">
        <table
          class="text-capitalize table table-responsive table-bordered table-striped text-center">
          <thead>
            <tr>
              <th>name</th>
              <th>email</th>
              <th>age</th>
              <th>gender</th>
              <th>city</th>
              <th>action</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>
                <input
                  type="text"
                  placeholder="enter name"
                  class="form-control shadow-none text-capitalize fw-medium" />
              </td>
              <td>
                <input
                  type="email"
                  placeholder="enter email"
                  class="form-control shadow-none text-capitalize fw-medium" />
              </td>
              <td>
                <input
                  type="number"
                  placeholder="enter age"
                  class="form-control shadow-none text-capitalize fw-medium" />
              </td>
              <td>
                <select
                  name=""
                  id=""
                  class="form-control shadow-none text-capitalize fw-medium">
                  <option value="male">Male</option>
                  <option value="female">Female</option>
                  <option value="other">Other</option>
                </select>
              </td>
              <td>
                <input
                  type="text"
                  class="form-control shadow-none text-capitalize fw-medium"
                  placeholder="enter age" />
              </td>
              <td>
                <button
                  id="submit"
                  type="submit"
                  class="btn btn-success text-uppercase btn-sm">
                  add
                </button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</body>

</html>