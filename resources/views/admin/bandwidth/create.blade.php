@extends('admin.layouts.app')

@section('content')

<div class="container-fluid">

    <!-- PAGE HEADER -->

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h2 class="fw-bold text-white mb-1">
                Create Bandwidth Rule
            </h2>

            <p class="text-secondary mb-0">
                Add new bandwidth configuration for MikroTik profiles
            </p>

        </div>

        <a href="/admin/bandwidth-rules"
           class="btn btn-secondary rounded-3">

            <i class="bi bi-arrow-left me-2"></i>
            Back to Rules

        </a>

    </div>

    <!-- FORM CARD -->

    <div class="card-custom">

        <div class="card-body p-5">

            <form action="{{ route('bandwidth-rules.store') }}"
                  method="POST">

                @csrf

                <div class="mb-4">
                    <label class="form-label text-white">
                        Rule Name <span class="text-danger">*</span>
                    </label>

                    <input type="text"
                           name="name"
                           class="form-control bg-dark text-white border-secondary @error('name') is-invalid @enderror"
                           required
                           placeholder="Enter rule name">

                    @error('name')
                    <div class="invalid-feedback d-block">
                        {{ $message }}
                    </div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label text-white">
                        Upload Speed <span class="text-danger">*</span>
                    </label>

                    <input type="text"
                           name="upload_speed"
                           id="upload_speed"
                           class="form-control bg-dark text-white border-secondary @error('upload_speed') is-invalid @enderror"
                           placeholder="5M"
                           onkeyup="updateRate()"
                           required>

                    @error('upload_speed')
                    <div class="invalid-feedback d-block">
                        {{ $message }}
                    </div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label text-white">
                        Download Speed <span class="text-danger">*</span>
                    </label>

                    <input type="text"
                           name="download_speed"
                           id="download_speed"
                           class="form-control bg-dark text-white border-secondary @error('download_speed') is-invalid @enderror"
                           placeholder="10M"
                           onkeyup="updateRate()"
                           required>

                    @error('download_speed')
                    <div class="invalid-feedback d-block">
                        {{ $message }}
                    </div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label text-white">
                        MikroTik Rate
                    </label>

                    <input type="text"
                           id="mikrotik_rate"
                           class="form-control bg-dark text-white border-secondary"
                           readonly
                           placeholder="Auto-generated">
                </div>

                <div class="mb-4">
                    <label class="form-label text-white">
                        Priority
                    </label>

                    <input type="number"
                           name="priority"
                           class="form-control bg-dark text-white border-secondary"
                           value="8">
                </div>

                <div class="mb-4">
                    <label class="form-label text-white">
                        Notes
                    </label>

                    <textarea name="notes"
                              class="form-control bg-dark text-white border-secondary"
                              rows="3"
                              placeholder="Additional notes..."></textarea>
                </div>

                <div class="d-flex justify-content-end gap-2">

                    <a href="/admin/bandwidth-rules"
                       class="btn btn-secondary rounded-3">
                        Cancel
                    </a>

                    <button type="submit" class="btn btn-success rounded-3">
                        <i data-lucide="save" class="me-2"></i>
                        Save Rule
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

<script>
function updateRate()
{
    let up = document.getElementById('upload_speed').value;
    let down = document.getElementById('download_speed').value;

    document.getElementById('mikrotik_rate').value =
        up + '/' + down;
}
</script>

@endsection