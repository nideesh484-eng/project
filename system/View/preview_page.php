<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Preview Data</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css" rel="stylesheet">
</head>
<body class="p-4">

  <div class="mb-3">
    <a href="<?= base_url('versions') ?>" class="btn btn-secondary">← Back</a>
  </div>

  <h4>CSV Preview Data (Version ID: <?= esc($version_id) ?>)</h4>

  <table id="previewTable" class="table table-bordered table-striped mt-3">
    <thead>
      <tr>
        <th>zipcode</th>
        <th>state</th>
        <th>country</th>
        <th>1/31/1970</th>
        <th>2/28/1970</th>
        <th>3/31/1970</th>
        <th>4/30/1970</th>
        <th>5/31/1970</th>
        <th>6/30/1970</th>
        <th>7/31/1970</th>
        <th>8/31/1970</th>
        <th>9/30/1970</th>
        <th>10/31/1970</th>
        <th>11/30/1970</th>
        <th>12/31/1970</th>
      </tr>
    </thead>
    <tbody></tbody>
  </table>

  

</body>
</html>
