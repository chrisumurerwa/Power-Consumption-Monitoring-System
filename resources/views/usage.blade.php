@extends('main')
@section('content')
<div class="container-fluid py-4">
    <div class="row">
    <div class="col-12">
        <div class="card mb-4">
        <div class="card-header pb-0">
            <h6>Daily Usage</h6>
        </div>
        <div class="card-body px-0 pt-0 pb-2">
            <div class="table-responsive p-0">
            <table class="table align-items-center justify-content-center mb-0">
                <thead>
                <tr>
                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Devices/ Load</th>
                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Kwh</th>
                </tr>
                </thead>
                <tbody>
                <tr>
                    <td>
                    <div class="d-flex px-2">
                        <div class="my-auto">
                        <h6 class="mb-0 text-sm">Bulb</h6>
                        </div>
                    </div>
                    </td>
                    <td>
                    <span class="text-xs font-weight-bold">{{$buble}}</span>
                    </td>
                </tr>
                <tr>
                    <td>
                    <div class="d-flex px-2">
                        <div class="my-auto">
                        <!-- <h6 class="mb-0 text-sm">Socket</h6> -->
                        </div>
                    </div>
                    </td>
                    <td>
                    <!-- <span class="text-xs font-weight-bold">{{$socket}}</span> -->
                    </td>
                </tr>
                </tbody>
            </table>
            </div>
        </div>
        </div>
    </div>
    </div>
    <footer class="footer pt-3  ">
        <div class="container-fluid">
        <div class="row align-items-center justify-content-lg-between">
            <div class="col-lg-6 mb-lg-0 mb-4">
            <div class="copyright text-center text-sm text-muted text-lg-start">
                © <script>
                document.write(new Date().getFullYear())
                </script>,
                made by Umurerwa
            </div>
            </div>
        </div>
        </div>
    </footer>
</div>
@endsection