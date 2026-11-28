<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Biodata anggota tim UTS Pemrograman Web">
    <title>UTS Pem Web - Biodata Tim</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-white">
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container">
            <a class="navbar-brand fw-normal" href="{{ route('home') }}">UTS Pem Web</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavigation" aria-controls="mainNavigation" aria-expanded="false" aria-label="Tampilkan navigasi">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNavigation">
                <ul class="navbar-nav">
                    <li class="nav-item"><a class="nav-link active" aria-current="page" href="{{ route('home') }}">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="#team">Features</a></li>
                    <li class="nav-item"><a class="nav-link" href="#about">Yedi Tay Ramba & Ariel Gunawan</a></li>
                    <li class="nav-item"><a class="nav-link disabled" href="#about">2401041001 & 24010410002</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="container py-3">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show mb-3" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif

        @if ($errors->any() && !session('edit_member_id'))
            <div class="alert alert-danger alert-dismissible fade show mb-3" role="alert">
                <strong>Data belum tersimpan.</strong> Periksa kembali isian yang wajib dilengkapi.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif

        @if (session('edit_member_id') && $errors->any())
            <div class="alert alert-danger alert-dismissible fade show mb-3" role="alert">
                <strong>Perubahan belum tersimpan.</strong> Periksa kembali isian yang wajib dilengkapi.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif

        <section id="team" aria-label="Daftar anggota tim">
            <div class="row g-3">
                <div class="col-md-6 col-lg-4">
                    <div class="ratio ratio-1x1 card h-100 shadow-sm overflow-hidden">
                        <button class="btn btn-light w-100 h-100 rounded-0 text-success" type="button" data-bs-toggle="modal" data-bs-target="#memberModal" aria-label="Tambah anggota baru">
                            <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-success text-white fs-1 fw-light" style="width:64px;height:64px;" aria-hidden="true">+</span>
                        </button>
                    </div>
                </div>

                @forelse ($members as $index => $member)
                    @php
                        $isEven = $index % 2 === 0;
                        $initial = mb_strtoupper(mb_substr($member->name, 0, 1));
                        $editHasErrors = $errors->any() && (int) session('edit_member_id') === $member->id;
                    @endphp
                    <div class="col-md-6 col-lg-4">
                        <article class="card h-100 shadow-sm">
                            <div class="ratio ratio-1x1 {{ $isEven ? 'bg-success-subtle' : 'bg-info-subtle' }}">
                                @if ($member->photo_path)
                                    <img class="w-100 h-100 object-fit-cover" src="{{ Storage::disk('public')->url($member->photo_path) }}" alt="Foto {{ $member->name }}">
                                @else
                                    <div class="d-flex align-items-center justify-content-center">
                                        <span class="d-inline-flex align-items-center justify-content-center rounded-circle {{ $isEven ? 'bg-success' : 'bg-info' }} text-white display-4 fw-bold" style="width:96px;height:96px;" role="img" aria-label="Inisial {{ $member->name }}">{{ $initial }}</span>
                                    </div>
                                @endif
                            </div>
                            <div class="card-body d-flex flex-column">
                                <h2 class="h5 fw-bold mb-1">{{ $member->name }}</h2>
                                <p class="small text-secondary mb-2">{{ $member->description ?: $member->role }}</p>
                                @if ($member->skills)
                                    <p class="small text-secondary mb-3">{{ $member->skills }}</p>
                                @endif
                                <div class="d-flex gap-2 mt-auto pt-2 border-top">
                                    <button class="btn btn-outline-primary btn-sm" type="button" data-bs-toggle="modal" data-bs-target="#editMemberModal{{ $member->id }}">Edit</button>
                                    <button class="btn btn-outline-danger btn-sm" type="button" data-bs-toggle="modal" data-bs-target="#deleteMemberModal{{ $member->id }}">Hapus</button>
                                </div>
                            </div>
                        </article>
                    </div>

                    <div class="modal fade" id="deleteMemberModal{{ $member->id }}" tabindex="-1" aria-labelledby="deleteMemberModalLabel{{ $member->id }}" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered modal-sm">
                            <div class="modal-content border-0 rounded-4 shadow overflow-hidden">
                                <div class="modal-header bg-danger text-white border-0 px-4 pt-4 pb-3">
                                    <div>
                                        <span class="badge rounded-pill bg-white text-danger mb-2">KONFIRMASI</span>
                                        <h2 class="modal-title fs-5 fw-bold font-monospace" id="deleteMemberModalLabel{{ $member->id }}">Hapus anggota?</h2>
                                    </div>
                                    <button type="button" class="btn-close btn-close-white ms-3" data-bs-dismiss="modal" aria-label="Tutup"></button>
                                </div>
                                <div class="modal-body p-4">
                                    <p class="mb-1">Kamu akan menghapus biodata:</p>
                                    <p class="fw-bold text-danger mb-3">{{ $member->name }}</p>
                                    <p class="small text-secondary mb-0">Data anggota dan foto yang tersimpan akan dihapus. Tindakan ini tidak dapat dibatalkan.</p>
                                </div>
                                <div class="modal-footer border-0 px-4 pb-4 pt-0">
                                    <button class="btn btn-light" type="button" data-bs-dismiss="modal">Batal</button>
                                    <form action="{{ route('members.destroy', $member) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger fw-semibold" type="submit">Ya, hapus</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="modal fade" id="editMemberModal{{ $member->id }}" tabindex="-1" aria-labelledby="editMemberModalLabel{{ $member->id }}" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content border-0 rounded-4 shadow overflow-hidden">
                                <div class="modal-header bg-dark text-white border-0 px-4 pt-4 pb-3">
                                    <div>
                                        <span class="badge rounded-pill bg-success-subtle text-success-emphasis mb-2">PERBARUI ANGGOTA</span>
                                        <h2 class="modal-title fs-4 fw-bold font-monospace" id="editMemberModalLabel{{ $member->id }}">Edit biodata</h2>
                                        <p class="mb-0 mt-2 small text-white-50">Perbarui informasi atau ganti foto anggota tim.</p>
                                    </div>
                                    <button type="button" class="btn-close btn-close-white ms-3" data-bs-dismiss="modal" aria-label="Tutup"></button>
                                </div>
                                <div class="modal-body p-4">
                                    <form action="{{ route('members.update', $member) }}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        @method('PUT')
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold" for="editMemberName{{ $member->id }}">Nama</label>
                                            <input class="form-control @if ($editHasErrors) @error('name') is-invalid @enderror @endif" id="editMemberName{{ $member->id }}" name="name" value="{{ $editHasErrors ? old('name', $member->name) : $member->name }}" maxlength="255" required>
                                            @if ($editHasErrors) @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror @endif
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold" for="editMemberRole{{ $member->id }}">Peran</label>
                                            <input class="form-control @if ($editHasErrors) @error('role') is-invalid @enderror @endif" id="editMemberRole{{ $member->id }}" name="role" value="{{ $editHasErrors ? old('role', $member->role) : $member->role }}" maxlength="255" required>
                                            @if ($editHasErrors) @error('role')<div class="invalid-feedback">{{ $message }}</div>@enderror @endif
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold" for="editMemberDescription{{ $member->id }}">Deskripsi</label>
                                            <textarea class="form-control @if ($editHasErrors) @error('description') is-invalid @enderror @endif" id="editMemberDescription{{ $member->id }}" name="description" rows="3" maxlength="1000">{{ $editHasErrors ? old('description', $member->description) : $member->description }}</textarea>
                                            @if ($editHasErrors) @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror @endif
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold" for="editMemberSkills{{ $member->id }}">Keahlian</label>
                                            <input class="form-control @if ($editHasErrors) @error('skills') is-invalid @enderror @endif" id="editMemberSkills{{ $member->id }}" name="skills" value="{{ $editHasErrors ? old('skills', $member->skills) : $member->skills }}" maxlength="255">
                                            @if ($editHasErrors) @error('skills')<div class="invalid-feedback">{{ $message }}</div>@enderror @endif
                                        </div>
                                        @if ($member->photo_path)
                                            <div class="mb-3">
                                                <p class="form-label">Foto saat ini</p>
                                                <div class="ratio ratio-1x1 rounded overflow-hidden">
                                                    <img class="w-100 h-100 object-fit-cover" src="{{ Storage::disk('public')->url($member->photo_path) }}" alt="Foto {{ $member->name }}">
                                                </div>
                                            </div>
                                        @endif
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold" for="editMemberPhoto{{ $member->id }}">Ganti foto <span class="text-secondary fw-normal">(opsional)</span></label>
                                            <input class="form-control @if ($editHasErrors) @error('photo') is-invalid @enderror @endif" id="editMemberPhoto{{ $member->id }}" name="photo" type="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
                                            <div class="form-text">Format JPG, PNG, atau WebP · Maksimal 2 MB · Tampilan foto 1:1.</div>
                                            @if ($editHasErrors) @error('photo')<div class="invalid-feedback">{{ $message }}</div>@enderror @endif
                                        </div>
                                        <button class="btn btn-success fw-semibold px-4 py-2" type="submit">Simpan perubahan</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-md-6 col-lg-4">
                        <div class="card h-100 shadow-sm">
                            <div class="card-body d-flex align-items-center justify-content-center text-center text-secondary">
                                Belum ada biodata anggota. Tekan tombol tambah untuk memulai.
                            </div>
                        </div>
                    </div>
                @endforelse
            </div>
        </section>
    </main>

    <footer id="about" class="container mt-4">
        <nav class="border-bottom py-4" aria-label="Navigasi footer">
            <ul class="nav justify-content-center">
                <li class="nav-item"><a class="nav-link text-secondary" href="{{ route('home') }}">Home</a></li>
                <li class="nav-item"><a class="nav-link text-secondary" href="#team">Features</a></li>
                <li class="nav-item"><a class="nav-link text-secondary" href="#team">Pricing</a></li>
                <li class="nav-item"><a class="nav-link text-secondary" href="#about">FAQs</a></li>
                <li class="nav-item"><a class="nav-link text-secondary" href="#about">About</a></li>
            </ul>
        </nav>
        <p class="text-center text-secondary small py-3 mb-0">© {{ date('Y') }} 2025 Dibuat Sejujurjurnya Oleh Team Yedi Tay Ramba dan Ariel Gunawan Tanpa Mencotek dari Tim Lain</p>
    </footer>

    <div class="modal fade" id="memberModal" tabindex="-1" aria-labelledby="memberModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 rounded-4 shadow overflow-hidden">
                <div class="modal-header bg-dark text-white border-0 px-4 pt-4 pb-3">
                    <div>
                        <span class="badge rounded-pill bg-success-subtle text-success-emphasis mb-2">ANGGOTA TIM</span>
                        <h2 class="modal-title fs-4 fw-bold font-monospace" id="memberModalLabel">Tambah biodata</h2>
                        <p class="mb-0 mt-2 small text-white-50">Lengkapi informasi anggota untuk ditampilkan di halaman tim.</p>
                    </div>
                    <button type="button" class="btn-close btn-close-white ms-3" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body p-4">
                    <form action="{{ route('members.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-semibold" for="memberName">Nama</label>
                            <input class="form-control @error('name') is-invalid @enderror" id="memberName" name="name" value="{{ old('name') }}" maxlength="255" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold" for="memberRole">Peran</label>
                            <input class="form-control @error('role') is-invalid @enderror" id="memberRole" name="role" value="{{ old('role') }}" maxlength="255" required>
                            @error('role')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold" for="memberDescription">Deskripsi</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" id="memberDescription" name="description" rows="3" maxlength="1000">{{ old('description') }}</textarea>
                            @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold" for="memberSkills">Keahlian</label>
                            <input class="form-control @error('skills') is-invalid @enderror" id="memberSkills" name="skills" value="{{ old('skills') }}" maxlength="255">
                            @error('skills')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold" for="memberPhoto">Foto <span class="text-secondary fw-normal">(opsional)</span></label>
                            <input class="form-control @error('photo') is-invalid @enderror" id="memberPhoto" name="photo" type="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
                            <div class="form-text">Format JPG, PNG, atau WebP · Maksimal 2 MB · Tampilan foto 1:1.</div>
                            @error('photo')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <button class="btn btn-success fw-semibold px-4 py-2" type="submit">Simpan biodata</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    @if (session('edit_member_id') && $errors->any())
        <script>
            bootstrap.Modal.getOrCreateInstance(document.getElementById('editMemberModal{{ session('edit_member_id') }}')).show();
        </script>
    @elseif ($errors->any())
        <script>
            bootstrap.Modal.getOrCreateInstance(document.getElementById('memberModal')).show();
        </script>
    @endif
</body>
</html>
