<x-app-layout>
    <!-- Main Content -->
    <main class="flex-grow w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8" x-data="{ deliveryMethod: 'shipping' }">
        <form action="{{ route('checkout.store') }}" method="POST" class="flex flex-col lg:flex-row gap-8 xl:gap-12">
            @csrf
            <!-- Left Column: Process & Forms -->
            <div class="w-full lg:w-3/5 flex flex-col gap-8">
                <!-- Breadcrumbs -->
                <nav class="flex flex-wrap items-center gap-2 text-sm">
                    <a class="text-primary font-medium hover:underline" href="{{ route('cart.index') }}">Keranjang</a>
                    <span class="material-symbols-outlined text-slate-400 text-sm">chevron_right</span>
                    <span class="text-[#0d141b] dark:text-white font-bold">Checkout</span>
                </nav>

                <!-- Section: Delivery Method Selection -->
                <section>
                    <h2 class="text-lg font-bold text-[#0d141b] dark:text-white mb-4">Pilih Metode Transaksi</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <label
                            class="relative flex items-center p-4 rounded-xl border border-[#cfdbe7] dark:border-slate-600 bg-white dark:bg-slate-800 cursor-pointer hover:border-primary transition-colors group has-[:checked]:border-primary has-[:checked]:bg-primary/5 has-[:checked]:ring-1 has-[:checked]:ring-primary">
                            <input class="form-radio h-5 w-5 text-primary border-slate-300 focus:ring-primary"
                                name="delivery_method_selection" type="radio" value="shipping"
                                x-model="deliveryMethod" />
                            <div class="ml-4">
                                <span class="block text-base font-bold text-[#0d141b] dark:text-white">Dikirim ke
                                    Alamat</span>
                                <span class="block text-sm text-slate-500 dark:text-slate-400">Via Kurir</span>
                            </div>
                        </label>
                        <label
                            class="relative flex items-center p-4 rounded-xl border border-[#cfdbe7] dark:border-slate-600 bg-white dark:bg-slate-800 cursor-pointer hover:border-primary transition-colors group has-[:checked]:border-primary has-[:checked]:bg-primary/5 has-[:checked]:ring-1 has-[:checked]:ring-primary">
                            <input class="form-radio h-5 w-5 text-primary border-slate-300 focus:ring-primary"
                                name="delivery_method_selection" type="radio" value="cod" x-model="deliveryMethod" />
                            <div class="ml-4">
                                <span class="block text-base font-bold text-[#0d141b] dark:text-white">COD / Ambil di
                                    Toko</span>
                                <span class="block text-sm text-slate-500 dark:text-slate-400">Datang Langsung</span>
                            </div>
                        </label>
                    </div>
                </section>

                <!-- Section: Contact Info -->
                <section>
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-lg font-bold text-[#0d141b] dark:text-white">Informasi Kontak</h2>
                    </div>
                    <div class="space-y-4">
                        <label class="block">
                            <span class="text-sm font-medium text-[#0d141b] dark:text-slate-300 mb-1.5 block">Alamat
                                Email</span>
                            <input
                                class="w-full h-12 px-4 rounded-xl border border-[#cfdbe7] dark:border-slate-600 bg-white dark:bg-slate-800 text-[#0d141b] dark:text-white focus:ring-2 focus:ring-primary/20 focus:border-primary placeholder:text-slate-400"
                                placeholder="you@example.com" type="email" value="{{ $user->email }}" readonly />
                        </label>
                        <label class="block">
                            <span class="text-sm font-medium text-[#0d141b] dark:text-slate-300 mb-1.5 block">Nomor
                                WhatsApp</span>
                            <div class="relative">
                                <input
                                    class="w-full h-12 px-4 pl-12 rounded-xl border border-[#cfdbe7] dark:border-slate-600 bg-white dark:bg-slate-800 text-[#0d141b] dark:text-white focus:ring-2 focus:ring-primary/20 focus:border-primary placeholder:text-slate-400"
                                    placeholder="08xxxxxxxxxx" type="tel" name="whatsapp_number" required />
                                <span
                                    class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-slate-400">chat</span>
                            </div>
                            <span class="text-xs text-slate-500 mt-1 block">Penting untuk konfirmasi pesanan</span>
                        </label>
                    </div>
                </section>

                <!-- Section: Shipping Address (Visible only if Shipping) -->
                <section x-show="deliveryMethod === 'shipping'" x-transition>
                    <h2 class="text-lg font-bold text-[#0d141b] dark:text-white mb-4">Alamat Pengiriman</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="md:col-span-2">
                            <label class="block">
                                <span class="text-sm font-medium text-[#0d141b] dark:text-slate-300 mb-1.5 block">Negara
                                    / Wilayah</span>
                                <div class="relative">
                                    <select
                                        class="w-full h-12 px-4 pr-10 rounded-xl border border-[#cfdbe7] dark:border-slate-600 bg-white dark:bg-slate-800 text-[#0d141b] dark:text-white focus:ring-2 focus:ring-primary/20 focus:border-primary appearance-none">
                                        <option>Indonesia</option>
                                    </select>
                                    <span
                                        class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-slate-500 pointer-events-none">expand_more</span>
                                </div>
                            </label>
                        </div>
                        <label class="block">
                            <span class="text-sm font-medium text-[#0d141b] dark:text-slate-300 mb-1.5 block">Nama
                                Depan</span>
                            <input
                                class="w-full h-12 px-4 rounded-xl border border-[#cfdbe7] dark:border-slate-600 bg-white dark:bg-slate-800 text-[#0d141b] dark:text-white focus:ring-2 focus:ring-primary/20 focus:border-primary"
                                type="text" value="{{ explode(' ', $user->name)[0] }}" />
                        </label>
                        <label class="block">
                            <span class="text-sm font-medium text-[#0d141b] dark:text-slate-300 mb-1.5 block">Nama
                                Belakang</span>
                            <input
                                class="w-full h-12 px-4 rounded-xl border border-[#cfdbe7] dark:border-slate-600 bg-white dark:bg-slate-800 text-[#0d141b] dark:text-white focus:ring-2 focus:ring-primary/20 focus:border-primary"
                                type="text"
                                value="{{ isset(explode(' ', $user->name)[1]) ? explode(' ', $user->name)[1] : '' }}" />
                        </label>
                        <div class="md:col-span-2">
                            <label class="block">
                                <span class="text-sm font-medium text-[#0d141b] dark:text-slate-300 mb-1.5 block">Alamat
                                    Lengkap</span>
                                <input
                                    class="w-full h-12 px-4 rounded-xl border border-[#cfdbe7] dark:border-slate-600 bg-white dark:bg-slate-800 text-[#0d141b] dark:text-white focus:ring-2 focus:ring-primary/20 focus:border-primary placeholder:text-slate-400 disabled:opacity-50 disabled:cursor-not-allowed"
                                    placeholder="Nama Jalan, Gedung, No. Rumah, dll." type="text" name="address_detail"
                                    required :disabled="deliveryMethod !== 'shipping'" />
                            </label>
                        </div>
                        <label class="block">
                            <span class="text-sm font-medium text-[#0d141b] dark:text-slate-300 mb-1.5 block">Kota /
                                Kabupaten</span>
                            <input
                                class="w-full h-12 px-4 rounded-xl border border-[#cfdbe7] dark:border-slate-600 bg-white dark:bg-slate-800 text-[#0d141b] dark:text-white focus:ring-2 focus:ring-primary/20 focus:border-primary disabled:opacity-50 disabled:cursor-not-allowed"
                                type="text" name="city" required :disabled="deliveryMethod !== 'shipping'" />
                        </label>
                        <div class="grid grid-cols-2 gap-4">
                            <label class="block">
                                <span
                                    class="text-sm font-medium text-[#0d141b] dark:text-slate-300 mb-1.5 block">Provinsi</span>
                                <input
                                    class="w-full h-12 px-4 rounded-xl border border-[#cfdbe7] dark:border-slate-600 bg-white dark:bg-slate-800 text-[#0d141b] dark:text-white focus:ring-2 focus:ring-primary/20 focus:border-primary disabled:opacity-50 disabled:cursor-not-allowed"
                                    type="text" name="province" required :disabled="deliveryMethod !== 'shipping'" />
                            </label>
                            <label class="block">
                                <span class="text-sm font-medium text-[#0d141b] dark:text-slate-300 mb-1.5 block">Kode
                                    Pos</span>
                                <input
                                    class="w-full h-12 px-4 rounded-xl border border-[#cfdbe7] dark:border-slate-600 bg-white dark:bg-slate-800 text-[#0d141b] dark:text-white focus:ring-2 focus:ring-primary/20 focus:border-primary disabled:opacity-50 disabled:cursor-not-allowed"
                                    type="text" name="postal_code" required :disabled="deliveryMethod !== 'shipping'" />
                            </label>
                        </div>
                        <div class="md:col-span-2">
                            <label class="block">
                                <span class="text-sm font-medium text-[#0d141b] dark:text-slate-300 mb-1.5 block">Nomor
                                    Telepon</span>
                                <div class="relative">
                                    <input
                                        class="w-full h-12 px-4 pl-12 rounded-xl border border-[#cfdbe7] dark:border-slate-600 bg-white dark:bg-slate-800 text-[#0d141b] dark:text-white focus:ring-2 focus:ring-primary/20 focus:border-primary placeholder:text-slate-400 disabled:opacity-50 disabled:cursor-not-allowed"
                                        placeholder="08xxxxxxxxxx" type="tel" name="shipping_phone" required
                                        :disabled="deliveryMethod !== 'shipping'" />
                                    <span
                                        class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-slate-400">call</span>
                                </div>
                                <span class="text-xs text-slate-500 mt-1 block">Untuk pembaruan status pesanan</span>
                            </label>
                        </div>
                    </div>
                </section>
                <!-- Section: Shipping Method (Courier) -->
                <section x-show="deliveryMethod === 'shipping'" x-transition>
                    <h2 class="text-lg font-bold text-[#0d141b] dark:text-white mb-4">Jasa Pengiriman</h2>
                    <div class="flex flex-col gap-3">
                        <label
                            class="relative flex items-center p-4 rounded-xl border border-[#cfdbe7] dark:border-slate-600 bg-white dark:bg-slate-800 cursor-pointer hover:border-primary transition-colors group has-[:checked]:border-primary has-[:checked]:bg-primary/5 has-[:checked]:ring-1 has-[:checked]:ring-primary">
                            <input checked=""
                                class="form-radio h-5 w-5 text-primary border-slate-300 focus:ring-primary"
                                name="shipping" type="radio" />
                            <div class="ml-4 flex-1 flex items-center justify-between">
                                <div>
                                    <span
                                        class="block text-base font-bold text-[#0d141b] dark:text-white">Reguler</span>
                                    <span class="block text-sm text-slate-500 dark:text-slate-400">4-6 hari kerja</span>
                                </div>
                                <span class="text-base font-bold text-[#0d141b] dark:text-white">Gratis</span>
                            </div>
                        </label>
                        <label
                            class="relative flex items-center p-4 rounded-xl border border-[#cfdbe7] dark:border-slate-600 bg-white dark:bg-slate-800 cursor-pointer hover:border-primary transition-colors group has-[:checked]:border-primary has-[:checked]:bg-primary/5 has-[:checked]:ring-1 has-[:checked]:ring-primary">
                            <input class="form-radio h-5 w-5 text-primary border-slate-300 focus:ring-primary"
                                name="shipping" type="radio" />
                            <div class="ml-4 flex-1 flex items-center justify-between">
                                <div>
                                    <span class="block text-base font-bold text-[#0d141b] dark:text-white">Express /
                                        Kilat</span>
                                    <span class="block text-sm text-slate-500 dark:text-slate-400">1-2 hari kerja</span>
                                </div>
                                <span class="text-base font-bold text-[#0d141b] dark:text-white">Rp 20.000</span>
                            </div>
                        </label>
                    </div>
                </section>
                <!-- Section: Payment -->
                <section x-data="{
                    paymentMethod: '',
                    activeIndex: null
                }">
                    <div class="mb-4">
                        <h2 class="text-lg font-bold text-[#0d141b] dark:text-white">Pembayaran</h2>
                        <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Pilih metode pembayaran yang
                            tersedia.</p>
                    </div>

                    <div class="space-y-4">
                        <!-- Group 1: Virtual Account -->
                        <div
                            class="bg-white dark:bg-slate-800 border border-[#cfdbe7] dark:border-slate-600 rounded-xl overflow-hidden">
                            <button type="button" @click="activeIndex = activeIndex === 0 ? null : 0"
                                class="w-full flex items-center justify-between p-4 transition duration-200"
                                :class="activeIndex === 0 ? 'bg-slate-50 dark:bg-slate-700/50' : 'hover:bg-slate-50 dark:hover:bg-slate-700/50'">
                                <div class="flex items-center gap-3">
                                    <span class="font-bold text-[#0d141b] dark:text-white text-base">Virtual
                                        Account</span>
                                    <span
                                        class="text-xs font-medium px-2 py-0.5 rounded-full bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-400">7</span>
                                </div>
                                <span class="material-symbols-outlined text-slate-400 transition-transform duration-200"
                                    :class="activeIndex === 0 ? 'rotate-180' : ''">expand_more</span>
                            </button>
                            <div x-show="activeIndex === 0" x-collapse
                                class="border-t border-[#cfdbe7] dark:border-slate-600">
                                <div class="p-4 grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    <!-- MYBVA -->
                                    <label
                                        class="relative flex items-center p-3 rounded-xl border border-[#cfdbe7] dark:border-slate-600 bg-white dark:bg-slate-800 cursor-pointer hover:border-primary transition-all duration-200 group"
                                        :class="{ 'border-primary bg-primary/5 ring-1 ring-primary': paymentMethod === 'MYBVA' }">
                                        <input class="sr-only" name="payment_method" type="radio" value="MYBVA"
                                            x-model="paymentMethod" />
                                        <div
                                            class="w-10 h-7 mr-3 flex items-center justify-center bg-white rounded overflow-hidden shadow-sm border border-slate-100 shrink-0">
                                            <img src="https://tripay.co.id/images/payment-channel/MYBVA.png"
                                                alt="Maybank Virtual Account"
                                                class="max-w-full max-h-full object-contain"
                                                onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                                            <span class="hidden text-[9px] font-bold text-slate-400">MYB</span>
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <span
                                                class="block text-sm font-bold text-[#0d141b] dark:text-white truncate">Maybank
                                                Virtual Account</span>
                                        </div>
                                        <div class="w-4 h-4 ml-2 rounded-full border border-slate-300 flex items-center justify-center shrink-0"
                                            :class="{ 'border-primary bg-primary text-white': paymentMethod === 'MYBVA' }">
                                            <template x-if="paymentMethod === 'MYBVA'">
                                                <span
                                                    class="material-symbols-outlined text-[10px] font-bold">check</span>
                                            </template>
                                        </div>
                                    </label>
                                    <!-- PERMATAVA -->
                                    <label
                                        class="relative flex items-center p-3 rounded-xl border border-[#cfdbe7] dark:border-slate-600 bg-white dark:bg-slate-800 cursor-pointer hover:border-primary transition-all duration-200 group"
                                        :class="{ 'border-primary bg-primary/5 ring-1 ring-primary': paymentMethod === 'PERMATAVA' }">
                                        <input class="sr-only" name="payment_method" type="radio" value="PERMATAVA"
                                            x-model="paymentMethod" />
                                        <div
                                            class="w-10 h-7 mr-3 flex items-center justify-center bg-white rounded overflow-hidden shadow-sm border border-slate-100 shrink-0">
                                            <img src="https://tripay.co.id/images/payment-channel/PERMATAVA.png"
                                                alt="Permata Virtual Account"
                                                class="max-w-full max-h-full object-contain"
                                                onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                                            <span class="hidden text-[9px] font-bold text-slate-400">PER</span>
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <span
                                                class="block text-sm font-bold text-[#0d141b] dark:text-white truncate">Permata
                                                Virtual Account</span>
                                        </div>
                                        <div class="w-4 h-4 ml-2 rounded-full border border-slate-300 flex items-center justify-center shrink-0"
                                            :class="{ 'border-primary bg-primary text-white': paymentMethod === 'PERMATAVA' }">
                                            <template x-if="paymentMethod === 'PERMATAVA'">
                                                <span
                                                    class="material-symbols-outlined text-[10px] font-bold">check</span>
                                            </template>
                                        </div>
                                    </label>
                                    <!-- BNIVA -->
                                    <label
                                        class="relative flex items-center p-3 rounded-xl border border-[#cfdbe7] dark:border-slate-600 bg-white dark:bg-slate-800 cursor-pointer hover:border-primary transition-all duration-200 group"
                                        :class="{ 'border-primary bg-primary/5 ring-1 ring-primary': paymentMethod === 'BNIVA' }">
                                        <input class="sr-only" name="payment_method" type="radio" value="BNIVA"
                                            x-model="paymentMethod" />
                                        <div
                                            class="w-10 h-7 mr-3 flex items-center justify-center bg-white rounded overflow-hidden shadow-sm border border-slate-100 shrink-0">
                                            <img src="https://tripay.co.id/images/payment-channel/BNIVA.png"
                                                alt="BNI Virtual Account" class="max-w-full max-h-full object-contain"
                                                onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                                            <span class="hidden text-[9px] font-bold text-slate-400">BNI</span>
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <span
                                                class="block text-sm font-bold text-[#0d141b] dark:text-white truncate">BNI
                                                Virtual Account</span>
                                        </div>
                                        <div class="w-4 h-4 ml-2 rounded-full border border-slate-300 flex items-center justify-center shrink-0"
                                            :class="{ 'border-primary bg-primary text-white': paymentMethod === 'BNIVA' }">
                                            <template x-if="paymentMethod === 'BNIVA'">
                                                <span
                                                    class="material-symbols-outlined text-[10px] font-bold">check</span>
                                            </template>
                                        </div>
                                    </label>
                                    <!-- BRIVA -->
                                    <label
                                        class="relative flex items-center p-3 rounded-xl border border-[#cfdbe7] dark:border-slate-600 bg-white dark:bg-slate-800 cursor-pointer hover:border-primary transition-all duration-200 group"
                                        :class="{ 'border-primary bg-primary/5 ring-1 ring-primary': paymentMethod === 'BRIVA' }">
                                        <input class="sr-only" name="payment_method" type="radio" value="BRIVA"
                                            x-model="paymentMethod" />
                                        <div
                                            class="w-10 h-7 mr-3 flex items-center justify-center bg-white rounded overflow-hidden shadow-sm border border-slate-100 shrink-0">
                                            <img src="https://tripay.co.id/images/payment-channel/BRIVA.png"
                                                alt="BRI Virtual Account" class="max-w-full max-h-full object-contain"
                                                onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                                            <span class="hidden text-[9px] font-bold text-slate-400">BRI</span>
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <span
                                                class="block text-sm font-bold text-[#0d141b] dark:text-white truncate">BRI
                                                Virtual Account</span>
                                        </div>
                                        <div class="w-4 h-4 ml-2 rounded-full border border-slate-300 flex items-center justify-center shrink-0"
                                            :class="{ 'border-primary bg-primary text-white': paymentMethod === 'BRIVA' }">
                                            <template x-if="paymentMethod === 'BRIVA'">
                                                <span
                                                    class="material-symbols-outlined text-[10px] font-bold">check</span>
                                            </template>
                                        </div>
                                    </label>
                                    <!-- MANDIRIVA -->
                                    <label
                                        class="relative flex items-center p-3 rounded-xl border border-[#cfdbe7] dark:border-slate-600 bg-white dark:bg-slate-800 cursor-pointer hover:border-primary transition-all duration-200 group"
                                        :class="{ 'border-primary bg-primary/5 ring-1 ring-primary': paymentMethod === 'MANDIRIVA' }">
                                        <input class="sr-only" name="payment_method" type="radio" value="MANDIRIVA"
                                            x-model="paymentMethod" />
                                        <div
                                            class="w-10 h-7 mr-3 flex items-center justify-center bg-white rounded overflow-hidden shadow-sm border border-slate-100 shrink-0">
                                            <img src="https://tripay.co.id/images/payment-channel/MANDIRIVA.png"
                                                alt="Mandiri Virtual Account"
                                                class="max-w-full max-h-full object-contain"
                                                onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                                            <span class="hidden text-[9px] font-bold text-slate-400">MDR</span>
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <span
                                                class="block text-sm font-bold text-[#0d141b] dark:text-white truncate">Mandiri
                                                Virtual Account</span>
                                        </div>
                                        <div class="w-4 h-4 ml-2 rounded-full border border-slate-300 flex items-center justify-center shrink-0"
                                            :class="{ 'border-primary bg-primary text-white': paymentMethod === 'MANDIRIVA' }">
                                            <template x-if="paymentMethod === 'MANDIRIVA'">
                                                <span
                                                    class="material-symbols-outlined text-[10px] font-bold">check</span>
                                            </template>
                                        </div>
                                    </label>
                                    <!-- BCAVA -->
                                    <label
                                        class="relative flex items-center p-3 rounded-xl border border-[#cfdbe7] dark:border-slate-600 bg-white dark:bg-slate-800 cursor-pointer hover:border-primary transition-all duration-200 group"
                                        :class="{ 'border-primary bg-primary/5 ring-1 ring-primary': paymentMethod === 'BCAVA' }">
                                        <input class="sr-only" name="payment_method" type="radio" value="BCAVA"
                                            x-model="paymentMethod" />
                                        <div
                                            class="w-10 h-7 mr-3 flex items-center justify-center bg-white rounded overflow-hidden shadow-sm border border-slate-100 shrink-0">
                                            <img src="https://tripay.co.id/images/payment-channel/BCAVA.png"
                                                alt="BCA Virtual Account" class="max-w-full max-h-full object-contain"
                                                onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                                            <span class="hidden text-[9px] font-bold text-slate-400">BCA</span>
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <span
                                                class="block text-sm font-bold text-[#0d141b] dark:text-white truncate">BCA
                                                Virtual Account</span>
                                        </div>
                                        <div class="w-4 h-4 ml-2 rounded-full border border-slate-300 flex items-center justify-center shrink-0"
                                            :class="{ 'border-primary bg-primary text-white': paymentMethod === 'BCAVA' }">
                                            <template x-if="paymentMethod === 'BCAVA'">
                                                <span
                                                    class="material-symbols-outlined text-[10px] font-bold">check</span>
                                            </template>
                                        </div>
                                    </label>
                                    <!-- BSIVA -->
                                    <label
                                        class="relative flex items-center p-3 rounded-xl border border-[#cfdbe7] dark:border-slate-600 bg-white dark:bg-slate-800 cursor-pointer hover:border-primary transition-all duration-200 group"
                                        :class="{ 'border-primary bg-primary/5 ring-1 ring-primary': paymentMethod === 'BSIVA' }">
                                        <input class="sr-only" name="payment_method" type="radio" value="BSIVA"
                                            x-model="paymentMethod" />
                                        <div
                                            class="w-10 h-7 mr-3 flex items-center justify-center bg-white rounded overflow-hidden shadow-sm border border-slate-100 shrink-0">
                                            <img src="https://tripay.co.id/images/payment-channel/BSIVA.png"
                                                alt="BSI Virtual Account" class="max-w-full max-h-full object-contain"
                                                onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                                            <span class="hidden text-[9px] font-bold text-slate-400">BSI</span>
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <span
                                                class="block text-sm font-bold text-[#0d141b] dark:text-white truncate">BSI
                                                Virtual Account</span>
                                        </div>
                                        <div class="w-4 h-4 ml-2 rounded-full border border-slate-300 flex items-center justify-center shrink-0"
                                            :class="{ 'border-primary bg-primary text-white': paymentMethod === 'BSIVA' }">
                                            <template x-if="paymentMethod === 'BSIVA'">
                                                <span
                                                    class="material-symbols-outlined text-[10px] font-bold">check</span>
                                            </template>
                                        </div>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Group 2: E-Wallet -->
                        <div
                            class="bg-white dark:bg-slate-800 border border-[#cfdbe7] dark:border-slate-600 rounded-xl overflow-hidden">
                            <button type="button" @click="activeIndex = activeIndex === 1 ? null : 1"
                                class="w-full flex items-center justify-between p-4 transition duration-200"
                                :class="activeIndex === 1 ? 'bg-slate-50 dark:bg-slate-700/50' : 'hover:bg-slate-50 dark:hover:bg-slate-700/50'">
                                <div class="flex items-center gap-3">
                                    <span class="font-bold text-[#0d141b] dark:text-white text-base">E-Wallet</span>
                                    <span
                                        class="text-xs font-medium px-2 py-0.5 rounded-full bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-400">5</span>
                                </div>
                                <span class="material-symbols-outlined text-slate-400 transition-transform duration-200"
                                    :class="activeIndex === 1 ? 'rotate-180' : ''">expand_more</span>
                            </button>
                            <div x-show="activeIndex === 1" x-collapse
                                class="border-t border-[#cfdbe7] dark:border-slate-600">
                                <div class="p-4 grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    <!-- QRIS -->
                                    <label
                                        class="relative flex items-center p-3 rounded-xl border border-[#cfdbe7] dark:border-slate-600 bg-white dark:bg-slate-800 cursor-pointer hover:border-primary transition-all duration-200 group"
                                        :class="{ 'border-primary bg-primary/5 ring-1 ring-primary': paymentMethod === 'QRIS' }">
                                        <input class="sr-only" name="payment_method" type="radio" value="QRIS"
                                            x-model="paymentMethod" />
                                        <div
                                            class="w-10 h-7 mr-3 flex items-center justify-center bg-white rounded overflow-hidden shadow-sm border border-slate-100 shrink-0">
                                            <img src="https://tripay.co.id/images/payment-channel/QRIS.png"
                                                alt="QRIS (All E-Wallet)" class="max-w-full max-h-full object-contain"
                                                onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                                            <span class="hidden text-[9px] font-bold text-slate-400">QRIS</span>
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <span
                                                class="block text-sm font-bold text-[#0d141b] dark:text-white truncate">QRIS
                                                (All E-Wallet)</span>
                                        </div>
                                        <div class="w-4 h-4 ml-2 rounded-full border border-slate-300 flex items-center justify-center shrink-0"
                                            :class="{ 'border-primary bg-primary text-white': paymentMethod === 'QRIS' }">
                                            <template x-if="paymentMethod === 'QRIS'">
                                                <span
                                                    class="material-symbols-outlined text-[10px] font-bold">check</span>
                                            </template>
                                        </div>
                                    </label>
                                    <!-- OVO -->
                                    <label
                                        class="relative flex items-center p-3 rounded-xl border border-[#cfdbe7] dark:border-slate-600 bg-white dark:bg-slate-800 cursor-pointer hover:border-primary transition-all duration-200 group"
                                        :class="{ 'border-primary bg-primary/5 ring-1 ring-primary': paymentMethod === 'OVO' }">
                                        <input class="sr-only" name="payment_method" type="radio" value="OVO"
                                            x-model="paymentMethod" />
                                        <div
                                            class="w-10 h-7 mr-3 flex items-center justify-center bg-white rounded overflow-hidden shadow-sm border border-slate-100 shrink-0">
                                            <img src="https://tripay.co.id/images/payment-channel/OVO.png" alt="OVO"
                                                class="max-w-full max-h-full object-contain"
                                                onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                                            <span class="hidden text-[9px] font-bold text-slate-400">OVO</span>
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <span
                                                class="block text-sm font-bold text-[#0d141b] dark:text-white truncate">OVO</span>
                                        </div>
                                        <div class="w-4 h-4 ml-2 rounded-full border border-slate-300 flex items-center justify-center shrink-0"
                                            :class="{ 'border-primary bg-primary text-white': paymentMethod === 'OVO' }">
                                            <template x-if="paymentMethod === 'OVO'">
                                                <span
                                                    class="material-symbols-outlined text-[10px] font-bold">check</span>
                                            </template>
                                        </div>
                                    </label>
                                    <!-- SHOPEEPAY -->
                                    <label
                                        class="relative flex items-center p-3 rounded-xl border border-[#cfdbe7] dark:border-slate-600 bg-white dark:bg-slate-800 cursor-pointer hover:border-primary transition-all duration-200 group"
                                        :class="{ 'border-primary bg-primary/5 ring-1 ring-primary': paymentMethod === 'SHOPEEPAY' }">
                                        <input class="sr-only" name="payment_method" type="radio" value="SHOPEEPAY"
                                            x-model="paymentMethod" />
                                        <div
                                            class="w-10 h-7 mr-3 flex items-center justify-center bg-white rounded overflow-hidden shadow-sm border border-slate-100 shrink-0">
                                            <img src="https://tripay.co.id/images/payment-channel/SHOPEEPAY.png"
                                                alt="ShopeePay" class="max-w-full max-h-full object-contain"
                                                onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                                            <span class="hidden text-[9px] font-bold text-slate-400">SPY</span>
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <span
                                                class="block text-sm font-bold text-[#0d141b] dark:text-white truncate">ShopeePay</span>
                                        </div>
                                        <div class="w-4 h-4 ml-2 rounded-full border border-slate-300 flex items-center justify-center shrink-0"
                                            :class="{ 'border-primary bg-primary text-white': paymentMethod === 'SHOPEEPAY' }">
                                            <template x-if="paymentMethod === 'SHOPEEPAY'">
                                                <span
                                                    class="material-symbols-outlined text-[10px] font-bold">check</span>
                                            </template>
                                        </div>
                                    </label>
                                    <!-- DANA -->
                                    <label
                                        class="relative flex items-center p-3 rounded-xl border border-[#cfdbe7] dark:border-slate-600 bg-white dark:bg-slate-800 cursor-pointer hover:border-primary transition-all duration-200 group"
                                        :class="{ 'border-primary bg-primary/5 ring-1 ring-primary': paymentMethod === 'DANA' }">
                                        <input class="sr-only" name="payment_method" type="radio" value="DANA"
                                            x-model="paymentMethod" />
                                        <div
                                            class="w-10 h-7 mr-3 flex items-center justify-center bg-white rounded overflow-hidden shadow-sm border border-slate-100 shrink-0">
                                            <img src="https://tripay.co.id/images/payment-channel/DANA.png" alt="DANA"
                                                class="max-w-full max-h-full object-contain"
                                                onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                                            <span class="hidden text-[9px] font-bold text-slate-400">DANA</span>
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <span
                                                class="block text-sm font-bold text-[#0d141b] dark:text-white truncate">DANA</span>
                                        </div>
                                        <div class="w-4 h-4 ml-2 rounded-full border border-slate-300 flex items-center justify-center shrink-0"
                                            :class="{ 'border-primary bg-primary text-white': paymentMethod === 'DANA' }">
                                            <template x-if="paymentMethod === 'DANA'">
                                                <span
                                                    class="material-symbols-outlined text-[10px] font-bold">check</span>
                                            </template>
                                        </div>
                                    </label>
                                    <!-- LINKAJA -->
                                    <label
                                        class="relative flex items-center p-3 rounded-xl border border-[#cfdbe7] dark:border-slate-600 bg-white dark:bg-slate-800 cursor-pointer hover:border-primary transition-all duration-200 group"
                                        :class="{ 'border-primary bg-primary/5 ring-1 ring-primary': paymentMethod === 'LINKAJA' }">
                                        <input class="sr-only" name="payment_method" type="radio" value="LINKAJA"
                                            x-model="paymentMethod" />
                                        <div
                                            class="w-10 h-7 mr-3 flex items-center justify-center bg-white rounded overflow-hidden shadow-sm border border-slate-100 shrink-0">
                                            <img src="https://tripay.co.id/images/payment-channel/LINKAJA.png"
                                                alt="LinkAja" class="max-w-full max-h-full object-contain"
                                                onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                                            <span class="hidden text-[9px] font-bold text-slate-400">LAJ</span>
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <span
                                                class="block text-sm font-bold text-[#0d141b] dark:text-white truncate">LinkAja</span>
                                        </div>
                                        <div class="w-4 h-4 ml-2 rounded-full border border-slate-300 flex items-center justify-center shrink-0"
                                            :class="{ 'border-primary bg-primary text-white': paymentMethod === 'LINKAJA' }">
                                            <template x-if="paymentMethod === 'LINKAJA'">
                                                <span
                                                    class="material-symbols-outlined text-[10px] font-bold">check</span>
                                            </template>
                                        </div>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Group 3: Retail -->
                        <div
                            class="bg-white dark:bg-slate-800 border border-[#cfdbe7] dark:border-slate-600 rounded-xl overflow-hidden">
                            <button type="button" @click="activeIndex = activeIndex === 2 ? null : 2"
                                class="w-full flex items-center justify-between p-4 transition duration-200"
                                :class="activeIndex === 2 ? 'bg-slate-50 dark:bg-slate-700/50' : 'hover:bg-slate-50 dark:hover:bg-slate-700/50'">
                                <div class="flex items-center gap-3">
                                    <span class="font-bold text-[#0d141b] dark:text-white text-base">Retail</span>
                                    <span
                                        class="text-xs font-medium px-2 py-0.5 rounded-full bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-400">2</span>
                                </div>
                                <span class="material-symbols-outlined text-slate-400 transition-transform duration-200"
                                    :class="activeIndex === 2 ? 'rotate-180' : ''">expand_more</span>
                            </button>
                            <div x-show="activeIndex === 2" x-collapse
                                class="border-t border-[#cfdbe7] dark:border-slate-600">
                                <div class="p-4 grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    <!-- ALFAMART -->
                                    <label
                                        class="relative flex items-center p-3 rounded-xl border border-[#cfdbe7] dark:border-slate-600 bg-white dark:bg-slate-800 cursor-pointer hover:border-primary transition-all duration-200 group"
                                        :class="{ 'border-primary bg-primary/5 ring-1 ring-primary': paymentMethod === 'ALFAMART' }">
                                        <input class="sr-only" name="payment_method" type="radio" value="ALFAMART"
                                            x-model="paymentMethod" />
                                        <div
                                            class="w-10 h-7 mr-3 flex items-center justify-center bg-white rounded overflow-hidden shadow-sm border border-slate-100 shrink-0">
                                            <img src="https://tripay.co.id/images/payment-channel/ALFAMART.png"
                                                alt="Alfamart" class="max-w-full max-h-full object-contain"
                                                onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                                            <span class="hidden text-[9px] font-bold text-slate-400">ALF</span>
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <span
                                                class="block text-sm font-bold text-[#0d141b] dark:text-white truncate">Alfamart</span>
                                        </div>
                                        <div class="w-4 h-4 ml-2 rounded-full border border-slate-300 flex items-center justify-center shrink-0"
                                            :class="{ 'border-primary bg-primary text-white': paymentMethod === 'ALFAMART' }">
                                            <template x-if="paymentMethod === 'ALFAMART'">
                                                <span
                                                    class="material-symbols-outlined text-[10px] font-bold">check</span>
                                            </template>
                                        </div>
                                    </label>
                                    <!-- INDOMARET -->
                                    <label
                                        class="relative flex items-center p-3 rounded-xl border border-[#cfdbe7] dark:border-slate-600 bg-white dark:bg-slate-800 cursor-pointer hover:border-primary transition-all duration-200 group"
                                        :class="{ 'border-primary bg-primary/5 ring-1 ring-primary': paymentMethod === 'INDOMARET' }">
                                        <input class="sr-only" name="payment_method" type="radio" value="INDOMARET"
                                            x-model="paymentMethod" />
                                        <div
                                            class="w-10 h-7 mr-3 flex items-center justify-center bg-white rounded overflow-hidden shadow-sm border border-slate-100 shrink-0">
                                            <img src="https://tripay.co.id/images/payment-channel/INDOMARET.png"
                                                alt="Indomaret" class="max-w-full max-h-full object-contain"
                                                onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                                            <span class="hidden text-[9px] font-bold text-slate-400">IDM</span>
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <span
                                                class="block text-sm font-bold text-[#0d141b] dark:text-white truncate">Indomaret</span>
                                        </div>
                                        <div class="w-4 h-4 ml-2 rounded-full border border-slate-300 flex items-center justify-center shrink-0"
                                            :class="{ 'border-primary bg-primary text-white': paymentMethod === 'INDOMARET' }">
                                            <template x-if="paymentMethod === 'INDOMARET'">
                                                <span
                                                    class="material-symbols-outlined text-[10px] font-bold">check</span>
                                            </template>
                                        </div>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
            <!-- Right Column: Sticky Summary -->
            <div class="w-full lg:w-2/5">
                <div class="sticky top-24 space-y-6">
                    <!-- Order Summary Card -->
                    <div
                        class="bg-white dark:bg-slate-800 rounded-xl border border-[#cfdbe7] dark:border-slate-700 shadow-sm overflow-hidden">
                        <div class="p-6 border-b border-[#cfdbe7] dark:border-slate-700">
                            <h2 class="text-lg font-bold text-[#0d141b] dark:text-white">Ringkasan Pesanan</h2>
                        </div>
                        <!-- Products List -->
                        <div class="p-6 max-h-[300px] overflow-y-auto">
                            @foreach ($cart->items as $item)
                            @php
                            $price = $item->variant ? $item->variant->price : $item->product->price;
                            $image = $item->variant && $item->variant->image ? asset('storage/' .
                            $item->variant->image) :
                            asset('storage/' . $item->product->image);
                            @endphp
                            <!-- Product Item -->
                            <div class="flex gap-4 mb-6">
                                <div class="relative shrink-0">
                                    <div class="w-20 h-20 rounded-lg overflow-hidden bg-slate-100 dark:bg-slate-700">
                                        <img alt="{{ $item->product->name }}" class="w-full h-full object-cover"
                                            src="{{ $image }}" />
                                    </div>
                                    <span
                                        class="absolute -top-2 -right-2 w-6 h-6 flex items-center justify-center bg-slate-500 text-white text-xs font-bold rounded-full">{{
                                        $item->quantity }}</span>
                                </div>
                                <div class="flex-1">
                                    <h3 class="text-sm font-bold text-[#0d141b] dark:text-white leading-tight">
                                        {{ $item->product->name }}</h3>
                                    @if ($item->variant)
                                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Varian:
                                        {{ $item->variant->name }}</p>
                                    @endif
                                </div>
                                <div class="text-sm font-bold text-[#0d141b] dark:text-white">Rp
                                    {{ number_format($price * $item->quantity, 0, ',', '.') }}</div>
                            </div>
                            @endforeach
                        </div>

                        <!-- Cost Breakdown -->
                        <div class="p-6 space-y-3">
                            @php
                            $subtotal = $cart->items->sum(function($item) {
                            return ($item->variant ? $item->variant->price : $item->product->price) * $item->quantity;
                            });
                            $tax = $subtotal * 0.1;
                            $total = $subtotal + $tax;
                            @endphp
                            <div class="flex justify-between text-sm">
                                <span class="text-slate-600 dark:text-slate-400">Subtotal</span>
                                <span class="font-medium text-[#0d141b] dark:text-white">Rp
                                    {{ number_format($subtotal, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-slate-600 dark:text-slate-400">Pengiriman</span>
                                <span class="font-medium text-slate-500 dark:text-slate-400 italic"
                                    x-text="deliveryMethod === 'shipping' ? 'Gratis' : '-'">Gratis</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-slate-600 dark:text-slate-400">Estimasi Pajak (10%)</span>
                                <span class="font-medium text-[#0d141b] dark:text-white">Rp
                                    {{ number_format($tax, 0, ',', '.') }}</span>
                            </div>
                            <div
                                class="pt-4 mt-4 border-t border-dashed border-[#cfdbe7] dark:border-slate-700 flex justify-between items-center">
                                <span class="text-base font-bold text-[#0d141b] dark:text-white">Total</span>
                                <div class="text-right">
                                    <span class="text-xs text-slate-500 dark:text-slate-400 mr-2">IDR</span>
                                    <span class="text-2xl font-bold text-[#0d141b] dark:text-white tracking-tight">Rp
                                        {{ number_format($total, 0, ',', '.') }}</span>
                                </div>
                            </div>
                        </div>
                        <!-- Action Button -->
                        <div class="p-6 pt-0">
                            <!-- Disabled Pay Now Button -->
                            <button disabled
                                class="w-full bg-gray-300 dark:bg-gray-700 text-gray-500 dark:text-gray-400 font-bold h-14 rounded-xl text-lg flex items-center justify-center gap-2 cursor-not-allowed mb-2">
                                <span class="material-symbols-outlined">lock</span>
                                Bayar Sekarang Rp {{ number_format($total, 0, ',', '.') }}
                            </button>

                            <!-- Unavailable Notice -->
                            <p class="text-xs text-red-500 text-center mb-4 font-medium">
                                *Fitur pembayaran online belum tersedia
                            </p>

                            <!-- Place Order Button -->
                            <button type="submit"
                                class="w-full bg-primary hover:bg-blue-600 text-white font-bold h-14 rounded-xl text-lg shadow-lg shadow-blue-500/30 transition transform active:scale-[0.99] flex items-center justify-center gap-2">
                                <span class="material-symbols-outlined">shopping_bag</span>
                                Buat Pesanan
                            </button>


                            <div class="flex justify-center gap-4 mt-4 opacity-50 grayscale">
                                <span class="material-symbols-outlined text-2xl" title="Visa">credit_card</span>
                                <span class="material-symbols-outlined text-2xl" title="Mastercard">payments</span>
                                <span class="material-symbols-outlined text-2xl" title="Amex">account_balance</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
        </div>
    </main>
</x-app-layout>