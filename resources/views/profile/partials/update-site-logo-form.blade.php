<section>
    <header>
        <h4 class="card-title mb-1 flex-grow-1">
            {{ __('Update Site Logo') }}
        </h4>

        <p class="text-muted mb-0">
            {{ __('Update the main logo of the application. Recommended size is 150x50 pixels.') }}
        </p>
    </header>

    <form method="post" action="{{ route('site.logo.update') }}" enctype="multipart/form-data" class="mt-4">
        @csrf

        <div class="mb-3">
            <label for="logo" class="form-label">{{ __('Site Logo (PNG/JPG)') }}</label>
            <input id="logo" name="logo" type="file" class="form-control @error('logo') is-invalid @enderror" accept="image/png, image/jpeg">
            @error('logo')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <div class="mt-4 d-flex align-items-center gap-3">
            <button type="submit" class="btn btn-primary">{{ __('Upload Logo') }}</button>
        </div>
    </form>
</section>
