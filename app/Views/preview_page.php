<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Version Preview</title>

  <link rel="stylesheet" href="<?= base_url('css/bootstrap.min.css') ?>">
  <link rel="stylesheet" href="<?= base_url('css/jquery.dataTables.min.css') ?>">

  <script src="<?= base_url('js/jquery-3.7.1.min.js') ?>"></script>
  <script src="<?= base_url('js/jquery.dataTables.min.js') ?>"></script>
</head>

<body>
<div class="container mt-4">

  <p class="mb-3">Preview for: <strong><?= esc($version['version_name']) ?></strong></p>
  <p>Version Date: <?= esc($version['version_date']) ?></p>

  <div class="d-flex justify-content-between mb-3">

    <a href="<?= base_url('dashboard') ?>" class="btn btn-secondary">
      Back
    </a>

    <div>
      <a href="<?= base_url('preview/chart/' . $version['id']); ?>" 
         class="btn btn-primary me-2">
        View Chart
      </a>

      <button id="downloadPage" class="btn btn-success">
        Download Page Data
      </button>
    </div>

  </div>

  <table id="previewTable" 
         class="table table-bordered table-striped table-hover" 
         style="width:100%">
    <thead>
      <tr>
        <th>Zipcode</th>
        <th>State</th>
        <th>Country</th>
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
  </table>

</div>

<script>
$(document).ready(function () {

  const versionId = "<?= esc($version['id']) ?>";
  const table = $('#previewTable').DataTable({
    processing: true,
    serverSide: true,
    ajax: {
      url: `/preview/load/${versionId}`,
      type: 'GET'
    },

    pageLength: 500,
    lengthMenu: [[1, 2, 4, 6, 8, 10,-1], [1, 2, 4, 6, 8, 10,'All']],

    language: {
      paginate: {
        previous: 'Back',
        next: 'Forward'
      }
    },

    columns: [
      { data: 'zipcode' },
      { data: 'state' },
      { data: 'country' },
      { data: '1/31/1970' },
      { data: '2/28/1970' },
      { data: '3/31/1970' },
      { data: '4/30/1970' },
      { data: '5/31/1970' },
      { data: '6/30/1970' },
      { data: '7/31/1970' },
      { data: '8/31/1970' },
      { data: '9/30/1970' },
      { data: '10/31/1970' },
      { data: '11/30/1970' },
      { data: '12/31/1970' }
    ]
  });

  $('#downloadPage').on('click', function () {

    const pageInfo = table.page.info();
    const start = pageInfo.start;
    const length = pageInfo.length;
    const search = table.search();

    const url =
      `/preview/download/${versionId}?start=${start}&length=${length}&search=${encodeURIComponent(search)}`;

    window.location.href = url;
  });

});
</script>

</body>
</html>
