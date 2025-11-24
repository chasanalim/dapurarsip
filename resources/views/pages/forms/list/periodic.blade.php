@extends('layouts.admin.index')
@section('title', 'Form Berkala')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body p-3">
                    <ul class="nav nav-pills nav-justified" role="tablist">
                        <li class="nav-item" data-target-form="#contactDetailForm" role="presentation">
                            <a href="#contactDetail" data-bs-toggle="tab" class="d-flex nav-link"
                                aria-selected="false" role="tab" tabindex="-1">
                                <i class="ph-duotone ph-user-circle"></i>
                                <span class="d-none d-sm-inline">About me</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
            <div id="basicwizard" class="form-wizard">
                <ul class="nav nav-pills nav-justified" role="tablist">
                    <li class="nav-item">
                        <a href="#step1" data-bs-toggle="tab" class="nav-link active" role="tab">
                            <div>1</div><small>Account</small>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#step2" data-bs-toggle="tab" class="nav-link" role="tab">
                            <div>2</div><small>Personal</small>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#step3" data-bs-toggle="tab" class="nav-link" role="tab">
                            <div>3</div><small>Social</small>
                        </a>
                    </li>
                </ul>

                <div class="tab-content">
                    <div id="bar" class="progress mb-3" style="height:7px">
                        <div class="bar progress-bar bg-success" style="width:33%"></div>
                    </div>

                    <div class="tab-pane active" id="step1" role="tabpanel">
                        <form id="form1" class="p-2">
                            <input type="text" class="form-control" placeholder="Username" required>
                        </form>
                    </div>

                    <div class="tab-pane" id="step2" role="tabpanel">
                        <form id="form2" class="p-2">
                            <input type="text" class="form-control" placeholder="First name">
                        </form>
                    </div>

                    <div class="tab-pane" id="step3" role="tabpanel">
                        <form id="form3" class="p-2">
                            <input type="url" class="form-control" placeholder="Twitter">
                        </form>
                    </div>

                    <div class="d-flex wizard justify-content-between mt-3">
                        <div class="first"><a href="javascript:void(0);" class="btn btn-secondary disabled">First</a></div>
                        <div class="d-flex">
                            <div class="previous me-2"><a href="javascript:void(0);"
                                    class="btn btn-secondary disabled">Back</a></div>
                            <div class="next"><a href="javascript:void(0);" class="btn btn-secondary">Next</a></div>
                        </div>
                        <div class="last"><a href="javascript:void(0);" class="btn btn-secondary">Finish</a></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('assets/js/plugins/wizard.min.js') }}"></script>
    <script>
        new Wizard('#basicwizard', {
            validate: true,
            progress: true
        });
    </script>
@endpush
