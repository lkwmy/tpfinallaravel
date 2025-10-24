@extends('client_layouts.master')
@section('content')
  <!-- start content -->
    <div class="container">
      <div class="card w-100 text-center shadowBlue">
        <div class="card-header">
          All accounts
        </div>
        <div class="card-body">
          <table class="table table-bordered table-sm bg-dark text-white">
            <thead>
              <tr>
                <th scope="col">#</th>
                <th scope="col">Holder Name</th>
                <th scope="col">Account No.</th>
                <th scope="col">Branch Name</th>
                <th scope="col">Current Balance</th>
                <th scope="col">Account type</th>
                <th scope="col">Contact</th>
                <th scope="col">Actions</th>
              </tr>
            </thead>
            <tbody>
            
              @foreach ($accounts as $account)
<tr>
  <th scope="row">1</th>
  <td>{{ $account->name }}</td>
  <td>{{ $account->accountNo }}</td>
  <td>{{ $account->name }}</td>
    <td>{{ $account->balance }}</td>
      <td>{{ $account->accountType }}</td>
        <td>{{ $account->number }}</td>

  <td class="d-flex">
    <a href="{{ url('/mshow') }}" class='btn btn-success btn-sm' data-toggle='tooltip' title="View More info">View</a>
    <a href="{{ url('/') }}" class="btn btn-primary btn-sm mr-2" data-toggle="modal" data-target="#exampleModalUpdate">Edit</a>
    <form action="{{ url('/') }}" method="POST" style="display:inline;">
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
 @endsection
 @section('title')
Banking
 @endsection