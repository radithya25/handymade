<x-shop-layout title="Checkout | HandyMade">
    <h1 class="text-2xl font-bold mb-6">Checkout</h1>

    @if ($errors->any())
        <div class="mb-4 rounded-md bg-red-50 border border-red-200 px-4 py-2 text-sm text-red-700">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('checkout.store') }}"
          class="grid gap-6 lg:grid-cols-3"
          x-data="{
              addressId: {{ $addresses->first()->id }},
              options: [],
              selected: null,
              loading: false,
              error: '',
              subtotal: {{ $subtotal }},
              rupiah(n) { return 'Rp ' + new Intl.NumberFormat('id-ID').format(n); },
              shipping() { return this.selected !== null && this.options[this.selected] ? this.options[this.selected].cost : 0; },
              async load() {
                  this.loading = true;
                  this.error = '';
                  this.selected = null;
                  this.options = [];
                  try {
                      const res = await fetch('{{ route('checkout.shipping') }}?address_id=' + this.addressId, {
                          headers: { 'Accept': 'application/json' }
                      });
                      this.options = res.ok ? await res.json() : [];
                      if (!this.options.length) {
                          this.error = 'Tidak ada layanan pengiriman yang tersedia untuk alamat ini.';
                      }
                  } catch (e) {
                      this.error = 'Gagal mengambil ongkir. Coba lagi.';
                  }
                  this.loading = false;
              }
          }"
          x-init="load()">
        @csrf

        <div class="lg:col-span-2 space-y-6">
            <section class="bg-white border rounded-lg p-4">
                <h2 class="font-semibold mb-3">1. Alamat pengiriman</h2>
                <div class="space-y-2">
                    @foreach ($addresses as $address)
                        <label class="flex gap-3 rounded-md border p-3 text-sm cursor-pointer">
                            <input type="radio" name="address_id" value="{{ $address->id }}"
                                   x-model.number="addressId" @change="load()">
                            <span>
                                <span class="font-semibold">{{ $address->recipient_name }}</span>
                                ({{ $address->phone }})
                                @if ($address->is_default)
                                    <span class="ml-1 rounded bg-orange-100 text-orange-700 text-xs px-2 py-0.5">Utama</span>
                                @endif
                                <br>
                                <span class="text-gray-600">
                                    {{ $address->address_detail }}, {{ $address->district }},
                                    {{ $address->city }}, {{ $address->province }} {{ $address->postal_code }}
                                </span>
                            </span>
                        </label>
                    @endforeach
                </div>
                <a href="{{ route('addresses.index') }}" class="mt-3 inline-block text-sm text-orange-600 underline">
                    Kelola alamat
                </a>
            </section>

            <section class="bg-white border rounded-lg p-4">
                <h2 class="font-semibold mb-3">2. Pilih pengiriman</h2>

                <p x-show="loading" class="text-sm text-gray-500">Menghitung ongkir...</p>
                <p x-show="error" x-text="error" class="text-sm text-red-600"></p>

                <div class="space-y-2">
                    <template x-for="(opt, i) in options" :key="opt.courier + '-' + opt.service">
                        <label class="flex items-center justify-between gap-3 rounded-md border p-3 text-sm cursor-pointer">
                            <span class="flex items-center gap-3">
                                <input type="radio" name="shipping_choice" :value="i" x-model.number="selected">
                                <span>
                                    <span class="font-semibold"
                                          x-text="opt.courier.toUpperCase() + ' ' + opt.service"></span>
                                    <span class="block text-xs text-gray-500"
                                          x-text="opt.description + (opt.etd ? ' - estimasi ' + opt.etd : '')"></span>
                                </span>
                            </span>
                            <span class="font-semibold" x-text="rupiah(opt.cost)"></span>
                        </label>
                    </template>
                </div>

                <input type="hidden" name="courier" :value="selected !== null && options[selected] ? options[selected].courier : ''">
                <input type="hidden" name="service" :value="selected !== null && options[selected] ? options[selected].service : ''">
            </section>
        </div>

        <aside class="bg-white border rounded-lg p-4 h-fit">
            <h2 class="font-semibold mb-3">Ringkasan pesanan</h2>

            <ul class="text-sm divide-y">
                @foreach ($items as $item)
                    <li class="py-2 flex justify-between gap-2">
                        <span>{{ $item->product->name }} &times; {{ $item->quantity }}</span>
                        <span>Rp {{ number_format($item->product->price * $item->quantity, 0, ',', '.') }}</span>
                    </li>
                @endforeach
            </ul>

            <dl class="mt-3 text-sm space-y-1">
                <div class="flex justify-between">
                    <dt class="text-gray-500">Total berat</dt>
                    <dd>{{ number_format($totalWeight, 0, ',', '.') }} gram</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-gray-500">Subtotal</dt>
                    <dd x-text="rupiah(subtotal)"></dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-gray-500">Ongkir</dt>
                    <dd x-text="selected === null ? '-' : rupiah(shipping())"></dd>
                </div>
                <div class="flex justify-between text-base font-bold pt-2 border-t">
                    <dt>Total</dt>
                    <dd class="text-orange-600" x-text="rupiah(subtotal + shipping())"></dd>
                </div>
            </dl>

            <button type="submit" :disabled="selected === null"
                    class="mt-4 w-full rounded-md bg-orange-600 px-5 py-2 text-sm font-semibold text-white hover:bg-orange-700 disabled:opacity-50 disabled:cursor-not-allowed">
                Buat Pesanan
            </button>
        </aside>
    </form>
</x-shop-layout>