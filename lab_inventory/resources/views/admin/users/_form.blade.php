@if($errors->any())
    <div class="alert alert-danger">
        <strong>Periksa kembali data berikut:</strong>
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="form-group mb-3">
    <label>Nama Lengkap *</label>
    <input type="text" name="name" class="form-control"
        value="{{ old('name', $user->name ?? '') }}" required>
</div>

<div class="form-group mb-3">
    <label>Email *</label>
    <input type="email" name="email" class="form-control"
        value="{{ old('email', $user->email ?? '') }}" required>
</div>

<div class="form-group mb-3">
    <label>Role *</label>
    <select name="role" class="form-control" id="role" required>
        <option value="">-- Pilih Role --</option>
        <option value="mahasiswa"
            {{ old('role', isset($user) && $user->hasRole('mahasiswa') ? 'mahasiswa' : '') == 'mahasiswa' ? 'selected' : '' }}>
            Mahasiswa
        </option>
        <option value="dosen"
            {{ old('role', isset($user) && $user->hasRole('dosen') ? 'dosen' : '') == 'dosen' ? 'selected' : '' }}>
            Dosen
        </option>
    </select>
</div>

<div class="form-group mb-3">
    <label id="nomor-label" id="identity-label">Nomor Identitas</label>

    <input type="text"
           name="nim"
           id="nim"
          
        class="form-control @error('nim') is-invalid @enderror"
        value="{{ old('nim', $user->nim ?? '') }}">


    @error('nim')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror

    <small class="text-muted" id="identity-help">
        Nomor identitas pengguna.
    </small>
</div>

<div class="form-group mb-3">
    <label>Password {{ isset($user) ? '(Kosongkan jika tidak diganti)' : '*' }}</label>
    <input type="password" name="password" class="form-control"
        {{ isset($user) ? '' : 'required' }}
        autocomplete="new-password">
</div>

<div class="form-group mb-3">
    <label>Konfirmasi Password {{ isset($user) ? '' : '*' }}</label>
    <input type="password" name="password_confirmation" class="form-control"
        {{ isset($user) ? '' : 'required' }}
        autocomplete="new-password">
</div>

@push('scripts')
<script>
    $(function () {
        function updateNomorLabel() {
            const role = $('#role').val();

            $('#nomor-label').text(
                role === 'mahasiswa' ? 'NIM' :
                role === 'dosen' ? 'NIDN' : 'NIM / NIDN'
            );

            $('#nim').prop('required', role === 'mahasiswa');
        }

        $('#role').on('change', updateNomorLabel);
        updateNomorLabel();
    });
</script>
@endpush