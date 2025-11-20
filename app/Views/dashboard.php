<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Version Dashboard</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="<?= base_url('css/bootstrap.min.css') ?>">
  <link rel="stylesheet" href="<?= base_url('css/jquery.dataTables.min.css') ?>">
  <link rel="stylesheet" href="<?= base_url('css/all.min.css') ?>">

  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" />

  <style>
    .empty-error {
      border: 1px solid red !important;
    }
    #toastContainer {
      position: fixed;
      top: 1rem;
      right: 1rem;
      z-index: 1090;
    }
  </style>
</head>
<body class="p-4">

<div class="d-flex justify-content-between mb-3">
  <h5>Logged in as <span><?= session()->get('user_name'); ?></span></h5>
  <a href="<?= base_url('logout') ?>" class="btn btn-danger btn-sm">Logout</a>
</div>


<div class="d-flex justify-content-end mb-3">
  <button class="btn btn-primary me-2" id="addChartBtn">Add Chart</button>
  <button class="btn btn-success" id="addBtn">Add Version</button>
</div>


<table id="table" class="table table-bordered table-striped">
  <thead>
    <tr>
      <th>ID</th>
      <th>Version Name</th>
      <th>Date</th>
      <th>File</th>
      <th>Notes</th>
      <th>Action</th>
      <th>Preview</th>
    </tr>
  </thead>
  <tbody></tbody>
</table>


<div class="modal fade" id="myModal">
  <div class="modal-dialog">
    <form id="form" enctype="multipart/form-data" novalidate>
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Add Version</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="id" id="id">

          <label for="version_name" class="form-label">Version Name</label>
          <input type="text" name="version_name" id="version_name" class="form-control mb-3" placeholder="Enter version name">

          <label for="version_date" class="form-label">Date</label>
          <input type="date" name="version_date" id="version_date" class="form-control mb-3">

          <label class="form-label">Chart Type</label>
          <select id="version_chart_type" name="chart_type" class="form-control mb-3"></select>

          <div id="fileSection">
            <label for="import_file" class="form-label">File</label>
            <input type="file" name="import_file" id="import_file" class="form-control mb-3">
          </div>

          <label for="notes" class="form-label">Notes</label>
          <textarea name="notes" id="notes" class="form-control mb-3" placeholder="Enter notes"></textarea>
        </div>

        <div class="modal-footer">
          <button type="submit" class="btn btn-success">Save</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        </div>
      </div>
    </form>
  </div>
</div>


<div class="modal fade" id="chartModal">
  <div class="modal-dialog">
    <form id="chartForm">
      <div class="modal-content">

        <div class="modal-header">
          <h5 class="modal-title">Add Chart Type</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body">
          <label class="form-label">Chart Type</label>
          <input type="text" class="form-control" id="chart_type" name="chart_type">
        </div>

        <div class="modal-footer">
          <button type="submit" class="btn btn-success">Save</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        </div>

      </div>
    </form>
  </div>
</div>


<div class="modal fade" id="confirmDeleteModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Confirm Deletion</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body text-center">
        <p>Are you sure you want to delete</p>
        <button id="confirmDeleteBtn" class="btn btn-danger">Yes delete</button>
        <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
      </div>
    </div>
  </div>
</div>

<div id="toastContainer"></div>

<script src="<?= base_url('js/jquery-3.6.4.min.js') ?>"></script>
<script src="<?= base_url('js/bootstrap.bundle.min.js') ?>"></script>
<script src="<?= base_url('js/jquery.dataTables.min.js') ?>"></script>
<script src="<?= base_url('js/jquery.validate.min.js') ?>"></script>

