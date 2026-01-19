<div x-show="peekOpen" x-transition:enter="transition ease-out duration-300 transform"
  x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0"
  x-transition:leave="transition ease-in duration-300 transform" x-transition:leave-start="translate-x-0"
  x-transition:leave-end="translate-x-full"
  class="fixed inset-y-0 right-0 w-full md:w-[600px] bg-dark-bg border-l border-gray-800 shadow-2xl z-50 overflow-y-auto"
  x-cloak @click.away="closePeek()">

  <!-- Peek Header -->
  <div
    class="sticky top-0 bg-dark-bg/80 backdrop-blur-md p-4 flex items-center justify-between border-b border-gray-800 z-10">
    <div class="flex items-center gap-3">
      <button @click="closePeek()" class="p-1.5 hover:bg-dark-tertiary rounded-md text-gray-500 transition">
        <span class="text-lg">»</span>
      </button>
      <div class="flex items-center gap-2 text-[11px] font-bold uppercase tracking-wider text-gray-500">
        <span>Subscriptions</span>
        <span class="text-gray-700">/</span>
        <span x-text="activeSub.name" class="text-gray-300 truncate max-w-[150px]"></span>
      </div>
    </div>
    <div class="flex items-center gap-1">
      <button @click="toggleArchive(activeSub.id)"
        class="relative p-1.5 hover:bg-dark-tertiary/80 text-gray-400 hover:text-gray-100 rounded-md cursor-pointer transition-all group">
        <span x-text="activeSub.is_archived ? '📤' : '📦'" class="text-sm"></span>
        <!-- Tooltip -->
        <span
          class="absolute hidden group-hover:flex -bottom-8 left-1/2 -translate-x-1/2 z-50 bg-[#1a1a1a] text-[10px] text-gray-300 px-2 py-1 rounded border border-gray-800 shadow-2xl pointer-events-none whitespace-nowrap">
          Toggle Archive
        </span>
      </button>
      {{-- <button
        class="p-1.5 hover:bg-dark-tertiary/80 text-gray-400 hover:text-gray-100 rounded-md cursor-pointer transition-all group">
        <span class="text-xs">⋮</span>
      </button> --}}
    </div>
  </div>

  <!-- Skeleton Loading UI -->
  <div x-show="loading" class="px-8 py-6 space-y-8 animate-pulse">
    <div class="space-y-4">
      <div class="h-16 w-16 bg-dark-tertiary rounded-xl"></div>
      <div class="h-10 w-3/4 bg-dark-tertiary rounded-lg"></div>
    </div>

    <div class="space-y-4">
      @for($i = 0; $i < 4; $i++)
        <div class="flex items-center gap-4">
          <div class="h-4 w-24 bg-dark-tertiary rounded"></div>
          <div class="h-8 flex-1 bg-dark-tertiary rounded-lg"></div>
        </div>
      @endfor
    </div>

    <div class="pt-8 border-t border-gray-800 space-y-4">
      <div class="h-4 w-32 bg-dark-tertiary rounded"></div>
      <div class="h-24 w-full bg-dark-tertiary rounded-xl"></div>
    </div>
  </div>

  <!-- Actual Content -->
  <div x-show="!loading" class="px-8 py-6" x-transition:enter="transition ease-out duration-200"
    x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0">
    <!-- Title & Icon Section -->
    <div class="mb-8 group">
      <div class="text-5xl mb-3" x-text="activeSub.category?.icon || '📦'"></div>
      <h2
        class="text-3xl font-bold outline-none focus:ring-1 focus:ring-accent-primary/50 rounded-md p-1 -ml-1 transition cursor-text text-gray-100"
        contenteditable="true" @blur="updateField('name', $event.target.innerText)" x-text="activeSub.name">
      </h2>
    </div>

    <!-- System Properties -->
    <div class="space-y-1 mb-8">
      <!-- Category -->
      <div class="flex items-center group py-1">
        <div class="w-32 flex items-center gap-2 text-gray-500 text-sm">
          <span>📁</span> <span>Category</span>
        </div>
        <div class="flex-1">
          <select
            class="bg-transparent border-none focus:ring-0 text-sm cursor-pointer hover:bg-dark-tertiary rounded px-2 py-1 w-full text-gray-300"
            @change="updateField('category_id', $event.target.value)">
            <template x-for="cat in categories" :key="cat.id">
              <option :value="cat.id" :selected="cat.id == activeSub.category_id" x-text="cat.icon + ' ' + cat.name">
              </option>
            </template>
          </select>
        </div>
      </div>

      <!-- Billing -->
      <div class="flex items-center group py-1">
        <div class="w-32 flex items-center gap-2 text-gray-500 text-sm">
          <span>🔄</span> <span>Billing</span>
        </div>
        <div class="flex-1">
          <select
            class="bg-transparent border-none focus:ring-0 text-sm cursor-pointer hover:bg-dark-tertiary rounded px-2 py-1 w-full text-gray-300"
            @change="updateField('billing_cycle', $event.target.value)">
            <option value="monthly" :selected="activeSub.billing_cycle == 'monthly'">Monthly</option>
            <option value="yearly" :selected="activeSub.billing_cycle == 'yearly'">Yearly</option>
            <option value="quarterly" :selected="activeSub.billing_cycle == 'quarterly'">Quarterly</option>
          </select>
        </div>
      </div>

      <!-- Cost & Currency -->
      <div class="flex items-center group py-1">
        <div class="w-32 flex items-center gap-2 text-gray-500 text-sm">
          <span>💰</span> <span>Cost</span>
        </div>
        <div class="flex-1 flex gap-2">
          <input type="text"
            class="bg-transparent border-none focus:ring-0 text-sm hover:bg-dark-tertiary rounded px-2 py-1 w-24 font-bold text-gray-200"
            :value="activeSub.cost" @blur="updateField('cost', $event.target.value)">
          <select
            class="bg-transparent border-none focus:ring-0 text-sm cursor-pointer hover:bg-dark-tertiary rounded px-2 py-1 text-gray-400"
            @change="updateField('currency', $event.target.value)">
            <option value="USD" :selected="activeSub.currency == 'USD'">USD</option>
            <option value="EGP" :selected="activeSub.currency == 'EGP'">EGP</option>
            <option value="EUR" :selected="activeSub.currency == 'EUR'">EUR</option>
            <option value="GBP" :selected="activeSub.currency == 'GBP'">GBP</option>
          </select>
        </div>
      </div>

      <!-- Renewal Date -->
      <div class="flex items-center group py-1">
        <div class="w-32 flex items-center gap-2 text-gray-500 text-sm">
          <span>📅</span> <span>Renewal</span>
        </div>
        <div class="flex-1">
          <input type="date"
            class="bg-transparent border-none focus:ring-0 text-sm hover:bg-dark-tertiary rounded px-2 py-1 w-full color-scheme-dark text-gray-300"
            :value="formatDateForInput(activeSub.renewal_date)"
            @change="updateField('renewal_date', $event.target.value)">
        </div>
      </div>
    </div>

    <div class="border-t border-gray-800 my-6 pt-6">
      <h3 class="text-[10px] font-bold text-gray-500 uppercase tracking-widest mb-4">Custom Properties</h3>

      <!-- Custom Properties List (Sortable) -->
      <div id="custom-properties-list" class="space-y-1">
        <template x-for="(prop, index) in activeSub.custom_properties || []" :key="index">
          <div class="flex items-center group py-1 handle cursor-move">
            <div class="w-32 flex items-center gap-2 text-gray-500 text-sm">
              <span class="opacity-0 group-hover:opacity-100 transition text-[10px]">⠿</span>
              <input type="text"
                class="bg-transparent border-none focus:ring-0 text-xs text-gray-500 w-full p-0 font-medium"
                :value="prop.label" @blur="updateCustomProp(index, 'label', $event.target.value)">
            </div>
            <div class="flex-1 flex items-center gap-2">
              <input type="text"
                class="bg-transparent border-none focus:ring-0 text-sm hover:bg-dark-tertiary rounded px-2 py-1 w-full text-gray-300"
                :value="prop.value" @blur="updateCustomProp(index, 'value', $event.target.value)">
              <button @click="removeCustomProp(index)"
                class="opacity-0 group-hover:opacity-100 text-red-500/50 hover:text-red-500 p-1 hover:bg-red-500/10 rounded transition">
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
              </button>
            </div>
          </div>
        </template>
      </div>

      <!-- Add Property Button -->
      <button @click="addCustomProp()"
        class="mt-4 flex items-center gap-2 text-[11px] font-bold uppercase text-gray-500 hover:text-gray-300 transition group">
        <span
          class="w-5 h-5 flex items-center justify-center rounded border border-dashed border-gray-700 group-hover:border-gray-500">+</span>
        <span>Add a property</span>
      </button>
    </div>

    <!-- Description / Notes -->
    <div class="mt-8">
      <label class="block text-[10px] font-bold text-gray-500 uppercase tracking-widest mb-2">Description</label>
      <textarea
        class="w-full bg-dark-tertiary/20 border-none focus:ring-0 text-sm text-gray-400 min-h-[150px] p-3 hover:bg-dark-tertiary/40 rounded-xl resize-none transition"
        placeholder="Add any notes here..." @blur="updateField('description', $event.target.innerText)"
        x-text="activeSub.description"></textarea>
    </div>
  </div>
</div>