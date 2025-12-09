<script setup>
import Dropdown from '../Forms/Dropdowns/Tickets/Dropdown.vue'
import Modal from '../Modal.vue'
import PrimaryButton from '../PrimaryButton.vue'
import { ref, watch } from 'vue'

const props = defineProps({
    show: Boolean
})

const emit = defineEmits(['close', 'confirm'])

const type = ref(null)

const filter_data = [
    { value: '0', label: 'Assigned to me' },
    { value: '1', label: 'Created by me' }
]

function applyFilters() {
  const selected = filter_data.find(item => item.value === type.value);

  emit('confirm', {
    type: selected ? selected.value : null
  });
}

watch(() => props.show, (val) => {
  if (!val) type.value = null;
});
</script>

<template>
  <Modal :show="show" @close="$emit('close')">
    <div class="p-6">
      <h2 class="text-lg font-medium text-gray-900">Filter Users</h2>

      <div class="mt-2">
        <Dropdown
            v-model="type"
            :data="filter_data"
            label="Type"
            placeholder="Select Type"
        />
      </div>

      <div class="mt-4 flex justify-end space-x-2">
        <PrimaryButton @click="$emit('close')">Cancel</PrimaryButton>
        <PrimaryButton class="bg-green-600 hover:bg-green-700" @click="applyFilters">
          Apply
        </PrimaryButton>
      </div>
    </div>
  </Modal>
</template>
