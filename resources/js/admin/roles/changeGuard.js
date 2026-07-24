import $ from 'jquery';
$(document).ready(function () {
    $("form#changeGuard").on('change', 'input[type="checkbox"], input[type="radio"]', function (event) {
         const baseEditUrl = "/admin/roles/";
         event.preventDefault();
         var guards = $( "form#changeGuard" ).serialize();
         var table = $("#RolesPermissionTable_tbody");
        console.log($('form#changeGuard').serialize());

         $.get("/admin/ajax/roles/guardUpdate", guards, function (response) {
             table.empty();

             $.each(response.roles, function (index, role) {
                 var permissions = '';
                 if(role.permissions && role.permissions.length > 0) {
                     $.each(role.permissions, function (pIndex, permission) {
                         permissions += `<span class="badge bg-success me-1">${permission.name}</span>`;
                     })
                 } else {
                     permissions +=  `<span class="text-muted">нет прав</span>`;
                 }

                 console.time('renderRow');
                 var row = '<tr>' +
                     '<td>' + '<strong>' + role.name + '</strong>' + '</td>'
                     + '<td>' + '<strong>' + role.guard_name + '</strong>' + '</td>'
                     +'<td>' + permissions + '</td>'
                     + '<td>' +
                        '<a href="' + baseEditUrl + role.id + '/edit" ' +
                        'class="btn btn-sm btn-warning">' +
                        'Редактировать' +
                     '</a>' +
                 '</td>' +
                     '</tr>';
                 console.timeEnd('renderRow');

                 table.append(row);
             })

             // Для очистки сообщения с ошибкой после повторного (успешного) запроса
             $('#errorResponse').addClass('d-none')
                 .removeClass('d-block');

         }, 'json').fail(function(xhr) {
             if(xhr.status === 422)
             {
                 table.empty();
                 $('#errorResponse').text(xhr.responseJSON.message)
                     .addClass('d-block')
                     .removeClass('d-none');
             }
             else{
                 $('#errorResponse').text('Произошла ошибка на стороне сервера')
                     .addClass('d-block')
                     .removeClass('d-none');
             }
         });
    });
});
