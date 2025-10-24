@extends('client_layouts.master')
@section('content')
<!-- start content -->
    <div class="container">
      <div class="card w-100 text-center shadowBlue">
        <div class="card-header">
          All Staff Accounts <button class="btn btn-outline-success btn-sm float-right" data-toggle="modal" data-target="#exampleModal">Add New Account</button>
        </div>
        <div class="card-body bg-dark text-white">
          <table class="table table-bordered">
            <thead>
              <tr>
                <th>Email</th>
                <th>Number</th>
                <th>Account Type</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
        @foreach ($accounts as $account)
<tr>
  <td>{{ $account->email }}</td>
  <td>{{ $account->number }}</td>
  <td>{{ $account->accountType }}</td>
  <td class="d-flex">
    <a href="{{ url('/editaccount/'.$account->id) }}" class="btn btn-primary btn-sm mr-2" data-toggle="modal" data-target="#exampleModalUpdate">Edit</a>
    <form action="{{ url('/deleteaccount/'.$account->id) }}" method="POST" style="display:inline;">
      @csrf
      @method('DELETE')
      <button type="submit" class="btn btn-danger btn-sm"
        onclick="return confirm('Are you sure you want to delete this account?')">
        Delete
      </button>
    </form>
  </td>
</tr>
@endforeach

              
            </tbody>
          </table>
        </div>
        <div class="card-footer text-muted">
          MCB Bank  
        </div>
      </div>
    </div>
    <!-- end content -->
    <!-- Modal -->
    <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <div class="modal-dialog" role="document">
        <div class="modal-content bg-dark text-white">
          <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel">New Cashier Account</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <form method="POST">
                <div class="form-group">
                  <input class="form-control w-75 mx-auto" type="email" name="email" required placeholder="Email">
                </div>
                <div class="form-group">
                  <input class="form-control w-75 mx-auto" type="password" name="password" required placeholder="Password">
                </div>
                <div class="modal-footer">
                  <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                  <button type="submit" name="saveAccount" class="btn btn-primary">Save Account</button>
                </div>
            </form>
          </div>
        </div>
      </div>
    </div>

    <!-- Modal Update -->

    <div class="modal fade" id="exampleModalUpdate" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <div class="modal-dialog" role="document">
        <div class="modal-content bg-dark text-white">
          <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel">Edit Cashier Account</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <form method="POST">
                <div class="form-group">
                  <input class="form-control w-75 mx-auto" type="email" name="email" required placeholder="Email">
                </div>
                <div class="form-group">
                  <input class="form-control w-75 mx-auto" type="password" name="password" required placeholder="Password">
                </div>
                <div class="modal-footer">
                  <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                  <button type="submit" name="saveAccount" class="btn btn-primary">Update Account</button>
                </div>
            </form>
          </div>
        </div>
      </div>
    </div>
        @endsection
 @section('title')
Index
 @endsection