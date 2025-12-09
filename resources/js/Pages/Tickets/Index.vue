<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';
import TicketCard from '@/Components/TicketCard.vue';
import PaginationLinks from '@/Components/PaginationLinks.vue';
import TextInput from '@/Components/TextInput.vue';
import { router, useForm } from '@inertiajs/vue3';
import { Link } from '@inertiajs/vue3';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import { Clock, Funnel, Plus, TicketSlash } from 'lucide-vue-next';
import StatCard from '@/Components/UI/StatCard.vue';
import { TicketCheck, TicketMinus, TicketPlus, TicketX } from 'lucide-vue-next';
import { debounce } from 'lodash-es';
import { ref } from 'vue';
import FilterModal from '@/Components/Tickets/FilterModal.vue';

const props = defineProps({
    tickets: Object,
    searchTerm: String,
    ticket_card_data: Object,
    filters: { type: Object, default: () => ({}) },
});

const form = ref({
    search: '',
});

const params = ref({
  assignee_id: null,
});

// Loading state
const loading = ref(false);

const search = () => {
  loading.value = true;

  router.get(route('tickets.index'), {
    search: form.value.search,
    type: selectedFilters.value.type ?? null
    // assignee_id: params.value.assignee_id,
  }, {
    preserveState: true,
    replace: true,
    onFinish: () => {
        loading.value = false;
    }
  });
};

const onSearchInput = debounce(() => {search()}, 500);

// Emits
const emit = defineEmits(['update:modelValue', 'update:filters']);

// Modal state
const showModal = ref(false);

// Filters state
const selectedFilters = ref({ ...props.filters });

// Functions
function openFilterModal() {
    showModal.value = true;
}

function closeModal() {
    showModal.value = false;
}

const filterMap = {
    "0": "Assigned to me",
    "1": "Created by me",
};

function handleConfirm(filters) {
    loading.value = true;

    const mapped = {
        type: filterMap[filters.type] ?? null
    };

    selectedFilters.value = mapped;
    // emit('update:filters', filters);
    console.log(selectedFilters)

    router.get(route('tickets.index'), {
        search: form.value.search,
        type: filters.type,
    }, {
        preserveState: true,
        replace: true,
        onFinish: () => {
            loading.value = false;
        }
    });

    closeModal();
}

function removeFilter(key) {
    const newFilters = { ...selectedFilters.value };
    delete newFilters[key];
    selectedFilters.value = newFilters;
    loading.value = true;

    router.get(route('tickets.index'), {
        search: form.value.search,
        ...newFilters,
    }, {
        preserveState: true,
        replace: true,
        onFinish: () => {
            loading.value = false;
        }
    });

    emit('update:filters', newFilters);
}
</script>

<template>
  <Head title="Tickets" />

  <AuthenticatedLayout>
    <template #header>
      <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-white">
        Tickets
      </h2>
    </template>

    <div class="">
        <div class="space-y-6">
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Ticket Dashboard</h1>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-6 gap-3">
                <StatCard
                    title="Open/New "
                    :value="props.ticket_card_data.total_open_new"
                    :is-positive="true"
                    :icon="TicketPlus"
                />
                <StatCard
                    title="In Progress"
                    :value="props.ticket_card_data.total_inprog"
                    :is-positive="true"
                    :icon="TicketMinus"
                />
                <StatCard
                    title="Closed"
                    :value="props.ticket_card_data.total_closed"
                    :is-positive="false"
                    :icon="TicketCheck"
                />
                <StatCard
                    title="Pending"
                    :value="props.ticket_card_data.total_pending"
                    :is-positive="true"
                    :icon="Clock"
                />
                <StatCard
                    title="Failed"
                    :value="props.ticket_card_data.total_failed_unresolved"
                    :is-positive="true"
                    :icon="TicketX"
                    class="border border-red-200"
                />
                <StatCard
                    title="Voided"
                    :value="props.ticket_card_data.total_voided"
                    :is-positive="true"
                    :icon="TicketX"
                />
            </div>
        </div>

      <div class="max-w-full w-full pt-4">
        <div class="bg-white border border-gray-200 dark:bg-slate-800 shadow-sm sm:rounded-lg p-6">

            <!-- Search -->
            <div class="flex items-center justify-between mb-4">
                <!-- Search Bar -->
                <div class="flex-1 relative">
                    <TextInput
                        class="w-full"
                        type="search"
                        label=""
                        icon="magnifying-glass"
                        placeholder="Search ID, title or description..."
                        v-model="form.search"
                        @input="onSearchInput"
                    />
                </div>

                <!-- Buttons -->
                <div class="flex gap-2 ml-4">
                    <PrimaryButton class="flex items-center gap-1" @click="openFilterModal">
                        <Funnel class="w-4 h-4"/>
                        Filter
                    </PrimaryButton>

                    <Link :href="route('tickets.create')">
                        <PrimaryButton class="flex items-center gap-1">
                            <Plus class="w-4 h-4"/>
                            New Ticket
                        </PrimaryButton>
                    </Link>

                    <!-- Filter modal -->
                    <FilterModal
                        :show="showModal"
                        @close="closeModal"
                        @confirm="handleConfirm"
                    />
                </div>
            </div>

            <!-- Filter badges -->
            <div v-if="Object.keys(selectedFilters).length" class="py-4 flex gap-2 flex-wrap">
                <span
                    v-for="(val, key) in selectedFilters"
                    :key="key"
                    class="inline-flex items-center px-3 py-1 rounded-full text-sm bg-blue-100 text-blue-700"
                >
                    {{ key }}: {{ val }}
                    <button
                        type="button"
                        @click="removeFilter(key)"
                        class="ml-2 text-blue-500 hover:text-blue-800"
                        >
                        &times;
                    </button>
                </span>
            </div>

            <!-- Loader (can be an icon or spinner) -->
            <div class="relative">
                <!-- Loader overlay -->
                <div
                    v-if="loading"
                    class="absolute inset-0 flex items-center justify-center bg-white bg-opacity-50 z-50"
                >
                    <svg class="animate-spin h-10 w-10 text-gray-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                    </svg>
                </div>

                <!-- Tickets list -->
                <div v-if="tickets.data.length" class="space-y-8 opacity-90" :class="{ 'opacity-50 pointer-events-none': loading }">
                    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                        <TicketCard
                            v-for="ticket in tickets.data"
                            :key="ticket.id"
                            :ticket="ticket"
                        />
                    </div>

                    <PaginationLinks :paginator="tickets" />
                </div>

                <div v-else class="text-gray-500 dark:text-gray-400 text-center py-10">
                    No tickets found.
                </div>

            </div>

        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>
