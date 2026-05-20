@props([
    'id' => 'modal',
    'title' => 'Modal Title',
    'size' => 'modal-lg', // modal-sm, modal-lg, modal-xl
    'centered' => true,
])

<div class="modal fade"
     id="{{ $id }}"
     tabindex="-1"
     aria-hidden="true">

    <div class="modal-dialog {{ $size }} {{ $centered ? 'modal-dialog-centered' : '' }}">

        <div class="modal-content bg-dark text-white border border-secondary rounded-4">

            <!-- HEADER -->

            <div class="modal-header border-secondary">

                <h5 class="modal-title fw-bold">
                    {{ $title }}
                </h5>

                <button type="button"
                        class="btn-close btn-close-white"
                        data-bs-dismiss="modal"
                        aria-label="Close">
                </button>

            </div>

            <!-- BODY -->

            <div class="modal-body">
                {{ $slot }}
            </div>

            <!-- FOOTER (Optional) -->

            @if(isset($footer))

            <div class="modal-footer border-secondary">
                {{ $footer }}
            </div>

            @endif

        </div>

    </div>

</div>