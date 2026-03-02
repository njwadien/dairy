<form method="POST" action="{{ route('fg.sign', [$$fg->id, $role]) }}">
    @csrf

    <p class="fw-bold">{{ $label }}</p>

    @if ($signature)
        <img src="{{ $signature }}" class="img-fluid border mb-2">
    @else
        <canvas class="border w-100 mb-2 signature-pad" height="150"></canvas>
        <input type="hidden" name="signature">

        <div class="d-flex gap-2">
            <button type="button" class="btn btn-secondary btn-sm clear">
                Clear
            </button>
            <button type="submit" class="btn btn-primary btn-sm">
                Simpan
            </button>
        </div>
    @endif
</form>
