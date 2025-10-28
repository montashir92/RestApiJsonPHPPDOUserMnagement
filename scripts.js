function fetchUsers() {
  $.ajax({
    url: 'api.php',
    method: 'GET',
    success: function (data) {
      let users = typeof data === 'object' ? data : JSON.parse(data);

      let usersHTML = '';
      $.each(users, function (index, user) {
        usersHTML += `<tr>
            <td>${user.id}</td>
            <td>${user.name}</td>
            <td>${user.email}</td>
            <td>
                <button onclick="editUser(${user.id}, '${user.name}', '${user.email}')" class="btn btn-info btn-sm"><i class='fas fa-edit'></i></button>
                <button onclick="deleteUser(${user.id})" class="btn btn-danger btn-sm"><i class='fas fa-trash-alt'></i></button>
            </td>
          </tr>`;
      });
      $('#userList').html(usersHTML);
    },
    error: function (xhr, status, error) {
      console.error('Fetch Users error: ', error);
    },
  });
}

$('#userForm').submit(function (e) {
  e.preventDefault();
  let id = $('#userId').val();
  let name = $('#name').val();
  let email = $('#email').val();

  if (id) {
    $.ajax({
      url: 'api.php',
      method: 'POST',
      data: { id: id, name: name, email: email, _method: 'PUT' },
      success: function (response) {
        handleResponse(response);
      },
      error: function (xhr, status, error) {
        console.error('Update user error: ', error);
      },
    });
  } else {
    $.ajax({
      url: 'api.php',
      method: 'POST',
      data: { name: name, email: email },
      success: function (response) {
        handleResponse(response);
      },
      error: function (xhr, status, error) {
        console.error('Add user error: ', error);
      },
    });
  }
});

function handleResponse(response) {
  try {
    const jsonResponse = JSON.parse(response);
    console.log(jsonResponse);
    if (jsonResponse.message) {
      alert(jsonResponse.message);
    } else if (jsonResponse.error) {
      alert('Error: ' + jsonResponse.error);
    }
  } catch (e) {
    console.error('Invalid JSON Response', response);
  }

  $('#userForm')[0].reset();
  $('#formTitle').text('Add User');
  $('#submitBtn').text('Add User');
  $('#userId').val('');
  fetchUsers();
}

function editUser(id, name, email) {
  $('#formTitle').text('Edit User');
  $('#submitBtn').text('Update User');
  $('#userId').val(id);
  $('#name').val(name);
  $('#email').val(email);
}

function deleteUser(id) {
  if (confirm('Are you sure you want to delete this user?')) {
    userDelete(id);
  } else {
    alert('User deletion calceled');
  }
}

function userDelete(id) {
  $.ajax({
    url: 'api.php',
    method: 'POST',
    data: { id: id, _method: 'DELETE' },
    success: function (response) {
      handleResponse(response);
    },
    error: function (xhr, status, error) {
      console.error('Delete user error: ', error);
    },
  });
}

$(document).ready(function () {
  fetchUsers();
});
