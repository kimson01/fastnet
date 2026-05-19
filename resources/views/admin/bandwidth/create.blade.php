@extends('admin.layouts.app')

@section('content')

<div class="container py-4">

    <div class="card shadow-sm">

        <div class="card-header">
            <h4>Create Bandwidth Rule</h4>
        </div>

        <div class="card-body">

            <form action="{{ route('bandwidth-rules.store') }}"
                  method="POST">

                @csrf

                <div class="mb-3">
                    <label>Rule Name</label>

                    <input type="text"
                           name="name"
                           class="form-control"
                           required>
                </div>

                <div class="mb-3">
                    <label>Upload Speed</label>

                    <input type="text"
                           name="upload_speed"
                           id="upload_speed"
                           class="form-control"
                           placeholder="5M"
                           onkeyup="updateRate()"
                           required>
                </div>

                <div class="mb-3">
                    <label>Download Speed</label>

                    <input type="text"
                           name="download_speed"
                           id="download_speed"
                           class="form-control"
                           placeholder="10M"
                           onkeyup="updateRate()"
                           required>
                </div>

                <div class="mb-3">
                    <label>MikroTik Rate</label>

                    <input type="text"
                           id="mikrotik_rate"
                           class="form-control"
                           readonly>
                </div>

                <div class="mb-3">
                    <label>Priority</label>

                    <input type="number"
                           name="priority"
                           class="form-control"
                           value="8">
                </div>

                <div class="mb-3">
                    <label>Notes</label>

                    <textarea name="notes"
                              class="form-control"></textarea>
                </div>

                <button class="btn btn-success">
                    Save Rule
                </button>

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