<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
$(function(){
  const table = $('#table').DataTable({
    ajax: '<?= base_url('versions/list') ?>',
    columns: [
      {data: 'id'},
      {data: 'version_name'},
      {data: 'version_date'},
      {
        data: 'import_file',
        render: function(data) {
          return data ? `<a href="<?= base_url('uploads') ?>/${data}" download>${data}</a>` : 'No File';
        }
      },
      {data: 'notes'},
      {
        data: null,
        render: function(data, type, row) {
          return `
            <button class="btn btn-sm btn-primary editBtn" data-id="${row.id}">Edit</button>
            <button class="btn btn-sm btn-danger deleteBtn" data-id="${row.id}">Delete</button>
          `;
        }
      },
      {
        data: null,
        render: function(data, type, row) {
          return `<a href="/preview/${row.id}" class="btn btn-outline-primary btn-sm"><i class="fa fa-eye"></i></a>`;
        }
      }
    ]
  });
  
   function loadChartTypes(callback) {
    $.ajax({
      url: "<?= base_url('charts/dropdown') ?>",
      type: "GET",
      dataType: "json",
      success: function(res) {
        let opts = '<option value="">Select chart type</option>';
        res.forEach(r => {
          opts += `<option value="${r.id}">${r.chart_type}</option>`;
        });

        $('#version_chart_type')
          .html(opts)
          .select2({
            width: '100%',
            dropdownParent: $('#myModal')
          });

        if (callback) callback();
      },
      error: function(xhr, status, error) {
        console.error("Error loading chart types:", error);
        showToast('error', 'Failed to load chart types');
      }
    });
  }

  function showToast(type, message) {
    const bgClass = type ==='success' ? 'bg-success':'bg-danger';
    const toast = $(`
      <div class="toast align-items-center text-white ${bgClass}" role="alert">
        <div class="d-flex">
          <div class="toast-body">${message}</div>
          <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
      </div>
    `);
    $('#toastContainer').append(toast);
    const bsToast = new bootstrap.Toast(toast[0],{delay:1500});
    bsToast.show();
    toast.on('hidden.bs.toast', ()=> toast.remove());
  }

  $('#addBtn').click(() => {
    loadChartTypes(); 
    $('#form')[0].reset();
    $('#form').validate().resetForm();
    $('#id').val('');
    $('#mymodel .modal-title').text('Add Version');
    $('#fileSection').show();
    $('#myModal').modal('show');
  });

  $('#myModal').on('hidden.bs.modal', function () {
    $('#form')[0].reset();
    $('#form').validate().resetForm();
    $('input, textarea').removeClass('empty-error');
  });

$('#addChartBtn').click(() => {
    $('#chartForm')[0].reset();
    $('#chartForm').validate().resetForm();
    $('#chart_type').removeClass('empty-error');
    $('#chartModal').modal('show');
});

$.validator.addMethod("allowedChart", function(value){
    const v = value.trim().toLowerCase();
    return ['line','bar','pie','scatter'].includes(v);
}, "Only line, bar, pie, scatter allowed.");

$('#chartForm').validate({
    rules:{
        chart_type:{
            required:true,
            allowedChart:true,
            remote:{
                url:"<?= base_url('charts/checkType') ?>",
                type:"POST",
                data:{
                    chart_type:()=>$('#chart_type').val().trim().toLowerCase()
                }
            }
        }
    },
    messages:{
        chart_type:{
            required:"Enter chart type",
            remote:"Chart type already exists"
        }
    },
    errorElement:"div",
    errorClass:"text-danger small mt-1",

    highlight:el=>{
        if ($(el).val().trim()==='') $(el).addClass('empty-error');
    },
    unhighlight:el=>$(el).removeClass('empty-error'),

    submitHandler:function(form){
        $.ajax({
            url:"<?= base_url('charts/save') ?>",
            type:"POST",
            data:$(form).serialize(),
            success:function(res){
                if(res.status){
                    $('#chartModal').modal('hide');
                    showToast('success', res.msg);
                } else {
                    showToast('error', res.msg);
                }
            },
            error:()=>showToast('error', 'Server error')
        });
    }
});

  
$.validator.addMethod("lettersOnly", function(value, element) {
    return this.optional(element) || /^[a-zA-Z0-9\s_.-]+$/.test(value);
  }, "Please enter valid characters.");

  $.validator.addMethod("csvOnly", function(value, element) {
    return this.optional(element) || /\.(csv)$/i.test(value);
  }, "Only CSV files are allowed.");

 
$.validator.addMethod("selectRequired", function(value, element) {
    return value && value.trim() !== "";
}, "Please select a chart type");


$('#version_chart_type').on('change', function () {
    $(this).valid();
});


 $('#form').validate({
    rules: {
        version_name: {
            required: true,
            lettersOnly: true,
            remote: {
                url: '<?= base_url('versions/checkName') ?>',
                type: 'POST',
                data: {
                    version_name: () => $('#version_name').val().trim(),
                    id: () => $('#id').val()
                }
            }
        },
        version_date: { required: true, date: true },
        chart_type: { selectRequired: true },
        import_file: {
            required: function() { return $('#id').val() === ''; },
            csvOnly: true
        },
        notes: { required: true, minlength: 3 }
    },

    messages: {
        version_name: {
            required: "Enter version name",
            remote: "Version name already exists"
        },
        version_date: { required: "Select version date" },
        import_file: { required: "Upload a CSV file" },
        notes: {
            required: "Enter notes",
            minlength: "Minimum 3 characters"
        }
    },

    errorElement: "div",
    errorClass: "text-danger small mt-1",

    errorPlacement: function(error, element) {
        if (element.hasClass("select2-hidden-accessible")) {
            error.insertAfter(element.next('.select2'));
        } else {
            error.insertAfter(element);
        }
    },

    highlight: function(element) {
        if ($(element).hasClass('select2-hidden-accessible')) {
            $(element).next('.select2').find('.select2-selection').addClass('empty-error');
        } else {
            $(element).addClass('empty-error');
        }
    },
    unhighlight: function(element) {
        if ($(element).hasClass('select2-hidden-accessible')) {
            $(element).next('.select2')
                .find('.select2-selection')
                .removeClass('empty-error');
        } else {
            $(element).removeClass('empty-error');
        }
    },

    submitHandler: function(form) {
        let formData = new FormData(form);
        $.ajax({
            url: '<?= base_url('versions/save') ?>',
            type: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            success: function(res) {
                if (res.status) {
                    $('#myModal').modal('hide');
                    table.ajax.reload();
                    showToast('success', res.msg);
                } else {
                    showToast('error', res.msg);
                }
            },
            error: function() {
                showToast('error', 'Server error, please try again later.');
            }
        });
    }
});

  let deleteId = null;
  $('#table').on('click', '.deleteBtn', function() {
    deleteId = $(this).data('id');
    $('#confirmDeleteModal').modal('show');
  });

  $('#confirmDeleteBtn').click(function() {
    $.ajax({
      url: '<?= base_url('versions/delete') ?>/' + deleteId,
      type: 'POST',
      success: function(res) {
        $('#confirmDeleteModal').modal('hide');
        if (res.status) {
          showToast('success', res.msg);
          table.ajax.reload();
        } else {
          showToast('error', res.msg);
        }
      },
      error: function() {
        showToast('error');
      }
    });
  });

  $('#table').on('click', '.editBtn', function() {
    const data = table.row($(this).parents('tr')).data();

     loadChartTypes(function() {
        $('#version_chart_type')
            .val(data.chart_type)  
            .trigger('change');        
    });
    $('#id').val(data.id);
    $('#version_name').val(data.version_name);
    $('#version_date').val(data.version_date);
    $('#notes').val(data.notes);
    $('#mymodel.modal-title').text('Edit Version');
    $('#fileSection').hide();
    $('#myModal').modal('show');
  });
});
</script>
</body> 
</html>