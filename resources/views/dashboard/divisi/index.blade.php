@extends('layouts.app')

@section('content')
<div class="container-fluit">
    <div class="card border-0 shadow-sm">
        <div class="card-header d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
            <div class="d-flex align-items-center gap-3">
                <div class="d-flex aling-item-center justify-content-center rounded-xl bg-dark bg-opacity-10 text-white"
                    style= "width: 50%; height: 56px">
                    <i class="ti ti-users fs-5"></i>
                </div>

                <div>
                    <h4 class="mb-1 fw bold">Data Divisi</h4>
                    <p class="text-muted mb-0">
                        Kelola data divisi dan operator
                    </p>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection
