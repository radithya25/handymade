<x-shop-layout title="Alamat Saya | HandyMade">
    <h1 class="text-2xl font-bold mb-6">Alamat Pengiriman</h1>

    @forelse ($addresses as $address)
        <div class="bg-white border rounded-lg p-4 mb-3 flex flex-wrap justify-between gap-4">
            <div class="text-sm">
                <p class="font-semibold">
                    {{ $address->recipient_name }}
                    <span class="font-normal text-gray-500">({{ $address->phone }})</span>
                    @if ($address->is_default)
                        <span class="ml-2 rounded bg-orange-100 text-orange-700 text-xs px-2 py-0.5">Utama</span>
                    @endif
                </p>
                <p class="text-gray-700 mt-1">{{ $address->address_detail }}</p>
                <p class="text-gray-500">
                    {{ $address->district }}, {{ $address->city }}, {{ $address->province }} {{ $address->postal_code }}
                </p>
            </div>
            <div class="flex items-start gap-3 text-sm">
                @unless ($address->is_default)
                    <form method="POST" action="{{ route('addresses.default', $address) }}">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="hover:text-orange-600">Jadikan utama</button>
                    </form>
                @endunless
                <form method="POST" action="{{ route('addresses.destroy', $address) }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                </form>
            </div>
        </div>
    @empty
        <p class="text-gray-600 mb-6">Belum ada alamat tersimpan.</p>
    @endforelse

    <div class="mt-8 bg-white border rounded-lg p-6"
         x-data="{
            query: '',
            results: [],
            loading: false,
            chosen: null,
            timer: null,
            search() {
                clearTimeout(this.timer);
                this.chosen = null;
                if (this.query.length < 3) { this.results = []; return; }
                this.timer = setTimeout(async () => {
                    this.loading = true;
                    try {
                        const res = await fetch('{{ route('addresses.search') }}?q=' + encodeURIComponent(this.query), {
                            headers: { 'Accept': 'application/json' }
                        });
                        this.results = res.ok ? await res.json() : [];
                    } catch (e) { this.results = []; }
                    this.loading = false;
                }, 400);
            },
            pick(item) {
                this.chosen = item;
                this.query = item.label;
                this.results = [];
            }
         }">
        <h2 class="font-semibold mb-4">Tambah Alamat Baru</h2>

        @if ($errors->any())
            <div class="mb-4 rounded-md bg-red-50 border border-red-200 px-4 py-2 text-sm text-red-700">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('addresses.store') }}" class="grid gap-4 md:grid-cols-2">
            @csrf

            <div>
                <label class="block text-sm text-gray-600 mb-1">Nama penerima</label>
                <input type="text" name="recipient_name" value="{{ old('recipient_name') }}"
                       class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm">
            </div>

            <div>
                <label class="block text-sm text-gray-600 mb-1">Nomor telepon</label>
                <input type="text" name="phone" value="{{ old('phone') }}"
                       class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm">
            </div>

            <div class="md:col-span-2 relative">
                <label class="block text-sm text-gray-600 mb-1">
                    Lokasi (ketik minimal 3 huruf kelurahan, kecamatan, atau kode pos)
                </label>
                <input type="text" x-model="query" @input="search()" autocomplete="off"
                       class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm">
                <p x-show="loading" class="text-xs text-gray-500 mt-1">Mencari...</p>
                <p x-show="chosen" class="text-xs text-green-700 mt-1">Lokasi dipilih.</p>

                <ul x-show="results.length"
                    class="absolute z-10 mt-1 w-full max-h-60 overflow-auto bg-white border rounded-md shadow">
                    <template x-for="item in results" :key="item.id">
                        <li>
                            <button type="button" @click="pick(item)"
                                    class="w-full text-left px-3 py-2 text-sm hover:bg-orange-50"
                                    x-text="item.label"></button>
                        </li>
                    </template>
                </ul>

                <input type="hidden" name="destination_id" :value="chosen ? chosen.id : ''">
                <input type="hidden" name="province" :value="chosen ? chosen.province_name : ''">
                <input type="hidden" name="city" :value="chosen ? chosen.city_name : ''">
                <input type="hidden" name="district"
                       :value="chosen ? chosen.subdistrict_name + ', ' + chosen.district_name : ''">
                <input type="hidden" name="postal_code" :value="chosen ? chosen.zip_code : ''">
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm text-gray-600 mb-1">Alamat lengkap (jalan, nomor, RT/RW)</label>
                <textarea name="address_detail" rows="3"
                          class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm">{{ old('address_detail') }}</textarea>
            </div>

            <div class="md:col-span-2">
                <button type="submit" :disabled="!chosen"
                        class="rounded-md bg-orange-600 px-5 py-2 text-sm font-semibold text-white hover:bg-orange-700 disabled:opacity-50 disabled:cursor-not-allowed">
                    Simpan Alamat
                </button>
            </div>
        </form>
    </div>
</x-shop-layout>