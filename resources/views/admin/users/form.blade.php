{{--
    Form pengguna bersama untuk halaman create dan edit.
    Variabel: $workerTypes, $user (opsional, hanya saat edit).
--}}
@php
    $user ??= null;
    $worker = $user?->worker;
    $selectedRole = old('role', $user?->role ?? 'pelanggan');
    $selectedDistricts = old('districts', $worker?->districts->modelKeys() ?? []);
    $selectedDistricts = is_array($selectedDistricts) ? $selectedDistricts : [];

    $inputClass = 'ui-input';
    $errorInputClass = 'ui-input ui-input-error';
    $labelClass = 'ui-label';
@endphp

<div class="grid gap-4 xl:grid-cols-3" x-data="{ role: @js($selectedRole) }">
    {{-- Account data --}}
    <div class="border border-brand/20 bg-white/50 p-5 sm:p-6 xl:col-span-2">
        <h2 class="mb-4 font-raleway text-xl font-bold text-hijau-gelap">Data Akun</h2>

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label for="name" class="{{ $labelClass }}">Nama Lengkap</label>
                <input type="text" id="name" name="name" value="{{ old('name', $user?->name) }}"
                    class="{{ $errors->has('name') ? $errorInputClass : $inputClass }}" required>
                @error('name')
                    <p class="mt-2 text-sm text-red-800">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="email" class="{{ $labelClass }}">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email', $user?->email) }}"
                    class="{{ $errors->has('email') ? $errorInputClass : $inputClass }}" placeholder="nama@email.com" required>
                @error('email')
                    <p class="mt-2 text-sm text-red-800">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="phone" class="{{ $labelClass }}">No. Telepon <span class="font-normal text-neutral-600">(opsional)</span></label>
                <input type="tel" id="phone" name="phone" value="{{ old('phone', $user?->phone) }}"
                    class="{{ $errors->has('phone') ? $errorInputClass : $inputClass }}" placeholder="08xxxxxxxxxx">
                @error('phone')
                    <p class="mt-2 text-sm text-red-800">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="role" class="{{ $labelClass }}">Peran</label>
                <select id="role" name="role" x-model="role"
                    class="{{ $errors->has('role') ? $errorInputClass : $inputClass }}" required>
                    @foreach (['admin' => 'Admin', 'tukang' => 'Tukang', 'pelanggan' => 'Pelanggan'] as $roleValue => $roleLabel)
                        <option value="{{ $roleValue }}" @selected($selectedRole === $roleValue)>{{ $roleLabel }}</option>
                    @endforeach
                </select>
                @error('role')
                    <p class="mt-2 text-sm text-red-800">{{ $message }}</p>
                @enderror
            </div>

            <div class="sm:col-span-2">
                <label for="address" class="{{ $labelClass }}">Alamat <span class="font-normal text-neutral-600">(opsional)</span></label>
                <textarea id="address" name="address" rows="2"
                    class="{{ $errors->has('address') ? $errorInputClass : $inputClass }}">{{ old('address', $user?->address) }}</textarea>
                @error('address')
                    <p class="mt-2 text-sm text-red-800">{{ $message }}</p>
                @enderror
            </div>

            <div class="sm:col-span-2">
                <label for="district_id" class="{{ $labelClass }}">Kecamatan Domisili <span class="font-normal text-neutral-600">(opsional)</span></label>
                <select id="district_id" name="district_id"
                    class="{{ $errors->has('district_id') ? $errorInputClass : $inputClass }}">
                    <option value="">Pilih kecamatan</option>
                    @foreach ($districts as $district)
                        <option value="{{ $district->id }}"
                            @selected((string) old('district_id', $user?->district_id) === (string) $district->id)>
                            {{ $district->name }}
                        </option>
                    @endforeach
                </select>
                @error('district_id')
                    <p class="mt-2 text-sm text-red-800">{{ $message }}</p>
                @enderror
            </div>
        </div>
    </div>

    {{-- Password --}}
    <div class="border border-brand/20 bg-white/50 p-5 sm:p-6">
        <h2 class="mb-1 font-raleway text-xl font-bold text-hijau-gelap">Kata Sandi</h2>
        @if ($user)
            <p class="mb-4 text-sm text-neutral-600">Kosongkan jika tidak ingin mengubah kata sandi.</p>
        @else
            <p class="mb-4 text-sm text-neutral-600">Minimal 8 karakter.</p>
        @endif

        <div class="flex flex-col gap-5">
            <div>
                <label for="password" class="{{ $labelClass }}">Kata Sandi{{ $user ? ' Baru' : '' }}</label>
                <input type="password" id="password" name="password" autocomplete="new-password"
                    class="{{ $errors->has('password') ? $errorInputClass : $inputClass }}" @required(! $user)>
                @error('password')
                    <p class="mt-2 text-sm text-red-800">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password_confirmation" class="{{ $labelClass }}">Konfirmasi Kata Sandi</label>
                <input type="password" id="password_confirmation" name="password_confirmation" autocomplete="new-password"
                    class="{{ $inputClass }}" @required(! $user)>
            </div>
        </div>
    </div>

    {{-- Worker profile, only for the tukang role --}}
    <div id="worker-fields" class="border border-brand/20 bg-white/50 p-5 sm:p-6 xl:col-span-3"
        :hidden="role !== 'tukang'" @if ($selectedRole !== 'tukang') hidden @endif>
        <h2 class="font-raleway mb-4 flex items-center gap-2 text-xl font-bold text-hijau-gelap">
            <i class="fa-solid fa-helmet-safety text-emerald-800" aria-hidden="true"></i> Profil Tukang
        </h2>

        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            <div class="sm:col-span-2 lg:col-span-4">
                <span class="{{ $labelClass }}">Kecamatan Layanan</span>
                <p class="mb-3 text-sm text-neutral-600">Pilih minimal satu kecamatan tempat tukang melayani.</p>
                <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($districts as $district)
                        <label class="flex cursor-pointer items-center gap-3 border border-brand/25 bg-transparent px-3 py-2.5 text-sm text-hijau-gelap">
                            <input type="checkbox" name="districts[]" value="{{ $district->id }}"
                                class="size-4 border-brand/25 text-brand focus:ring-2 focus:ring-brand/20"
                                @checked(in_array($district->id, $selectedDistricts))>
                            <span>{{ $district->name }}</span>
                        </label>
                    @endforeach
                </div>
                @error('districts')
                    <p class="mt-2 text-sm text-red-800">{{ $message }}</p>
                @enderror
                @error('districts.*')
                    <p class="mt-2 text-sm text-red-800">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="worker_type_id" class="{{ $labelClass }}">Jenis Tukang</label>
                <select id="worker_type_id" name="worker_type_id"
                    class="{{ $errors->has('worker_type_id') ? $errorInputClass : $inputClass }}">
                    <option value="">Pilih jenis tukang</option>
                    @foreach ($workerTypes as $workerType)
                        <option value="{{ $workerType->id }}"
                            @selected((string) old('worker_type_id', $worker?->worker_type_id) === (string) $workerType->id)>
                            {{ $workerType->name }}
                        </option>
                    @endforeach
                </select>
                @error('worker_type_id')
                    <p class="mt-2 text-sm text-red-800">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="experience_years" class="{{ $labelClass }}">Pengalaman (tahun)</label>
                <input type="number" id="experience_years" name="experience_years" min="0"
                    value="{{ old('experience_years', $worker?->experience_years) }}"
                    class="{{ $errors->has('experience_years') ? $errorInputClass : $inputClass }}">
                @error('experience_years')
                    <p class="mt-2 text-sm text-red-800">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="status" class="{{ $labelClass }}">Status</label>
                <select id="status" name="status" class="{{ $errors->has('status') ? $errorInputClass : $inputClass }}">
                    @foreach (['active' => 'Aktif', 'inactive' => 'Tidak aktif'] as $statusValue => $statusLabel)
                        <option value="{{ $statusValue }}" @selected(old('status', $worker?->status ?? 'active') === $statusValue)>{{ $statusLabel }}</option>
                    @endforeach
                </select>
                @error('status')
                    <p class="mt-2 text-sm text-red-800">{{ $message }}</p>
                @enderror
            </div>

            <div class="sm:col-span-2 lg:col-span-4">
                <label for="description" class="{{ $labelClass }}">Deskripsi <span class="font-normal text-neutral-600">(opsional)</span></label>
                <textarea id="description" name="description" rows="3" placeholder="Keahlian dan pengalaman tukang"
                    class="{{ $errors->has('description') ? $errorInputClass : $inputClass }}">{{ old('description', $worker?->description) }}</textarea>
                @error('description')
                    <p class="mt-2 text-sm text-red-800">{{ $message }}</p>
                @enderror
            </div>
        </div>
    </div>
</div>

<div class="mt-4 flex items-center justify-end gap-2">
    <a href="{{ route('admin.users.index') }}"
        class="ui-btn ui-btn-outline">
        Batal
    </a>
    <button type="submit"
        class="ui-btn ui-btn-primary">
        <i class="fa-solid fa-floppy-disk" aria-hidden="true"></i> Simpan
    </button>
</div>
